@extends('layouts.app')


@section('content')


<h3>
Prediksi Peminjaman
</h3>



<div class="card p-4 mt-4">


<h5>
Prediksi Jumlah Peminjaman Buku
</h5>


<form>


<div class="mb-3">

<label>
Nama Buku
</label>


<input class="form-control">

</div>




<div class="mb-3">

<label>
Jumlah Bulan
</label>


<input class="form-control" type="number">

</div>



<button class="btn btn-primary">

Prediksi

</button>


</form>



</div>


@endsection