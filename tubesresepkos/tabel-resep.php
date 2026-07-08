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


$cari = "";

if(isset($_GET['cari'])){

    $cari = mysqli_real_escape_string($conn,$_GET['cari']);

    $query = mysqli_query($conn,"
        SELECT *
        FROM resep
        WHERE nama_resep LIKE '%$cari%'
        ORDER BY created_at DESC
    ");

}else{

    $query = mysqli_query($conn,"
        SELECT *
        FROM resep
        ORDER BY created_at DESC
    ");

}

$total = mysqli_num_rows($query);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Data Resep</title>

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

<h2>Data Resep Makanan Anak Kos</h2>

<br>

<form method="GET" style="display:flex;gap:10px;margin-bottom:20px;">

<input
type="text"
name="cari"
placeholder="🔍 Cari nama resep..."
value="<?= htmlspecialchars($cari); ?>"
style="flex:1;">

<button type="submit">

Cari

</button>

<a href="tabel-resep.php" class="btn-tambah">

Reset

</a>

</form>

<?php if($cari!=""){ ?>

<p>

Hasil pencarian

<b><?= htmlspecialchars($cari); ?></b>

|

Ditemukan

<b><?= $total ?></b>

resep

</p>

<br>

<?php } ?>

<table>

<tr>

<th>No</th>

<th>Foto</th>

<th>Nama Resep</th>

<th>Kategori</th>

<th>Estimasi</th>

<th>Aksi</th>

</tr>

<?php

if($total>0){

$no=1;

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $no++; ?></td>

<td>

<img src="assets/upload/<?= $row['foto']; ?>" width="120">

</td>

<td>

<b><?= $row['nama_resep']; ?></b>

</td>

<td>

<?= $row['kategori']; ?>

</td>

<td>

Rp <?= number_format($row['estimasi_biaya'],0,',','.'); ?>

</td>

<td>

<a
href="detail-resep.php?id=<?= $row['id']; ?>"
class="edit">

Detail

</a>

|

<a
href="edit-resep.php?id=<?= $row['id']; ?>"
class="edit">

Edit

</a>

|

<a
href="hapus-resep.php?id=<?= $row['id']; ?>"
class="hapus"
onclick="return confirm('Yakin ingin menghapus resep ini?')">

Hapus

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="6" style="text-align:center;padding:20px;color:red;">

<b>Resep tidak ditemukan.</b>

</td>

</tr>

<?php } ?>

</table>

</section>

</div>

</body>

</html>