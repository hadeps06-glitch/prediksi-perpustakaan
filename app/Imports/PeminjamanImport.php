<?php

namespace App\Imports;

use App\Models\RekapPeminjaman;
use App\Models\RekapPeminjamanBuku;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;

class PeminjamanImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        $rekapTotal = [];
        $rekapBuku = [];

        $tanggalAwal = null;
        $tanggalAkhir = null;

        foreach ($rows as $index => $row) {

            // Lewati baris judul kolom Excel
            if ($index == 0) {
                continue;
            }

            // Kolom kelima: TANGGAL PINJAM
            $nilaiTanggal = $row[4] ?? null;

            if ($nilaiTanggal === null || trim((string) $nilaiTanggal) === '') {
                continue;
            }

            try {
                if (is_numeric($nilaiTanggal)) {
                    $tanggal = Carbon::instance(
                        Date::excelToDateTimeObject($nilaiTanggal)
                    );
                } else {
                    $tanggal = Carbon::parse(trim((string) $nilaiTanggal));
                }

                $tanggal->startOfMonth();

                $tahun = $tanggal->year;
                $bulan = $tanggal->month;
                $periode = $tanggal->format('Y-m');

                // Catat rentang tanggal
                if ($tanggalAwal === null || $tanggal->lt($tanggalAwal)) {
                    $tanggalAwal = $tanggal->copy();
                }

                if ($tanggalAkhir === null || $tanggal->gt($tanggalAkhir)) {
                    $tanggalAkhir = $tanggal->copy();
                }

                // Hitung seluruh peminjaman, termasuk yang tidak memiliki judul
                if (!isset($rekapTotal[$periode])) {
                    $rekapTotal[$periode] = [
                        'tahun' => $tahun,
                        'bulan' => $bulan,
                        'jumlah' => 0,
                    ];
                }

                $rekapTotal[$periode]['jumlah']++;

                // Kolom keempat: JUDUL
                $judul = trim((string) ($row[3] ?? ''));

                // Baris tanpa judul tidak dimasukkan ke rekap per buku
                if ($judul === '') {
                    continue;
                }

                // Rapikan spasi pada judul
                $judul = preg_replace('/\s+/u', ' ', $judul);

                // Samakan huruf besar/kecil untuk pengelompokan judul
                $kunciJudul = mb_strtolower($judul, 'UTF-8');

                if (!isset($rekapBuku[$kunciJudul])) {
                    $rekapBuku[$kunciJudul] = [];
                }

                if (!isset($rekapBuku[$kunciJudul][$periode])) {
                    $rekapBuku[$kunciJudul][$periode] = [
                        'judul_buku' => $judul,
                        'tahun' => $tahun,
                        'bulan' => $bulan,
                        'jumlah' => 0,
                    ];
                }

                $rekapBuku[$kunciJudul][$periode]['jumlah']++;

            } catch (\Throwable $e) {
                // Lewati baris dengan tanggal yang tidak valid
                continue;
            }
        }

        if ($tanggalAwal === null || $tanggalAkhir === null) {
            throw new \Exception(
                'Tidak ditemukan tanggal peminjaman yang valid.'
            );
        }

        // Lengkapi rekap total dengan bulan yang tidak memiliki peminjaman
        $tanggal = $tanggalAwal->copy();

        while ($tanggal->lte($tanggalAkhir)) {
            $periode = $tanggal->format('Y-m');

            if (!isset($rekapTotal[$periode])) {
                $rekapTotal[$periode] = [
                    'tahun' => $tanggal->year,
                    'bulan' => $tanggal->month,
                    'jumlah' => 0,
                ];
            }

            $tanggal->addMonth();
        }

        ksort($rekapTotal);

        // Susun seluruh data rekap buku menjadi satu daftar
        $dataRekapBuku = [];

        foreach ($rekapBuku as $dataPerJudul) {
            foreach ($dataPerJudul as $data) {
                $dataRekapBuku[] = $data;
            }
        }

        // Simpan kedua jenis rekap dalam transaksi database
        DB::transaction(function () use ($rekapTotal, $dataRekapBuku) {

            // Hanya menghapus data rekap, bukan data buku atau anggota
            RekapPeminjaman::query()->delete();
            RekapPeminjamanBuku::query()->delete();

            // Simpan rekap total bulanan
            foreach ($rekapTotal as $data) {
                RekapPeminjaman::create($data);
            }

            // Simpan rekap per judul buku secara bertahap
            $waktuSekarang = now();
            $batch = [];

            foreach ($dataRekapBuku as $data) {
                $batch[] = array_merge($data, [
                    'created_at' => $waktuSekarang,
                    'updated_at' => $waktuSekarang,
                ]);

                if (count($batch) >= 1000) {
                    DB::table('rekap_peminjaman_buku')->insert($batch);
                    $batch = [];
                }
            }

            // Simpan sisa data
            if (!empty($batch)) {
                DB::table('rekap_peminjaman_buku')->insert($batch);
            }
        });
    }
}
