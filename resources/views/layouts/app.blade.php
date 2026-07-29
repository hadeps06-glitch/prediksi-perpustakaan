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


body{

    background:#f5f7fb;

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



.card{


    border:none;

    border-radius:20px;

    box-shadow:0 10px 25px #00000010;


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



<a href="#">

<i class="bi bi-people"></i>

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




<a href="#">

<i class="bi bi-file-earmark-text"></i>

Laporan

</a>



<a href="#">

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



</body>
</html>