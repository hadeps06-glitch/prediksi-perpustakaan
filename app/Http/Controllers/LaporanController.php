<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->queryLaporan($request);

        $peminjaman = $query->latest()->get();

        $totalTransaksi = $peminjaman->count();

        $sedangDipinjam = $peminjaman
            ->where('status', 'dipinjam')
            ->sum('jumlah');

        $sudahDikembalikan = $peminjaman
            ->where('status', 'kembali')
            ->sum('jumlah');

        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;

        return view('laporan.index', compact(
            'peminjaman',
            'totalTransaksi',
            'sedangDipinjam',
            'sudahDikembalikan',
            'tanggalMulai',
            'tanggalSelesai'
        ));
    }

    // Fungsi untuk mengambil data laporan sesuai filter tanggal
    private function queryLaporan(Request $request)
    {
        $query = Peminjaman::with(['buku', 'anggota']);

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'tanggal_pinjam',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate(
                'tanggal_pinjam',
                '<=',
                $request->tanggal_selesai
            );
        }

        return $query;
    }

    // Fungsi untuk mengunduh laporan dalam format CSV yang bisa dibuka Excel
    public function export(Request $request)
    {
        $peminjaman = $this->queryLaporan($request)
            ->latest()
            ->get();

        $namaFile = 'laporan-peminjaman-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($peminjaman) {
            $file = fopen('php://output', 'w');

            // BOM agar karakter Indonesia terbaca dengan baik di Excel
            fwrite($file, "\xEF\xBB\xBF");

            // Judul kolom
            fputcsv($file, [
                'No',
                'Nama Anggota',
                'NIM',
                'Judul Buku',
                'Tanggal Pinjam',
                'Jumlah',
                'Status'
            ], ';', '"', '\\');

            // Isi data laporan
            foreach ($peminjaman as $index => $item) {
                fputcsv($file, [
                    $index + 1,
                    $item->anggota->nama ?? '-',
                    $item->anggota->nim ?? '-',
                    $item->buku->judul ?? '-',
                    $item->tanggal_pinjam
                        ? $item->tanggal_pinjam->format('d-m-Y')
                        : '-',
                    $item->jumlah,
                    $item->status === 'dipinjam'
                        ? 'Dipinjam'
                        : 'Kembali'
                ], ';', '"', '\\');
            }

            fclose($file);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
