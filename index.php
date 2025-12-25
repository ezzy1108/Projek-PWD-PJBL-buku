<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu - Form Kontak</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-content">
                <i class="fas fa-book-open"></i>
                <h1>Buku Tamu Digital</h1>
                <p>Silakan tinggalkan pesan Anda</p>
            </div>
        </div>

        <div class="form-container">
            <form action="proses.php" method="post" class="contact-form">
                <div class="form-group">
                    <label for="nama">
                        <i class="fas fa-user"></i>
                        Nama Lengkap
                    </label>
                    <input type="text" id="nama" name="nama" required placeholder="Masukkan nama lengkap Anda">
                </div>

                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i>
                        Email
                    </label>
                    <input type="email" id="email" name="email" required placeholder="contoh@email.com">
                </div>

                <div class="form-group">
                    <label for="telepon">
                        <i class="fas fa-phone"></i>
                        Nomor Telepon
                    </label>
                    <input type="tel" id="telepon" name="telepon" placeholder="08xxxxxxxxxx">
                </div>

                <div class="form-group">
                    <label for="pesan">
                        <i class="fas fa-comment-dots"></i>
                        Pesan
                    </label>
                    <textarea id="pesan" name="pesan" rows="5" required placeholder="Tulis pesan Anda di sini..."></textarea>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i>
                    Kirim Pesan
                </button>
            </form>
        </div>

        <div class="footer">
            <p>&copy; 2024 Buku Tamu Digital. Dibuat dengan <i class="fas fa-heart"></i></p>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>