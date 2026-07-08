<?php
include "config.php";

// Search
$cari = isset($_GET['cari']) ? mysqli_real_escape_string($conn,$_GET['cari']) : "";

// Filter kategori
$kategori = isset($_GET['kategori']) ? mysqli_real_escape_string($conn,$_GET['kategori']) : "";

// Query dasar
$sql = "SELECT * FROM resep WHERE 1=1";

if($cari!=""){
    $sql .= " AND nama_resep LIKE '%$cari%'";
}

if($kategori!=""){
    $sql .= " AND kategori='$kategori'";
}

$sql .= " ORDER BY created_at DESC";

$data = mysqli_query($conn,$sql);

// Statistik
$totalResep = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM resep"));
$totalKategori = mysqli_num_rows(mysqli_query($conn,"SELECT DISTINCT kategori FROM resep"));
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Website Resep Makanan Anak Kos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{

background:#f5f7fa;

}

/* Navbar */

.navbar{

box-shadow:0 2px 10px rgba(0,0,0,.1);

}

/* Hero */

.hero{

background:linear-gradient(135deg,#2E7D32,#4CAF50);

color:white;

padding:80px 20px;

border-radius:0 0 40px 40px;

}

.hero h1{

font-size:50px;

font-weight:bold;

}

.hero p{

font-size:20px;

margin-top:15px;

}

/* Search */

.search-box{

background:white;

margin-top:-40px;

border-radius:15px;

padding:25px;

box-shadow:0 5px 20px rgba(0,0,0,.15);

}

/* Statistik */

.stat-card{

border:none;

border-radius:15px;

transition:.3s;

box-shadow:0 5px 15px rgba(0,0,0,.1);

}

.stat-card:hover{

transform:translateY(-5px);

}

.stat-icon{

font-size:40px;

color:#2E7D32;

}

/* Section */

.section-title{

font-weight:bold;

margin-top:50px;

margin-bottom:25px;

}

/* Footer */

footer{

margin-top:80px;

padding:30px;

background:#2E7D32;

color:white;

text-align:center;

}

.recipe-card{
    transition:.3s;
    overflow:hidden;
    border-radius:18px;
}

.recipe-card:hover{
    transform:translateY(-5px);
    box-shadow:0 10px 25px rgba(0,0,0,.15)!important;
}

.recipe-card img{
    width:100%;
    aspect-ratio:1/1;
    object-fit:cover;
    transition:.3s;
}

.recipe-card:hover img{
    transform:scale(1.05);
}

.badge{
    font-size:12px;
    padding:6px 12px;
    border-radius:20px;
}

.card-body{
    padding:15px;
}

.card-body h4{
    color:#2E7D32;
    font-size:20px;
    margin-bottom:10px;
    line-height:1.3;
}

.card-body p{
    margin-bottom:8px;
    font-size:14px;
}

.card-body hr{
    margin:12px 0;
}

.card-body .btn{
    border-radius:10px;
    padding:8px;
    font-size:14px;
}

/* RESPONSIVE */

@media (max-width:768px){

.hero{
    padding:45px 15px;
}

.hero h1{
    font-size:30px;
}

.hero p{
    font-size:16px;
}

.search-box{
    margin-top:-20px;
    padding:15px;
}

.section-title{
    font-size:24px;
    text-align:center;
}

.stat-icon{
    font-size:28px;
}

.stat-card h2{
    font-size:24px;
}

.recipe-card{
    border-radius:15px;
}

.recipe-card img{
    width:100%;
    aspect-ratio:1/1;
    object-fit:cover;
}

.card-body{
    padding:12px;
}

.card-body h4{
    font-size:18px;
}

.card-body p{
    font-size:13px;
}

.badge{
    font-size:11px;
}

.btn{
    font-size:13px;
    padding:7px;
}

footer{
    font-size:14px;
    padding:20px;
}

}

}
</style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark bg-success">

<div class="container">

<a class="navbar-brand fw-bold" href="#">

🍜 Resep Anak Kos

</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">

<a class="nav-link active" href="index.php">

Beranda

</a>

</li>

<li class="nav-item">

<a class="nav-link" href="login.php">

Login Admin

</a>

</li>

</ul>

</div>

</div>

</nav>

<!-- HERO -->

<section class="hero">

<div class="container text-center">

<h1>

Resep Makanan Anak Kos

</h1>

<p>

Masak Enak • Hemat • Praktis

</p>

</div>

</section>

<div class="container">

<!-- SEARCH -->

<div class="search-box">

<form method="GET">

<div class="row">

<div class="col-md-6 mb-3">

<input
type="text"
class="form-control form-control-lg"
name="cari"
placeholder="Cari resep..."
value="<?= htmlspecialchars($cari); ?>">

</div>

<div class="col-md-4 mb-3">

<select
name="kategori"
class="form-select form-select-lg">

<option value="">Semua Kategori</option>

<option value="Mie" <?=($kategori=="Mie")?"selected":"";?>>

Mie

</option>

<option value="Nasi" <?=($kategori=="Nasi")?"selected":"";?>>

Nasi

</option>

<option value="Minuman" <?=($kategori=="Minuman")?"selected":"";?>>

Minuman

</option>

<option value="Camilan" <?=($kategori=="Camilan")?"selected":"";?>>

Camilan

</option>

<option value="Dessert" <?=($kategori=="Dessert")?"selected":"";?>>

Dessert

</option>

</select>

</div>

<div class="col-md-2 d-grid">

<button class="btn btn-success btn-lg">

<i class="bi bi-search"></i>

Cari

</button>

</div>

</div>

</form>

</div>

<!-- STATISTIK -->

<div class="row mt-5">

<div class="col-md-6 mb-4">

<div class="card stat-card">

<div class="card-body text-center">

<div class="stat-icon">

<i class="bi bi-journal-richtext"></i>

</div>

<h2><?= $totalResep ?></h2>

<p>Total Resep</p>

</div>

</div>

</div>

<div class="col-md-6 mb-4">

<div class="card stat-card">

<div class="card-body text-center">

<div class="stat-icon">

<i class="bi bi-grid-fill"></i>

</div>

<h2><?= $totalKategori ?></h2>

<p>Kategori Resep</p>

</div>

</div>

</div>

</div>

<h2 class="section-title">

🍽 Daftar Resep

</h2>

<div class="row">

<?php

if(mysqli_num_rows($data) > 0){

while($row = mysqli_fetch_assoc($data)){

?>

<div class="col-lg-4 col-md-6 col-6 mb-3">

<div class="card shadow border-0 recipe-card">

<img
src="assets/upload/<?= $row['foto']; ?>"
class="card-img-top">

<div class="card-body">

<span class="badge bg-success mb-2">

<?= $row['kategori']; ?>

</span>

<h4 class="fw-bold">

<?= $row['nama_resep']; ?>

</h4>

<p class="text-muted">

<i class="bi bi-cash-stack text-success"></i>

Estimasi

<b>

Rp <?= number_format($row['estimasi_biaya'],0,',','.'); ?>

</b>

</p>

<p class="text-secondary">

<i class="bi bi-clock-history"></i>

<?= date('d M Y',strtotime($row['created_at'])); ?>

</p>

<hr>

<div class="d-grid">

<a
href="detail-home.php?id=<?= $row['id']; ?>"
class="btn btn-success">

<i class="bi bi-book"></i>

Lihat Detail

</a>

</div>

</div>

</div>

</div>

<?php

}

}else{

?>

<div class="col-12">

<div class="alert alert-warning text-center p-5">

<h4>

<i class="bi bi-search"></i>

Resep tidak ditemukan

</h4>

<p>

Silakan coba kata kunci lain.

</p>

</div>

</div>

<?php } ?>

</div>
</div>

<footer>

Copyright © 2026

<br>

Website Resep Makanan Anak Kos

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>