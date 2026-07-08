<?php

session_start();

session_unset();

session_destroy();

// Menghapus Cookie
setcookie("user","",time()-3600,"/");

echo "<script>

alert('Anda berhasil logout');

document.location='login.php';

</script>";

?>