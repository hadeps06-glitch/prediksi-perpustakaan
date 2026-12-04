<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturans';

    protected $fillable = [
        'nama_perpustakaan',
        'nama_instansi',
        'alamat',
        'logo',
        'nama_pengelola'
    ];
}
