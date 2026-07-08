<?php
include "config.php";

if(!isset($_GET['id'])){
    header("Location: home.php");
    exit();
}

$id = intval($_GET['id']);

$query = mysqli_query($conn,"SELECT * FROM resep WHERE id='$id'");

if(mysqli_num_rows($query)==0){
    header("Location: home.php");
    exit();
}

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title><?= $data['nama_resep']; ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f5f5;
}

img{
    width:100%;
    height:420px;
    object-fit:cover;
    border-radius:15px;
}

.card{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.15);
}

</style>

</head>

<body>

<nav class="navbar navbar-dark bg-success">

<div class="container">

<a href="home.php" class="navbar-brand">

🍜 Resep Anak Kos

</a>

</div>

</nav>

<div class="container my-5">

<div class="card p-4">

<div class="row">

<div class="col-md-6">

<img src="assets/upload/<?= $data['foto']; ?>">

</div>

<div class="col-md-6">

<h2><?= $data['nama_resep']; ?></h2>

<br>

<span class="badge bg-success">

<?= $data['kategori']; ?>

</span>

<span class="badge bg-warning text-dark">

Rp <?= number_format($data['estimasi_biaya'],0,',','.'); ?>

</span>

<hr>

<h4>Bahan-bahan</h4>

<p><?= nl2br($data['bahan']); ?></p>

<hr>

<h4>Cara Memasak</h4>

<p><?= nl2br($data['cara_memasak']); ?></p>

<br>

<a href="index.php" class="btn btn-success">

← Kembali

</a>

</div>

</div>

</div>

</div>

</body>
</html>