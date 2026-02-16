<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\anggota;
use App\Models\buku;

class dashboardController extends Controller
{
    public function index()
    {
        return view('layouts.dashboard', [
            'totalanggota' => anggota::count('id_anggota'),
            'totalbuku' => buku::count('id_buku')
        ]);
    }
}