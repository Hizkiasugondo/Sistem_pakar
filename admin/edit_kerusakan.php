<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include '../koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM kerusakan
     WHERE id_kerusakan='$id'"
);

$k = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $kode = $_POST['kode_kerusakan'];
    $nama = $_POST['nama_kerusakan'];
    $solusi = $_POST['solusi'];

    mysqli_query(
        $koneksi,
        "UPDATE kerusakan
         SET
         kode_kerusakan='$kode',
         nama_kerusakan='$nama',
         solusi='$solusi'
         WHERE id_kerusakan='$id'"
    );

    header("Location: kerusakan.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kerusakan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h3>Edit Kerusakan</h3>

    <form method="POST">

        <div class="mb-3">
            <label>Kode Kerusakan</label>

            <input
                type="text"
                name="kode_kerusakan"
                value="<?= $k['kode_kerusakan']; ?>"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label>Nama Kerusakan</label>

            <input
                type="text"
                name="nama_kerusakan"
                value="<?= $k['nama_kerusakan']; ?>"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label>Solusi</label>

            <textarea
                name="solusi"
                rows="5"
                class="form-control"
                required><?= $k['solusi']; ?></textarea>
        </div>

        <button
            type="submit"
            name="update"
            class="btn btn-success">
            Update
        </button>

        <a href="kerusakan.php"
           class="btn btn-secondary">
           Kembali
        </a>

    </form>

</div>

</body>
</html>