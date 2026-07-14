<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$event = mysqli_query($conn,"SELECT * FROM event");
$total = mysqli_num_rows($event);

date_default_timezone_set("Asia/Jakarta");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin | Smart Event Campus</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}
body{
background:#eef3f9;
}
.sidebar{
position:fixed;
top:0;
left:0;
width:250px;
height:100vh;
background:linear-gradient(180deg,#0d6efd,#3b82f6);

color:white;
box-shadow:5px 0 20px rgba(0,0,0,.15);

}
.logo{
text-align:center;
padding:30px 20px;
border-bottom:1px solid rgba(255,255,255,.2);
}
.logo img{
width:90px;
background:white;
border-radius:50%;
padding:8px;
}
.logo h4{
margin-top:15px;
font-weight:bold;
}
.logo p{
font-size:14px;
opacity:.9;
}
.menu{
margin-top:20px;
}
.menu a{
display:block;
padding:15px 25px;
color:white;
text-decoration:none;
transition:.3s;
font-size:16px;
}
.menu a:hover{
background:rgba(255,255,255,.15);
padding-left:35px;
}
.menu i{
margin-right:10px;
}

/* ==========================
CONTENT
========================== */

.content{

margin-left:250px;

padding:30px;

}


.topbar{

background:white;

padding:15px 25px;

border-radius:15px;

box-shadow:0 5px 15px rgba(0,0,0,.1);

display:flex;

justify-content:space-between;

align-items:center;

}

.topbar h3{

margin:0;

font-weight:bold;

color:#0d6efd;

}

/* Banner */

.hero{

margin-top:25px;

background:linear-gradient(135deg,#0d6efd,#4f8cff);

padding:35px;

border-radius:20px;

color:white;

box-shadow:0 15px 30px rgba(0,0,0,.15);

}

.hero h2{

font-weight:bold;

}

/* Card */

.card-box{

border:none;

border-radius:20px;

overflow:hidden;

transition:.4s;

box-shadow:0 10px 20px rgba(0,0,0,.1);

}

.card-box:hover{

transform:translateY(-8px);

}

.icon{

font-size:55px;

margin-bottom:10px;

}

.card-body h2{

font-weight:bold;

}

.table{
border-radius:15px;
overflow:hidden;

}
.table tbody tr:hover{
background:#eef6ff;
}
footer{
margin-top:40px;
text-align:center;
color:#666;

}
</style>
</head>
<body>
<script src="assets/js/script.js"></script>

<div class="sidebar">

    <div class="logo">

        <img src="assets/img/logo-upu.png">

        <h4>Universitas Potensi Utama</h4>

        <p>Smart Event Campus</p>

    </div>

<div class="menu">
<div class="menu">

<a href="dashboard.php" class="active">
    <i class="bi bi-house-door-fill"></i>
    Dashboard
</a>

<a href="event.php">
    <i class="bi bi-calendar-event-fill"></i>
    Data Event
</a>

<a href="tambah.php">
    <i class="bi bi-plus-circle-fill"></i>
    Tambah Event
</a>

<a href="mahasiswa.php">
    <i class="bi bi-people-fill"></i>
    Mahasiswa
</a>

<a href="laporan.php">
    <i class="bi bi-file-earmark-bar-graph-fill"></i>
    Laporan
</a>

<a href="logout.php" onclick="return confirm('Yakin ingin logout?')">
    <i class="bi bi-box-arrow-right"></i>
    Logout
</a>

</div>

<a href="logout.php"
class="btn btn-danger"
onclick="return konfirmasiLogout()">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>

</div>

</div>


<div class="content">

<div class="topbar">

    <h3>

        Dashboard Administrator

    </h3>

    <div>

        <strong id="jam"></strong>

    </div>

</div>


<div class="hero">

<h2>

Selamat Datang 👋

</h2>

<p>

Selamat datang di Sistem Informasi Smart Event Campus
Universitas Potensi Utama.

Silakan kelola seluruh kegiatan kampus melalui dashboard ini.

</p>

<p>

Tanggal :

<b>

<?= date("d F Y"); ?>

</b>

</p>

</div>



<div class="row mt-4">

<div class="col-md-4 mb-3">

<div class="card card-box bg-primary text-white">

<div class="card-body text-center">

<div class="icon">

<i class="bi bi-calendar-event-fill"></i>

</div>

<h5>Total Event</h5>

<h2>

<?= $total; ?>

</h2>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card card-box bg-success text-white">

<div class="card-body text-center">

<div class="icon">

<i class="bi bi-person-workspace"></i>

</div>

<h5>Administrator</h5>

<h2>1</h2>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card card-box bg-warning">

<div class="card-body text-center">

<div class="icon">

<i class="bi bi-check-circle-fill"></i>

</div>

<h5>Status Sistem</h5>

<h2>Aktif</h2>

</div>

</div>

</div>

</div>

<!-- Data Event -->

<div class="card shadow border-0 rounded-4 mt-4">

<div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

<h4 class="mb-0">

📅 Data Event Kampus

</h4>

<a href="tambah.php" class="btn btn-light">

<i class="bi bi-plus-circle"></i>

Tambah Event

</a>

</div>

<div class="card-body">
    <table class="table table-bordered table-hover align-middle">

<thead class="table-primary">

<tr>

<th width="60">No</th>

<th>Judul Event</th>

<th>Kategori</th>

<th>Tanggal</th>

<th>Lokasi</th>

<th width="120">Aksi</th>

</tr></thead><tbody>

<?php

$no=1;

while($d=mysqli_fetch_assoc($event)){?>
<tr>
<td><?= $no++; ?></td>
<td><?= $d['judul']; ?></td>
<td>
<span class="badge bg-info">
<?= $d['kategori']; ?>
</span>
</td>
<td><?= $d['tanggal']; ?></td>
<td><?= $d['lokasi']; ?></td>
<td>
<a href="edit.php?id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">
<i class="bi bi-pencil-square"></i>
</a>
<a href="hapus.php?id=<?= $d['id']; ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Yakin ingin menghapus data ini?')">

<i class="bi bi-trash"></i>

</a></td></tr>

<?php } ?>

</tbody></table></div></div><footer><hr><h6>
© 2026 Smart Event Campus
<br>
Universitas Potensi Utama
</h6>
</footer>
</div>


