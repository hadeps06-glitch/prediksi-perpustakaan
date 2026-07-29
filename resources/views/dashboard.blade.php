@extends('layouts.admin')


@section('content')


<h2>
Dashboard
</h2>

<p>
Selamat datang Admin, berikut ringkasan data perpustakaan
</p>



<div class="row g-4">


<div class="col-md-3">

<div class="card-box">


<div class="icon blue">

📚

</div>


<h6>Total Buku</h6>


<h2>
{{ $totalBuku }}
</h2>


<small>
Semua koleksi buku
</small>


</div>

</div>




<div class="col-md-3">

<div class="card-box">


<div class="icon green">

👥

</div>


<h6>Total Anggota</h6>


<h2>
432
</h2>


<small>
Terdaftar aktif
</small>


</div>

</div>





<div class="col-md-3">

<div class="card-box">


<div class="icon orange">

🔄

</div>


<h6>Peminjaman Aktif</h6>


<h2>
{{ $jumlahPeminjaman }}
</h2>


<small>
Sedang dipinjam
</small>


</div>

</div>






<div class="col-md-3">

<div class="card-box">


<div class="icon purple">

📈

</div>


<h6>Prediksi Bulan Depan</h6>


<h2>
{{ $prediksiBulanDepan }}
</h2>


<small>
Estimasi peminjaman
</small>


</div>

</div>


</div>


<br>



<div class="row g-4">


<div class="col-md-8">


<div class="table-box">


<h5>
Peminjaman Terbaru
</h5>



<table class="table">


<tr>

<th>
No
</th>

<th>
Buku
</th>


<th>
Anggota
</th>


<th>
Status
</th>


</tr>



@foreach($peminjamanTerbaru as $p)


<tr>


<td>
{{ $loop->iteration }}
</td>


<td>

{{ $p->buku->judul ?? '-' }}

</td>



<td>

{{ $p->id }}

</td>



<td>


<span class="badge bg-success">

{{ $p->status }}

</span>


</td>


</tr>


@endforeach

<span class="badge bg-success">
Dipinjam
</span>

</td>


</tr>








</table>



</div>



</div>





<div class="col-md-4">


<div class="table-box mt-4">

    <h5>Grafik Peminjaman</h5>

    <canvas id="chart" height="90"></canvas>

</div>

<h5>
Buku Terpopuler
</h5>



<ul>

@foreach($bukuPopuler as $b)

<li>

{{ $b->judul }}

</li>


@endforeach


</ul>



</div>


</div>


</div>





<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const labels = {!! json_encode($grafik->pluck('bulan')->map(function($b){
    return 'Bulan ' . $b;
})) !!};

const data = {!! json_encode($grafik->pluck('total')) !!};

new Chart(document.getElementById('chart'),{
    type:'line',
    data:{
        labels:labels,
        datasets:[{
            label:'Jumlah Peminjaman',
            data:data,
            borderColor:'#0d6efd',
            backgroundColor:'rgba(13,110,253,.15)',
            fill:true,
            tension:.4,
            borderWidth:3,
            pointRadius:5
        }]
    },
    options:{
        responsive:true,
        plugins:{
            legend:{
                display:true
            }
        }
    }
});
</script>



@endsection