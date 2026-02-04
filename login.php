<?php
session_start();
$hasil = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        // simpan ke session
        $_SESSION['username'] = htmlspecialchars($username);
        $_SESSION['password'] = $password;
        $_SESSION['user_id'] = 1; // Set user_id untuk session
        // redirect ke beranda.php
        header('Location: beranda.php');
        exit;
    } else {
        $hasil = "Username dan password harus diisi";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Manajemen</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <div class="login-container">
        <div class="login-header">
            <h1>Selamat Datang</h1>
            <p>Masuk ke akun Anda</p>
        </div>

        <?php if (!empty($hasil)): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($hasil); ?></div>
        <?php endif; ?>

        <form method="POST" id="loginForm">
            <div class="form-group">
                <label for="username">Username</label>
                <div class="icon-input">
                    <input 
                        type="text" 
                        id="username"
                        name="username" 
                        placeholder="Masukkan username"
                        autocomplete="off"
                        required
                    >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="icon-input">
                    <input 
                        type="password" 
                        id="password"
                        name="password" 
                        placeholder="Masukkan password"
                        autocomplete="off"
                        required
                    >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </div>
            </div>

            <div class="remember-forgot">
                <label>
                    <input type="checkbox" name="remember" value="on">
                    Ingat saya
                </label>
                <a href="#">Lupa password?</a>
            </div>

            <button type="submit" name="login" class="login-btn">Masuk</button>
        </form>

        <div class="signup-link">
            Belum punya akun? <a href="#">Daftar di sini</a>
        </div>
    </div>

    <script src="script.js"></script>

</body>
</html>
