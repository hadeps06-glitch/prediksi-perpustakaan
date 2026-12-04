@extends('layouts.admin')

@section('content')

<style>
    /* Pastikan konten halaman tidak tertutup sidebar tetap */
    .content {
        margin-left: 250px !important;
        width: calc(100% - 250px) !important;
        min-width: 0;
    }

    .content > .container-fluid {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        margin-left: 0;
        margin-right: 0;
        padding-left: 12px;
        padding-right: 12px;
    }

    .content .table-responsive {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
    }

    .content .table {
        min-width: 900px;
    }

    @media (max-width: 768px) {
        .content {
            margin-left: 0 !important;
            width: 100% !important;
        }
    }
</style>

<div class="container-fluid">

    {{-- JUDUL HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Prediksi Peminjaman Buku</h3>
            <p class="text-muted mb-0">
                Perkiraan judul buku yang paling banyak dipinjam
            </p>
        </div>

        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Cetak
        </button>
    </div>

    
{{-- INFORMASI PERIODE --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-4">

            {{-- INFORMASI PERIODE --}}
            <div class="flex-grow-1" style="min-width: 280px;">
                <h5 class="fw-bold mb-3">Periode Prediksi</h5>

                <h3 class="text-primary fw-bold mb-2">
                    {{ $periodePrediksi }}
                </h3>

                <p class="text-muted mb-1">
                    Prediksi menggunakan metode Moving Average
                    dengan periode 3, 6, dan 12 bulan.
                </p>

                <p class="text-muted mb-0">
                    Data historis terakhir:
                    <strong>{{ $periodeDataTerakhir }}</strong>.
                    Periode yang diprediksi:
                    <strong>{{ $periodePrediksi }}</strong>.
                </p>
            </div>

            {{-- JUMLAH JUDUL BUKU --}}
            <div class="text-center px-4 py-3"
                 style="min-width: 180px; border-left: 1px solid #dee2e6;">

                <div class="text-muted mb-1">
                    Jumlah Judul dalam Data
                </div>

                <h2 class="fw-bold text-dark mb-1">
                    {{ number_format($totalJudul) }}
                </h2>

                <small class="text-muted">
                    Judul buku berbeda
                </small>
            </div>

        </div>
    </div>
</div>


    {{-- GRAFIK PREDIKSI --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-1">
                Grafik Prediksi 10 Buku Teratas
            </h5>

            <small class="text-muted">
                Perbandingan hasil MA(3), MA(6), dan MA(12)
            </small>
        </div>

        <div class="card-body">
            @if(count($dataGrafik) > 0)
                <div style="position: relative; height: 480px;">
                    <canvas id="grafikPrediksiBuku"></canvas>
                </div>
            @else
                <div class="alert alert-warning mb-0">
                    Belum tersedia data untuk membuat grafik.
                </div>
            @endif
        </div>
    </div>

    
{{-- EVALUASI AKURASI --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-1">Evaluasi Akurasi Metode</h5>
        <small class="text-muted">
            Perbandingan MAE, MSE, dan MAPE pada seluruh judul buku
        </small>
    </div>

    <div class="card-body">

        @if(count($evaluasi) > 0)

            @php
                $terbaikMae = collect($evaluasi)->sortBy('mae')->first();
                $terbaikMse = collect($evaluasi)->sortBy('mse')->first();
                $terbaikMape = collect($evaluasi)->sortBy('mape')->first();
            @endphp

            <h6 class="fw-bold mb-3">Hasil Perbandingan</h6>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Metode</th>
                            <th>Jumlah Data Uji</th>
                            <th>MAE</th>
                            <th>MSE</th>
                            <th>MAPE (%)</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($evaluasi as $item)
                            <tr>
                                <td class="text-center fw-bold">
                                    {{ $item['metode'] }}
                                </td>

                                <td class="text-center">
                                    {{ number_format($item['jumlah_data_uji']) }}
                                </td>

                                <td class="text-center">
                                    {{ number_format($item['mae'], 4) }}

                                    @if($item['metode'] === $terbaikMae['metode'])
                                        <span class="badge bg-success">
                                            Terbaik berdasarkan MAE
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    {{ number_format($item['mse'], 4) }}

                                    @if($item['metode'] === $terbaikMse['metode'])
                                        <span class="badge bg-success">
                                            Terbaik berdasarkan MSE
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    {{ number_format($item['mape'], 2) }}%

                                    @if($item['metode'] === $terbaikMape['metode'])
                                        <span class="badge bg-success">
                                            Terbaik berdasarkan MAPE
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <h6 class="fw-bold mt-4 mb-3">Kesimpulan Evaluasi</h6>

            <div class="alert alert-info">
                <p class="mb-2">
                    <strong>1. Berdasarkan MAE:</strong>
                    Metode {{ $terbaikMae['metode'] }} menghasilkan
                    nilai MAE terkecil sebesar
                    {{ number_format($terbaikMae['mae'], 4) }}.
                </p>

                <p class="mb-2">
                    <strong>2. Berdasarkan MSE:</strong>
                    Metode {{ $terbaikMse['metode'] }} menghasilkan
                    nilai MSE terkecil sebesar
                    {{ number_format($terbaikMse['mse'], 4) }}.
                </p>

                <p class="mb-0">
                    <strong>3. Berdasarkan MAPE:</strong>
                    Metode {{ $terbaikMape['metode'] }} menghasilkan
                    nilai MAPE terkecil sebesar
                    {{ number_format($terbaikMape['mape'], 2) }}%.
                </p>
            </div>

            <div class="alert alert-warning">
                <strong>Catatan interpretasi:</strong>
                Metode terbaik dapat berbeda tergantung metrik evaluasi
                yang digunakan. Nilai MAE dan MSE menunjukkan besarnya
                kesalahan prediksi, sedangkan MAPE menunjukkan kesalahan
                dalam bentuk persentase.

                MAPE tidak memasukkan data aktual bernilai nol.
                Nilai MAPE yang tinggi menunjukkan bahwa kesalahan
                persentase prediksi masih cukup besar.
            </div>

        @else

            <div class="alert alert-warning mb-0">
                Data belum mencukupi untuk melakukan evaluasi.
            </div>

        @endif

    </div>
</div>


    {{-- TABEL PERINGKAT PREDIKSI --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                Peringkat Prediksi Peminjaman Buku
            </h5>

            <small class="text-muted">
                50 judul dengan nilai prediksi MA(3) tertinggi
            </small>
        </div>

        <div class="card-body">

            @if($daftarPrediksi->isEmpty())

                <div class="alert alert-warning mb-0">
                    Belum tersedia data yang cukup untuk membuat prediksi.
                </div>

            @else

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-primary text-center">
                            <tr>
                                <th width="60">No.</th>
                                <th>Judul Buku</th>
                                <th>Total Historis</th>
                                <th>MA(3)</th>
                                <th>MA(6)</th>
                                <th>MA(12)</th>
                                <th>Prediksi MA(3)</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($daftarPrediksi as $index => $item)

                                <tr>
                                    <td class="text-center">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="fw-semibold">
                                        {{ $item['judul_buku'] }}
                                    </td>

                                    <td class="text-center">
                                        {{ number_format($item['total_historis']) }}
                                    </td>

                                    <td class="text-center">
                                        {{ number_format($item['ma3'], 2) }}
                                    </td>

                                    <td class="text-center">
                                        {{ number_format($item['ma6'], 2) }}
                                    </td>

                                    <td class="text-center">
                                        {{ number_format($item['ma12'], 2) }}
                                    </td>

                                    <td class="text-center fw-bold text-primary">
                                        {{ number_format($item['prediksi']) }}
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>

                    </table>
                </div>

                <div class="alert alert-info mt-3 mb-0">
                    <strong>Keterangan:</strong>
                    MA(3), MA(6), dan MA(12) merupakan rata-rata jumlah
                    peminjaman selama 3, 6, dan 12 bulan terakhir.
                    Prediksi dibulatkan menjadi bilangan bulat.
                    Peringkat diurutkan berdasarkan nilai MA(3).
                </div>

            @endif

        </div>
    </div>

</div>

{{-- GRAFIK CHART.JS --}}
@if(count($dataGrafik) > 0)

    @push('scripts')

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const dataBuku = @json($dataGrafik);

                const labels = dataBuku.map(item => item.judul);

                const ma3 = dataBuku.map(item => item.ma3);
                const ma6 = dataBuku.map(item => item.ma6);
                const ma12 = dataBuku.map(item => item.ma12);

                const canvas = document.getElementById('grafikPrediksiBuku');

                if (!canvas) {
                    return;
                }

                new Chart(canvas, {
                    type: 'bar',

                    data: {
                        labels: labels,

                        datasets: [
                            {
                                label: 'MA(3)',
                                data: ma3,
                                backgroundColor: '#0d6efd'
                            },
                            {
                                label: 'MA(6)',
                                data: ma6,
                                backgroundColor: '#198754'
                            },
                            {
                                label: 'MA(12)',
                                data: ma12,
                                backgroundColor: '#ffc107'
                            }
                        ]
                    },

                    options: {
                        indexAxis: 'y',

                        responsive: true,
                        maintainAspectRatio: false,

                        plugins: {
                            legend: {
                                position: 'top'
                            },

                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label
                                            + ': '
                                            + context.raw
                                            + ' peminjaman';
                                    }
                                }
                            }
                        },

                        scales: {
                            x: {
                                beginAtZero: true,

                                title: {
                                    display: true,
                                    text: 'Perkiraan Jumlah Peminjaman'
                                }
                            },

                            y: {
                                ticks: {
                                    autoSkip: false,
                                    font: {
                                        size: 10
                                    }
                                }
                            }
                        }
                    }
                });

            });
        </script>

    @endpush

@endif

{{-- PENGATURAN CETAK --}}
<style>
@media print {

    @page {
        size: landscape;
        margin: 12mm;
    }

    body {
        background: white !important;
    }

    .sidebar,
    .navbar,
    .btn,
    button {
        display: none !important;
    }

    .main-content {
        margin: 0 !important;
        width: 100% !important;
    }

    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
        break-inside: avoid;
    }

    table {
        font-size: 10px !important;
    }

    .alert {
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }
}
</style>

@endsection