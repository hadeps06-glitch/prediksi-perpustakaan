@extends('layouts.admin')


@section('content')


<h2>
Edit Buku
</h2>


<form action="/buku/{{$buku->id}}"
method="POST">


@csrf

@method('PUT')



<input class="form-control mb-3"

name="judul"

value="{{$buku->judul}}">



<input class="form-control mb-3"

name="penulis"

value="{{$buku->penulis}}">



<input class="form-control mb-3"

name="kategori"

value="{{$buku->kategori}}">



<input class="form-control mb-3"

name="stok"

value="{{$buku->stok}}">



<button class="btn btn-primary">

Update

</button>



</form>


@endsection