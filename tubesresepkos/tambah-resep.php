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
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Tambah Resep</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<header>

Website Resep Makanan Anak Kos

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

<h2>Tambah Resep Baru</h2>

<form action="simpan-resep.php" method="POST" enctype="multipart/form-data">

<label>Foto Resep</label>

<input type="file" name="foto" accept="image/*" required>

<label>Nama Resep</label>

<input
type="text"
name="nama_resep"
placeholder="Contoh : Mie Goreng Telur"
required>

<label>Kategori</label>

<select
name="kategori"
required
style="width:100%;padding:12px;border:1px solid #ccc;border-radius:5px;">

<option value="">-- Pilih Kategori --</option>

<option value="Mie">Mie</option>

<option value="Nasi">Nasi</option>

<option value="Minuman">Minuman</option>

<option value="Camilan">Camilan</option>

<option value="Dessert">Dessert</option>

</select>

<label>Estimasi Biaya (Rp)</label>

<input
type="number"
name="estimasi_biaya"
placeholder="Contoh : 12000"
required>

<label>Bahan-bahan</label>

<textarea
name="bahan"
rows="7"
placeholder="Masukkan daftar bahan..."
required></textarea>

<label>Cara Memasak</label>

<textarea
name="cara_memasak"
rows="10"
placeholder="Masukkan langkah-langkah memasak..."
required></textarea>

<br><br>

<button type="submit">

Simpan Resep

</button>

</form>

</section>

</div>

</body>

</html>