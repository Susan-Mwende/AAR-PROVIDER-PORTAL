<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class ExpiredPasswordController extends Controller
{
    /**
     * Show the expired password form.
     *
     * @return \Illuminate\View\View
     */
    public function showExpiredForm()
    {
        return view('auth.passwords.expired');
    }

    /**
     * Update the user's password if it's expired.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateExpiredPassword(Request $request)
    {
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->only('password', 'password_confirmation'));
        }

        // Update the password
        $user->password = Hash::make($request->password);
        
        // Update the password changed timestamp and extend expiration
        $user->password_changed_at = now();
        $user->password_expires_at = now()->addDays(30); // Set to expire in 30 days
        
        $user->save();

        // Log out the user from other devices
        Auth::logoutOtherDevices($request->password);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Your password has been updated successfully!');
    }
}
