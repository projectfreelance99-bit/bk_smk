<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $dashboardRoute = match (Auth::user()->role) {
                'admin' => 'admin.dashboard',
                'guru_bk' => 'guru_bk.dashboard',
                'wali_kelas' => 'wali_kelas.dashboard',
                default => null,
            };

            if ($dashboardRoute) {
                return redirect()
                    ->route($dashboardRoute)
                    ->with('login_success', 'Login berhasil. Selamat datang di SIBK.');
            }

            Auth::logout();

            return back()
                ->withErrors([
                    'username' => 'Role pengguna tidak valid.',
                ])
                ->withInput($request->only('username'));
        }

        return back()
            ->withErrors([
                'username' => 'Username atau password salah.',
            ])
            ->withInput($request->only('username'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('landing')
            ->with('logout_success', 'Anda berhasil logout dari SIBK.');
    }
}
