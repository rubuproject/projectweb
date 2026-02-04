<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Aplikasi Manajemen</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .beranda-container {
            padding: 30px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .welcome-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .welcome-section h1 {
            margin: 0 0 10px 0;
            font-size: 2.5em;
        }
        
        .welcome-section p {
            margin: 0;
            font-size: 1.1em;
            opacity: 0.9;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .menu-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
            color: #333;
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .menu-card h3 {
            margin: 0 0 10px 0;
            color: #667eea;
            font-size: 1.3em;
        }
        
        .menu-card p {
            margin: 0;
            color: #666;
            font-size: 0.9em;
        }
        
        .menu-icon {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .info-section {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        
        .info-section h2 {
            margin-top: 0;
            color: #333;
        }
        
        .navbar {
            background: #333;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }
        
        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-size: 0.95em;
        }
        
        .navbar a:hover {
            color: #667eea;
        }
        
        .navbar-left {
            font-weight: bold;
            font-size: 1.2em;
        }
        
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-info {
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="navbar-left">📊 Aplikasi Manajemen</div>
        <div class="navbar-right">
            <div class="user-info">Halo, <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?></div>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="beranda-container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h1>Selamat Datang! 👋</h1>
            <p>Kelola data Anda dengan mudah dan efisien</p>
        </div>

        <!-- Menu Grid -->
        <div class="menu-grid">
            <a href="home.php" class="menu-card">
                <div class="menu-icon">📋</div>
                <h3>Dashboard</h3>
                <p>Lihat ringkasan data dan statistik</p>
            </a>

            <a href="menampilkan_record.php" class="menu-card">
                <div class="menu-icon">📑</div>
                <h3>Data Record</h3>
                <p>Kelola dan tampilkan semua record</p>
            </a>

            <a href="#" class="menu-card" onclick="alert('Fitur Pengaturan sedang dikembangkan'); return false;">
                <div class="menu-icon">⚙️</div>
                <h3>Pengaturan</h3>
                <p>Atur preferensi aplikasi Anda</p>
            </a>

            <a href="#" class="menu-card" onclick="alert('Fitur Laporan sedang dikembangkan'); return false;">
                <div class="menu-icon">📊</div>
                <h3>Laporan</h3>
                <p>Buat dan unduh laporan</p>
            </a>
        </div>

        <!-- Info Section -->
        <div class="info-section">
            <h2>ℹ️ Informasi Penting</h2>
            <ul>
                <li>Pastikan semua data yang Anda input sudah benar sebelum menyimpan</li>
                <li>Backup data secara berkala untuk keamanan</li>
                <li>Hubungi admin jika mengalami masalah teknis</li>
                <li>Terakhir login: <?php echo date('d-m-Y H:i:s'); ?></li>
            </ul>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
