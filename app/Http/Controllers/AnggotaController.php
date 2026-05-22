<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DATA ANGGOTA
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $anggota = Anggota::all();

        return view('admin.anggota.index', compact('anggota'));
    }


    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.anggota.tambah');
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([
            'nama_anggota' => 'required'
        ]);

        Anggota::create([
            'nama_anggota' => $request->nama_anggota,
            'nim' => $request->nim,
            'jurusan' => $request->jurusan,
            'alamat' => $request->alamat,
            'nomor_hp' => $request->nomor_hp
        ]);

        return redirect('/admin/anggota')
            ->with('sukses', 'Data anggota berhasil ditambahkan');
    }


    /*
    |--------------------------------------------------------------------------
    | FORM EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);

        return view('admin.anggota.edit', compact('anggota'));
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $anggota->update([
            'nama_anggota' => $request->nama_anggota,
            'nim' => $request->nim,
            'jurusan' => $request->jurusan,
            'alamat' => $request->alamat,
            'nomor_hp' => $request->nomor_hp
        ]);

        return redirect('/admin/anggota')
            ->with('sukses', 'Data anggota berhasil diupdate');
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);

        $anggota->delete();

        return redirect('/admin/anggota')
            ->with('sukses', 'Data anggota berhasil dihapus');
    }
}
