<?php
session_start();
include "config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM event WHERE id='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $tanggal = $_POST['tanggal'];
    $lokasi = $_POST['lokasi'];

    mysqli_query($conn,"UPDATE event SET
        judul='$judul',
        kategori='$kategori',
        tanggal='$tanggal',
        lokasi='$lokasi'
        WHERE id='$id'
    ");

    echo "<script>
    alert('Data berhasil diupdate!');
    window.location='dashboard.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:linear-gradient(135deg,#36d1dc,#5b86e5);">

<div class="container">

<div class="row justify-content-center align-items-center" style="height:100vh;">

<div class="col-md-8">

<div class="card shadow-lg border-0 rounded-4">

<div class="card-header text-white text-center"
style="background:linear-gradient(90deg,#ff512f,#dd2476);">

<h2>✏️ Edit Event Kampus</h2>

</div>

<div class="card-body p-4">

<form method="POST">

<div class="mb-3">
<label class="form-label fw-bold">Judul Event</label>
<input type="text" name="judul" class="form-control"
value="<?= $d['judul']; ?>" required>
</div>

<div class="mb-3">
<label class="form-label fw-bold">Kategori</label>
<input type="text" name="kategori" class="form-control"
value="<?= $d['kategori']; ?>" required>
</div>

<div class="mb-3">
<label class="form-label fw-bold">Tanggal</label>
<input type="date" name="tanggal" class="form-control"
value="<?= $d['tanggal']; ?>" required>
</div>

<div class="mb-3">
<label class="form-label fw-bold">Lokasi</label>
<input type="text" name="lokasi" class="form-control"
value="<?= $d['lokasi']; ?>" required>
</div>

<div class="d-grid gap-2">

<button type="submit" name="update" class="btn btn-warning btn-lg">
💾 Update Event
</button>

<a href="dashboard.php" class="btn btn-secondary">
⬅️ Kembali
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