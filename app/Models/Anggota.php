<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $fillable = [
        'nama_anggota',
        'nim',
        'jurusan',
        'alamat',
        'nomor_hp'
    ];
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
