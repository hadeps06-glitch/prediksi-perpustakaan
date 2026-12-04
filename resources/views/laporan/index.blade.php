
@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Laporan Peminjaman</h3>
        <p class="text-muted">Rekapitulasi transaksi peminjaman buku perpustakaan</p>
    </div>

    <!-- RINGKASAN -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Transaksi</p>
                    <h2 class="fw-bold">{{ $totalTransaksi }}</h2>
                    <small class="text-muted">Jumlah transaksi peminjaman</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Buku Sedang Dipinjam</p>
                    <h2 class="fw-bold text-warning">{{ $sedangDipinjam }}</h2>
                    <small class="text-muted">Total eksemplar belum dikembalikan</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Buku Sudah Dikembalikan</p>
                    <h2 class="fw-bold text-success">{{ $sudahDikembalikan }}</h2>
                    <small class="text-muted">Total eksemplar sudah kembali</small>
                </div>
            </div>
        </div>

    </div>

    <!-- FILTER TANGGAL -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('laporan.index') }}" method="GET">

                <div class="row align-items-end g-3">

                    <div class="col-md-4">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date"
                               name="tanggal_mulai"
                               class="form-control"
                               value="{{ $tanggalMulai }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date"
                               name="tanggal_selesai"
                               class="form-control"
                               value="{{ $tanggalSelesai }}">
                    </div>

                    <div class="col-md-4">
                        <div class="d-flex flex-wrap gap-2">

                            <button type="submit" class="btn btn-primary">
                                Filter
                            </button>

                            <a href="{{ route('laporan.index') }}"
                               class="btn btn-secondary">
                                Reset
                            </a>

                            <button type="button"
                                    onclick="window.print()"
                                    class="btn btn-outline-primary">
                                Cetak PDF
                            </button>

                            <a href="{{ route('laporan.export', request()->query()) }}"
                               class="btn btn-success">
                                Export Excel
                            </a>

                        </div>
                    </div>

                </div>

            </form>

        </div>
    </div>

    <!-- TABEL LAPORAN -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-none d-print-block text-center mb-4">
                <h3>LAPORAN PEMINJAMAN PERPUSTAKAAN</h3>
                <p>
                    Periode:
                    {{ $tanggalMulai ?: 'Semua tanggal' }}
                    sampai
                    {{ $tanggalSelesai ?: 'Semua tanggal' }}
                </p>
                <hr>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Anggota</th>
                            <th>NIM</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($peminjaman as $item)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $item->anggota->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->anggota->nim ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->buku->judul ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->tanggal_pinjam ? $item->tanggal_pinjam->format('d-m-Y') : '-' }}
                                </td>

                                <td>{{ $item->jumlah }}</td>

                                <td>
                                    @if($item->status === 'dipinjam')
                                        <span class="badge bg-warning text-dark">
                                            Dipinjam
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            Kembali
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    Belum ada data peminjaman.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            <div class="mt-3 text-muted">
                Total transaksi: <strong>{{ $totalTransaksi }}</strong>
            </div>

        </div>
    </div>

</div>

<style>
@media print {

    body {
        background: white !important;
    }

    .sidebar,
    .navbar,
    button,
    form,
    .btn {
        display: none !important;
    }

    .card {
        box-shadow: none !important;
        border: none !important;
    }

    .container-fluid {
        width: 100% !important;
    }

    table {
        font-size: 12px;
    }
}
</style>

@endsection
