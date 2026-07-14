<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$data = mysqli_query($conn,"SELECT * FROM users");
$total = mysqli_num_rows($data);

date_default_timezone_set("Asia/Jakarta");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Mahasiswa | Smart Event Campus</title>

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

/* ================= SIDEBAR ================= */

.sidebar{
position:fixed;
top:0;
left:0;
width:250px;
height:100vh;
background:linear-gradient(180deg,#0d6efd,#3b82f6);
color:white;
box-shadow:5px 0 20px rgba(0,0,0,.15);
z-index:100;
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
font-size:18px;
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

.menu .active{
background:rgba(255,255,255,.20);
border-left:5px solid #fff;
}

.menu i{
margin-right:10px;
}

/* ================= CONTENT ================= */

.content{
margin-left:250px;
padding:30px;
}

.topbar{
background:white;
padding:18px 25px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.1);
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
}

.topbar h3{
margin:0;
font-weight:bold;
color:#0d6efd;
}

.hero{
background:linear-gradient(135deg,#0d6efd,#4f8cff);
padding:35px;
border-radius:20px;
color:white;
box-shadow:0 15px 30px rgba(0,0,0,.15);
}

.hero h2{
font-weight:bold;
}

.card-box{
border:none;
border-radius:20px;
box-shadow:0 10px 20px rgba(0,0,0,.1);
transition:.3s;
}

.card-box:hover{
transform:translateY(-8px);
}

.icon{
font-size:55px;
margin-bottom:10px;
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

<div class="sidebar">

<div class="logo">

<img src="assets/img/logo-upu.png">

<h4>Universitas Potensi Utama</h4>

<p>Smart Event Campus</p>

</div>

<div class="menu">

<a href="dashboard.php">
<i class="bi bi-house-door-fill"></i>
Dashboard
</a>

<a href="dashboard.php">
<i class="bi bi-calendar-event-fill"></i>
Data Event
</a>

<a href="tambah.php">
<i class="bi bi-plus-circle-fill"></i>
Tambah Event
</a>

<a href="mahasiswa.php" class="active">
<i class="bi bi-people-fill"></i>
Mahasiswa
</a>

<a href="laporan.php">
<i class="bi bi-bar-chart-fill"></i>
Laporan
</a>

<a href="logout.php">
<i class="bi bi-box-arrow-right"></i>
Logout
</a>

</div>

</div>

<div class="content">

<div class="topbar">

<h3>

<i class="bi bi-people-fill"></i>

Data Mahasiswa

</h3>

<strong id="jam"></strong>

</div>

<div class="hero">

<h2>👨‍🎓 Data Mahasiswa</h2>

<p>Daftar seluruh mahasiswa yang telah memiliki akun pada Smart Event Campus Universitas Potensi Utama.</p>

<p>

Tanggal :

<b><?= date("d F Y"); ?></b>

</p>

</div>
<!-- =======================
CARD STATISTIK
======================== -->

<div class="row mt-4">

<div class="col-md-4 mb-3">

<div class="card card-box bg-primary text-white">

<div class="card-body text-center">

<div class="icon">
<i class="bi bi-people-fill"></i>
</div>

<h5>Total Mahasiswa</h5>

<h2><?= $total ?></h2>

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
<i class="bi bi-patch-check-fill"></i>
</div>

<h5>Status Sistem</h5>

<h2>Aktif</h2>

</div>

</div>

</div>

</div>

<!-- =======================
TABEL MAHASASISWA
======================== -->

<div class="card shadow border-0 rounded-4 mt-4">

<div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

<h4 class="mb-0">

<i class="bi bi-mortarboard-fill"></i>

Daftar Mahasiswa

</h4>

<a href="dashboard.php" class="btn btn-light">

<i class="bi bi-arrow-left-circle"></i>

Dashboard

</a>

</div>

<div class="card-body">

<div class="row mb-3">

<div class="col-md-5">

<input
type="text"
id="searchInput"
class="form-control"
placeholder="🔍 Cari nama mahasiswa..."
onkeyup="cariMahasiswa()">

</div>

</div>

<table class="table table-bordered table-hover align-middle" id="tabelMahasiswa">

<thead class="table-primary">

<tr>

<th width="70">No</th>

<th>Nama Mahasiswa</th>

<th>Username</th>

<th width="150">Status</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($d=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td>

<i class="bi bi-person-circle text-primary"></i>

<b><?= $d['nama']; ?></b>

</td>

<td>

<?= $d['username']; ?>

</td>

<td>

<span class="badge bg-success">

Aktif

</span>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>
