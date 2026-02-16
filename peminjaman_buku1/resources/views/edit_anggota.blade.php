<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white rounded-top-4">
            <h4 class="mb-0">✏️ Edit Data Anggota</h4>
        </div>

        <div class="card-body p-4">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('anggota.update', $anggota->id_anggota) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama"
                        class="form-control"
                        value="{{ old('nama', $anggota->nama) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                        class="form-control"
                        value="{{ old('email', $anggota->email) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control">
                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengubah password
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $anggota->alamat) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">No Telepon</label>
                    <input type="text" name="no_telp"
                        class="form-control"
                        value="{{ old('no_telp', $anggota->no_telp) }}">
                </div>

                <div class="mb-4">
                    <label class="form-label">Status</label>
                    <select name="status_aktif" class="form-select">
                        <option value="1"
                            {{ old('status_aktif', $anggota->status_aktif) == 1 ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="0"
                            {{ old('status_aktif', $anggota->status_aktif) == 0 ? 'selected' : '' }}>
                            Non-Aktif
                        </option>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('anggota.index') }}" class="btn btn-secondary">
                        ← Kembali
                    </a>

                    <button type="submit" class="btn btn-success">
                        💾 Update Data
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

</body>
</html>
