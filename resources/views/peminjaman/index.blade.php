
@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- JUDUL HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Peminjaman</h3>
            <p class="text-muted mb-0">
                Kelola transaksi peminjaman buku perpustakaan
            </p>
        </div>

        <button class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalTambah">
            + Tambah Peminjaman
        </button>
    </div>

    {{-- NOTIFIKASI SUKSES --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM PENCARIAN DAN FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Pencarian dan Filter Peminjaman</h5>

            <form action="{{ route('peminjaman.index') }}" method="GET">

                <div class="row g-3">

                    {{-- PENCARIAN --}}
                    <div class="col-12 col-md-6 col-xl-4">
                        <label class="form-label">Cari Data</label>
                        <input type="text"
                               name="q"
                               class="form-control"
                               placeholder="Nama anggota, NIM, atau judul buku..."
                               value="{{ request('q') }}">
                    </div>

                    {{-- FILTER STATUS --}}
                    <div class="col-12 col-md-6 col-xl-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="dipinjam"
                                {{ request('status') == 'dipinjam' ? 'selected' : '' }}>
                                Dipinjam
                            </option>
                            <option value="kembali"
                                {{ request('status') == 'kembali' ? 'selected' : '' }}>
                                Kembali
                            </option>
                        </select>
                    </div>

                    {{-- TANGGAL MULAI --}}
                    <div class="col-12 col-md-6 col-xl-2">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date"
                               name="tanggal_mulai"
                               class="form-control"
                               value="{{ request('tanggal_mulai') }}">
                    </div>

                    {{-- TANGGAL SELESAI --}}
                    <div class="col-12 col-md-6 col-xl-2">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date"
                               name="tanggal_selesai"
                               class="form-control"
                               value="{{ request('tanggal_selesai') }}">
                    </div>

                    {{-- TOMBOL --}}
                    <div class="col-12 col-xl-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            🔍 Cari
                        </button>

                        <a href="{{ route('peminjaman.index') }}"
                           class="btn btn-secondary w-100">
                            Reset
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- TABEL DATA PEMINJAMAN --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Daftar Transaksi Peminjaman</h5>

                <span class="badge bg-primary">
                    {{ $peminjaman->total() }} Data
                </span>
            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Anggota</th>
                            <th>NIM</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($peminjaman as $item)

                            <tr>
                                <td>{{ $peminjaman->firstItem() + $loop->index }}</td>

                                <td>
                                    {{ $item->anggota->nama ?? 'Anggota tidak tersedia' }}
                                </td>

                                <td>
                                    {{ $item->anggota->nim ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->buku->judul ?? 'Buku tidak tersedia' }}
                                </td>

                                <td>
                                    {{ $item->tanggal_pinjam->format('d-m-Y') }}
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

                                <td>
                                    <div class="d-flex gap-1">

                                        @if($item->status === 'dipinjam')

                                            <form action="{{ route('peminjaman.update', $item->id) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PUT')

                                                <input type="hidden"
                                                       name="status"
                                                       value="kembali">

                                                <button type="submit"
                                                        class="btn btn-sm btn-success"
                                                        onclick="return confirm('Konfirmasi pengembalian buku?')">
                                                    Kembalikan
                                                </button>
                                            </form>

                                        @else

                                            <form action="{{ route('peminjaman.update', $item->id) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PUT')

                                                <input type="hidden"
                                                       name="status"
                                                       value="dipinjam">

                                                <button type="submit"
                                                        class="btn btn-sm btn-warning"
                                                        onclick="return confirm('Jadikan transaksi dipinjam kembali?')">
                                                    Jadikan Dipinjam
                                                </button>
                                            </form>

                                        @endif

                                        <form action="{{ route('peminjaman.destroy', $item->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">

                                    @if(request()->hasAny(['q', 'status', 'tanggal_mulai', 'tanggal_selesai']))
                                        Data peminjaman tidak ditemukan dengan filter tersebut.
                                    @else
                                        Belum ada data peminjaman.
                                    @endif

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            @if($peminjaman->hasPages())
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

                    <small class="text-muted">
                        Menampilkan {{ $peminjaman->firstItem() }}
                        sampai {{ $peminjaman->lastItem() }}
                        dari {{ $peminjaman->total() }} data
                    </small>

                    {{ $peminjaman->links() }}

                </div>
            @endif

        </div>
    </div>

</div>


{{-- MODAL TAMBAH PEMINJAMAN --}}
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <form action="{{ route('peminjaman.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Peminjaman</h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">

                    {{-- ANGGOTA --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Anggota</label>

                        <select name="anggota_id" class="form-select" required>
                            <option value="">-- Pilih Anggota --</option>

                            @foreach($anggota as $a)
                                <option value="{{ $a->id }}"
                                    {{ old('anggota_id') == $a->id ? 'selected' : '' }}>
                                    {{ $a->nama }} - {{ $a->nim }}
                                </option>
                            @endforeach
                        </select>

                        @if($anggota->isEmpty())
                            <small class="text-danger">
                                Belum ada anggota. Tambahkan anggota terlebih dahulu.
                            </small>
                        @endif
                    </div>

                    {{-- BUKU --}}
                    <div class="mb-3">
                        <label class="form-label">Judul Buku</label>

                        <select name="buku_id" class="form-select" required>
                            <option value="">-- Pilih Buku --</option>

                            @foreach($buku as $b)
                                <option value="{{ $b->id }}"
                                    {{ old('buku_id') == $b->id ? 'selected' : '' }}>
                                    {{ $b->judul }} (Stok: {{ $b->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- TANGGAL --}}
                    <div class="mb-3">
                        <label class="form-label">Tanggal Pinjam</label>

                        <input type="date"
                               name="tanggal_pinjam"
                               class="form-control"
                               value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                               required>
                    </div>

                    {{-- JUMLAH --}}
                    <div class="mb-3">
                        <label class="form-label">Jumlah Buku</label>

                        <input type="number"
                               name="jumlah"
                               class="form-control"
                               min="1"
                               value="{{ old('jumlah', 1) }}"
                               required>
                    </div>

                    {{-- STATUS --}}
                    <div class="mb-3">
                        <label class="form-label">Status</label>

                        <select name="status" class="form-select" required>
                            <option value="dipinjam">Dipinjam</option>
                            <option value="kembali">Kembali</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-primary"
                            {{ $anggota->isEmpty() || $buku->isEmpty() ? 'disabled' : '' }}>
                        Simpan Peminjaman
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@endsection
