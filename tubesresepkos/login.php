<?php
session_start();

if(isset($_SESSION['username'])){
    header("Location:dashboard.php");
    exit();
}

// Cek Cookie
$cookie = "";
$cookieAktif = false;

if(isset($_COOKIE['user'])){

    $cookie = $_COOKIE['user'];
    $cookieAktif = true;

}else{

    $cookie = "Cookie telah berakhir";

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:linear-gradient(135deg,#4CAF50,#81C784);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.card{
    width:100%;
    max-width:420px;
    border:none;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,.3);
}

.card-header{
    background:#2E7D32;
    color:white;
    text-align:center;
    padding:20px;
    border-radius:20px 20px 0 0 !important;
}

.card-header h2{
    margin:0;
    font-weight:bold;
}

.card-body{
    padding:30px;
}

.form-control{
    border-radius:10px;
    padding:10px 12px;
}

.btn-login{
    width:100%;
    background:#2E7D32;
    color:white;
    border-radius:10px;
    padding:10px;
    font-weight:bold;
}

.btn-login:hover{
    background:#1B5E20;
    color:white;
}

.logo{
    font-size:55px;
    text-align:center;
    margin-bottom:10px;
}

.footer{
    text-align:center;
    margin-top:20px;
    color:#777;
    font-size:14px;
}

/* Responsive HP */
@media (max-width:768px){

body{
    padding:15px;
}

.card{
    max-width:350px;
    border-radius:16px;
}

.card-header{
    padding:16px;
}

.card-header h2{
    font-size:22px;
}

.card-body{
    padding:20px;
}

.logo{
    font-size:45px;
    margin-bottom:8px;
}

.form-control{
    padding:8px 10px;
    font-size:14px;
}

.btn-login{
    padding:9px;
    font-size:15px;
}

.alert{
    padding:10px;
    font-size:13px;
}

.footer{
    margin-top:15px;
    font-size:12px;
}

}

</style>

</head>

<body>

<div class="card">

<div class="card-header">

<div class="logo">🍜</div>

<h2>Login Admin</h2>

<p class="mb-0">
Website Resep Makanan Anak Kos
</p>

</div>

<div class="card-body">

<?php if($cookieAktif){ ?>

<div class="alert alert-success">

<b>Selamat datang kembali, <?= htmlspecialchars($cookie); ?></b>

<br>

<small>Cookie akan berakhir dalam 1 menit.</small>

</div>

<?php }else{ ?>

<div class="alert alert-warning">

<?= $cookie; ?>

</div>

<?php } ?>

<form action="ceklogin.php" method="POST">

<div class="mb-3">

<label class="form-label">
Username
</label>

<input
type="text"
name="username"
class="form-control"
placeholder="Masukkan Username"
required>

</div>

<div class="mb-3">

<label class="form-label">
Password
</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Masukkan Password"
required>

</div>

<button class="btn btn-login">

Login

</button>

</form>

<div class="footer">

© 2026 Website Resep Makanan Anak Kos

</div>

</div>

</div>

</body>

</html>