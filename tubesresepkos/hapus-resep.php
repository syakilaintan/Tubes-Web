<?php

include "config.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM resep WHERE id='$id'");

$row = mysqli_fetch_assoc($data);

unlink("assets/upload/".$row['foto']);

mysqli_query($conn,"DELETE FROM resep WHERE id='$id'");

echo "<script>

alert('Resep berhasil dihapus');

document.location='tabel-resep.php';

</script>";

?>