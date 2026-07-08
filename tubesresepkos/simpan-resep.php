<?php

include "config.php";

// Mengambil data dari form
$nama = $_POST['nama_resep'];
$kategori = $_POST['kategori'];
$estimasi = $_POST['estimasi_biaya'];
$bahan = $_POST['bahan'];
$cara = $_POST['cara_memasak'];

// Upload foto
$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

$folder = "assets/upload/";

// Pindahkan foto ke folder upload
move_uploaded_file($tmp, $folder . $foto);

// Simpan ke database
mysqli_query($conn, "INSERT INTO resep
(
    foto,
    nama_resep,
    kategori,
    estimasi_biaya,
    bahan,
    cara_memasak
)

VALUES
(
    '$foto',
    '$nama',
    '$kategori',
    '$estimasi',
    '$bahan',
    '$cara'
)");

echo "<script>

alert('Resep berhasil ditambahkan');

document.location='tabel-resep.php';

</script>";

?>