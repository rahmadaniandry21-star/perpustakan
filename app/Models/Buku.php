<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $fillable = [
        'judul_buku',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'isbn',
        'stok'
    ];
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
