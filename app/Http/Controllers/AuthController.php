<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
{
    $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    $credentials = $request->only('username', 'password');

    if (Auth::attempt($credentials)) {
        // Simpan redirect URL ke session
        session(['redirect_url' => '/welcome']);

        // Cek apakah password masih default
        if (Hash::check('Onekalbe25', Auth::user()->password)) {
            session(['password_warning' => true]);
        }

        return back()->with('status', 'success');
    } else {
        return back()->with('status', 'error');
    }
}

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('status', 'success-logout');
    }
}
