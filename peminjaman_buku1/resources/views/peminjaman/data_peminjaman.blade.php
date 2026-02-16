@extends('layouts.app')
@section('page-title','data peminjaman')
@section('content')

<div class="card shadow-sm p-3 mb-5 bg-body-tertiary rounded">
<div class="card-body">
    <a class="btn btn-primary mb-3" href="#" role="button">tambah data</a>
    <table>
        <tr>
            <td>no</td>
            <td>nama anggota</td>
            <td>tanggal pinjam</td>
            <td>tanggal pengembalian</td>
            <td>buku dipinjam</td>
            <td>status</td>
            <td></td>
        </tr>

        @foreach ( $data as $no => $d )

        <tr>
            <td>{{ $no + 1 }}</td>
            <td>{{ $id->anggota->nama }}</td>
            <td>{{ $d->tgl_pinjam }}</td>
            <td>{{ $d->tgl_pengembalian }}</td>
            <td>{{ $d->buku->judul_buku }}</td>
            <td>{{ $d->status_peminjaman }}</td>
            <td></td>
        </tr>

        @endforeach
    </table>

</div>
</div>

@endsection