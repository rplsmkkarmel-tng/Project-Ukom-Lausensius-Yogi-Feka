<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Anggota</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: radial-gradient(circle at top, #2e1065, #020617);
    color: #e5e7eb;
    padding: 40px 20px;
    min-height: 100vh;
}

h1 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 32px;
    font-weight: 600;
    background: linear-gradient(90deg, #22d3ee, #f472b6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.top-btns {
    display: flex;
    gap: 12px;
    margin-bottom: 20px;
    justify-content: center;
}

.add-btn, .dashboard-btn {
    display: inline-block;
    padding: 10px 18px;
    font-size: 14px;
    font-weight: 500;
    border-radius: 8px;
    text-decoration: none;
    transition: .3s ease;
    border: 1px solid transparent;
}

.dashboard-btn {
    color: #22d3ee;
    border-color: #22d3ee;
}

.dashboard-btn:hover {
    background: #22d3ee;
    color: #020617;
    box-shadow: 0 6px 20px rgba(34,211,238,0.5);
}

.add-btn {
    color: #f472b6;
    border-color: #f472b6;
}

.add-btn:hover {
    background: #f472b6;
    color: #020617;
    box-shadow: 0 6px 20px rgba(244,114,182,0.5);
}

table {
    width: 100%;
    border-collapse: collapse;
    background-color: rgba(2,6,23,0.85);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(0,0,0,0.4);
}

th, td {
    padding: 14px 16px;
    text-align: center;
    font-size: 14px;
    border-bottom: 1px solid rgba(148,163,184,0.2);
}

th {
    background-color: rgba(2,6,23,0.9);
    color: #94a3b8;
    font-weight: 500;
    text-transform: uppercase;
    font-size: 12px;
    letter-spacing: 0.5px;
}

tr:hover {
    background-color: rgba(56,189,248,0.1);
}

.btn-edit, .btn-hapus {
    padding: 6px 14px;
    font-size: 12px;
    border-radius: 6px;
    text-decoration: none;
    border: 1px solid;
    background: transparent;
    cursor: pointer;
    transition: 0.2s ease;
}

.btn-edit {
    color: #22d3ee;
    border-color: #22d3ee;
}

.btn-edit:hover {
    background-color: #22d3ee;
    color: #020617;
    box-shadow: 0 4px 12px rgba(34,211,238,0.4);
}

.btn-hapus {
    color: #f472b6;
    border-color: #f472b6;
}

.btn-hapus:hover {
    background-color: #f472b6;
    color: #020617;
    box-shadow: 0 4px 12px rgba(244,114,182,0.4);
}

@media (max-width: 768px) {
    body {
        padding: 20px;
    }
    table {
        font-size: 12px;
    }
    .top-btns {
        flex-direction: column;
    }
}
</style>
</head>
<body>

<h1>Data Anggota</h1>

<div class="top-btns">
    <a href="/dashboard" class="dashboard-btn">🏠 Dashboard</a>
    <a href="/tambah_anggota" class="add-btn">+ Tambah Anggota</a>
</div>

<table>
    <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>Alamat</th>
        <th>No. Telp</th>
        <th>Status</th>
        <th colspan="2">Aksi</th>
    </tr>

    @foreach ($anggota as $data)
    <tr>
        <td>{{ $data->nama }}</td>
        <td>{{ $data->email }}</td>
        <td>{{ $data->alamat }}</td>
        <td>{{ $data->no_telp }}</td>
        <td>{{ $data->status_aktif == 1 ? 'Aktif' : 'Non Aktif' }}</td>
        <td>
            <a href="/edit_anggota/{{ $data->id_anggota }}" class="btn-edit">Edit</a>
        </td>
        <td>
        <form action="/delete_anggota/{{ $data->id_anggota }}" method="POST" onsubmit="return confirm('Yakin mau dihapus?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn-hapus">Hapus</button>
        </form>

        </td>
    </tr>
    @endforeach
</table>

</body>
</html>
