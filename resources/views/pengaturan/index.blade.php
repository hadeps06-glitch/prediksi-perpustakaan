
@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Pengaturan Sistem</h3>
        <p class="text-muted">Atur identitas perpustakaan dan akun administrator.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        <!-- IDENTITAS PERPUSTAKAAN -->
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Identitas Perpustakaan</h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('pengaturan.update') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Perpustakaan</label>
                            <input type="text"
                                   name="nama_perpustakaan"
                                   class="form-control"
                                   value="{{ old('nama_perpustakaan', $pengaturan->nama_perpustakaan ?? '') }}"
                                   placeholder="Contoh: Perpustakaan Digital">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Instansi / Kampus</label>
                            <input type="text"
                                   name="nama_instansi"
                                   class="form-control"
                                   value="{{ old('nama_instansi', $pengaturan->nama_instansi ?? '') }}"
                                   placeholder="Masukkan nama kampus">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Perpustakaan</label>
                            <textarea name="alamat"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Masukkan alamat perpustakaan">{{ old('alamat', $pengaturan->alamat ?? '') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Pengelola</label>
                            <input type="text"
                                   name="nama_pengelola"
                                   class="form-control"
                                   value="{{ old('nama_pengelola', $pengaturan->nama_pengelola ?? '') }}"
                                   placeholder="Nama administrator atau pengelola">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Logo Perpustakaan</label>
                            <input type="file"
                                   name="logo"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png,.webp">

                            <small class="text-muted">
                                Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                            </small>
                        </div>

                        @if(!empty($pengaturan?->logo))
                            <div class="mb-3">
                                <label class="form-label d-block">Logo Saat Ini</label>
                                <img src="{{ asset('storage/' . $pengaturan->logo) }}"
                                     alt="Logo Perpustakaan"
                                     style="width:120px;height:120px;object-fit:contain;border:1px solid #ddd;border-radius:10px;padding:8px;">
                            </div>
                        @endif

                        <button type="submit" class="btn btn-primary">
                            Simpan Pengaturan
                        </button>

                    </form>

                </div>
            </div>

        </div>

        <!-- GANTI PASSWORD -->
        <div class="col-lg-5">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Ganti Password Admin</h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('pengaturan.password') }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Password Lama</label>
                            <input type="password"
                                   name="password_lama"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   minlength="8"
                                   required>

                            <small class="text-muted">
                                Minimal 8 karakter.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   minlength="8"
                                   required>
                        </div>

                        <button type="submit" class="btn btn-success">
                            Perbarui Password
                        </button>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection
