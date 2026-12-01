<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Login extends Controller
{
    public function index()
    {
        return view('welcome-page');
    }

    public function authenticate(Request $request)
    {
        // Validate form inputs
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:4',
        ]);

        // Optional: Check against database using Auth::attempt($credentials)
        // For testing without a database, redirect directly to dashboard:
        session(['user_email' => $request->email]);

        return redirect()->route('dashboard');
    }

    public function dashboard()
    {
        return view('dashboard', [
            'email' => session('user_email', 'Guest'),
        ]);
    }
}
