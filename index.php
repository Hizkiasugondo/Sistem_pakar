<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pakar Troubleshooting Jaringan</title>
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
            flex-direction: column;
            justify-content: space-between;
        }
        .header-nav {
            padding: 20px 0;
        }
        .welcome-card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        .card-hero {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            color: white;
            padding: 40px 20px;
        }
        .btn-start {
            padding: 16px 40px;
            font-size: 1.15rem;
            font-weight: 700;
            border-radius: 16px;
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2);
            transition: all 0.3s ease;
        }
        .btn-start:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(16, 185, 129, 0.3);
        }
        .btn-admin {
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .btn-admin:hover {
            background-color: #374151;
            color: #ffffff !important;
        }
    </style>
</head>
<body>

<header class="header-nav">
    <div class="container">
        <div class="text-end">
            <a href="admin/login.php" class="btn btn-outline-dark btn-admin px-3 py-2">
                🔒 Login Admin
            </a>
        </div>
    </div>
</header>

<main class="container my-auto">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-7 text-center">
            
            <div class="card welcome-card">
                <div class="card-hero">
                    <span class="fs-1 d-block mb-3">💻</span>
                    <h2 class="fw-bold mb-2">Sistem Pakar Troubleshooting</h2>
                    <h4 class="fw-light mb-0">Jaringan LAN & WiFi</h4>
                </div>
                
                <div class="card-body p-5">
                    <h5 class="fw-bold text-dark mb-3">Selamat Datang di Sistem Diagnosa Cerdas</h5>
                    <p class="text-muted fs-6 mb-5">
                        Sistem ini dirancang untuk mendiagnosa berbagai macam kerusakan dan permasalahan pada jaringan LAN dan WiFi Anda secara instan menggunakan metode <strong>Forward Chaining</strong>.
                    </p>
                    
                    <a href="chatbot.php?n=1" class="btn btn-success btn-lg btn-start px-5 py-3">
                        🤖 Mulai Konsultasi Sekarang
                    </a>
                </div>
            </div>

        </div>
    </div>
</main>

<footer class="py-4 text-center text-muted" style="font-size: 0.85rem;">
    <div class="container">
        &copy; <?= date('Y'); ?> Sistem Pakar Troubleshooting Jaringan.
    </div>
</footer>

</body>
</html>