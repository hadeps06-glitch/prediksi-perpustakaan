<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekapPeminjaman extends Model
{
    protected $table = 'rekap_peminjaman';

    protected $fillable = [
        'tahun',
        'bulan',
        'jumlah'
    ];
}