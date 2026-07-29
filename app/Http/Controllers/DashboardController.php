<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();

        $jumlahPeminjaman = Peminjaman::count();

        $totalDipinjam = Peminjaman::sum('jumlah');

        $bukuPopuler = Buku::withCount('peminjaman')
                        ->orderByDesc('peminjaman_count')
                        ->take(5)
                        ->get();

        $grafik = Peminjaman::selectRaw("
MONTH(tanggal_pinjam) as bulan,
COUNT(*) as total
")
->groupBy('bulan')
->orderBy('bulan')
->get();

// ===========================
// Moving Average 3 Periode
// ===========================

$dataMA = Peminjaman::selectRaw("
    MONTH(tanggal_pinjam) as bulan,
    SUM(jumlah) as total
")
->groupByRaw("MONTH(tanggal_pinjam)")
->orderByRaw("MONTH(tanggal_pinjam)")
->get();

$prediksi = [];

for ($i = 2; $i < count($dataMA); $i++) {

    $ma = (
        $dataMA[$i-2]->total +
        $dataMA[$i-1]->total +
        $dataMA[$i]->total
    ) / 3;

    $prediksi[] = [
        'bulan' => $dataMA[$i]->bulan,
        'aktual' => $dataMA[$i]->total,
        'prediksi' => round($ma)
    ];
}

$prediksiBulanDepan = "-";

if(count($dataMA) >= 3){

    $last = count($dataMA)-1;

    $prediksiBulanDepan = round(

        (
            $dataMA[$last]->total +
            $dataMA[$last-1]->total +
            $dataMA[$last-2]->total
        ) /3

    );

}
    $peminjamanTerbaru = Peminjaman::with('buku')
    ->latest()
    ->take(5)
    ->get();

        return view('dashboard', compact(
    'totalBuku',
    'jumlahPeminjaman',
    'totalDipinjam',
    'bukuPopuler',
    'grafik',
    'prediksi',
    'prediksiBulanDepan',
    'peminjamanTerbaru'
));
    }
}