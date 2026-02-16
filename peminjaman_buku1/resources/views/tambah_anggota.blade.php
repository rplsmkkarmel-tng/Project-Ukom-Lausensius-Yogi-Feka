<h1>Tambah Anggota</h1>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('simpan_anggota') }}" method="POST">

    @csrf
    <label>Nama:</label>
    <input type="text" name="nama" value="{{ old('nama') }}"><br>

    <label>Email:</label>
    <input type="email" name="email" value="{{ old('email') }}"><br>

    <label>password:</label>
    <input type="password" name="password"><br>

    <label>Alamat:</label>
    <textarea name="alamat">{{ old('alamat') }}</textarea><br>

    <label>no_telp:</label>
    <input type="text" name="no_telp" value="{{ old('no_telp') }}"><br>

    <label>Status:</label>
    <select name="status_aktif">
        <option value="1" {{ old('status_aktif') == '1' ? 'selected' : '' }}>Aktif</option>
        <option value="0" {{ old('status_aktif') == '0' ? 'selected' : '' }}>Non-Aktif</option>
    </select><br>

    <button type="submit">Simpan</button>
</form>