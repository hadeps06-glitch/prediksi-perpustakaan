@extends('layouts.app')


@section('content')

<div class="container-fluid">


<h2 class="fw-bold">
Dashboard
</h2>

<p>
Selamat datang Admin, berikut ringkasan data perpustakaan.
</p>



<div class="row">


<div class="col-md-3">

<div class="card shadow border-0 p-4">

<h6>Total Buku</h6>

<h1>
{{ $jumlahBuku }}
</h1>

</div>

</div>



<div class="col-md-3">

<div class="card shadow border-0 p-4">

<h6>Total Anggota</h6>

<h1>
432
</h1>


</div>

</div>




<div class="col-md-3">

<div class="card shadow border-0 p-4">

<h6>Peminjaman Aktif</h6>

<h1>
{{ $jumlahPeminjaman }}
</h1>

</div>

</div>




<div class="col-md-3">

<div class="card shadow border-0 p-4">

<h6>Prediksi Bulan Depan</h6>

<h1>

{{ $prediksiBulanDepan }}

</h1>

</div>

</div>


</div>



<br>



<div class="card shadow p-4">


<h4>
Grafik Peminjaman 6 Bulan Terakhir
</h4>


<canvas id="chart"></canvas>


</div>



<br>



<div class="card shadow p-4">


<h4>
<div class="row">

    <div class="col-md-6">

        <div class="card shadow p-4">

            <h4>5 Buku Terpopuler</h4>

            <table class="table">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Judul Buku</th>

                    </tr>

                </thead>

                <tbody>

                @foreach($bukuPopuler as $buku)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $buku->judul }}</td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>



    <div class="col-md-6">

        <div class="card shadow p-4">

            <h4>Hasil Prediksi Moving Average</h4>

            <table class="table table-bordered">

                <thead class="table-primary">

                    <tr>

                        <th>Bulan</th>

                        <th>Aktual</th>

                        <th>Prediksi MA</th>

                    </tr>

                </thead>

                <tbody>

                @foreach($prediksi as $item)

                    <tr>

                        <td>{{ $item['bulan'] }}</td>

                        <td>{{ $item['aktual'] }}</td>

                        <td>{{ $item['prediksi'] }}</td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>
</h4>



@foreach($bukuPopuler as $buku)


<p>

{{ $loop->iteration }}.
{{ $buku->judul }}

</p>


@endforeach



</div>


</div>




<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const labels = {!! json_encode($grafik->pluck('bulan')) !!};

const data = {!! json_encode($grafik->pluck('total')) !!};

new Chart(document.getElementById('chart'), {

    type: 'line',

    data: {

        labels: labels,

        datasets: [{

            label: 'Jumlah Peminjaman',

            data: data,

            borderWidth: 3,

            borderColor: '#0d6efd',

            backgroundColor: 'rgba(13,110,253,0.15)',

            fill: true,

            tension: 0.4

        }]

    },

    options: {

        responsive: true,

        plugins: {

            legend: {

                display: true

            }

        }

    }

});


// ===============================
// Moving Average 3 Periode
// ===============================

if(data.length >= 3){

    let n = data.length;

    let prediksi = (

        Number(data[n-1]) +

        Number(data[n-2]) +

        Number(data[n-3])

    ) / 3;

    document.getElementById('prediksi').innerHTML =
        prediksi.toFixed(0) + " Buku";

}

</script>



@endsection