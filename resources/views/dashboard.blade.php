@extends('layouts.admin')

@section('content')

{{-- JUDUL DASHBOARD --}}

<div class="dashboard-heading mb-4">
    <h2>Dashboard</h2>
    <p>Selamat datang Admin, berikut ringkasan data perpustakaan.</p>
</div>


{{-- NOTIFIKASI STOK BUKU --}}
@if($jumlahStokHabis > 0 || $jumlahStokMenipis > 0)

    <a href="{{ route('buku.index') }}"
       class="text-decoration-none text-reset d-block">

        <div class="alert alert-warning mb-4 shadow-sm"
             role="alert"
             style="cursor: pointer;">

            <div class="d-flex align-items-center gap-2 mb-2">
                <span style="font-size: 22px;">🔔</span>
                <strong>Notifikasi Persediaan Buku</strong>
            </div>

            @if($jumlahStokHabis > 0)
                <div class="mb-1">
                    <span class="badge bg-danger">
                        {{ $jumlahStokHabis }} Buku Habis
                    </span>
                    <span class="ms-1">
                        Terdapat buku yang stoknya sudah habis.
                    </span>
                </div>
            @endif

            @if($jumlahStokMenipis > 0)
                <div>
                    <span class="badge bg-warning text-dark">
                        {{ $jumlahStokMenipis }} Buku Menipis
                    </span>
                    <span class="ms-1">
                        Terdapat buku dengan stok 1 sampai 5 eksemplar.
                    </span>
                </div>
            @endif

            <small class="d-block mt-2">
                <strong>
                    Klik di sini untuk melihat data buku →
                </strong>
            </small>

        </div>
    </a>

@else

    <div class="alert alert-success mb-4 shadow-sm">
        <strong>✓ Persediaan Buku Aman</strong>
        <div class="small mt-1">
            Saat ini tidak ada buku dengan stok 5 eksemplar atau kurang.
        </div>
    </div>

@endif




{{-- KARTU STATISTIK --}}
<div class="row g-3 mb-4">

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-box summary-card h-100">
            <div class="icon blue">📚</div>
            <div>
                <h6>Total Buku</h6>
                <h2>{{ number_format($totalBuku) }}</h2>
                <small>Seluruh koleksi buku</small>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-box summary-card h-100">
            <div class="icon green">👥</div>
            <div>
                <h6>Total Anggota</h6>
                <h2>{{ number_format($totalAnggota) }}</h2>
                <small>Anggota terdaftar</small>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-box summary-card h-100">
            <div class="icon orange">📖</div>
            <div>
                <h6>Sedang Dipinjam</h6>
                <h2>{{ number_format($jumlahPeminjaman) }}</h2>
                <small>Eksemplar belum kembali</small>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-box summary-card h-100">
            <div class="icon purple">✅</div>
            <div>
                <h6>Sudah Dikembalikan</h6>
                <h2>{{ number_format($totalDikembalikan) }}</h2>
                <small>Eksemplar telah kembali</small>
            </div>
        </div>
    </div>

</div>


{{-- INFORMASI PREDIKSI --}}
<div class="card-box mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

        <div>
            <h5 class="mb-1">Prediksi Peminjaman Bulan Depan</h5>
            <p class="mb-0 text-muted">
                Hasil perhitungan metode Moving Average 3 Periode
            </p>
        </div>

        <div class="text-end">
            <h2 class="text-primary mb-0">
                {{ is_numeric($prediksiBulanDepan) ? number_format($prediksiBulanDepan) : $prediksiBulanDepan }}
            </h2>
            <small class="text-muted">Eksemplar diprediksi</small>
        </div>

    </div>
</div>


{{-- GRAFIK PEMINJAMAN --}}
<div class="card-box mb-4">

    <div class="section-heading">
        <div>
            <h5>Grafik Peminjaman</h5>
            <p>Perbandingan data aktual dan hasil prediksi</p>
        </div>
    </div>

    <div class="chart-container">
        <canvas id="chart"></canvas>
    </div>

</div>


{{-- TABEL PEMINJAMAN DAN PREDIKSI --}}
<div class="row g-4 mb-4">

    {{-- PEMINJAMAN TERBARU --}}
    <div class="col-12 col-xl-6">
        <div class="card-box h-100">

            <div class="section-heading">
                <div>
                    <h5>Peminjaman Terbaru</h5>
                    <p>Lima transaksi peminjaman terakhir</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($peminjamanTerbaru as $p)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $p->anggota->nama ?? '-' }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $p->anggota->nim ?? '-' }}
                                    </small>
                                </td>

                                <td>{{ $p->buku->judul ?? '-' }}</td>

                                <td>
                                    {{ $p->tanggal_pinjam
                                        ? $p->tanggal_pinjam->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td>
                                    @if($p->status === 'dipinjam')
                                        <span class="badge bg-warning text-dark">
                                            Dipinjam
                                        </span>
                                    @elseif($p->status === 'kembali')
                                        <span class="badge bg-success">
                                            Kembali
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ $p->status }}
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada data peminjaman.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>
    </div>


    {{-- HASIL PREDIKSI --}}
    <div class="col-12 col-xl-6">
        <div class="card-box h-100">

            <div class="section-heading">
                <div>
                    <h5>Hasil Prediksi Moving Average</h5>
                    <p>Ringkasan hasil prediksi peminjaman</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">

                    <thead>
                        <tr>
                            <th>Bulan</th>
                            <th>Aktual</th>
                            <th>Prediksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse(collect($prediksi)->slice(-8) as $row)

                            <tr>
                                <td>{{ $row['bulan'] }}</td>

                                <td>{{ number_format($row['aktual']) }}</td>

                                <td class="fw-semibold text-primary">
                                    {{ number_format($row['prediksi']) }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    Belum ada data prediksi.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>


{{-- BUKU TERPOPULER --}}
<div class="card-box mb-4">

    <div class="section-heading">
        <div>
            <h5>Buku Terpopuler</h5>
            <p>Buku berdasarkan jumlah transaksi peminjaman</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Jumlah Peminjaman</th>
                </tr>
            </thead>

            <tbody>

                @forelse($bukuPopuler as $b)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $b->judul }}</td>

                        <td>
                            <span class="badge bg-primary">
                                {{ number_format($b->peminjaman_count) }} kali
                            </span>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            Belum ada data buku populer.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

</div>


{{-- INFORMASI STOK BUKU MENIPIS --}}
<div class="card-box mb-4">

    <div class="section-heading">
        <div>
            <h5>Informasi Stok Buku</h5>
            <p>Buku dengan stok 5 eksemplar atau kurang</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>

                @forelse($stokMenipis as $b)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $b->judul }}</td>

                        <td>{{ $b->penulis }}</td>

                        <td>{{ $b->kategori }}</td>

                        <td class="fw-bold">
                            {{ $b->stok }}
                        </td>

                        <td>
                            @if($b->stok == 0)
                                <span class="badge bg-danger">
                                    Stok Habis
                                </span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    Stok Menipis
                                </span>
                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Semua stok buku masih mencukupi.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

</div>


{{-- CHART --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('chart');

    if (!canvas) {
        return;
    }

    new Chart(canvas, {

        type: 'line',

        data: {
            labels: @json($labelGrafik),

            datasets: [

                {
                    label: 'Data Aktual',
                    data: @json($dataAktual),
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.10)',
                    borderWidth: 2,
                    pointRadius: 3,
                    tension: 0.3,
                    fill: false
                },

                {
                    label: 'Moving Average',
                    data: @json($dataPrediksi),
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.10)',
                    borderDash: [6, 5],
                    borderWidth: 2,
                    pointRadius: 3,
                    tension: 0.3,
                    fill: false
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
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }

        }

    });

});
</script>

@endsection
