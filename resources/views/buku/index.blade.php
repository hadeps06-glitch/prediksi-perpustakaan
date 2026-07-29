@extends('layouts.app')


@section('content')



<div class="d-flex justify-content-between mb-4">


<h3>
📚 Data Buku
</h3>


<button class="btn btn-primary"
data-bs-toggle="modal"
data-bs-target="#tambah">

+ Tambah Buku

</button>


</div>





<div class="card p-4">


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


@foreach($buku as $b)


<tr>


<td>{{$loop->iteration}}</td>


<td>{{$b->judul}}</td>


<td>{{$b->penulis}}</td>


<td>{{$b->kategori}}</td>


<td>{{$b->stok}}</td>



<td>


<form action="/buku/{{$b->id}}" method="POST">

@csrf

@method('DELETE')


<button class="btn btn-danger btn-sm">

<i class="bi bi-trash"></i>

</button>


</form>


</td>



</tr>


@endforeach



</tbody>


</table>


</div>





<!-- MODAL TAMBAH -->


<div class="modal fade" id="tambah">


<div class="modal-dialog">


<div class="modal-content">


<form method="POST" action="/buku">


@csrf


<div class="modal-header">


<h5>

Tambah Buku

</h5>


</div>



<div class="modal-body">


<input name="judul"
class="form-control mb-3"
placeholder="Judul Buku">



<input name="penulis"
class="form-control mb-3"
placeholder="Penulis">



<input name="kategori"
class="form-control mb-3"
placeholder="Kategori">



<input name="stok"
class="form-control mb-3"
placeholder="Stok">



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




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>



@endsection