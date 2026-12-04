
@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>📚 Data Buku</h3>

    <button type="button"
        class="btn btn-primary"
        data-bs-toggle="modal"
        data-bs-target="#tambah">
        + Tambah Buku
    </button>
</div>

{{-- PESAN BERHASIL --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- PESAN KESALAHAN --}}
@if($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan!</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- TABEL BUKU --}}
<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($buku as $b)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $b->judul }}</td>
                        <td>{{ $b->penulis }}</td>
                        <td>{{ $b->kategori }}</td>
                        <td>{{ $b->stok }}</td>

                        <td>
                            <div class="d-flex gap-2">

                                {{-- TOMBOL EDIT --}}
                                <button type="button"
                                    class="btn btn-warning btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#edit{{ $b->id }}">
                                    Edit
                                </button>

                                {{-- TOMBOL HAPUS --}}
                                <form action="{{ route('buku.destroy', $b->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                    {{-- MODAL EDIT BUKU --}}
                    <div class="modal fade"
                         id="edit{{ $b->id }}"
                         tabindex="-1"
                         aria-hidden="true">

                        <div class="modal-dialog">
                            <div class="modal-content">

                                <form action="{{ route('buku.update', $b->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('PUT')

                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Data Buku</h5>

                                        <button type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal">
                                        </button>
                                    </div>

                                    <div class="modal-body">

                                        <div class="mb-3">
                                            <label class="form-label">Judul Buku</label>

                                            <input type="text"
                                                name="judul"
                                                class="form-control"
                                                value="{{ $b->judul }}"
                                                required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Penulis</label>

                                            <input type="text"
                                                name="penulis"
                                                class="form-control"
                                                value="{{ $b->penulis }}"
                                                required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Kategori</label>

                                            <input type="text"
                                                name="kategori"
                                                class="form-control"
                                                value="{{ $b->kategori }}"
                                                required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Stok</label>

                                            <input type="number"
                                                name="stok"
                                                class="form-control"
                                                value="{{ $b->stok }}"
                                                min="0"
                                                required>
                                        </div>

                                    </div>

                                    <div class="modal-footer">

                                        <button type="button"
                                            class="btn btn-secondary"
                                            data-bs-dismiss="modal">
                                            Batal
                                        </button>

                                        <button type="submit"
                                            class="btn btn-primary">
                                            Simpan Perubahan
                                        </button>

                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>

                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada data buku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL TAMBAH BUKU --}}
<div class="modal fade" id="tambah" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('buku.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Buku</h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Judul Buku</label>

                        <input type="text"
                            name="judul"
                            class="form-control"
                            placeholder="Masukkan judul buku"
                            value="{{ old('judul') }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Penulis</label>

                        <input type="text"
                            name="penulis"
                            class="form-control"
                            placeholder="Masukkan nama penulis"
                            value="{{ old('penulis') }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>

                        <input type="text"
                            name="kategori"
                            class="form-control"
                            placeholder="Masukkan kategori buku"
                            value="{{ old('kategori') }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok</label>

                        <input type="number"
                            name="stok"
                            class="form-control"
                            placeholder="Masukkan jumlah stok"
                            min="0"
                            value="{{ old('stok') }}"
                            required>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Simpan Buku
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@endsection
