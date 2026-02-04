<?php
// init_and_display.php
// Skrip ini membuat database dan tabel jika belum ada,
// mengisi sample data bila tabel kosong, lalu menampilkan record.

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'akademik'; // ganti jika ingin nama lain

// 1) koneksi tanpa memilih DB
$k = mysqli_connect($host, $user, $pass);
if (!$k) {
    die('Koneksi ke server MySQL gagal: ' . mysqli_connect_error());
}

// 2) buat database jika belum ada
$sql = "CREATE DATABASE IF NOT EXISTS `" . mysqli_real_escape_string($k, $dbname) . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (!mysqli_query($k, $sql)) {
    die('Gagal membuat database: ' . mysqli_error($k));
}

// 3) pilih database
if (!mysqli_select_db($k, $dbname)) {
    die('Gagal memilih database: ' . mysqli_error($k));
}

// 4) buat tabel mahasiswa jika belum ada
$create = "CREATE TABLE IF NOT EXISTS mahasiswa (
  nim CHAR(9) NOT NULL PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  kelamin ENUM('L','P') DEFAULT 'L',
  prodi ENUM('IF','SI','RPLA','TK','SIA') DEFAULT 'IF'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if (!mysqli_query($k, $create)) {
    die('Gagal membuat tabel: ' . mysqli_error($k));
}

// 5) jika tabel kosong, masukkan sample data
$countRes = mysqli_query($k, "SELECT COUNT(*) AS cnt FROM mahasiswa");
if ($countRes) {
    $row = mysqli_fetch_assoc($countRes);
    $cnt = (int)$row['cnt'];
    mysqli_free_result($countRes);
} else {
    $cnt = 0;
}

if ($cnt === 0) {
    $insert = "INSERT INTO mahasiswa (nim, nama, kelamin, prodi) VALUES
    ('210100001','Andi Saputra','L','IF'),
    ('255410026','payung koncezt','L','IF 1'),
    ('210100002','Siti Aminah','P','SI'),
    ('210100001','joshua sarimbangun','L','IF'),
    ('210100003','Budi Santoso','L','TK')";
    if (!mysqli_query($k, $insert)) {
        die('Gagal memasukkan data sample: ' . mysqli_error($k));
    }
}

// 6) ambil dan tampilkan data
$res = mysqli_query($k, "SELECT nim, nama, kelamin, prodi FROM mahasiswa ORDER BY nim");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Daftar Mahasiswa (Init + Display)</title>
    <style>body{font-family:Arial,Helvetica,sans-serif;margin:20px}table{border-collapse:collapse;width:90%;max-width:900px}th,td{border:1px solid #ddd;padding:8px;text-align:left}th{background:#f4f4f4}tr:nth-child(even){background:#fafafa}</style>
</head>
<body>
<h1>Daftar Mahasiswa</h1>
<?php
if ($res && mysqli_num_rows($res) > 0) {
    echo "<table>\n";
    echo "<tr><th>NIM</th><th>Nama</th><th>Kelamin</th><th>Prodi</th></tr>\n";
    while ($r = mysqli_fetch_assoc($res)) {
        $nim = htmlspecialchars($r['nim']);
        $nama = htmlspecialchars($r['nama']);
        $kelamin = htmlspecialchars($r['kelamin']);
        $prodi = htmlspecialchars($r['prodi']);
        echo "<tr><td>{$nim}</td><td>{$nama}</td><td>{$kelamin}</td><td>{$prodi}</td></tr>\n";
    }
    echo "</table>\n";
    mysqli_free_result($res);
} else {
    echo "<p>Tidak ada record mahasiswa.</p>";
}

mysqli_close($k);
?>

</body>
</html>
