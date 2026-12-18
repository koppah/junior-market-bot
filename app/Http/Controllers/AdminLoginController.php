<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminLoginController extends Controller
{
    public function form()
    {
        if (session('admin_authenticated')) {
            return redirect()->route('dashboard');
        }
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate(['password' => ['required', 'string']]);
        $password = (string) env('ADMIN_PASSWORD');

        if ($password === '' || ! hash_equals($password, $request->input('password'))) {
            return back()->withErrors(['password' => 'Mot de passe incorrect ou non configuré.']);
        }

        $request->session()->regenerate();
        $request->session()->put('admin_authenticated', true);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_authenticated');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
