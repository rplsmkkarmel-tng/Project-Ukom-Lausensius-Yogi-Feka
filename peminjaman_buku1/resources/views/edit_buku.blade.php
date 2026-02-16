
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

<h1>Edit Data Buku</h1>

<form action="{{ route('buku.update', $buku->id_buku) }}" method="POST">
    @csrf
    @method('PUT') <!-- Penting: agar Laravel tahu ini update -->

    <label>Judul Buku</label>
    <input type="text" name="judul_buku" value="{{ old('judul_buku', $buku->judul_buku) }}" required>

    <label>Penulis</label>
    <input type="text" name="penulis" value="{{ old('penulis', $buku->penulis) }}" required>

    <label>Penerbit</label>
    <input type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" required>

    <label>Tahun</label>
    <input type="number" name="tahun" value="{{ old('tahun', $buku->tahun) }}" required>

    <label>Stok Buku</label>
    <input type="number" name="stok_buku" value="{{ old('stok_buku', $buku->stok_buku) }}" required>

    <button type="submit">Update</button>
</form>

</body>
</html>