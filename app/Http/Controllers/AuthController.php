<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    private $users = [
        ['username' => 'admin1', 'password' => 'admin1pass'],
        ['username' => 'admin2', 'password' => 'admin2pass'],
        ['username' => 'superadmin1', 'password' => 'superadmin1pass'],
        ['username' => 'superadmin2', 'password' => 'superadmin2pass'],
    ];

    // Halaman Login
    public function showLoginForm()
    {
        // Jika sudah login → langsung ke dashboard
        if (session('logged_in')) {
            return redirect()->route('dashboard.index');
        }
        return view('auth.login');
    }

    // Proses Login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        foreach ($this->users as $user) {
            if (
                $request->username === $user['username'] &&
                $request->password === $user['password']
            ) {
                session([
                    'logged_in' => true,
                    'username' => $user['username'],
                ]);

                return redirect()->route('dashboard.index')
                                 ->with('success', 'Login berhasil!');
            }
        }

        return back()->with('error', 'Username atau password salah!');
    }

    // Logout
    public function logout()
    {
        session()->flush();
        return redirect()->route('login')
                         ->with('success', 'Anda telah logout.');
    }
}
