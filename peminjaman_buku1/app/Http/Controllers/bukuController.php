<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\buku;
class bukuController extends Controller
{
    public function index()
    {
        $buku = Buku::all();
        return view('data_buku', compact('buku'));
    }
    public function create()
    {
        return view('tambah_data_buku');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_buku' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun' => 'required|digits:4',
            'stok_buku' => 'required|integer',
        ]);
        Buku::create($validated);
        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil ditambahkan!');
    }



    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('edit_buku', compact('buku'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_buku' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required',
            'stok_buku' => 'required|integer'
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($request->all());

        return redirect()->route('buku.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
