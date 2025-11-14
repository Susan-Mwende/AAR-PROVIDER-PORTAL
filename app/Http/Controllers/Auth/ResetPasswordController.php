<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\User;
use Illuminate\Support\Facades\DB;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and provides the functionality for resetting user passwords.
    |
    */

    /**
     * Display the password reset form.
     */
    public function showResetForm(Request $request, $token = null)
    {
        // Check if token exists and is valid
        $email = $request->email;
        $tokenExists = DB::table('password_resets')
            ->where('email', $email)
            ->where('token', $token)
            ->exists();

        if (!$tokenExists) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'This password reset token is invalid.']);
        }

        return view('auth.passwords.reset')->with(
            ['token' => $token, 'email' => $email]
        );
    }

    /**
     * Handle a password reset request.
     */
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        // Log the reset attempt
        Log::info('Password reset attempt', [
            'email' => $request->email,
            'token' => substr($request->token, 0, 10) . '...' // Log partial token for security
        ]);

        // Reset the password
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                try {
                    // Update the password and set expiration
                    $user->password = Hash::make($password);
                    $user->setRememberToken(Str::random(60));
                    
                    // Set password changed timestamp and expiration (30 days from now)
                    $user->password_changed_at = now();
                    $user->password_expires_at = now()->addDays(30);
                    
                    $user->save();

                    // Log the successful reset
                    Log::info('Password reset successful', ['user_id' => $user->id]);
                    
                    // Fire the password reset event
                    event(new PasswordReset($user));
                    
                    // Log the user in automatically
                    auth()->login($user);
                } catch (\Exception $e) {
                    Log::error('Error updating password: ' . $e->getMessage());
                    throw $e;
                }
            }
        );

        Log::info('Password reset status', ['status' => $status]);

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('dashboard')
                ->with('status', 'Your password has been reset successfully!');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }
}
