<?php
session_start();

if(empty($_SESSION['username'])){
    header("Location:login.php");
    exit;
}

include "config.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM resep WHERE id='$id'");

if(mysqli_num_rows($data)==0){
    echo "<script>
            alert('Data tidak ditemukan');
            document.location='tabel-resep.php';
          </script>";
    exit;
}

$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Detail Resep</title>

<link rel="stylesheet" href="assets/css/style.css">

<style>

.detail-card{

    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.15);

}

.detail-card img{

    display:block;
    margin:auto;
    border-radius:10px;
}

.info{

    margin-top:20px;
    line-height:35px;
}

.info h3{

    color:#2E7D32;
    margin-bottom:10px;
}

.kembali{

    display:inline-block;
    margin-top:20px;
    background:#2E7D32;
    color:white;
    padding:10px 20px;
    text-decoration:none;
    border-radius:5px;

}

.kembali:hover{

    background:#1B5E20;

}

</style>

</head>

<body>

<header>

<h1>Website Resep Makanan Anak Kos</h1>

</header>

<div class="container">

<aside class="sidebar">

<h3>MENU</h3>

<ul>

<li><a href="dashboard.php">Dashboard</a></li>

<li><a href="tabel-resep.php">Data Resep</a></li>

<li><a href="tambah-resep.php">Tambah Resep</a></li>

<li><a href="index.php" target="_blank">Lihat Website</a></li>

<li><a href="logout.php">Logout</a></li>

</ul>

</aside>

<section class="content">

<h2>Detail Resep</h2>

<div class="detail-card">

<img src="assets/upload/<?= $row['foto']; ?>" width="350">

<div class="info">

<h2><?= $row['nama_resep']; ?></h2>

<hr>

<p>

<b>Kategori :</b>

<?= $row['kategori']; ?>

</p>

<p>

<b>Estimasi Biaya :</b>

Rp <?= number_format($row['estimasi_biaya'],0,',','.'); ?>

</p>

<p>

<b>Tanggal Ditambahkan :</b>

<?= date('d F Y',strtotime($row['created_at'])); ?>

</p>

<hr>

<h3>Bahan-bahan</h3>

<p>

<?= nl2br($row['bahan']); ?>

</p>

<hr>

<h3>Cara Memasak</h3>

<p>

<?= nl2br($row['cara_memasak']); ?>

</p>

<a href="tabel-resep.php" class="kembali">

← Kembali

</a>

</div>

</div>

</section>

</div>

</body>

</html>