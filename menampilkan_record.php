<?php
// gunakan config terpusat
require_once __DIR__ . '/config.php';

$koneksi = db_connect();

// Penanganan form tambah data (POST-Redirect-GET)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $nim = trim($_POST['nim'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $kelamin = ($_POST['kelamin'] ?? 'L') === 'P' ? 'P' : 'L';
    $prodi = in_array($_POST['prodi'] ?? '', ['IF','SI','RPLA','TK','SIA']) ? $_POST['prodi'] : 'IF';

    if ($nim !== '' && $nama !== '') {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO mahasiswa (nim,nama,kelamin,prodi) VALUES (?,?,?,?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ssss', $nim, $nama, $kelamin, $prodi);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }

    // Redirect supaya halaman menampilkan data terbaru (PRG)
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

$sql = "SELECT * FROM mahasiswa ORDER BY nim";
$hasil = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menampilkan Record Mahasiswa</title>
    <style>
        body{font-family:Arial,Helvetica,sans-serif;margin:20px}
        table{border-collapse:collapse;width:80%;max-width:900px}
        th,td{border:1px solid #ddd;padding:8px;text-align:left}
        th{background:#f4f4f4}
        tr:nth-child(even){background:#fafafa}
    </style>
</head>
<body>
<h1>Daftar Mahasiswa</h1>

<!-- Form tambah data -->
<section style="margin-bottom:18px;border:1px solid #eee;padding:12px;max-width:700px">
    <h2 style="font-size:1rem;margin:0 0 8px 0">Tambah Mahasiswa</h2>
    <form method="post" action="">
        <input type="hidden" name="action" value="add">
        <div style="margin-bottom:6px">
            <label>NIM: <input name="nim" required maxlength="9" style="width:200px"></label>
        </div>
        <div style="margin-bottom:6px">
            <label>Nama: <input name="nama" required style="width:400px"></label>
        </div>
        <div style="margin-bottom:6px">
            <label>Kelamin:
                <select name="kelamin">
                    <option value="L">L</option>
                    <option value="P">P</option>
                </select>
            </label>
            &nbsp;&nbsp;
            <label>Prodi:
                <select name="prodi">
                    <option>IF</option>
                    <option>SI</option>
                    <option>RPLA</option>
                    <option>TK</option>
                    <option>SIA</option>
                </select>
            </label>
        </div>
        <div>
            <button type="submit">Simpan</button>
            <button type="reset" style="margin-left:8px">Reset</button>
        </div>
    </form>
</section>

<!-- Auto-refresh toggle -->
<div style="margin-bottom:12px">
    <button id="autoRefreshBtn">Enable Auto-Refresh (5s)</button>
</div>
<?php
if ($hasil && mysqli_num_rows($hasil) > 0) {
    echo "<table>";
    echo "<tr><th>NIM</th><th>Nama</th></tr>";
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $nim = htmlspecialchars($baris['nim']);
        $nama = htmlspecialchars($baris['nama']);
        echo "<tr><td>{$nim}</td><td>{$nama}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p>Tidak ada record</p>";
}

mysqli_free_result($hasil);
mysqli_close($koneksi);
?>
<script>
    // toggle auto-refresh (full page reload every 5s)
    (function(){
        var btn = document.getElementById('autoRefreshBtn');
        var id = null;
        if (!btn) return;
        btn.addEventListener('click', function(){
            if (id) {
                clearInterval(id); id = null; btn.textContent = 'Enable Auto-Refresh (5s)';
            } else {
                id = setInterval(function(){ location.reload(); }, 5000);
                btn.textContent = 'Disable Auto-Refresh';
            }
        });
    })();
</script>
</body>
</html>
