<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UnsafeLoginController extends Controller
{
    public function form()
    {
        return view('unsafe.login');
    }

    public function login(Request $request)
    {
        $email = $request->email;
        $password = $request->password;

        // ❌ RAW SQL → TERHUBUNG KE DATABASE USERS
        $sql = "SELECT * FROM users 
                WHERE email='$email' 
                AND password='$password'";

        $user = DB::select($sql);

        if ($user) {
            return "LOGIN BERHASIL (UNSAFE)";
        }

        return "LOGIN GAGAL";
    }
}
