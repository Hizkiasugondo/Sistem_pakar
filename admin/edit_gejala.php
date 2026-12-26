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
    "SELECT * FROM gejala
     WHERE id_gejala='$id'"
);

$g = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $kode = $_POST['kode_gejala'];
    $nama = $_POST['nama_gejala'];

    mysqli_query(
        $koneksi,
        "UPDATE gejala
         SET kode_gejala='$kode',
             nama_gejala='$nama'
         WHERE id_gejala='$id'"
    );

    header("Location: gejala.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Gejala</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h3>Edit Gejala</h3>

    <form method="POST">

        <div class="mb-3">
            <label>Kode Gejala</label>
            <input type="text"
                   name="kode_gejala"
                   value="<?= $g['kode_gejala']; ?>"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label>Nama Gejala</label>
            <input type="text"
                   name="nama_gejala"
                   value="<?= $g['nama_gejala']; ?>"
                   class="form-control"
                   required>
        </div>

        <button
            type="submit"
            name="update"
            class="btn btn-success">
            Update
        </button>

        <a href="gejala.php"
           class="btn btn-secondary">
           Kembali
        </a>

    </form>

</div>

</body>
</html>