<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include '../koneksi.php';

/* SIMPAN RULE */

if(isset($_POST['simpan'])){

    $id_gejala = $_POST['id_gejala'];
    $id_kerusakan = $_POST['id_kerusakan'];

    mysqli_query(
        $koneksi,
        "INSERT INTO rule_diagnosa
        (id_gejala,id_kerusakan)
        VALUES
        ('$id_gejala','$id_kerusakan')"
    );

    header("Location: rule.php");
    exit;
}

/* DATA GEJALA */

$gejala = mysqli_query(
    $koneksi,
    "SELECT * FROM gejala ORDER BY kode_gejala ASC"
);

/* DATA KERUSAKAN */

$kerusakan = mysqli_query(
    $koneksi,
    "SELECT * FROM kerusakan ORDER BY kode_kerusakan ASC"
);

/* DATA RULE */

$data = mysqli_query(
    $koneksi,
    "SELECT
        r.id_rule,
        g.kode_gejala,
        g.nama_gejala,
        k.kode_kerusakan,
        k.nama_kerusakan

    FROM rule_diagnosa r

    JOIN gejala g
    ON r.id_gejala = g.id_gejala

    JOIN kerusakan k
    ON r.id_kerusakan = k.id_kerusakan

    ORDER BY r.id_rule DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Data Rule Diagnosa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container mt-4">

    <h3>Data Rule Diagnosa</h3>

    <a href="dashboard.php"
       class="btn btn-secondary mb-3">
       Kembali
    </a>

    <div class="card shadow mb-4">

        <div class="card-header bg-primary text-white">
            Tambah Rule
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Pilih Gejala
                    </label>

                    <select
                        name="id_gejala"
                        class="form-control"
                        required>

                        <option value="">
                            -- Pilih Gejala --
                        </option>

                        <?php while($g = mysqli_fetch_assoc($gejala)){ ?>

                            <option value="<?= $g['id_gejala']; ?>">

                                <?= $g['kode_gejala']; ?>
                                -
                                <?= $g['nama_gejala']; ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Pilih Kerusakan
                    </label>

                    <select
                        name="id_kerusakan"
                        class="form-control"
                        required>

                        <option value="">
                            -- Pilih Kerusakan --
                        </option>

                        <?php while($k = mysqli_fetch_assoc($kerusakan)){ ?>

                            <option value="<?= $k['id_kerusakan']; ?>">

                                <?= $k['kode_kerusakan']; ?>
                                -
                                <?= $k['nama_kerusakan']; ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <button
                    type="submit"
                    name="simpan"
                    class="btn btn-primary">

                    Simpan Rule

                </button>

            </form>

        </div>

    </div>

    <div class="card shadow">

        <div class="card-header bg-success text-white">

            Daftar Rule Diagnosa

        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead>

                <tr>

                    <th width="60">No</th>
                    <th>Gejala</th>
                    <th>Kerusakan</th>
                    <th width="120">Aksi</th>

                </tr>

                </thead>

                <tbody>

                <?php

                $no = 1;

                while($r = mysqli_fetch_assoc($data)){

                ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td>

                        <b><?= $r['kode_gejala']; ?></b>

                        <br>

                        <?= $r['nama_gejala']; ?>

                    </td>

                    <td>

                        <b><?= $r['kode_kerusakan']; ?></b>

                        <br>

                        <?= $r['nama_kerusakan']; ?>

                    </td>

                    <td>

                        <a
                           href="hapus_rule.php?id=<?= $r['id_rule']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus rule ini?')">

                           Hapus

                        </a>

                    </td>

                </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>