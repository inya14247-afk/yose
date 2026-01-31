@extends('layouts.app')

@section('content')

<h2 style="text-align:center;">Edit Barang</h2>

<div class="form-container">

    <h2>Edit Barang</h2>

<form action="{{ route('barang.update', $barang->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama:</label><br>
    <input type="text" name="nama" value="{{ $barang->nama }}"><br><br>

    <label>Kode:</label><br>
    <input type="text" name="kode" value="{{ $barang->kode }}"><br><br>

    <label>Harga:</label><br>
    <input type="number" name="harga" value="{{ $barang->harga }}"><br><br>

    <label>Qty:</label><br>
    <input type="number" name="qty" value="{{ $barang->qty }}"><br><br>

    <button type="submit">Simpan</button>
</form>


</div>

<style>
    /* Kontainer form berada di tengah */
    .form-container {
        width: 400px;
        margin: 0 auto;       /* ⭐ MENENGAHKAN */
        background: #f9f9f9;
        padding: 20px;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    /* Form style */
    form {
        display: flex;
        flex-direction: column;
    }

    label {
        margin-top: 10px;
        font-weight: bold;
        text-align: left;
    }

    input {
        padding: 8px;
        margin-top: 4px;
        border-radius: 5px;
        border: 1px solid #888;
    }

    button {
        margin-top: 15px;
        padding: 10px;
        background: #28a745;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
    }

    button:hover {
        background: #28a;
    }
</style>

@endsection
