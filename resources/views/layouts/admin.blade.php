<!DOCTYPE html>
<html>
<head>

<title>Prediksi Perpustakaan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<style>

body{
    background:#f4f7fc;
    font-family:'Segoe UI',sans-serif;
}


.sidebar{

    width:260px;
    height:100vh;
    position:fixed;
    background:#06245c;
    color:white;
    padding:25px 15px;

}


.logo{

font-size:22px;
font-weight:700;
padding-left:15px;

}


.logo small{

display:block;
font-size:13px;
font-weight:normal;
opacity:.8;

}



.profile{

background:#12377d;
border-radius:15px;
padding:15px;
margin-top:25px;

}


.profile h6{

margin:0;

}



.menu{

margin-top:30px;

}



.menu a{

display:flex;
align-items:center;
gap:12px;
color:white;
text-decoration:none;
padding:13px 15px;
border-radius:12px;
margin-bottom:8px;

}



.menu a:hover{

background:#0866ff;

}




.content{

margin-left:260px;
padding:25px;

}



.topbar{

height:65px;
background:#0866ff;
border-radius:12px;
color:white;
padding:20px 30px;
display:flex;
justify-content:space-between;

}



.card-box{

background:white;
border-radius:18px;
padding:25px;
box-shadow:0 8px 25px rgba(0,0,0,.08);

}



.icon{

width:55px;
height:55px;
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
font-size:25px;

}



.blue{

background:#e5efff;

}


.green{

background:#dff9e8;

}


.orange{

background:#fff1d8;

}


.purple{

background:#eee4ff;

}



.table-box{

background:white;
padding:25px;
border-radius:18px;

}


</style>


</head>


<body>


<div class="sidebar">


<div class="logo">

📚 PERPUSTAKAAN

<small>
Prediksi Peminjaman
</small>

</div>



<div class="profile">


<h6>
👨 Admin
</h6>


<small>
Administrator
</small>


<br>

<span style="color:#00ff7b">
● Online
</span>


</div>



<div class="menu">


<a href="/">
🏠 Dashboard
</a>


<a href="/buku">
📚 Data Buku
</a>


<a href="#">
👥 Data Anggota
</a>


<a href="#">
🔄 Peminjaman
</a>


<a href="#">
📈 Prediksi
</a>


<a href="#">
📄 Laporan
</a>


<a href="#">
⚙ Pengaturan
</a>


</div>



</div>



</div>


</div>




<div class="content">


<div class="topbar">

Dashboard

</div>


<br>


@yield('content')


</div>


</body>

</html>