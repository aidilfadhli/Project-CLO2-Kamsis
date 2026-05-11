<?php
session_start();
require 'koneksi.php';

if (isset($_SESSION['pesan_reg'])) {
    $pesan = $_SESSION['pesan_reg'];
    $status = $_SESSION['status_reg'];
    unset($_SESSION['pesan_reg']);
    unset($_SESSION['status_reg']);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = substr($_POST['username'], 0, 50);
    $password_raw = substr($_POST['password'], 0, 50);

    if (preg_match('/\s/', $username)) {
        $_SESSION['pesan_reg'] = "Username tidak boleh mengandung spasi!";
        $_SESSION['status_reg'] = "error";
        header("Location: register.php");
        exit();
    }

    $password_hashed = password_hash($password_raw, PASSWORD_BCRYPT);

    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    try {
        $stmt->execute([$username, $password_hashed]);
        $_SESSION['pesan_reg'] = "Registrasi Berhasil! Silakan login.";
        $_SESSION['status_reg'] = "sukses";
    } catch (PDOException $e) {
        $_SESSION['pesan_reg'] = "Username sudah terdaftar!";
        $_SESSION['status_reg'] = "error";
    }
    header("Location: register.php"); exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Registrasi Sistem</h2>
        
        <?php 
        if(isset($pesan)) {
            $class = ($status == "sukses") ? "pesan-sukses" : "pesan-error";
            echo "<div class='$class'>$pesan</div>"; 
        } 
        ?>
        
        <form method="POST">
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" maxlength="50" pattern="^\S+$" title="Tidak boleh mengandung spasi" required>
            </div>
            
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" id="reg-password" maxlength="50" required>
            </div>

            <div class="input-group">
                <label>Konfirmasi Password</label>
                <input type="password" id="reg-confirm" maxlength="50" required>
            </div>
            
            <button type="submit">Daftar</button>
        </form>
        <br>
        <a href="login.php">Sudah punya akun? Login</a>
    </div>

    <script>
        document.querySelector("form").addEventListener("submit", function(e) {
            let pass = document.getElementById("reg-password").value;
            let confirm = document.getElementById("reg-confirm").value;
            if (pass !== confirm) {
                e.preventDefault();
                alert("Password tidak cocok!");
            }
        });
    </script>
</body>
</html>