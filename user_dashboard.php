<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$nama = $_SESSION['nama'];

$event = mysqli_query($conn,"SELECT * FROM event ORDER BY tanggal ASC");
$total = mysqli_num_rows($event);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
background:#eef4ff;
}

.navbar{
background:#0d6efd;
}

.header{
background:linear-gradient(135deg,#0d6efd,#4e9cff);
color:white;
padding:30px;
border-radius:20px;
margin-top:25px;
box-shadow:0 10px 20px rgba(0,0,0,.15);
}

.card{
border:none;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,.1);
transition:.3s;
}

.card:hover{
transform:translateY(-5px);
}

.icon{
font-size:50px;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark">

<div class="container">

<a class="navbar-brand fw-bold">
🎓 Smart Event Campus
</a>

<a href="logout.php" class="btn btn-danger">
Logout
</a>

</div>

</nav>

<div class="container">

<div class="header">

<h2>Selamat Datang, <?= $nama; ?></h2>

<p class="mb-0">
Mahasiswa Universitas Potensi Utama
</p>

</div>

<div class="row mt-4">

<div class="col-md-4">

<div class="card text-center p-4">

<div class="icon">📅</div>

<h4>Total Event</h4>

<h2><?= $total; ?></h2>

</div>

</div>

<div class="col-md-4">

<div class="card text-center p-4">

<div class="icon">🎓</div>

<h4>Status</h4>

<h2>Aktif</h2>

</div>

</div>

<div class="col-md-4">

<div class="card text-center p-4">

<div class="icon">📢</div>

<h4>Event Kampus</h4>

<h2><?= $total; ?></h2>

</div>

</div>

</div>

<div class="card mt-4">

<div class="card-header bg-primary text-white">

<h5 class="mb-0">
📅 Daftar Event Kampus
</h5>

</div>

<div class="card-body">

<table class="table table-bordered table-hover">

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

while($d=mysqli_fetch_assoc($event)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['judul']; ?></td>

<td><?= $d['kategori']; ?></td>

<td><?= $d['tanggal']; ?></td>

<td><?= $d['lokasi']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>