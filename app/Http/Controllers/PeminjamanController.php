<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DATA PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $peminjaman = Peminjaman::with('anggota', 'buku')->get();

        return view('petugas.peminjaman.index', compact('peminjaman'));
    }


    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $anggota = Anggota::all();

        $buku = Buku::all();

        return view('petugas.peminjaman.tambah', compact('anggota', 'buku'));
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $buku = Buku::findOrFail($request->buku_id);

        // cek stok
        if ($buku->stok <= 0) {

            return back()->with('gagal', 'Stok buku habis');
        }

        // simpan peminjaman
        Peminjaman::create([

            'anggota_id' => $request->anggota_id,

            'buku_id' => $request->buku_id,

            'tanggal_pinjam' => $request->tanggal_pinjam,

            'tanggal_kembali' => $request->tanggal_kembali,

            'status' => 'dipinjam'

        ]);

        // kurangi stok buku
        $buku->decrement('stok');

        return redirect('/admin/peminjaman')
            ->with('sukses', 'Peminjaman berhasil');
    }


    /*
    |--------------------------------------------------------------------------
    | PENGEMBALIAN BUKU
    |--------------------------------------------------------------------------
    */

    public function pengembalian($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // update status
        $peminjaman->update([

            'status' => 'dikembalikan'

        ]);

        // tambah stok buku
        $peminjaman->buku->increment('stok');

        return redirect('/admin/peminjaman')
            ->with('sukses', 'Buku berhasil dikembalikan');
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS DATA
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->delete();

        return redirect('/admin/peminjaman')
            ->with('sukses', 'Data berhasil dihapus');
    }
}
