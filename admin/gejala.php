<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include '../koneksi.php';

// tambah data
if(isset($_POST['simpan'])){

    $kode = $_POST['kode_gejala'];
    $nama = $_POST['nama_gejala'];

    mysqli_query(
        $koneksi,
        "INSERT INTO gejala(kode_gejala,nama_gejala)
        VALUES('$kode','$nama')"
    );

    header("Location: gejala.php");
}

$data = mysqli_query($koneksi,"SELECT * FROM gejala");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Gejala</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h3>Data Gejala</h3>

    <a href="dashboard.php" class="btn btn-secondary mb-3">
        Kembali
    </a>

    <div class="card mb-3">

        <div class="card-header">
            Tambah Gejala
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label>Kode Gejala</label>
                    <input type="text"
                           name="kode_gejala"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Nama Gejala</label>
                    <input type="text"
                           name="nama_gejala"
                           class="form-control"
                           required>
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
    <th>Nama Gejala</th>
    <th width="200">Aksi</th>
</tr>

        <?php
        $no = 1;
        while($g = mysqli_fetch_assoc($data)){
        ?>

        <tr>
    <td><?= $no++; ?></td>
    <td><?= $g['kode_gejala']; ?></td>
    <td><?= $g['nama_gejala']; ?></td>

    <td>

        <a href="edit_gejala.php?id=<?= $g['id_gejala']; ?>"
           class="btn btn-warning btn-sm">
            Edit
        </a>

        <a href="hapus_gejala.php?id=<?= $g['id_gejala']; ?>"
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