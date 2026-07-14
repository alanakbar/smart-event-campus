<?php
session_start();
include "config/koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$event = mysqli_query($conn,"SELECT * FROM event ORDER BY tanggal DESC");
$total = mysqli_num_rows($event);

date_default_timezone_set("Asia/Jakarta");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Event | Smart Event Campus</title>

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
padding:8px;
border-radius:50%;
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
}

.menu a:hover{
background:rgba(255,255,255,.15);
padding-left:35px;
}

.menu .active{
background:rgba(255,255,255,.2);
border-left:5px solid white;
}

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

.hero{
background:linear-gradient(135deg,#0d6efd,#4f8cff);
padding:35px;
border-radius:20px;
color:white;
margin-bottom:25px;
box-shadow:0 15px 30px rgba(0,0,0,.15);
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

<a href="event.php" class="active">
<i class="bi bi-calendar2-event-fill"></i>
Data Event
</a>

<a href="tambah.php">
<i class="bi bi-plus-circle-fill"></i>
Tambah Event
</a>

<a href="mahasiswa.php">
<i class="bi bi-people-fill"></i>
Data Mahasiswa
</a>

<a href="laporan.php">
<i class="bi bi-bar-chart-fill"></i>
Laporan
</a>

<hr style="border-color:rgba(255,255,255,.3);">

<a href="logout.php" onclick="return confirm('Yakin ingin logout?')">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>

</div>

</div>
<div class="content">

<div class="topbar">

<h3>
<i class="bi bi-calendar-event-fill"></i>
Data Event Kampus
</h3>

<div>
<strong id="jam"></strong>
</div>

</div>

<div class="hero">

<h2>📅 Smart Event Campus</h2>

<p>
Selamat datang di Sistem Informasi Smart Event Campus
Universitas Potensi Utama.
</p>

<p>
Silakan kelola seluruh data event kampus melalui halaman ini.
</p>

<p>
Tanggal :
<b><?= date("d F Y"); ?></b>
</p>

</div>

<div class="row mt-4">

<div class="col-md-4 mb-3">

<div class="card card-box bg-primary text-white">

<div class="card-body text-center">

<div class="icon">

<i class="bi bi-calendar2-event-fill"></i>

</div>

<h5>Total Event</h5>

<h2><?= $total; ?></h2>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card card-box bg-success text-white">

<div class="card-body text-center">

<div class="icon">

<i class="bi bi-check-circle-fill"></i>

</div>

<h5>Status Sistem</h5>

<h2>Aktif</h2>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card card-box bg-warning">

<div class="card-body text-center">

<div class="icon">

<i class="bi bi-person-workspace"></i>

</div>

<h5>Administrator</h5>

<h2>1</h2>

</div>

</div>

</div>

</div>

<div class="card shadow border-0 rounded-4 mt-4">

<div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

<h4 class="mb-0">

<i class="bi bi-table"></i>

Data Event Kampus

</h4>

<a href="tambah.php" class="btn btn-light">

<i class="bi bi-plus-circle-fill"></i>

Tambah Event

</a>

</div>

<div class="card-body">

<div class="row mb-3">

<div class="col-md-5">

<input
type="text"
id="searchInput"
class="form-control"
placeholder="🔍 Cari Judul Event..."
onkeyup="cariEvent()">

</div>

</div>
<table class="table table-bordered table-hover align-middle" id="tabelEvent">

<thead class="table-primary">

<tr>

<th width="60">No</th>

<th>Judul Event</th>

<th>Kategori</th>

<th>Tanggal</th>

<th>Lokasi</th>

<th width="130">Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($d=mysqli_fetch_assoc($event)){

?>

<tr>

<td><?= $no++; ?></td>

<td>

<i class="bi bi-calendar-event text-primary"></i>

<b><?= $d['judul']; ?></b>

</td>

<td>

<span class="badge bg-info">

<?= $d['kategori']; ?>

</span>

</td>

<td>

<?= date("d-m-Y",strtotime($d['tanggal'])); ?>

</td>

<td>

<i class="bi bi-geo-alt-fill text-danger"></i>

<?= $d['lokasi']; ?>

</td>

<td>

<a href="edit.php?id=<?= $d['id']; ?>"

class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>

</a>

<a href="hapus.php?id=<?= $d['id']; ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Yakin ingin menghapus data ini?')">

<i class="bi bi-trash-fill"></i>

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<footer>

<hr>

<h6>

© 2026 Smart Event Campus

<br>

Universitas Potensi Utama

</h6>

</footer>

</div>

<script>

function tampilJam(){

const sekarang=new Date();

const opsi={

weekday:'long',

year:'numeric',

month:'long',

day:'numeric',

hour:'2-digit',

minute:'2-digit',

second:'2-digit'

};

document.getElementById("jam").innerHTML=

sekarang.toLocaleDateString('id-ID',opsi);

}

setInterval(tampilJam,1000);

tampilJam();

function cariEvent(){

let input=document.getElementById("searchInput").value.toUpperCase();

let table=document.getElementById("tabelEvent");

let tr=table.getElementsByTagName("tr");

for(let i=1;i<tr.length;i++){

let td=tr[i].getElementsByTagName("td")[1];

if(td){

let txt=td.textContent||td.innerText;

if(txt.toUpperCase().indexOf(input)>-1){

tr[i].style.display="";

}else{

tr[i].style.display="none";

}

}

}

}

</script>

</body>

</html>