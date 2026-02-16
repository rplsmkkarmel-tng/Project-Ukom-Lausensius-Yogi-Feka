<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\anggota;
use Illuminate\Support\Facades\Hash;

class anggotaController extends Controller
{

    public function index()
    {
        $anggota = anggota::all();
        return view('data_anggota', compact('anggota'));
    }


    public function create()
    {
        return view('tambah_anggota');
    }


    public function store(Request $request)
    {
       // Validasi input
    $request->validate([
        'nama'         => 'required|string|max:255',
        'email'        => 'required|email|unique:anggota,email',
        'password'     => 'required|integer',
        'alamat'       => 'nullable|string|max:500',
        'no_telp'      => 'required',
        'status_aktif' => 'required|boolean',
    ]);

    // Simpan data dengan password di-hash
    anggota::create([
        'nama'         => $request->nama,
        'email'        => $request->email,
        'password'     => Hash::make($request->password),
        'alamat'       => $request->alamat,
        'no_telp'      => $request->no_telp,
        'status_aktif' => $request->status_aktif,
    ]);

    // Redirect kembali ke index
    return redirect()->route('anggota.index')
                    ->with('success', 'Data anggota berhasil ditambahkan!');
    }


    public function show($id)
    {
        //
    }


    public function edit($id)
    {
        $anggota = anggota::findOrFail($id);
        return view('edit_anggota', compact('anggota'));
    }


    public function update(Request $request, $id)
    {
            $request->validate([
            'nama' => 'required',
            'email' => 'required',
            'password' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required|string|max:15',
            'status_aktif' => 'required'
            ]);

        $anggota = anggota::findOrFail($id);
        $anggota->update($request->all());

        return redirect()->route('anggota.index')
            ->with('success', 'Data berhasil diupdate');
    }


    public function destroy($id)
    {
        //
    }
}
