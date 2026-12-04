<!DOCTYPE html>
<html>
<head>
    <title>Admin Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f5f6fa;
            font-family: 'Segoe UI', sans-serif;
        }


        .sidebar{
            width:260px;
            height:100vh;
            background:#111827;
            position:fixed;
            left:0;
            top:0;
            padding:25px;
            color:white;
        }


        .sidebar h3{
            font-weight:700;
            margin-bottom:40px;
        }


        .sidebar a{

            display:block;
            color:#cbd5e1;
            padding:12px;
            margin-bottom:10px;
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

            border:none;
            border-radius:18px;
            padding:25px;
            color:white;

        }


        .blue{
            background:#2563eb;
        }


        .green{
            background:#16a34a;
        }


        .orange{
            background:#ea580c;
        }


    </style>

</head>


<body>


<div class="sidebar">


<h3>
📚 Perpustakaan
</h3>


<a href="/">
🏠 Dashboard
</a>


<a href="/buku">
📖 Data Buku
</a>


<a href="/peminjaman">
👥 Peminjaman
</a>

<a href="/prediksi">
📊 Prediksi
</a>

<a href="/import">
📥 Import Excel
</a>



</div>



<div class="content">


@yield('content')


</div>



</body>

</html>