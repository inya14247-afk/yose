<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CSRFTestController extends Controller
{
    // Form CSRF
    public function show()
    {
        return view('csrf.form');
    }

    // Proses form
    public function submit(Request $request)
    {
        return "<h2>✅ Form berhasil dikirim (CSRF token VALID)</h2>";
    }
}
