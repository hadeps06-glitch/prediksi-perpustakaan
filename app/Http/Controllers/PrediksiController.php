<?php

namespace App\Http\Controllers;

use App\Models\RekapPeminjaman;

class PrediksiController extends Controller
{
    public function index()
    {
        // Mengambil data rekap berdasarkan tahun dan bulan
        $data = RekapPeminjaman::orderBy('tahun')
            ->orderBy('bulan')
            ->get()
            ->values();

        $periodeMetode = [3, 6, 12];

        $perbandingan = [];
        $hasil = [];
        $dataGrafik = [];

        // Semua metode menggunakan periode pengujian yang sama
        $awalPengujian = 12;

        $namaBulan = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        // Menghitung MA(3), MA(6), dan MA(12)
        foreach ($periodeMetode as $periode) {

            $totalErrorAbsolut = 0;
            $totalErrorKuadrat = 0;
            $totalPersentaseError = 0;

            $jumlahDataUji = 0;
            $jumlahDataMape = 0;

            for ($i = $awalPengujian; $i < count($data); $i++) {

                $totalAktualSebelumnya = 0;

                // Menghitung rata-rata periode sebelumnya
                for ($j = 1; $j <= $periode; $j++) {
                    $totalAktualSebelumnya +=
                        $data[$i - $j]->jumlah;
                }

                $prediksiAsli =
                    $totalAktualSebelumnya / $periode;

                $aktual = $data[$i]->jumlah;

                // Menghitung kesalahan prediksi
                $errorAbsolut = abs($aktual - $prediksiAsli);

                $errorKuadrat = pow(
                    $aktual - $prediksiAsli,
                    2
                );

                $totalErrorAbsolut += $errorAbsolut;
                $totalErrorKuadrat += $errorKuadrat;

                $jumlahDataUji++;

                // MAPE tidak menghitung aktual bernilai nol
                if ($aktual > 0) {

                    $totalPersentaseError +=
                        ($errorAbsolut / $aktual) * 100;

                    $jumlahDataMape++;
                }

                // Menyimpan detail dan grafik saat MA(3)
                if ($periode === 3) {

                    $prediksi6 = 0;
                    $prediksi12 = 0;

                    for ($j = 1; $j <= 6; $j++) {
                        $prediksi6 += $data[$i - $j]->jumlah;
                    }

                    for ($j = 1; $j <= 12; $j++) {
                        $prediksi12 += $data[$i - $j]->jumlah;
                    }

                    $prediksi6 = $prediksi6 / 6;
                    $prediksi12 = $prediksi12 / 12;

                    $labelBulan = $namaBulan[$data[$i]->bulan]
                        . ' ' . $data[$i]->tahun;

                    $hasil[] = [
                        'tahun' => $data[$i]->tahun,
                        'bulan' => $data[$i]->bulan,
                        'aktual' => $aktual,
                        'prediksi' => round($prediksiAsli),
                        'prediksi_ma6' => round($prediksi6),
                        'prediksi_ma12' => round($prediksi12),
                    ];

                    $dataGrafik[] = [
                        'bulan' => $labelBulan,
                        'aktual' => $aktual,
                        'ma3' => round($prediksiAsli),
                        'ma6' => round($prediksi6),
                        'ma12' => round($prediksi12),
                    ];
                }
            }

            // Menghitung MAE
            $mae = $jumlahDataUji > 0
                ? $totalErrorAbsolut / $jumlahDataUji
                : 0;

            // Menghitung MSE
            $mse = $jumlahDataUji > 0
                ? $totalErrorKuadrat / $jumlahDataUji
                : 0;

            // Menghitung MAPE
            $mape = $jumlahDataMape > 0
                ? $totalPersentaseError / $jumlahDataMape
                : 0;

            // Menghitung prediksi bulan berikutnya
            $prediksiBulanDepan = null;

            if (count($data) >= $periode) {

                $totalTerakhir = 0;
                $last = count($data) - 1;

                for ($j = 0; $j < $periode; $j++) {
                    $totalTerakhir +=
                        $data[$last - $j]->jumlah;
                }

                $prediksiBulanDepan = round(
                    $totalTerakhir / $periode
                );
            }

            // Menyimpan hasil perbandingan metode
            $perbandingan[] = [
                'periode' => $periode,
                'mae' => $mae,
                'mse' => $mse,
                'mape' => $mape,
                'jumlahDataUji' => $jumlahDataUji,
                'jumlahDataMape' => $jumlahDataMape,
                'prediksiBulanDepan' => $prediksiBulanDepan,
            ];
        }

        // Menentukan metode dengan kesalahan terkecil
        $terbaikMae = collect($perbandingan)
            ->sortBy('mae')
            ->first();

        $terbaikMse = collect($perbandingan)
            ->sortBy('mse')
            ->first();

        $terbaikMape = collect($perbandingan)
            ->sortBy('mape')
            ->first();

        // Menyimpan kesimpulan otomatis
        $kesimpulan = [
            'mae' => $terbaikMae,
            'mse' => $terbaikMse,
            'mape' => $terbaikMape,
        ];

        // Prediksi bulan berikutnya menggunakan MA(3)
        $prediksiBulanDepan =
            $perbandingan[0]['prediksiBulanDepan'] ?? null;

        return view('prediksi.index', compact(
            'hasil',
            'prediksiBulanDepan',
            'perbandingan',
            'dataGrafik',
            'kesimpulan'
        ));
    }
}
