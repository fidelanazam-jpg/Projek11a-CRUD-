<?php
session_start();

if (isset($_SESSION['username'])) {
    header("location:tampilDataMhs.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Sistem</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 50px rgba(139, 0, 0, 0.4);
            max-width: 400px;
            width: 100%;
        }
        
        .login-container h2 {
            color: #8B0000;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .login-container p {
            text-align: center;
            margin-top: 15px;
            color: #666;
        }
        
        .login-container a {
            color: #8B0000;
            font-weight: bold;
            text-decoration: none;
        }
        
        .login-container a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login Sistem</h2>
        <form method="post">
            <label>NIM</label>
            <input type="text" name="nim" required autofocus placeholder="Masukkan NIM">
            
            <label>Password</label>
            <input type="password" name="passw" required placeholder="Masukkan Password">
            
            <input type="submit" name="login" value="Login">
        </form>
        
        <p>Belum punya akun? <a href="tambahDataMhs.php">Daftar di sini</a></p>

        <?php
        if (isset($_POST['login'])) {
            require "koneksi.php";

            $username = trim($_POST['nim']);
            $password = $_POST['passw'];

            $sql = "SELECT * FROM mhs WHERE nim=? LIMIT 1";
            $stmt = $koneksi->prepare($sql);
            
            if ($stmt) {
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $query = $stmt->get_result();

                if ($query->num_rows == 1) {
                    $data = $query->fetch_assoc();

                    echo "<pre style='background:#f0f0f0; padding:10px; margin:10px; font-size:12px;'>";
                    echo "DEBUG INFO:\n";
                    echo "Kolom yang ada: " . implode(", ", array_keys($data)) . "\n";
                    echo "Password dari DB: " . (isset($data['password']) ? 'ADA' : 'TIDAK ADA') . "\n";
                    echo "</pre>";

                    if (isset($data['password']) && !empty($data['password'])) {
                        if (password_verify($password, $data['password'])) {
                            $_SESSION['username'] = $data['nim'];
                            $_SESSION['nama'] = $data['nama'];
                            header("location:tampilDataMhs.php");
                            exit;
                        } else {
                            echo "<p class='error-message'>❌ Password salah!</p>";
                        }
                    } else {
                        echo "<p class='error-message'>❌ Data password tidak ditemukan. Silakan hubungi administrator.</p>";
                    }
                } else {
                    echo "<p class='error-message'> NIM tidak ditemukan!</p>";
                }
                
                $stmt->close();
            } else {
                echo "<p class='error-message'> Terjadi kesalahan sistem.</p>";
            }
        }
        ?>
        
        <div class="watermark">
            <p>Dibuat oleh: <strong>A12.2024.07181</strong> - <strong>Fidela Aulia Nazam</strong></p>
            <p>© 2025 Pemrograman Web Dasar Projek 11</p>
        </div>
    </div>
</body>
</html>