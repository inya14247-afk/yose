@extends('layouts.app')

@section('content')

<h2 style="text-align:center;">Tambah Barang</h2>

<div class="form-container">

    <form action="{{ route('barang.store') }}" method="POST">
        @csrf

        <label>Nama:</label>
        <input type="text" name="nama" required>

        <label>Kode:</label>
        <input type="text" name="kode" required>

        <label>Harga:</label>
        <input type="number" name="harga" required>

        <label>Qty:</label>
        <input type="number" name="qty" required>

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
        background: #218838;
    }
</style>

@endsection
