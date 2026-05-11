<?php
session_start();
require 'koneksi.php';

if (isset($_SESSION['pesan'])) {
    $pesan = $_SESSION['pesan'];
    unset($_SESSION['pesan']);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = substr($_POST['username'], 0, 50);
    $password_raw = substr($_POST['password'], 0, 50);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user) {
        if ($user['locked_until'] !== null && strtotime($user['locked_until']) <= time()) {
            $user['failed_attempts'] = 0;
            $pdo->prepare("UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?")->execute([$user['id']]);
        }

        if ($user['locked_until'] !== null && strtotime($user['locked_until']) > time()) {
            $waktu = ceil((strtotime($user['locked_until']) - time()) / 60);
            $_SESSION['pesan'] = "Akun terkunci. Coba lagi $waktu menit.";
            header("Location: login.php"); exit();
        } else {
            if (password_verify($password_raw, $user['password'])) {
                $pdo->prepare("UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?")->execute([$user['id']]);
                $_SESSION['username'] = $user['username'];
                header("Location: komentar.php"); exit();
            } else {
                $attempts = $user['failed_attempts'] + 1;
                $locked_until = ($attempts >= 5) ? date("Y-m-d H:i:s", strtotime("+5 minutes")) : null;
                $sisa = 5 - $attempts;
                $_SESSION['pesan'] = ($attempts >= 5) ? "Terkunci 5 menit!" : "Password salah! Sisa percobaan: $sisa";
                $pdo->prepare("UPDATE users SET failed_attempts = ?, locked_until = ? WHERE id = ?")->execute([$attempts, $locked_until, $user['id']]);
                header("Location: login.php"); exit();
            }
        }
    } else {
        $_SESSION['pesan'] = "Username tidak ditemukan!";
        header("Location: login.php"); exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Login Sistem</h2>
        
        <?php if(isset($pesan)) echo "<div class='pesan-error'>$pesan</div>"; ?>
        
        <form method="POST">
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" maxlength="50" required>
            </div>
            
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" maxlength="50" required>
            </div>
            
            <button type="submit">Login</button>
        </form>
        <br>
        <a href="register.php">Belum punya akun? Daftar</a>
    </div>
    <script src="script.js"></script>
</body>
</html>