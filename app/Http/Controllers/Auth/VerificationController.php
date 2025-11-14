<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Notifications\TwoFactorCode;
use App\Providers\RouteServiceProvider;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\User;

class VerificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Email Verification Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles email verification for any user that recently
    | registered with the application. Emails may also be re-sent if the user
    | didn't receive the original email message.
    |
    */

    /**
     * Where to redirect users after verification.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Show the email verification notice.
     */
    public function show(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect($this->redirectPath());
        }

        return view('auth.verify');
    }

    /**
     * Mark the authenticated user's email address as verified.
     */
    public function verify(Request $request)
    {
        $user = User::findOrFail($request->route('id'));

        if (!hash_equals((string) $request->route('hash'), sha1($user->getEmailForVerification()))) {
            throw new AuthorizationException;
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return redirect()->route('dashboard')->with('verified', true);
    }

    /**
     * Resend the email verification notification.
     */
    public function resend(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('resent', true);
    }

    /**
     * Where to redirect users after verification.
     *
     * @var string
     */
    public function authenticated(Request $request, $user)
    {


            if ($user->role == 'guest') {
                \LogActivity::addToLog('User  '.auth()->user()->name.' email, '.auth()->user()->email. 'Successfully Logged in under provider profile');
                return redirect()->route('dashboard');
            } else if (($user->role == 'admin') OR ($user->role == 'staff')) {
                \LogActivity::addToLog('User  '.auth()->user()->name.' email, '.auth()->user()->email. 'Successfully Logged in under staff profile');
                return redirect()->route('admin.dashboard');
            } else {
                \LogActivity::addToLog('User  '.auth()->user()->name.' email, '.auth()->user()->email. 'Successfully Logged in under administrator profile');
                return redirect()->route('dashboard');

            }


    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('signed')->only('verify');
        $this->middleware('throttle:6,1')->only('verify', 'resend');
    }
}
