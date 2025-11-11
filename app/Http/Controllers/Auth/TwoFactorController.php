<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Notifications\TwoFactorCode;
use Illuminate\Http\Request;

class TwoFactorController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'twofactor']);
    }

    public function index()
    {
        return view('auth.twoFactor');
    }
    public function store(Request $request)
    {
        $request->validate([
            'two_factor_code' => 'integer|required',
        ]);

        $user = auth()->user();

        if($request->input('two_factor_code') == $user->two_factor_code)
        {
            $user->resetTwoFactorCode();
            \LogActivity::addToLog('Verification code successfully send to the user '.auth()->user()->name.' email, '.auth()->user()->email);
            if ($user->role == 'guest') {
                \LogActivity::addToLog('User  '.auth()->user()->name.' email, '.auth()->user()->email. ' successfully logged into the Portal under provider Profile');
                return redirect()->route('dashboard');
            } else if ($user->role == 'admin') {
                \LogActivity::addToLog('User  ' . auth()->user()->name . ' email, ' . auth()->user()->email . ' successfully logged into the Portal under Admin Profile');
                return redirect()->route('admin.dashboard');
            }
            else if ($user->role == 'staff'){
                \LogActivity::addToLog('User  ' . auth()->user()->name . ' email, ' . auth()->user()->email . ' successfully logged into the Portal under Staff Profile');
                return redirect()->route('admin.dashboard');
            }
            else if($user->role == 'auditor') {
                \LogActivity::addToLog('User  '.auth()->user()->name.' email, '.auth()->user()->email. ' successfully logged into the Portal under Reporting Profile');
                return redirect()->route('reports.index');
            }
        }
        return redirect()->back()->withErrors(['two_factor_code' => 'The code you have entered is invalid']);
    }

    public function resend()
    {
        $user = auth()->user();
        $user->generateTwoFactorCode();
        $user->notify(new TwoFactorCode());

        return redirect()->back()->withMessage('Code sent again. Check your email');
    }
}
