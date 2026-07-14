<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['simpan'])){

    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $tanggal = $_POST['tanggal'];
    $lokasi = $_POST['lokasi'];

    mysqli_query($conn,"INSERT INTO event(judul,kategori,tanggal,lokasi)
    VALUES('$judul','$kategori','$tanggal','$lokasi')");

    echo "<script>
    alert('Event berhasil ditambahkan!');
    window.location='dashboard.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
background:linear-gradient(135deg,#0d6efd,#4f8cff);
min-height:100vh;
display:flex;
align-items:center;
}

.card{
border:none;
border-radius:20px;
overflow:hidden;
box-shadow:0 20px 40px rgba(0,0,0,.25);
}

.card-header{
background:white;
text-align:center;
padding:30px;
}

.card-header img{
width:90px;
background:white;
border-radius:50%;
padding:8px;
box-shadow:0 5px 15px rgba(0,0,0,.15);
}

.card-header h3{
margin-top:15px;
font-weight:bold;
color:#0d6efd;
}

.card-header p{
color:#666;
margin-bottom:0;
}

.card-body{
padding:35px;
}

.form-label{
font-weight:600;
}

.form-control{
height:50px;
border-radius:12px;
}

.form-control:focus{
box-shadow:0 0 10px rgba(13,110,253,.25);
}

.btn{
height:50px;
border-radius:12px;
font-weight:bold;
transition:.3s;
}

.btn:hover{
transform:translateY(-3px);
}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card">

<div class="card-header">

<img src="assets/img/logo-upu.png">

<h3>



Tambah Event Kampus

</h3>

<p>

Smart Event Campus
Universitas Potensi Utama

</p>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label class="form-label">

<i class="bi bi-bookmark-fill text-primary"></i>

Judul Event

</label>

<input
type="text"
name="judul"
class="form-control"
placeholder="Masukkan Judul Event"
required>

</div>

<div class="mb-3">

<label class="form-label">

<i class="bi bi-tags-fill text-success"></i>

Kategori

</label>

<input
type="text"
name="kategori"
class="form-control"
placeholder="Contoh : Seminar"
required>

</div>

<div class="mb-3">

<label class="form-label">

<i class="bi bi-calendar-event-fill text-danger"></i>

Tanggal Event

</label>

<input
type="date"
name="tanggal"
class="form-control"
required>

</div>

<div class="mb-4">

<label class="form-label">

<i class="bi bi-geo-alt-fill text-warning"></i>

Lokasi

</label>

<input
type="text"
name="lokasi"
class="form-control"
placeholder="Masukkan Lokasi Event"
required>

</div>

<div class="row">

<div class="col-md-6 mb-2">

<button
type="submit"
name="simpan"
class="btn btn-primary w-100">

<i class="bi bi-save-fill"></i>

Simpan Event

</button>

</div>

<div class="col-md-6">

<a href="dashboard.php"
class="btn btn-secondary w-100">

<i class="bi bi-arrow-left-circle-fill"></i>

Kembali

</a>

</div>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>