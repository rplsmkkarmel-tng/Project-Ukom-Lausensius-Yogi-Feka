<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>data peminjaman</title>
</head>
<body>
<div class="card shadow-sm p-3 mb-5 bg-body rounded">
    <div class="card-body">
        <form action="{{ route('peminjaman.index') }}" method="POST">
        @csrf
        <div>
            <label> anggota :</label>
            <select name="id_anggota">
                @foreach ( $anggota as $a )
                
        </div>
        <div>
            <label>tgl pinjam</label>
            <input type="text">
        </div>
        <div>
            <label>tgl jatuh tempo</label>
            <input type="text">
        </div>
        <div>
            <label>buku dipinjam</label>
            <select name="{{id_buku}}">
                @foreach ($buku as $b )
                    <option value="{{ $b->id-buku }}"></option>
                @endforeach
            </select>
        </div>
    </body>
</html>