<?php
session_start();
include 'koneksi.php';

// Ambil nomor urutan pertanyaan saat ini
$nomor = isset($_GET['n']) ? (int)$_GET['n'] : 1;

// Inisialisasi session jika di pertanyaan pertama
if ($nomor == 1) {
    $_SESSION['jawaban'] = [];
    $_SESSION['answered'] = [];
}

// Jika user mengirimkan jawaban
if (isset($_POST['nilai'])) {
    $id_gejala_posted = (int)$_POST['id_gejala'];
    
    // Masukkan ke daftar gejala yang sudah dijawab
    if (!in_array($id_gejala_posted, $_SESSION['answered'])) {
        $_SESSION['answered'][] = $id_gejala_posted;
    }
    
    // Jika jawabannya ya, masukkan ke daftar jawaban "ya"
    if ($_POST['nilai'] == "ya") {
        if (!in_array($id_gejala_posted, $_SESSION['jawaban'])) {
            $_SESSION['jawaban'][] = $id_gejala_posted;
        }
    }
    
    $nomor++;
    header("Location: chatbot.php?n=" . $nomor);
    exit;
}

// Hitung total gejala untuk progress bar
$total_query = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM gejala");
$total_data = mysqli_fetch_assoc($total_query);
$total_gejala = $total_data['total'] ?? 0;

// Ambil gejala berikutnya secara dinamis berdasarkan aturan
$gejala = null;
$answered_ids_str = !empty($_SESSION['answered']) ? implode(',', $_SESSION['answered']) : '';

if (empty($_SESSION['jawaban'])) {
    // Jika belum ada gejala yang "Ya", ambil gejala berikutnya sesuai urutan default yang belum dijawab
    $query_str = "SELECT * FROM gejala";
    if ($answered_ids_str != '') {
        $query_str .= " WHERE id_gejala NOT IN ($answered_ids_str)";
    }
    $query_str .= " ORDER BY urutan ASC LIMIT 1";
    $data = mysqli_query($koneksi, $query_str);
    $gejala = mysqli_fetch_assoc($data);
} else {
    // Jika sudah ada gejala yang "Ya", cari kandidat kerusakan yang mungkin
    $jawaban_ids_str = implode(',', $_SESSION['jawaban']);
    
    $q_kandidat = mysqli_query($koneksi, "SELECT DISTINCT id_kerusakan FROM rule_diagnosa WHERE id_gejala IN ($jawaban_ids_str)");
    $kandidat_ids = [];
    while ($row = mysqli_fetch_assoc($q_kandidat)) {
        $kandidat_ids[] = $row['id_kerusakan'];
    }
    
    if (!empty($kandidat_ids)) {
        $kandidat_ids_str = implode(',', $kandidat_ids);
        
        // Cari gejala yang termasuk dalam kandidat kerusakan tersebut dan belum dijawab
        $query_str = "SELECT DISTINCT g.* 
                      FROM rule_diagnosa r
                      JOIN gejala g ON r.id_gejala = g.id_gejala
                      WHERE r.id_kerusakan IN ($kandidat_ids_str)";
        if ($answered_ids_str != '') {
            $query_str .= " AND r.id_gejala NOT IN ($answered_ids_str)";
        }
        $query_str .= " ORDER BY g.urutan ASC LIMIT 1";
        
        $data = mysqli_query($koneksi, $query_str);
        $gejala = mysqli_fetch_assoc($data);
    }
}

// Jika pertanyaan sudah habis atau tidak ada gejala baru yang relevan
if (!$gejala) {
    header("Location: hasil_chatbot.php");
    exit;
}

// Hitung persentase progress berdasarkan jumlah gejala yang sudah dijawab
$total_answered = count($_SESSION['answered'] ?? []);
$progress = $total_gejala > 0 ? round(($total_answered / $total_gejala) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatbot Sistem Pakar</title>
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
        .chatbot-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        .card-header-custom {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            color: white;
            padding: 24px;
            border-bottom: none;
        }
        .bot-bubble {
            background-color: #f3f4f6;
            border-radius: 18px 18px 18px 2px;
            padding: 20px;
            margin-bottom: 25px;
            position: relative;
            border-left: 5px solid #3b82f6;
        }
        .btn-choice {
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.2s ease;
        }
        .btn-choice:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .progress {
            height: 8px;
            border-radius: 4px;
            background-color: #e5e7eb;
        }
        .progress-bar {
            background: linear-gradient(90deg, #3b82f6 0%, #4f46e5 100%);
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            
            <!-- Progress Bar Info -->
            <div class="d-flex justify-content-between align-items-center mb-2 px-2 text-muted" style="font-size: 0.85rem;">
                <span>Progres Diagnosa</span>
                <span>Pertanyaan <?= $nomor; ?> dari <?= $total_gejala; ?> (<?= $progress; ?>%)</span>
            </div>
            <div class="progress mb-4 shadow-sm">
                <div class="progress-bar progress-bar-striped progress-bar-animated" 
                     role="progressbar" 
                     style="width: <?= $progress; ?>%;" 
                     aria-valuenow="<?= $progress; ?>" 
                     aria-valuemin="0" 
                     aria-valuemax="100"></div>
            </div>

            <div class="card chatbot-card">
                <div class="card-header-custom text-center">
                    <h4 class="mb-0 fw-bold">🤖 Chatbot Troubleshooting Jaringan</h4>
                </div>
                
                <div class="card-body p-4">
                    <div class="bot-bubble">
                        <span class="text-primary fw-bold d-block mb-2">Bot :</span>
                        <p class="mb-3 fs-5 text-dark">
                            Apakah Anda mengalami gejala berikut?
                        </p>
                        <div class="p-3 bg-white rounded shadow-sm border">
                            <span class="badge bg-primary mb-2"><?= $gejala['kode_gejala']; ?></span>
                            <h5 class="mb-0 text-dark fw-semibold"><?= $gejala['nama_gejala']; ?></h5>
                        </div>
                    </div>
                    
                    <form method="POST" class="d-flex gap-3 justify-content-center mt-4">
                        <input type="hidden" name="id_gejala" value="<?= $gejala['id_gejala']; ?>">
                        
                        <button type="submit" name="nilai" value="ya" class="btn btn-success btn-choice flex-fill">
                            👍 Ya
                        </button>
                        
                        <button type="submit" name="nilai" value="tidak" class="btn btn-danger btn-choice flex-fill">
                            👎 Tidak
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>