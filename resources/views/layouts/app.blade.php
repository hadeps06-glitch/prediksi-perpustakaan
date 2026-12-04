<!DOCTYPE html>
<html>
<head>

<title>Prediksi Perpustakaan</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


<style>


*{
    font-family:'Segoe UI',sans-serif;
}


body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #edf4ff;
    background-image: url('/images/background-dashboard.png');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    background-repeat: no-repeat;
    color: #1e293b;
}


/* SIDEBAR */

.sidebar{

    width:260px;
    height:100vh;
    position:fixed;

    background:linear-gradient(
        180deg,
        #111827,
        #1e3a8a
    );

    color:white;

    padding:25px 18px;

}



.logo{

    font-size:22px;
    font-weight:700;

}



.subtitle{

    font-size:12px;
    color:#cbd5e1;

}



.profile{

    background:rgba(255,255,255,.12);

    padding:15px;

    border-radius:15px;

    margin-top:30px;

}



.profile small{

    color:#cbd5e1;

}




.menu{

    margin-top:30px;

}



.menu a{


    display:flex;

    align-items:center;

    gap:12px;

    color:#e5e7eb;

    text-decoration:none;

    padding:13px 15px;

    border-radius:12px;

    margin-bottom:8px;

    transition:.3s;

}



.menu a:hover{

    background:#2563eb;

    color:white;

    transform:translateX(5px);

}





/* CONTENT */

.content{

    margin-left:260px;

    padding:35px;

}



.topbar{


    background:white;

    padding:18px 25px;

    border-radius:18px;

    box-shadow:0 8px 25px #00000012;

    margin-bottom:25px;


}



/* PANEL TABEL MODERN */
.content .card {
    background: rgba(255, 255, 255, 0.92);
    border: 1px solid rgba(255, 255, 255, 0.8);
    border-radius: 20px;
    padding: 25px !important;
    box-shadow: 0 10px 30px rgba(30, 64, 175, 0.10);
    backdrop-filter: blur(10px);
    overflow: hidden;
}

/* JUDUL HALAMAN */
.content h3 {
    color: #173563;
    font-weight: 700;
}

/* TABEL */
.content .table {
    margin-bottom: 0;
    vertical-align: middle;
}

.content .table thead th {
    background: #eaf2ff;
    color: #173563;
    font-weight: 600;
    padding: 15px;
    border-bottom: 2px solid #d5e3f8;
}

.content .table tbody td {
    padding: 14px 15px;
    border-color: #e5edf8;
}

.content .table tbody tr:hover td {
    background: #f0f6ff;
}

/* TOMBOL */
.content .btn {
    border-radius: 10px;
    padding: 10px 18px;
    font-weight: 600;
}



</style>


</head>



<body>


<div class="sidebar">


<div class="logo">

📚 PERPUSTAKAAN

</div>


<div class="subtitle">

Prediksi Peminjaman

</div>




<div class="profile">


<h6>
👤 Admin
</h6>

<small>
Administrator
</small>

<br>

<span class="text-success">
● Online
</span>


</div>




<div class="menu">


<a href="/">

<i class="bi bi-grid"></i>

Dashboard

</a>



<a href="/buku">

<i class="bi bi-book"></i>

Data Buku

</a>



<a href="{{ route('anggota.index') }}" class="nav-link">
    Data Anggota
</a>



<a href="#">

<i class="bi bi-arrow-left-right"></i>

Peminjaman

</a>




<a href="#">

<i class="bi bi-graph-up-arrow"></i>

Prediksi

</a>




<a href="{{ route('laporan.index') }}">

<i class="bi bi-file-earmark-text"></i>

Laporan

</a>



<a href="{{ route('pengaturan.index') }}">

<i class="bi bi-gear"></i>

Pengaturan

</a>



</div>



</div>





<div class="content">



<div class="topbar">


<h5 class="mb-0">

Dashboard Admin

</h5>


</div>



@yield('content')



</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>