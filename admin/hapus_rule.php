<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include '../koneksi.php';

$id = $_GET['id'];

mysqli_query(
    $koneksi,
    "DELETE FROM rule_diagnosa
    WHERE id_rule='$id'"
);

header("Location: rule.php");
exit;