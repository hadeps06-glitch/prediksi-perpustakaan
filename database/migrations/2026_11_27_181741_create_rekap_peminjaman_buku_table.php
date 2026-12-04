<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekap_peminjaman_buku', function (Blueprint $table) {
            $table->id();
            $table->string('judul_buku', 500);
            $table->year('tahun');
            $table->unsignedTinyInteger('bulan');
            $table->unsignedInteger('jumlah')->default(0);
            $table->timestamps();

            $table->unique(
                ['judul_buku', 'tahun', 'bulan'],
                'rekap_buku_periode_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_peminjaman_buku');
    }
};
