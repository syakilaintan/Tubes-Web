<?php

include "config.php";

// Mengambil data dari form
$id = $_POST['id'];
$nama = $_POST['nama_resep'];
$kategori = $_POST['kategori'];
$estimasi = $_POST['estimasi_biaya'];
$bahan = $_POST['bahan'];
$cara = $_POST['cara_memasak'];

$foto_lama = $_POST['foto_lama'];

// Cek apakah user mengganti foto
if($_FILES['foto']['name'] != ""){

    // Hapus foto lama jika ada
    if(file_exists("assets/upload/".$foto_lama)){
        unlink("assets/upload/".$foto_lama);
    }

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmp,"assets/upload/".$foto);

}else{

    $foto = $foto_lama;

}

// Update data ke database
mysqli_query($conn,"UPDATE resep SET

foto='$foto',

nama_resep='$nama',

kategori='$kategori',

estimasi_biaya='$estimasi',

bahan='$bahan',

cara_memasak='$cara'

WHERE id='$id'");

echo "<script>

alert('Resep berhasil diperbarui');

document.location='tabel-resep.php';

</script>";

?>