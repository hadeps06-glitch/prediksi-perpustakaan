<!DOCTYPE html>
<html>
<head>
    <title>Prediksi Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>

    body{
        background:#f5f7fb;
        font-family: 'Segoe UI', sans-serif;
    }


    .sidebar{

        width:260px;
        height:100vh;
        position:fixed;
        background:#111827;
        color:white;
        padding:25px;

    }


    .sidebar h3{

        font-weight:700;
        margin-bottom:40px;

    }


    .sidebar a{

        display:block;
        padding:12px;
        margin-bottom:10px;
        color:#cbd5e1;
        text-decoration:none;
        border-radius:10px;

    }


    .sidebar a:hover{

        background:#2563eb;
        color:white;

    }


    .content{

        margin-left:260px;
        padding:30px;

    }


    .card-box{

        background:white;
        padding:25px;
        border-radius:20px;
        box-shadow:0 10px 25px rgba(0,0,0,.05);

    }


    </style>


</head>


<body>


<div class="sidebar">


<h3>
<i class="bi bi-book"></i>
 Perpus AI
</h3>


<a href="/dashboard">
<i class="bi bi-speedometer2"></i>
 Dashboard
</a>


<a href="/buku">
<i class="bi bi-book-half"></i>
 Data Buku
</a>


<a href="/peminjaman">
<i class="bi bi-journal-check"></i>
 Peminjaman
</a>



<a href="#">
<i class="bi bi-graph-up"></i>
 Prediksi
</a>


</div>



<div class="content">


@yield('content')


</div>



</body>
</html>