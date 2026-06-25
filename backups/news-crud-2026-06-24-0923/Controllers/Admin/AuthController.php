<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login()
    {
        if (session('mdadmin_logged_in')) {
            return redirect()->route('mdadmin.dashboard');
        }

        return view('mdadmin.auth.login');
    }

    public function attempt(Request $request)
    {
        $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if ($request->username === 'admin' && $request->password === 'admin123') {
            session()->put('mdadmin_logged_in', true);
            session()->put('mdadmin_user', 'Admin');

            return redirect()->route('mdadmin.dashboard');
        }

        return back()->withErrors([
            'login' => 'ლოგინი ან პაროლი არასწორია',
        ])->withInput();
    }

    public function logout()
    {
        session()->forget('mdadmin_logged_in');
        session()->forget('mdadmin_user');

        return redirect()->route('mdadmin.login');
    }
}
