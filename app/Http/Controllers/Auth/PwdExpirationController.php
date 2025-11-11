<?php

namespace App\Http\Controllers\Auth;

use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class PwdExpirationController extends Controller
{

    public function showPasswordExpirationForm(Request $request){
        $password_expired_id = $request->session()->get('password_expired_id');
        if(!isset($password_expired_id)){
            \LogActivity::addToLog('Expired password reset successfully');
            return redirect('/login');
        }
        return view('auth.passwordExpiration');
        \LogActivity::addToLog('Failed attempt to reset password.');
    }

    public function postPasswordExpiration(Request $request){
        $password_expired_id = $request->session()->get('password_expired_id');
        if(!isset($password_expired_id)){
            \LogActivity::addToLog('Expired password reset successfully');
            return redirect('/login');
        }

        $user = User::find($password_expired_id);
        if (!(Hash::check($request->get('current-password'), $user->password))) {
            // The passwords matches
            \LogActivity::addToLog('Failed attempt to reset password message: Your current password does not matches with the password you provided. Please try again.');
            return redirect()->back()->with("error","Your current password does not matches with the password you provided. Please try again.");
        }

        if(strcmp($request->get('current-password'), $request->get('new-password')) == 0){
            //Current password and new password are same

            \LogActivity::addToLog('Failed attempt to reset password message: New Password cannot be same as your current password. Please choose a different password.');
            return redirect()->back()->with("error","New Password cannot be same as your current password. Please choose a different password.");
        }

        $validatedData = $request->validate([
            'current-password' => 'required',
            'new-password' => 'required|string|min:6|confirmed',
        ]);


        //Change Password
        $user->password = bcrypt($request->get('new-password'));
        $user->save();
        \LogActivity::addToLog('Password reset successfully for the user.');
        //Update password updation timestamp
        $user->passwordSecurity->password_updated_at = Carbon::now();
        $user->passwordSecurity->save();
        \LogActivity::addToLog('Password security row updated to time of change of password.');
        return redirect('/login')->with("status","Password changed successfully, You can now login !");
    }
}
