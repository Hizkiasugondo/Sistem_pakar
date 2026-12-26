<?php

session_start();
include '../koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query(
    $koneksi,
    "SELECT *
     FROM admin
     WHERE username='$username'
     AND password='$password'"
);

if(mysqli_num_rows($query) > 0){

    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;

    header("Location: dashboard.php");
    exit;

}else{

    echo "
    <script>
    alert('Login Gagal');
    window.location='login.php';
    </script>
    ";
}
?>