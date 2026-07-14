<?php
include "config/koneksi.php";

if(isset($_POST['daftar'])){

    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if($password != $konfirmasi){

        echo "<script>
        alert('Konfirmasi password tidak sama!');
        </script>";

    }else{

        mysqli_query($conn,"INSERT INTO users(nama,username,password)
        VALUES('$nama','$username','$password')");

        echo "<script>
        alert('Pendaftaran berhasil!');
        window.location='login.php';
        </script>";

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Daftar Akun</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<div class="row justify-content-center align-items-center" style="min-height:100vh;">

<div class="col-md-6">

<div class="card">

<div class="card-header text-center">

<img src="assets/img/logo-upu.png" width="90">

<h2 class="mt-3">Daftar Akun</h2>

<p>Smart Event Campus</p>

</div>

<div class="card-body p-4">

<form method="POST">

<div class="mb-3">

<label>Nama Lengkap</label>

<input type="text"
name="nama"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Username</label>

<input type="text"
name="username"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input type="password"
name="password"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Konfirmasi Password</label>

<input type="password"
name="konfirmasi"
class="form-control"
required>

</div>

<button
class="btn btn-primary w-100"
name="daftar">

Daftar

</button>

<div class="text-center mt-3">

Sudah punya akun?

<a href="login.php">

Masuk di sini

</a>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>