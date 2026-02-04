<?php
session_start();

// cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home - Welcome</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
        }
        .welcome-message {
            font-size: 24px;
            color: #27ae60;
            margin: 20px 0;
            font-weight: bold;
        }
        .button-group {
            margin-top: 20px;
        }
        a {
            display: inline-block;
            margin-right: 10px;
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        a:hover {
            background-color: #2980b9;
        }
        .logout {
            background-color: #e74c3c;
        }
        .logout:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Selamat Datang</h1>
    <div class="welcome-message">
        Selamat, username kalian adalah: <strong><?php echo $username; ?></strong>
    </div>
    
    <p>Anda berhasil login. Silakan pilih menu di bawah:</p>
    
    <div class="button-group">
        <a href="menampilkan_record.php">Lihat Data Mahasiswa</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>

</body>
</html>
