<!DOCTYPE html>
<html>
<head>

<title>Prediksi Perpustakaan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


<style>

body{
    background:#f5f7fb;
    font-family:'Segoe UI',sans-serif;
}


/* SIDEBAR */

.sidebar{

    width:270px;
    height:100vh;
    background:#06245c;
    position:fixed;
    left:0;
    top:0;
    color:white;
    padding:25px;

}


.logo{

font-size:22px;
font-weight:700;

}


.menu a{

display:block;
color:white;
text-decoration:none;
padding:14px;
border-radius:10px;
margin-top:8px;

}


.menu a:hover{

background:#1464ff;

}



/* CONTENT */


.content{

margin-left:270px;

}



/* HEADER */


.header{

height:70px;
background:linear-gradient(90deg,#0967ff,#0054d8);
color:white;
display:flex;
align-items:center;
padding:0 30px;

}




/* CARD */


.stat-card{

background:white;
border-radius:18px;
padding:25px;
box-shadow:0 5px 20px #ddd;

}


.stat-card h1{

font-size:35px;

}



</style>


</head>


<body>



<div class="sidebar">


<div class="logo">

📚 PERPUSTAKAAN

</div>


<small>
Prediksi Peminjaman
</small>



<hr>


<div class="menu">


<a href="/">
<i class="bi bi-house"></i>
Dashboard
</a>


<a href="/buku">

<i class="bi bi-book"></i>
Data Buku

</a>



<a>

<i class="bi bi-people"></i>
Data Anggota

</a>



<a>

<i class="bi bi-arrow-left-right"></i>
Peminjaman

</a>



<a>

<i class="bi bi-graph-up"></i>
Prediksi Peminjaman

</a>



<a>

<i class="bi bi-file-earmark"></i>
Laporan

</a>



<a>

<i class="bi bi-gear"></i>
Pengaturan

</a>


</div>



</div>





<div class="content">


<div class="header">


<h3>
Dashboard
</h3>


</div>




<div class="p-4">


@yield('content')


</div>


</div>




</body>

</html>