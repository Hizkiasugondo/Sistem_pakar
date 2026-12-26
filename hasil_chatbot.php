<?php
session_start();
include 'koneksi.php';

// Cek apakah ada jawaban
if (empty($_SESSION['jawaban'])) {
    echo "
    <div style='font-family: sans-serif; text-align: center; margin-top: 50px;'>
        <h3>Tidak ada gejala yang dipilih.</h3>
        <a href='chatbot.php?n=1' style='display: inline-block; padding: 10px 20px; background: #3b82f6; color: white; text-decoration: none; border-radius: 8px;'>Kembali</a>
    </div>
    ";
    exit;
}

// Gabungkan ID gejala
$ids = implode(",", $_SESSION['jawaban']);

// Cari kerusakan dengan persentase kecocokan terbanyak
$query = mysqli_query(
    $koneksi,
    "SELECT 
        k.nama_kerusakan, 
        k.solusi, 
        COUNT(r.id_gejala) AS cocok,
        (SELECT COUNT(*) FROM rule_diagnosa WHERE id_kerusakan = k.id_kerusakan) AS total_rule,
        (COUNT(r.id_gejala) / (SELECT COUNT(*) FROM rule_diagnosa WHERE id_kerusakan = k.id_kerusakan) * 100) AS persentase
     FROM rule_diagnosa r
     JOIN kerusakan k ON r.id_kerusakan = k.id_kerusakan
     WHERE r.id_gejala IN ($ids)
     GROUP BY k.id_kerusakan
     ORDER BY persentase DESC, cocok DESC
     LIMIT 1"
);

$hasil = mysqli_fetch_assoc($query);

// Hapus session setelah selesai
unset($_SESSION['jawaban']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Diagnosa</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .result-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            overflow: hidden;
        }
        .card-header-custom {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 24px;
            border-bottom: none;
        }
        .btn-action {
            padding: 12px 24px;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.2s ease;
        }
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .solusi-box {
            background-color: #fffbeb;
            border-left: 5px solid #f59e0b;
            border-radius: 8px;
            padding: 20px;
            color: #78350f;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            
            <div class="card result-card shadow">
                <div class="card-header-custom text-center">
                    <h4 class="mb-0 fw-bold">🤖 Hasil Diagnosa Jaringan</h4>
                </div>
                
                <div class="card-body p-4">
                    <?php if ($hasil) { ?>
                        
                        <div class="alert alert-info border-0 rounded-4 p-4 mb-4" style="background-color: #ecfdf5; border-left: 5px solid #10b981 !important; color: #065f46;">
                            <h5 class="fw-bold mb-2">Kerusakan Terdeteksi:</h5>
                            <h3 class="fw-bold mb-0 text-success"><?= $hasil['nama_kerusakan']; ?> <span class="badge bg-success fs-6 ms-2" style="vertical-align: middle;"><?= round($hasil['persentase'], 2); ?>% Cocok</span></h3>
                        </div>
                        
                        <div class="solusi-box mb-4">
                            <h5 class="fw-bold mb-3">🛠️ Solusi Penanganan:</h5>
                            <p class="mb-0 lh-lg" style="white-space: pre-line;"><?= $hasil['solusi']; ?></p>
                        </div>
                        
                    <?php } else { ?>
                        
                        <div class="alert alert-danger border-0 rounded-4 p-4 mb-4" style="background-color: #fef2f2; border-left: 5px solid #ef4444 !important; color: #991b1b;">
                            <h5 class="fw-bold mb-0">Kerusakan tidak dapat diidentifikasi berdasarkan gejala yang Anda masukkan.</h5>
                        </div>
                        
                    <?php } ?>
                    
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center mt-4">
                        <a href="chatbot.php?n=1" class="btn btn-primary btn-action flex-fill">
                            🔄 Konsultasi Lagi
                        </a>
                        <a href="index.php" class="btn btn-secondary btn-action flex-fill">
                            🏠 Beranda
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>