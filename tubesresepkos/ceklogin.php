<?php
session_start();

$user_input = isset($_POST['username']) ? trim($_POST['username']) : '';
$pass_input = isset($_POST['password']) ? trim($_POST['password']) : '';

$daftar_akun = [
    "admin" => "admin123"
];

if ($user_input == "" || $pass_input == "") {

    echo "<script>alert('Username dan Password belum diisi');</script>";
    echo "<meta http-equiv='refresh' content='0;url=login.php'>";

} else {

    if (array_key_exists($user_input, $daftar_akun)) {

        if ($daftar_akun[$user_input] === $pass_input) {

            // SESSION
            $_SESSION['username'] = $user_input;
            $_SESSION['last_activity'] = time();
            // COOKIE (berlaku 5 menit)
            $batas = time() + 60;
            setcookie("user",$user_input,time()+60,"/");

            header("Location:dashboard.php");
            exit();

        } else {

            echo "<script>alert('Password salah');</script>";
            echo "<meta http-equiv='refresh' content='0;url=login.php'>";

        }

    } else {

        echo "<script>alert('Username tidak terdaftar');</script>";
        echo "<meta http-equiv='refresh' content='0;url=login.php'>";

    }

}
?>