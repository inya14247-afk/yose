<!DOCTYPE html>
<html>
<head>
    <title>Form Transfer</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #f2f2f2;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        h1 {
            text-align: center;
        }

        input {
            width: 100%;
            padding: 8px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: blue;
            color: white;
            border: none;
            border-radius: 5px;
        }

        button:hover {
            background: darkblue;
        }
    </style>
</head>
<body>

<div class="container">

<h1>Form Transfer</h1>

@if(session('success'))
    <p style="color:green; text-align:center;">
        {{ session('success') }}
    </p>
@endif

<form method="POST" action="{{ route('transfer.store') }}">
    @csrf

    <label>ID</label>
    <input type="text" name="id">

    <label>Nama</label>
    <input type="text" name="nama">

    <label>Kode</label>
    <input type="number" name="kode">

    <label>Harga</label>
    <input type="number" name="harga">

    <label>Qty</label>
    <input type="number" name="qty">

    <br><br>

    <button type="submit">Kirim</button>
</form>

</div>

</body>
</html>
