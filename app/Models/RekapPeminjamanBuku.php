<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekapPeminjamanBuku extends Model
{
    protected $table = 'rekap_peminjaman_buku';

    protected $fillable = [
        'judul_buku',
        'tahun',
        'bulan',
        'jumlah',
    ];
}
