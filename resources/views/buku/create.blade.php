@extends('admin.layouts.app')


@section('content')


<div class="card-box">


<h4 class="mb-4">
<i class="bi bi-plus-circle"></i>
Tambah Buku
</h4>



<form action="{{ route('buku.store') }}" method="POST">

@csrf



<div class="mb-3">

<label>Judul Buku</label>

<input type="text"
name="judul"
class="form-control"
placeholder="Masukkan judul buku">


</div>



<div class="mb-3">

<label>Penulis</label>

<input type="text"
name="penulis"
class="form-control"
placeholder="Nama penulis">


</div>



<div class="mb-3">

<label>Kategori</label>

<select name="kategori"
class="form-control">


<option>
Pilih kategori
</option>


<option>Novel</option>

<option>Pelajaran</option>

<option>Teknologi</option>

<option>Sejarah</option>


</select>


</div>




<div class="mb-3">


<label>Stok</label>


<input type="number"
name="stok"
class="form-control"
placeholder="Jumlah stok">


</div>




<button class="btn btn-primary">

<i class="bi bi-save"></i>
Simpan

</button>



<a href="/buku"
class="btn btn-secondary">

Kembali

</a>



</form>


</div>



@endsection