<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekap_peminjaman', function (Blueprint $table) {

            $table->id();

            $table->integer('tahun');

            $table->integer('bulan');

            $table->integer('jumlah');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_peminjaman');
    }
};