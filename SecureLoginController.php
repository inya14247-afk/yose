<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SecureLoginController extends Controller
{
    public function showLogin()
    {
        return view('secure.login');
    }

    public function login(Request $request)
    {
        // ✔ Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // ✔ Query Builder (AMAN)
        $user = DB::table('users')
            ->where('email', $request->email)
            ->first();

        if (!$user) {
            return "<h3>Email tidak ditemukan</h3>";
        }

        // ✔ Password hash verification
        if (!password_verify($request->password, $user->password)) {
            return "<h3>Password salah</h3>";
        }

        return "<h3>LOGIN AMAN — Tidak Rentan SQL Injection</h3>";
    }
}
