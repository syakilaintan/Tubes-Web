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

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM resep WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Edit Resep</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<header>

<h1>Website Resep Makanan Anak Kos</h1>

</header>

<div class="container">

<aside class="sidebar">

<h3>MENU</h3>

<ul>

<li><a href="index.php">Dashboard</a></li>

<li><a href="tabel-resep.php">Data Resep</a></li>

<li><a href="tambah-resep.php">Tambah Resep</a></li>

<li><a href="home.php" target="_blank">Lihat Website</a></li>

<li><a href="logout.php">Logout</a></li>

</ul>

</aside>

<section class="content">

<h2>Edit Resep</h2>

<form action="update-resep.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $row['id']; ?>">

<input type="hidden" name="foto_lama" value="<?= $row['foto']; ?>">

<label>Foto Saat Ini</label>

<br>

<img src="assets/upload/<?= $row['foto']; ?>" width="180">

<br><br>

<label>Ganti Foto</label>

<input type="file" name="foto" accept="image/*">

<label>Nama Resep</label>

<input
type="text"
name="nama_resep"
value="<?= htmlspecialchars($row['nama_resep']); ?>"
required>

<label>Kategori</label>

<select
name="kategori"
required
style="width:100%;padding:12px;border:1px solid #ccc;border-radius:5px;">

<option value="Mie" <?= ($row['kategori']=="Mie") ? "selected" : ""; ?>>Mie</option>

<option value="Nasi" <?= ($row['kategori']=="Nasi") ? "selected" : ""; ?>>Nasi</option>

<option value="Minuman" <?= ($row['kategori']=="Minuman") ? "selected" : ""; ?>>Minuman</option>

<option value="Camilan" <?= ($row['kategori']=="Camilan") ? "selected" : ""; ?>>Camilan</option>

<option value="Dessert" <?= ($row['kategori']=="Dessert") ? "selected" : ""; ?>>Dessert</option>

</select>

<label>Estimasi Biaya (Rp)</label>

<input
type="number"
name="estimasi_biaya"
value="<?= $row['estimasi_biaya']; ?>"
required>

<label>Bahan-bahan</label>

<textarea
name="bahan"
rows="8"
required><?= htmlspecialchars($row['bahan']); ?></textarea>

<label>Cara Memasak</label>

<textarea
name="cara_memasak"
rows="10"
required><?= htmlspecialchars($row['cara_memasak']); ?></textarea>

<br><br>

<button type="submit">

Update Resep

</button>

</form>

</section>

</div>

</body>

</html>