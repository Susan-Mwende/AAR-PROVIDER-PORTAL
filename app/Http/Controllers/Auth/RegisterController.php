<?php

namespace App\Http\Controllers\Auth;

use \Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\PasswordSecurity;
use Illuminate\Auth\Events\Registered;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. This controller uses modern Laravel 11
    | registration methods without deprecated traits.
    |
    */

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Show the application registration form.
     *
     * @return \Illuminate\View\View
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle a registration request for the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        $this->ensureIsNotRateLimited($request);

        $this->validator($request->all())->validate();

        $user = $this->create($request->all());

        // Fire the Registered event to trigger email verification
        event(new Registered($user));

        $this->guard()->login($user);

        if ($response = $this->registered($request, $user)) {
            return $response;
        }

        return $request->wantsJson()
            ? response()->json(['message' => 'Registration successful'])
            : redirect($this->redirectPath());
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        $messages = [
            'name.required' => 'Please enter provider Name',
            'email.required' => 'Please enter provider email address',
            'password.required' => 'Please enter password',
            'password.confirmed' => 'Your passwords do not match',
            'password.regex' => 'Password must contain at least one number, special character and both uppercase and lowercase letters.',
            'pcode.required' => 'Please enter Provider Code',
            'ptype.required' => 'Please enter Provider Type',
        ];

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}\S+$/'],
            'pcode' => 'required',
            'ptype' => 'required',
        ];

        return Validator::make($data, $rules, $messages);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param array $data
     * @return User
     */
    protected function create(array $data)
    {
        $claimtime = Carbon::now();
        $user = User::create([
            'name' => $data['name'],
            'pname' => $data['name'],
            'slug' => Str::slug($data['name'] . "_" . $claimtime->toDateTimeString()),
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'pcode' => $data['pcode'],
            'ptype' => $data['ptype'],
        ]);

        // Log activity if LogActivity class exists
        if (class_exists('\LogActivity')) {
            \LogActivity::addToLog('User ' . $data['name'] . ' email, ' . $data['email'] . ' created successfully into the database');
        }

        $passwordSecurity = PasswordSecurity::create([
            'user_id' => $user->id,
            'password_expiry_days' => 30,
            'password_updated_at' => Carbon::now(),
        ]);

        // Log activity if LogActivity class exists
        if (class_exists('\LogActivity')) {
            \LogActivity::addToLog('User ' . $data['name'] . ' email, ' . $data['email'] . ' security details updated.');
        }

        return $user;
    }

    /**
     * The user has been registered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered(Request $request, $user)
    {
        return $this->authenticated($request, $user);
    }

    /**
     * Handle post-authentication tasks.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    public function authenticated(Request $request, $user)
    {
        // Redirect to email verification page if email is not verified
        if (!$user->hasVerifiedEmail()) {
            \LogActivity::addToLog('New user registered, redirected to email verification: ' . $user->email);
            return redirect()->route('verification.notice');
        }
        
        if ($user->role == 'guest') {
            return redirect()->route('dashboard');
        } else if (($user->role == 'admin') OR ($user->role == 'staff')) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('dashboard');
        }
    }

    /**
     * Get the guard to be used during registration.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard();
    }

    /**
     * Get the post-register redirect path.
     *
     * @return string
     */
    public function redirectPath()
    {
        if (method_exists($this, 'redirectTo')) {
            return $this->redirectTo();
        }

        return property_exists($this, 'redirectTo') ? $this->redirectTo : '/dashboard';
    }

    /**
     * Ensure the registration request is not rate limited.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function ensureIsNotRateLimited(Request $request)
    {
        $key = Str::transliterate(Str::lower($request->input('email')) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'email' => trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => ceil($seconds / 60),
                ]),
            ]);
        }

        RateLimiter::increment($key);
    }
}