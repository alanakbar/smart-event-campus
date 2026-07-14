<?php
session_start();
include "config/koneksi.php";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Login Admin
    $admin = mysqli_query($conn,"SELECT * FROM admin WHERE username='$username' AND password='$password'");

    if(mysqli_num_rows($admin)>0){

        $_SESSION['login']=true;
        $_SESSION['level']="admin";

        header("Location: dashboard.php");
        exit;
    }

    // Login Mahasiswa
    $user = mysqli_query($conn,"SELECT * FROM users WHERE username='$username' AND password='$password'");

    if(mysqli_num_rows($user)>0){

        $data=mysqli_fetch_assoc($user);

        $_SESSION['user']=true;
        $_SESSION['nama']=$data['nama'];

        header("Location: user_dashboard.php");
        exit;
    }

    echo "<script>alert('Username atau Password Salah!');</script>";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Smart Event Campus</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<div class="row justify-content-center align-items-center" style="min-height:100vh;">

<div class="col-md-6 col-lg-5">

<div class="card">

<div class="card-header">

<img src="assets/img/logo-upu.png">

<h2>Universitas Potensi Utama</h2>

<p>Smart Event Campus</p>

</div>

<div class="card-body">

<form method="POST">

<label class="form-label">
Username
</label>

<div class="input-group mb-3">

<span class="input-group-text">

<i class="bi bi-person-fill"></i>

</span>

<input
type="text"
name="username"
class="form-control"
placeholder="Masukkan Username"
required>

</div>

<label class="form-label">
Password
</label>

<div class="input-group mb-3">

<span class="input-group-text">

<i class="bi bi-lock-fill"></i>

</span>

<input
type="password"
id="password"
name="password"
class="form-control"
placeholder="Masukkan Password"
required>

<button
class="btn btn-outline-secondary"
type="button"
onclick="lihatPassword()">

<i class="bi bi-eye"></i>

</button>

</div>

<div class="form-check mb-3">

<input
class="form-check-input"
type="checkbox">

<label class="form-check-label">

Ingat Saya

</label>

</div>

<button
type="submit"
name="login"
class="btn btn-success w-100">

<i class="bi bi-box-arrow-in-right"></i>

Masuk

</button>

<div class="text-center mt-4">

Belum punya akun?

<a href="register.php">

Daftar di sini

</a>

</div>

</form>

</div>

</div>

<div class="text-center mt-4 text-white">

© 2026 Smart Event Campus

<br>

Universitas Potensi Utama

</div>

</div>

</div>

</div>

<script>

function lihatPassword(){

var x=document.getElementById("password");

if(x.type==="password"){

x.type="text";

}else{

x.type="password";

}

}

</script>

</body>
</html>