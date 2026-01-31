<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class XSSController extends Controller
{
    public function index()
    {
        $data = DB::table('xss_messages')->orderBy('id', 'desc')->get();
        return view('xss.index', compact('data'));
    }

    public function store(Request $request)
    {
        DB::table('xss_messages')->insert([
            'content' => $request->content
        ]);

        return redirect('/x');
    }

    public function edit($id)
    {
        $row = DB::table('xss_messages')->where('id', $id)->first();
        return view('xss.edit', compact('row'));
    }

    public function update(Request $request, $id)
    {
        DB::table('xss_messages')->where('id', $id)->update([
            'content' => $request->content
        ]);

        return redirect('/x');
    }

    public function destroy($id)
    {
        DB::table('xss_messages')->where('id', $id)->delete();
        return redirect('/x');
    }
}
