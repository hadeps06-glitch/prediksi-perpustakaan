@extends('layouts.admin')

@section('content')

<style>
    @media print {
    /* Jangan pisahkan judul dari isi setelahnya */
    #area-cetak h2,
    #area-cetak h3,
    #area-cetak h4 {
        page-break-after: avoid;
        break-after: avoid;
    }

    /* Hindari pemotongan elemen kecil */
    #area-cetak .card {
        page-break-inside: avoid;
        break-inside: avoid;
    }

    /* Rapikan jarak judul */
    #area-cetak h2 {
        margin-top: 15px;
        margin-bottom: 12px;
    }
}
    .tombol-cetak {
        margin-bottom: 15px;
    }

    @media print {

        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        body * {
            visibility: hidden !important;
        }

        #area-cetak,
        #area-cetak * {
            visibility: visible !important;
        }

        #area-cetak {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            background: white !important;
        }

        .tombol-cetak {
            display: none !important;
        }

        .card {
            box-shadow: none !important;
            border: 1px solid #ccc !important;
            break-inside: avoid;
        }

        .table-responsive {
            overflow: visible !important;
        }

        table {
            width: 100% !important;
            font-size: 9px !important;
        }

        canvas {
            max-width: 100% !important;
        }

        h2, h4, h5 {
            color: black !important;
        }
    }
</style>

<div class="tombol-cetak">
    <button onclick="window.print()" class="btn btn-primary">
        Cetak / Simpan PDF
    </button>
</div>

<div id="area-cetak">

@php
    $identitasLaporan = \App\Models\Pengaturan::first();

    $rekapAwal = \App\Models\RekapPeminjaman::orderBy('tahun')
        ->orderBy('bulan')
        ->first();

    $rekapAkhir = \App\Models\RekapPeminjaman::orderByDesc('tahun')
        ->orderByDesc('bulan')
        ->first();

    $daftarBulan = [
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
        12 => 'Desember'
    ];

    $periodeAwal = $rekapAwal
        ? $daftarBulan[$rekapAwal->bulan] . ' ' . $rekapAwal->tahun
        : '-';

    $periodeAkhir = $rekapAkhir
        ? $daftarBulan[$rekapAkhir->bulan] . ' ' . $rekapAkhir->tahun
        : '-';
@endphp

<div class="text-center mb-4" style="border-bottom: 3px solid #000; padding-bottom: 15px;">

    @if($identitasLaporan && $identitasLaporan->logo)
        <img
            src="{{ asset('storage/' . $identitasLaporan->logo) }}"
            alt="Logo Perpustakaan"
            style="height: 75px; margin-bottom: 10px;"
        >
    @endif

    <h3 class="fw-bold mb-1">
        {{ $identitasLaporan->nama_instansi ?? 'INSTANSI / PERGURUAN TINGGI' }}
    </h3>

    <h4 class="fw-bold mb-1">
        {{ $identitasLaporan->nama_perpustakaan ?? 'PERPUSTAKAAN' }}
    </h4>

    <p class="mb-0">
        {{ $identitasLaporan->alamat ?? '' }}
    </p>

</div>

<div class="text-center mb-4">
    <h3 class="fw-bold">LAPORAN HASIL PREDIKSI PEMINJAMAN BUKU</h3>
    <h5>METODE MOVING AVERAGE</h5>
</div>

<div class="mb-4">
    <table class="table table-bordered">
        <tr>
            <th width="25%">Periode Data</th>
            <td>{{ $periodeAwal }} sampai {{ $periodeAkhir }}</td>
        </tr>
        <tr>
            <th>Jumlah Periode</th>
            <td>{{ \App\Models\RekapPeminjaman::count() }} bulan</td>
        </tr>
        <tr>
            <th>Metode Pengujian</th>
            <td>Moving Average 3, 6, dan 12 Periode</td>
        </tr>
        <tr>
            <th>Tanggal Cetak</th>
            <td>{{ date('d-m-Y') }}</td>
        </tr>
    </table>
</div>

<h2 class="mb-4">Perbandingan Prediksi Moving Average</h2>

{{-- PREDIKSI BULAN BERIKUTNYA --}}
<div class="card p-4 mb-4 shadow-sm">

    <h4>Prediksi Bulan Berikutnya - MA(3)</h4>

    <h1 class="text-success fw-bold">
        {{ $prediksiBulanDepan }}
    </h1>

    <p class="text-muted mb-0">
        Hasil prediksi menggunakan rata-rata 3 bulan terakhir.
    </p>

</div>


{{-- PERBANDINGAN AKURASI --}}
<div class="card p-4 mb-4 shadow-sm">

    <h4 class="mb-3">Perbandingan Akurasi Metode</h4>

    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead class="table-primary">
                <tr>
                    <th>Metode</th>
                    <th>Jumlah Data Uji</th>
                    <th>MAE</th>
                    <th>MSE</th>
                    <th>MAPE</th>
                    <th>Prediksi Berikutnya</th>
                </tr>
            </thead>

            <tbody>

                @foreach($perbandingan as $row)

                    <tr>
                        <td>
                            <strong>MA({{ $row['periode'] }})</strong>
                        </td>

                        <td>
                            {{ $row['jumlahDataUji'] }} bulan
                        </td>

                        <td>
                            {{ number_format($row['mae'], 2, ',', '.') }}
                        </td>

                        <td>
                            {{ number_format($row['mse'], 2, ',', '.') }}
                        </td>

                        <td>
                            {{ number_format($row['mape'], 2, ',', '.') }}%
                        </td>

                        <td>
                            {{ $row['prediksiBulanDepan'] }}
                        </td>
                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <small class="text-muted">
        Nilai MAE, MSE, dan MAPE yang lebih kecil menunjukkan
        kesalahan prediksi yang lebih rendah.
        MAPE tidak memasukkan bulan dengan aktual nol.
    </small>

</div>


{{-- KESIMPULAN OTOMATIS --}}
<div class="card p-4 mb-4 shadow-sm">

    <h4 class="mb-3">Kesimpulan Hasil Pengujian</h4>

    <p>
        Berdasarkan hasil pengujian terhadap
        {{ $perbandingan[0]['jumlahDataUji'] ?? 0 }}
        bulan data, diperoleh hasil sebagai berikut:
    </p>

    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead class="table-primary">
                <tr>
                    <th>Indikator</th>
                    <th>Metode Terbaik</th>
                    <th>Nilai</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>MAE terkecil</td>

                    <td>
                        <strong>
                            MA({{ $kesimpulan['mae']['periode'] }})
                        </strong>
                    </td>

                    <td>
                        {{ number_format($kesimpulan['mae']['mae'], 2, ',', '.') }}
                    </td>
                </tr>

                <tr>
                    <td>MSE terkecil</td>

                    <td>
                        <strong>
                            MA({{ $kesimpulan['mse']['periode'] }})
                        </strong>
                    </td>

                    <td>
                        {{ number_format($kesimpulan['mse']['mse'], 2, ',', '.') }}
                    </td>
                </tr>

                <tr>
                    <td>MAPE terkecil</td>

                    <td>
                        <strong>
                            MA({{ $kesimpulan['mape']['periode'] }})
                        </strong>
                    </td>

                    <td>
                        {{ number_format($kesimpulan['mape']['mape'], 2, ',', '.') }}%
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

    <h5 class="mt-3">Interpretasi Hasil</h5>

    <p>
        Berdasarkan nilai MAE, metode Moving Average
        {{ $kesimpulan['mae']['periode'] }} Periode
        memperoleh nilai kesalahan absolut rata-rata terkecil,
        yaitu
        {{ number_format($kesimpulan['mae']['mae'], 2, ',', '.') }}.
    </p>

    <p>
        Berdasarkan nilai MSE, metode Moving Average
        {{ $kesimpulan['mse']['periode'] }} Periode
        memperoleh nilai kesalahan kuadrat rata-rata terkecil,
        yaitu
        {{ number_format($kesimpulan['mse']['mse'], 2, ',', '.') }}.
    </p>

    <p>
        Berdasarkan nilai MAPE, metode Moving Average
        {{ $kesimpulan['mape']['periode'] }} Periode
        memperoleh persentase kesalahan terkecil,
        yaitu
        {{ number_format($kesimpulan['mape']['mape'], 2, ',', '.') }}%.
    </p>

    <div class="alert alert-info mb-0">

        <strong>Kesimpulan:</strong>

        Hasil pengujian menunjukkan bahwa metode terbaik
        dapat berbeda berdasarkan indikator evaluasi.
        Metode dengan nilai MAE dan MSE terkecil adalah
        MA({{ $kesimpulan['mae']['periode'] }}),
        sedangkan metode dengan nilai MAPE terkecil adalah
        MA({{ $kesimpulan['mape']['periode'] }}).

        Semakin kecil nilai kesalahan, semakin baik hasil
        prediksi berdasarkan indikator tersebut.

    </div>

</div>


{{-- GRAFIK PERBANDINGAN --}}
<div class="card p-4 mb-4 shadow-sm">

    <h4 class="mb-2">
        Grafik Aktual dan Prediksi Moving Average
    </h4>

    <p class="text-muted">
        Perbandingan data aktual dengan hasil prediksi
        MA(3), MA(6), dan MA(12).
    </p>

    <div style="position: relative; height: 420px; width: 100%;">

        <canvas id="grafikPrediksi"></canvas>

    </div>

</div>


{{-- DETAIL HASIL PERHITUNGAN --}}
<div class="card p-4 shadow-sm">

    <h4 class="mb-3">
        Detail Hasil Perhitungan MA(3)
    </h4>

    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead class="table-primary">

                <tr>
                    <th>No</th>
                    <th>Tahun</th>
                    <th>Bulan</th>
                    <th>Aktual</th>
                    <th>Prediksi MA(3)</th>
                </tr>

            </thead>

            <tbody>

                @forelse($hasil as $row)

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $row['tahun'] }}</td>
                        <td>{{ $row['bulan'] }}</td>
                        <td>{{ $row['aktual'] }}</td>
                        <td>{{ $row['prediksi'] }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            Belum tersedia data yang cukup.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


{{-- SCRIPT GRAFIK --}}
@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    const dataGrafik = @json($dataGrafik);

    const labels = dataGrafik.map(item => item.bulan);

    const dataAktual = dataGrafik.map(item => item.aktual);

    const dataMA3 = dataGrafik.map(item => item.ma3);

    const dataMA6 = dataGrafik.map(item => item.ma6);

    const dataMA12 = dataGrafik.map(item => item.ma12);

    const ctx = document.getElementById('grafikPrediksi');

    new Chart(ctx, {

        type: 'line',

        data: {

            labels: labels,

            datasets: [

                {
                    label: 'Data Aktual',
                    data: dataAktual,
                    borderColor: '#2563eb',
                    backgroundColor: '#2563eb',
                    borderWidth: 2,
                    pointRadius: 0,
                    tension: 0.2
                },

                {
                    label: 'Prediksi MA(3)',
                    data: dataMA3,
                    borderColor: '#16a34a',
                    backgroundColor: '#16a34a',
                    borderWidth: 2,
                    pointRadius: 0,
                    tension: 0.2
                },

                {
                    label: 'Prediksi MA(6)',
                    data: dataMA6,
                    borderColor: '#f59e0b',
                    backgroundColor: '#f59e0b',
                    borderWidth: 2,
                    pointRadius: 0,
                    tension: 0.2
                },

                {
                    label: 'Prediksi MA(12)',
                    data: dataMA12,
                    borderColor: '#dc2626',
                    backgroundColor: '#dc2626',
                    borderWidth: 2,
                    pointRadius: 0,
                    tension: 0.2
                }

            ]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: 'index'
            },

            plugins: {

                legend: {
                    position: 'top'
                },

                tooltip: {
                    enabled: true
                }

            },

            scales: {

                x: {

                    title: {
                        display: true,
                        text: 'Bulan dan Tahun'
                    },

                    ticks: {
                        maxTicksLimit: 18,
                        maxRotation: 45,
                        minRotation: 45
                    }

                },

                y: {

                    beginAtZero: true,

                    title: {
                        display: true,
                        text: 'Jumlah Peminjaman'
                    }

                }

            }

        }

    });

</script>

@endpush

</div>

@endsection