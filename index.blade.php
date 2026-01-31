@extends('layouts.app')

@section('content')

<h2>Daftar Barang</h2>

<div class="barang-container">

    <a class="tambah-btn" href="{{ route('barang.create') }}">Tambah Barang</a>

    <table class="barang-table">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Kode</th>
            <th>Harga</th>
            <th>Qty</th>
            <th>Aksi</th>
        </tr>

        @foreach ($barangs as $barang)
        <tr>
            <td>{{ $barang->id }}</td>
            <td>{{ $barang->nama }}</td>
            <td>{{ $barang->kode }}</td>
            <td>{{ $barang->harga }}</td>
            <td>{{ $barang->qty }}</td>
            <td>
                <a href="{{ route('barang.edit', $barang->id) }}">Edit</a> |
                <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

</div>

<style>
    /* Container tabel berada di tengah */
    .barang-container {
        max-width: 600px;
        margin: 0 auto;         /* ⭐ INI YANG MEMBUAT TENGAH */
        text-align: center;
    }

    /* Tombol tambah */
    .tambah-btn {
        display: inline-block;
        margin-bottom: 10px;
        padding: 8px 12px;
        background: #4CAF50;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
    }

    /* Tabel */
    .barang-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0 auto;
    }

    .barang-table th,
    .barang-table td {
        border: 1px solid #555;
        padding: 8px;
    }

    .barang-table th {
        background: #ddd;
    }
</style>

@endsection
