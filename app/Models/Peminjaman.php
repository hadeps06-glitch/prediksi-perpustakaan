<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'buku_id',
        'tanggal_pinjam',
        'jumlah',
        'status'
    ];

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }
}