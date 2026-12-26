<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">

    <div class="container">

        <span class="navbar-brand">
            Dashboard Admin
        </span>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>

    </div>

</nav>

<div class="container mt-4">

    <div class="alert alert-success">
        Selamat Datang,
        <b><?= $_SESSION['username']; ?></b>
    </div>

    <div class="row">

        <div class="col-md-4">

            <div class="card">

                <div class="card-body text-center">

                    <h5>Data Gejala</h5>

                    <a href="gejala.php"
                       class="btn btn-primary">
                        Kelola
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card">

                <div class="card-body text-center">

                    <h5>Data Kerusakan</h5>

                    <a href="kerusakan.php"
                       class="btn btn-success">
                        Kelola
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card">

                <div class="card-body text-center">

                    <h5>Data Rule</h5>

                    <a href="rule.php"
                       class="btn btn-warning">
                        Kelola
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>