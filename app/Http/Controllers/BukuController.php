<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | TAMPIL DATA BUKU
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $buku = Buku::all();

        return view('admin.buku.index', compact('buku'));
    }


    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH BUKU
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.buku.tambah');
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN DATA BUKU
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([
            'judul_buku' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required',
            'stok' => 'required'
        ]);

        Buku::create([
            'judul_buku' => $request->judul_buku,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'isbn' => $request->isbn,
            'stok' => $request->stok
        ]);

        return redirect('/admin/buku')
            ->with('sukses', 'Data buku berhasil ditambahkan');
    }


    /*
    |--------------------------------------------------------------------------
    | FORM EDIT BUKU
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);

        return view('admin.buku.edit', compact('buku'));
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE DATA BUKU
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $buku->update([
            'judul_buku' => $request->judul_buku,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'isbn' => $request->isbn,
            'stok' => $request->stok
        ]);

        return redirect('/admin/buku')
            ->with('sukses', 'Data buku berhasil diupdate');
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS DATA BUKU
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        $buku->delete();

        return redirect('/admin/buku')
            ->with('sukses', 'Data buku berhasil dihapus');
    }
}
