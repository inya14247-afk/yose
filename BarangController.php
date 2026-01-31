<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $barangs = Barang::orderBy('id', 'asc')->get();
        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'  => 'required',
            'kode'  => 'required|unique:barangs,kode',
            'harga' => 'required|numeric',
            'qty'   => 'required|numeric',
        ]);

        Barang::create([
            'nama'  => $request->nama,
            'kode'  => $request->kode,
            'harga' => $request->harga,
            'qty'   => $request->qty,
        ]);

        return redirect()->route('barang.index')
                         ->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        // ✅ VALIDASI (INI YANG BENAR)
        $request->validate([
            'nama'  => 'required',
            'kode'  => 'required|unique:barangs,kode,' . $id,
            'harga' => 'required|numeric',
            'qty'   => 'required|numeric',
        ]);

        // ✅ UPDATE DATA
        $barang->update([
            'nama'  => $request->nama,
            'kode'  => $request->kode,
            'harga' => $request->harga,
            'qty'   => $request->qty,
        ]);

        return redirect()->route('barang.index')
                         ->with('success', 'Barang berhasil diupdate!');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('barang.index')
                         ->with('success', 'Barang berhasil dihapus!');
    }
}
