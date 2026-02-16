<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">📚 Data Buku</h4>
        </div>

        <div class="card-body">

            <a href="tambah_buku" class="btn-sm mb3">Tambah Data</a>

            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark text-center">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($buku as $buku)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $buku->judul_buku }}</td>
                        <td>{{ $buku->penulis }}</td>
                        <td>{{ $buku->penerbit }}</td>
                        <td class="text-center">{{ $buku->tahun }}</td>
                        <td class="text-center">
                            @if($buku->stok_buku > 0)
                                <span class="badge bg-success">{{ $buku->stok_buku }}</span>
                            @else
                                <span class="badge bg-danger">Habis</span>
                            @endif
                        <td>
                        <a href="/edit_buku/{{ $buku->id_buku }}">Edit</a>
                    </td>
                    <td>
                        <form action="/hapus_buku/{{ $buku->id_buku }}" method="post">
                    @csrf
                    @method('DELETE')
                    <button class="btn-hapus" onclick="return confirm('Yakin mau dihapus?')">
                        Hapus
                    </button>
                    </form>
                </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">

                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>
