<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include '../koneksi.php';

if(isset($_POST['simpan'])){

    $kode = $_POST['kode_kerusakan'];
    $nama = $_POST['nama_kerusakan'];
    $solusi = $_POST['solusi'];

    mysqli_query(
        $koneksi,
        "INSERT INTO kerusakan
        (kode_kerusakan,nama_kerusakan,solusi)
        VALUES
        ('$kode','$nama','$solusi')"
    );

    header("Location: kerusakan.php");
}

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM kerusakan"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kerusakan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h3>Data Kerusakan</h3>

    <a href="dashboard.php"
       class="btn btn-secondary mb-3">
       Kembali
    </a>

    <div class="card mb-3">

        <div class="card-header">
            Tambah Kerusakan
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label>Kode Kerusakan</label>
                    <input type="text"
                           name="kode_kerusakan"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Nama Kerusakan</label>
                    <input type="text"
                           name="nama_kerusakan"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Solusi</label>
                    <textarea
                        name="solusi"
                        class="form-control"
                        rows="4"
                        required></textarea>
                </div>

                <button
                    type="submit"
                    name="simpan"
                    class="btn btn-primary">
                    Simpan
                </button>

            </form>

        </div>

    </div>

    <table class="table table-bordered">

        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Kerusakan</th>
            <th>Solusi</th>
            <th width="200">Aksi</th>
        </tr>

        <?php
        $no = 1;

        while($k = mysqli_fetch_assoc($data)){
        ?>

        <tr>

            <td><?= $no++; ?></td>
            <td><?= $k['kode_kerusakan']; ?></td>
            <td><?= $k['nama_kerusakan']; ?></td>
            <td><?= $k['solusi']; ?></td>

            <td>

    <a href="edit_kerusakan.php?id=<?= $k['id_kerusakan']; ?>"
       class="btn btn-warning btn-sm">
       Edit
    </a>

    <a href="hapus_kerusakan.php?id=<?= $k['id_kerusakan']; ?>"
       class="btn btn-danger btn-sm"
       onclick="return confirm('Yakin ingin menghapus data?')">
       Hapus
    </a>

</td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>