<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$totalEvent = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM event"));
$totalUser = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users"));

$data = mysqli_query($conn,"SELECT * FROM event ORDER BY tanggal DESC");

date_default_timezone_set("Asia/Jakarta");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Laporan Smart Event Campus</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
background:#eef3f9;
font-family:'Segoe UI',sans-serif;
}

.header{
background:linear-gradient(135deg,#0d6efd,#3b82f6);
padding:25px;
color:white;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,.15);
margin-bottom:30px;
}

.header h2{
font-weight:bold;
}

.card-box{
border:none;
border-radius:20px;
box-shadow:0 10px 20px rgba(0,0,0,.1);
transition:.3s;
}

.card-box:hover{
transform:translateY(-6px);
}

.icon{
font-size:45px;
margin-bottom:10px;
}

.table{
border-radius:15px;
overflow:hidden;
}

.table tbody tr:hover{
background:#eef6ff;
}

.badge{
font-size:14px;
padding:8px 12px;
}

footer{
margin-top:30px;
text-align:center;
color:#777;
}

</style>

</head>

<body>

<div class="container mt-4">

<div class="header d-flex justify-content-between align-items-center">

<div>

<h2>

<i class="bi bi-bar-chart-fill"></i>

Laporan Smart Event Campus

</h2>

<p class="mb-0">

Universitas Potensi Utama

</p>

</div>

<div>

<a href="dashboard.php" class="btn btn-light">

<i class="bi bi-house-door-fill"></i>

Dashboard

</a>

</div>

</div>

<div class="row">

<div class="col-md-4 mb-3">

<div class="card card-box bg-primary text-white">

<div class="card-body text-center">

<div class="icon">

<i class="bi bi-calendar-event-fill"></i>

</div>

<h5>Total Event</h5>

<h2><?= $totalEvent ?></h2>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card card-box bg-success text-white">

<div class="card-body text-center">

<div class="icon">

<i class="bi bi-people-fill"></i>

</div>

<h5>Total Mahasiswa</h5>

<h2><?= $totalUser ?></h2>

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

<div class="card shadow border-0 rounded-4 mt-3">

<div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

<h4 class="mb-0">

<i class="bi bi-table"></i>

Data Event

</h4>

<button onclick="window.print()" class="btn btn-light">

<i class="bi bi-printer-fill"></i>

Cetak

</button>

</div>

<div class="card-body">

<table class="table table-bordered table-hover align-middle">

<thead class="table-primary">

<tr>

<th>No</th>

<th>Judul Event</th>

<th>Kategori</th>

<th>Tanggal</th>

<th>Lokasi</th>

</tr>

</thead>

<tbody>

<?php
$no=1;

while($d=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['judul'] ?></td>

<td>

<span class="badge bg-info">

<?= $d['kategori'] ?>

</span>

</td>

<td><?= $d['tanggal'] ?></td>

<td><?= $d['lokasi'] ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<footer>

<hr>

<b>© 2026 Smart Event Campus</b>

<br>

Universitas Potensi Utama

</footer>

</div>

</body>

</html>