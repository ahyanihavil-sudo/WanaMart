<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SimpleLoginController extends Controller
{
    public function showLogin()
    {
        return view('simple-login');
    }
    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/test-customer');
        }

        return back()->withErrors([
            'email' => 'Login failed',
        ]);
    }
}
