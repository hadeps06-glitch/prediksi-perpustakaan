<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\RekapPeminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        // STATISTIK UTAMA
        $totalBuku = Buku::count();
        $totalAnggota = Anggota::count();

        $jumlahPeminjaman = Peminjaman::where('status', 'dipinjam')
            ->sum('jumlah');

        $totalDikembalikan = Peminjaman::where('status', 'kembali')
            ->sum('jumlah');

        // NOTIFIKASI STOK BUKU
        $jumlahStokMenipis = Buku::whereBetween('stok', [1, 5])->count();

        $jumlahStokHabis = Buku::where('stok', '<=', 0)->count();

        // DAFTAR BUKU STOK MENIPIS
        $stokMenipis = Buku::where('stok', '<=', 5)
            ->orderBy('stok')
            ->take(5)
            ->get();

        // BUKU TERPOPULER
        $bukuPopuler = Buku::withCount('peminjaman')
            ->orderByDesc('peminjaman_count')
            ->take(5)
            ->get();

        // PEMINJAMAN TERBARU
        $peminjamanTerbaru = Peminjaman::with(['buku', 'anggota'])
            ->latest()
            ->take(5)
            ->get();

        // DATA REKAP PEMINJAMAN
        $dataMA = RekapPeminjaman::query()
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->get()
            ->map(fn (RekapPeminjaman $rekap) => (object) [
                'tahun' => $rekap->tahun,
                'bulan' => $rekap->bulan,
                'total' => $rekap->jumlah,
            ]);

        // JIKA BELUM ADA DATA IMPORT
        if ($dataMA->isEmpty()) {
            $dataMA = Peminjaman::query()
                ->orderBy('tanggal_pinjam')
                ->get()
                ->groupBy(fn (Peminjaman $peminjaman) =>
                    $peminjaman->tanggal_pinjam->format('Y-m')
                )
                ->map(function ($peminjaman, $periode) {
                    [$tahun, $bulan] = explode('-', $periode);

                    return (object) [
                        'tahun' => (int) $tahun,
                        'bulan' => (int) $bulan,
                        'total' => $peminjaman->sum('jumlah'),
                    ];
                })
                ->values();
        }

        // MOVING AVERAGE 3 PERIODE
        $prediksi = [];
        $labelGrafik = [];
        $dataAktual = [];
        $dataPrediksi = [];

        foreach ($dataMA as $i => $data) {
            $labelGrafik[] = 'Bulan ' . $data->bulan . ' ' . $data->tahun;
            $dataAktual[] = $data->total;

            if ($i < 2) {
                $dataPrediksi[] = null;
                continue;
            }

            $ma = (
                $dataMA[$i - 2]->total +
                $dataMA[$i - 1]->total +
                $dataMA[$i]->total
            ) / 3;

            $hasilPrediksi = round($ma);

            $dataPrediksi[] = $hasilPrediksi;

            $prediksi[] = [
                'bulan' => $data->bulan . ' ' . $data->tahun,
                'aktual' => $data->total,
                'prediksi' => $hasilPrediksi,
            ];
        }

        // PREDIKSI BULAN DEPAN
        $prediksiBulanDepan = '-';

        if ($dataMA->count() >= 3) {
            $last = $dataMA->count() - 1;

            $prediksiBulanDepan = round(
                (
                    $dataMA[$last]->total +
                    $dataMA[$last - 1]->total +
                    $dataMA[$last - 2]->total
                ) / 3
            );
        }

        return view('dashboard', compact(
            'totalBuku',
            'totalAnggota',
            'jumlahPeminjaman',
            'totalDikembalikan',
            'jumlahStokMenipis',
            'jumlahStokHabis',
            'stokMenipis',
            'bukuPopuler',
            'prediksi',
            'prediksiBulanDepan',
            'peminjamanTerbaru',
            'labelGrafik',
            'dataAktual',
            'dataPrediksi'
        ));
    }
}
