<?php
// Memulai session untuk menyimpan data sementara
session_start();

// Fungsi untuk sanitasi input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Fungsi untuk validasi email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Inisialisasi variabel
$nama = $email = $telepon = $pesan = "";
$errors = array();
$success = false;

// Memeriksa apakah form telah dikirim menggunakan metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Mengambil dan sanitasi data dari form
    if (isset($_POST['nama']) && !empty($_POST['nama'])) {
        $nama = sanitizeInput($_POST['nama']);
        if (strlen($nama) < 2) {
            $errors[] = "Nama harus minimal 2 karakter";
        }
    } else {
        $errors[] = "Nama wajib diisi";
    }

    if (isset($_POST['email']) && !empty($_POST['email'])) {
        $email = sanitizeInput($_POST['email']);
        if (!validateEmail($email)) {
            $errors[] = "Format email tidak valid";
        }
    } else {
        $errors[] = "Email wajib diisi";
    }

    if (isset($_POST['telepon'])) {
        $telepon = sanitizeInput($_POST['telepon']);
        if (!empty($telepon) && !preg_match("/^[0-9+\-\s()]+$/", $telepon)) {
            $errors[] = "Format nomor telepon tidak valid";
        }
    }

    if (isset($_POST['pesan']) && !empty($_POST['pesan'])) {
        $pesan = sanitizeInput($_POST['pesan']);
        if (strlen($pesan) < 10) {
            $errors[] = "Pesan harus minimal 10 karakter";
        }
    } else {
        $errors[] = "Pesan wajib diisi";
    }

    // Jika tidak ada error, proses data
    if (empty($errors)) {
        $success = true;
        
        // Simpan data ke file (simulasi database)
        $data = array(
            'timestamp' => date('Y-m-d H:i:s'),
            'nama' => $nama,
            'email' => $email,
            'telepon' => $telepon,
            'pesan' => $pesan
        );
        
        // Simpan ke file JSON
        $filename = 'data_buku_tamu.json';
        $existing_data = array();
        
        if (file_exists($filename)) {
            $existing_data = json_decode(file_get_contents($filename), true);
            if (!$existing_data) {
                $existing_data = array();
            }
        }
        
        $existing_data[] = $data;
        file_put_contents($filename, json_encode($existing_data, JSON_PRETTY_PRINT));
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pengiriman - Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-content">
                <i class="fas fa-book-open"></i>
                <h1>Hasil Pengiriman</h1>
            </div>
        </div>

        <div class="result-container">
            <?php if ($success): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i>
                    <h2>Pesan Berhasil Dikirim!</h2>
                    <p>Terima kasih atas pesan Anda. Berikut adalah ringkasan data yang telah dikirim:</p>
                </div>

                <div class="data-display">
                    <div class="data-item">
                        <span class="label"><i class="fas fa-user"></i> Nama:</span>
                        <span class="value"><?php echo $nama; ?></span>
                    </div>
                    
                    <div class="data-item">
                        <span class="label"><i class="fas fa-envelope"></i> Email:</span>
                        <span class="value"><?php echo $email; ?></span>
                    </div>
                    
                    <?php if (!empty($telepon)): ?>
                    <div class="data-item">
                        <span class="label"><i class="fas fa-phone"></i> Telepon:</span>
                        <span class="value"><?php echo $telepon; ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="data-item">
                        <span class="label"><i class="fas fa-comment-dots"></i> Pesan:</span>
                        <span class="value message-content"><?php echo nl2br($pesan); ?></span>
                    </div>
                    
                    <div class="data-item">
                        <span class="label"><i class="fas fa-clock"></i> Waktu Kirim:</span>
                        <span class="value"><?php echo date('d F Y, H:i:s'); ?></span>
                    </div>
                </div>

            <?php else: ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h2>Terjadi Kesalahan!</h2>
                    <p>Mohon perbaiki kesalahan berikut:</p>
                    <ul class="error-list">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="action-buttons">
                <a href="index.php" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Form
                </a>
                
                <?php if ($success): ?>
                <a href="lihat_data.php" class="btn btn-secondary">
                    <i class="fas fa-list"></i>
                    Lihat Semua Data
                </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="footer">
            <p>&copy; 2024 Buku Tamu Digital. Dibuat dengan <i class="fas fa-heart"></i></p>
        </div>
    </div>
</body>
</html>