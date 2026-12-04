<?php

namespace App\Http\Controllers;

use App\Models\RekapPeminjaman;
use App\Models\RekapPeminjamanBuku;
use Carbon\Carbon;

class PrediksiBukuController extends Controller
{
    public function index()
    {
        $periodeTotal = RekapPeminjaman::orderBy('tahun')
            ->orderBy('bulan')
            ->get();

        if ($periodeTotal->isEmpty()) {
            return view('prediksi-buku.index', [
                'daftarPrediksi' => collect(),
                'periodePrediksi' => '-',
                'totalJudul' => 0,
                'evaluasi' => [],
                'dataGrafik' => [],
            ]);
        }

        $tanggalAwal = Carbon::create(
            $periodeTotal->first()->tahun,
            $periodeTotal->first()->bulan,
            1
        );

        $tanggalAkhir = Carbon::create(
            $periodeTotal->last()->tahun,
            $periodeTotal->last()->bulan,
            1
        );

        // Membuat rentang seluruh bulan
        $daftarBulan = [];
        $tanggal = $tanggalAwal->copy();

        while ($tanggal->lte($tanggalAkhir)) {
            $daftarBulan[] = $tanggal->format('Y-m');
            $tanggal->addMonth();
        }

        // Mengambil riwayat peminjaman per judul
        $dataBuku = RekapPeminjamanBuku::orderBy('judul_buku')
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->get()
            ->groupBy('judul_buku');

        $daftarPrediksi = [];

        $periodeMetode = [3, 6, 12];

        $totalErrorAbsolut = [
            3 => 0,
            6 => 0,
            12 => 0,
        ];

        $totalErrorKuadrat = [
            3 => 0,
            6 => 0,
            12 => 0,
        ];

        $totalPersentaseError = [
            3 => 0,
            6 => 0,
            12 => 0,
        ];

        $jumlahDataUji = [
            3 => 0,
            6 => 0,
            12 => 0,
        ];

        $jumlahDataMape = [
            3 => 0,
            6 => 0,
            12 => 0,
        ];

        // Evaluasi dimulai pada bulan ke-13 agar semua metode
        // menggunakan periode pengujian yang sama.
        $awalPengujian = 12;

        foreach ($dataBuku as $judul => $riwayat) {

            $jumlahBulanan = $riwayat->keyBy(function ($item) {
                return sprintf('%04d-%02d', $item->tahun, $item->bulan);
            });

            $angkaBulanan = [];

            foreach ($daftarBulan as $periode) {
                $angkaBulanan[] = (int) (
                    $jumlahBulanan->get($periode)->jumlah ?? 0
                );
            }

            $jumlahBulan = count($angkaBulanan);

            if ($jumlahBulan < 3) {
                continue;
            }

            // Evaluasi akurasi MA(3), MA(6), dan MA(12)
            for ($i = $awalPengujian; $i < $jumlahBulan; $i++) {

                $aktual = $angkaBulanan[$i];

                foreach ($periodeMetode as $periode) {

                    $dataSebelumnya = array_slice(
                        $angkaBulanan,
                        $i - $periode,
                        $periode
                    );

                    $prediksiAsli = array_sum($dataSebelumnya) / $periode;

                    $errorAbsolut = abs($aktual - $prediksiAsli);

                    $errorKuadrat = pow(
                        $aktual - $prediksiAsli,
                        2
                    );

                    $totalErrorAbsolut[$periode] += $errorAbsolut;
                    $totalErrorKuadrat[$periode] += $errorKuadrat;

                    $jumlahDataUji[$periode]++;

                    // MAPE hanya dihitung ketika aktual lebih dari nol
                    if ($aktual > 0) {
                        $totalPersentaseError[$periode] +=
                            ($errorAbsolut / $aktual) * 100;

                        $jumlahDataMape[$periode]++;
                    }
                }
            }

            // Menghitung prediksi bulan berikutnya
            $hasilMetode = [];

            foreach ($periodeMetode as $periode) {

                $dataTerakhir = array_slice(
                    $angkaBulanan,
                    -$periode
                );

                $nilaiPrediksi = array_sum($dataTerakhir) / $periode;

                $hasilMetode[$periode] = $nilaiPrediksi;
            }

            $daftarPrediksi[] = [
                'judul_buku' => $judul,
                'total_historis' => $riwayat->sum('jumlah'),
                'ma3' => $hasilMetode[3],
                'ma6' => $hasilMetode[6],
                'ma12' => $hasilMetode[12],
                'prediksi' => round($hasilMetode[3]),
            ];
        }

        // Menghitung hasil evaluasi setiap metode
        $evaluasi = [];

        foreach ($periodeMetode as $periode) {

            $mae = $jumlahDataUji[$periode] > 0
                ? $totalErrorAbsolut[$periode] / $jumlahDataUji[$periode]
                : 0;

            $mse = $jumlahDataUji[$periode] > 0
                ? $totalErrorKuadrat[$periode] / $jumlahDataUji[$periode]
                : 0;

            $mape = $jumlahDataMape[$periode] > 0
                ? $totalPersentaseError[$periode] / $jumlahDataMape[$periode]
                : 0;

            $evaluasi[] = [
                'metode' => 'MA(' . $periode . ')',
                'periode' => $periode,
                'mae' => $mae,
                'mse' => $mse,
                'mape' => $mape,
                'jumlah_data_uji' => $jumlahDataUji[$periode],
                'jumlah_data_mape' => $jumlahDataMape[$periode],
            ];
        }

        // Mengurutkan berdasarkan prediksi MA(3) tertinggi
        usort($daftarPrediksi, function ($a, $b) {
            return $b['ma3'] <=> $a['ma3'];
        });

        // Ambil 50 judul dengan prediksi tertinggi
        $daftarPrediksi = collect($daftarPrediksi)
            ->filter(function ($item) {
                return $item['prediksi'] > 0;
            })
            ->take(50)
            ->values();

        // Data grafik 10 buku teratas
        $dataGrafik = $daftarPrediksi
            ->take(10)
            ->map(function ($item) {
                return [
                    'judul' => $item['judul_buku'],
                    'ma3' => round($item['ma3'], 2),
                    'ma6' => round($item['ma6'], 2),
                    'ma12' => round($item['ma12'], 2),
                ];
            })
            ->values()
            ->all();

        // Menentukan bulan prediksi
        $tanggalPrediksi = $tanggalAkhir->copy()->addMonth();

        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $periodePrediksi = $namaBulan[$tanggalPrediksi->month]
            . ' ' . $tanggalPrediksi->year;
        $periodeDataTerakhir = $namaBulan[$tanggalAkhir->month]
    . ' ' . $tanggalAkhir->year;

        return view('prediksi-buku.index', [
        'daftarPrediksi' => $daftarPrediksi,
        'periodePrediksi' => $periodePrediksi,
        'periodeDataTerakhir' => $periodeDataTerakhir,
        'totalJudul' => count($dataBuku),
        'evaluasi' => $evaluasi,
        'dataGrafik' => $dataGrafik,
]);
    }
}
