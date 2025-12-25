<?php
// File untuk melihat semua data yang telah disimpan
$filename = 'data_buku_tamu.json';
$data = array();

if (file_exists($filename)) {
    $json_data = file_get_contents($filename);
    $data = json_decode($json_data, true);
    if (!$data) {
        $data = array();
    }
    // Urutkan data berdasarkan timestamp terbaru
    $data = array_reverse($data);
}

// Fungsi untuk format tanggal Indonesia
function formatTanggalIndonesia($timestamp) {
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    
    $date = new DateTime($timestamp);
    $hari = $date->format('d');
    $bulan_num = $date->format('n');
    $tahun = $date->format('Y');
    $jam = $date->format('H:i');
    
    return $hari . ' ' . $bulan[$bulan_num] . ' ' . $tahun . ' pukul ' . $jam;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku Tamu - Semua Pesan</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .data-list {
            display: grid;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .data-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 215, 0, 0.2);
            border-radius: 15px;
            padding: 25px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .data-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(255, 215, 0, 0.2);
            border-color: rgba(255, 215, 0, 0.4);
        }
        
        .data-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #ffd700, #ffed4e);
        }
        
        .card-header {
            display: flex;
            justify-content: between;
            align-items: flex-start;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .card-number {
            background: linear-gradient(135deg, #ffd700, #ffed4e);
            color: #1a1a1a;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .card-timestamp {
            color: #888888;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .card-content {
            display: grid;
            gap: 15px;
        }
        
        .card-field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .field-label {
            color: #ffd700;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .field-value {
            color: #ffffff;
            font-size: 1rem;
            padding-left: 25px;
            line-height: 1.5;
        }
        
        .field-value.message {
            background: rgba(255, 255, 255, 0.05);
            padding: 12px 15px;
            border-radius: 8px;
            border-left: 3px solid #ffd700;
            margin-left: 0;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #888888;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            display: block;
            color: #555555;
        }
        
        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: #cccccc;
        }
        
        .stats-bar {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #ffd700;
            display: block;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #cccccc;
        }
        
        .filter-bar {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .search-input {
            flex: 1;
            min-width: 250px;
            padding: 10px 15px;
            border: 2px solid rgba(255, 215, 0, 0.3);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #ffd700;
            background: rgba(255, 255, 255, 0.15);
        }
        
        @media (max-width: 768px) {
            .card-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .stats-bar {
                flex-direction: column;
                text-align: center;
            }
            
            .filter-bar {
                flex-direction: column;
                align-items: stretch;
            }
            
            .search-input {
                min-width: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-content">
                <i class="fas fa-database"></i>
                <h1>Data Buku Tamu</h1>
                <p>Semua pesan yang telah diterima</p>
            </div>
        </div>

        <div class="result-container">
            <?php if (!empty($data)): ?>
                <div class="stats-bar">
                    <div class="stat-item">
                        <span class="stat-number"><?php echo count($data); ?></span>
                        <span class="stat-label">Total Pesan</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo date('d'); ?></span>
                        <span class="stat-label">Hari Ini</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo date('m'); ?></span>
                        <span class="stat-label">Bulan Ini</span>
                    </div>
                </div>

                <div class="filter-bar">
                    <i class="fas fa-search" style="color: #ffd700;"></i>
                    <input type="text" class="search-input" id="searchInput" placeholder="Cari berdasarkan nama, email, atau pesan...">
                </div>

                <div class="data-list" id="dataList">
                    <?php foreach ($data as $index => $item): ?>
                        <div class="data-card" data-search="<?php echo strtolower($item['nama'] . ' ' . $item['email'] . ' ' . $item['pesan']); ?>">
                            <div class="card-header">
                                <div class="card-number">#<?php echo $index + 1; ?></div>
                                <div class="card-timestamp">
                                    <i class="fas fa-clock"></i>
                                    <?php echo formatTanggalIndonesia($item['timestamp']); ?>
                                </div>
                            </div>
                            
                            <div class="card-content">
                                <div class="card-field">
                                    <div class="field-label">
                                        <i class="fas fa-user"></i>
                                        Nama
                                    </div>
                                    <div class="field-value"><?php echo htmlspecialchars($item['nama']); ?></div>
                                </div>
                                
                                <div class="card-field">
                                    <div class="field-label">
                                        <i class="fas fa-envelope"></i>
                                        Email
                                    </div>
                                    <div class="field-value"><?php echo htmlspecialchars($item['email']); ?></div>
                                </div>
                                
                                <?php if (!empty($item['telepon'])): ?>
                                <div class="card-field">
                                    <div class="field-label">
                                        <i class="fas fa-phone"></i>
                                        Telepon
                                    </div>
                                    <div class="field-value"><?php echo htmlspecialchars($item['telepon']); ?></div>
                                </div>
                                <?php endif; ?>
                                
                                <div class="card-field">
                                    <div class="field-label">
                                        <i class="fas fa-comment-dots"></i>
                                        Pesan
                                    </div>
                                    <div class="field-value message"><?php echo nl2br(htmlspecialchars($item['pesan'])); ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>Belum Ada Data</h3>
                    <p>Belum ada pesan yang diterima. Silakan kembali ke form untuk mengirim pesan pertama.</p>
                </div>
            <?php endif; ?>

            <div class="action-buttons">
                <a href="index.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Tambah Pesan Baru
                </a>
                
                <?php if (!empty($data)): ?>
                <a href="#" onclick="window.print()" class="btn btn-secondary">
                    <i class="fas fa-print"></i>
                    Cetak Data
                </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="footer">
            <p>&copy; 2024 Buku Tamu Digital. Dibuat dengan <i class="fas fa-heart"></i></p>
        </div>
    </div>

    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const dataCards = document.querySelectorAll('.data-card');
            
            dataCards.forEach(card => {
                const searchData = card.getAttribute('data-search');
                if (searchData.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Animation on load
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.data-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>