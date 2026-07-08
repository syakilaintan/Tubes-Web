<?php
session_start();

if(empty($_SESSION['username'])){
    header("Location:login.php");
    exit();
}

// Session timeout 1 menit
$timeout = 60;

if(isset($_SESSION['last_activity'])){

    if((time()-$_SESSION['last_activity'])>$timeout){

        session_unset();
        session_destroy();

        header("Location:login.php");
        exit();
    }

}

// Update waktu aktivitas terakhir
$_SESSION['last_activity']=time();

include "config.php";


$username = $_SESSION['username'];

include "config.php";

// Total resep
$total_resep = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM resep"));

// Total kategori yang digunakan
$data_kategori = mysqli_query($conn,"SELECT COUNT(DISTINCT kategori) AS total FROM resep");
$kategori = mysqli_fetch_assoc($data_kategori);

// Rata-rata estimasi biaya
$data_biaya = mysqli_query($conn,"SELECT AVG(estimasi_biaya) AS rata FROM resep");
$biaya = mysqli_fetch_assoc($data_biaya);

// 5 resep terbaru
$terbaru = mysqli_query($conn,"
SELECT *
FROM resep
ORDER BY created_at DESC
LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Dashboard</title>

<link rel="stylesheet" href="assets/css/style.css">

<style>

.dashboard{
display:flex;
gap:20px;
flex-wrap:wrap;
margin-top:20px;
}

.card{
width:250px;
padding:20px;
background:white;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,.15);
}

.card h3{
color:#555;
margin-bottom:10px;
}

.card h1{
color:#2E7D32;
}

.info-box{

margin-top:30px;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,.15);

}

.info-box table{

margin-top:15px;

}

.lihat{

display:inline-block;
margin-top:20px;
padding:10px 20px;
background:#1976D2;
color:white;
text-decoration:none;
border-radius:5px;

}

.lihat:hover{

background:#0D47A1;

}

</style>

</head>

<body>

<header>

Website Resep Makanan Anak Kos

</header>

<div class="container">

<div class="sidebar">

<h3>MENU</h3>

<ul>

<li><a href="dashboard.php">Dashboard</a></li>

<li><a href="tabel-resep.php">Data Resep</a></li>

<li><a href="tambah-resep.php">Tambah Resep</a></li>

<li><a href="index.php" target="_blank">Lihat Website</a></li>

<li><a href="logout.php">Logout</a></li>

</ul>

</div>

<div class="content">

<h2>Dashboard Admin</h2>

<p>

Selamat datang,

<b><?= $username ?></b>

👋

</p>

<div class="dashboard">

<div class="card">

<h3>🍜 Total Resep</h3>

<h1><?= $total_resep ?></h1>

</div>

<div class="card">

<h3>📂 Total Kategori</h3>

<h1><?= $kategori['total']; ?></h1>

</div>

<div class="card">

<h3>💰 Rata-rata Biaya</h3>

<h1>

Rp <?= number_format($biaya['rata'],0,',','.'); ?>

</h1>

</div>

</div>

<div class="info-box">

<h3>🆕 5 Resep Terbaru</h3>

<table>

<tr>

<th>No</th>

<th>Nama Resep</th>

<th>Kategori</th>

<th>Estimasi</th>

</tr>

<?php

$no=1;

while($r=mysqli_fetch_assoc($terbaru)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $r['nama_resep']; ?></td>

<td><?= $r['kategori']; ?></td>

<td>

Rp <?= number_format($r['estimasi_biaya'],0,',','.'); ?>

</td>

</tr>

<?php } ?>

</table>

<a href="index.php" target="_blank" class="lihat">

🌐 Lihat Website Pengunjung

</a>

</div>

</div>

</div>

</body>

</html>