<?php
session_set_cookie_params(['httponly' => true, 'secure' => true]);
session_start();
date_default_timezone_set('Asia/Jakarta'); 

header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline';");

require 'koneksi.php';
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['komentar'])) {
    $komentar = substr($_POST['komentar'], 0, 280);
    $pdo->prepare("INSERT INTO comments (username, komentar) VALUES (?, ?)")->execute([$_SESSION['username'], $komentar]);
    header("Location: komentar.php"); exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Komentar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container-komentar">
        <a href="logout.php">Logout</a>
        <h2>Halaman Komentar</h2>
        
        <p>Halo, <b><?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></b>!</p>
        
        <form method="POST">
            <textarea id="inputKomentar" name="komentar" maxlength="280" rows="5" required placeholder="Tulis komentar..."></textarea>            <br>
            <span id="charCounter">0 / 280</span>
            <button type="submit" style="margin-left: 10px;">Kirim</button>
        </form>

        <hr>
        
        <?php
        $stmt = $pdo->query("SELECT * FROM comments ORDER BY id DESC");
        while ($row = $stmt->fetch()) {
            $nama = htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8');
            $isi = htmlspecialchars($row['komentar'], ENT_QUOTES, 'UTF-8');
            $waktu = date('d/m/Y H:i', strtotime($row['created_at']));
            echo "<div style='border-bottom: 1px solid #ccc; padding-bottom: 15px; margin-bottom: 15px;'>";
            echo "<b>$nama</b> <span class='waktu-komentar'>($waktu)</span><br>";
            echo "<p style='margin-top: 5px; margin-bottom: 0; word-wrap: break-word;'>$isi</p>";
            echo "</div>";
        }
        ?>
    </div>
    <script src="script.js"></script>
</body>
</html>