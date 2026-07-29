@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-4">

<h3>📚 Data Peminjaman</h3>

<button class="btn btn-success"
data-bs-toggle="modal"
data-bs-target="#tambah">

+ Tambah Peminjaman

</button>

</div>


<div class="card p-4">

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>No</th>
<th>Buku</th>
<th>Tanggal</th>
<th>Jumlah</th>
<th>Status</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

@foreach($peminjaman as $p)

<tr>

<td>{{$loop->iteration}}</td>

<td>{{$p->buku->judul}}</td>

<td>{{$p->tanggal_pinjam}}</td>

<td>{{$p->jumlah}}</td>

<td>

@if($p->status=="dipinjam")

<span class="badge bg-warning">
Dipinjam
</span>

@else

<span class="badge bg-success">
Kembali
</span>

@endif

</td>

<td>

<form action="/peminjaman/{{$p->id}}" method="POST">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">

Hapus

</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>



<div class="modal fade" id="tambah">

<div class="modal-dialog">

<div class="modal-content">

<form action="/peminjaman" method="POST">

@csrf

<div class="modal-header">

<h5>Tambah Peminjaman</h5>

</div>

<div class="modal-body">

<select name="buku_id" class="form-control mb-3">

@foreach($buku as $b)

<option value="{{$b->id}}">

{{$b->judul}}

</option>

@endforeach

</select>

<input
type="date"
name="tanggal_pinjam"
class="form-control mb-3">

<input
type="number"
name="jumlah"
placeholder="Jumlah Dipinjam"
class="form-control mb-3">

<select
name="status"
class="form-control">

<option value="dipinjam">

Dipinjam

</option>

<option value="kembali">

Kembali

</option>

</select>

</div>

<div class="modal-footer">

<button class="btn btn-primary">

Simpan

</button>

</div>

</form>

</div>

</div>

</div>

@endsection