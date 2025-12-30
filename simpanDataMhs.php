<?php
include 'koneksi.php';

function bersih($data){
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

$xnim             = bersih($_POST['nim'] ?? '');
$xnama            = bersih($_POST['nama'] ?? '');
$xtempatLahir     = bersih($_POST['tempatLahir'] ?? '');
$xtanggalLahir    = bersih($_POST['tanggalLahir'] ?? '');
$xtgllahir        = date("Y-m-d", strtotime($xtanggalLahir));
$xjmlSaudara      = bersih($_POST['jmlSaudara'] ?? '');
$xalamat          = bersih($_POST['alamat'] ?? '');
$xkota            = bersih($_POST['kota'] ?? '');
$xjk              = bersih($_POST['jenisKelamin'] ?? '');
$xstatusKeluarga  = bersih($_POST['statusKeluarga'] ?? '');
$xhobi            = isset($_POST['hobi']) ? implode(",", $_POST['hobi']) : "";
$xemail           = bersih($_POST['email'] ?? '');
$xraw_password    = bersih($_POST['password'] ?? '');

if (empty($xnim)) die("NIM harus diisi!");
if (!preg_match('/^[A-Za-z0-9.]+$/', $xnim)) die("NIM hanya boleh huruf, angka, dan titik!");
if (strlen($xnim) > 20) die("NIM maksimal 20 karakter!");
if (empty($xnama)) die("Nama harus diisi!");
if (empty($xraw_password)) die("Password harus diisi!");
if (strlen($xraw_password) < 10) die("Password minimal 10 karakter.");

$hashed_password = password_hash($xraw_password, PASSWORD_BCRYPT);

$check_nim = $koneksi->prepare("SELECT nim FROM mhs WHERE nim = ?");
$check_nim->bind_param("s", $xnim);
$check_nim->execute();
$check_nim->store_result();

if ($check_nim->num_rows > 0) {
    $check_nim->close();
    die(" Error: NIM <strong>$xnim</strong> sudah terdaftar! <br><a href='tambahDataMhs.php'>Kembali</a>");
}
$check_nim->close();

$sqll = "INSERT INTO mhs (nim, nama, tempatLahir, tanggalLahir, jmlSaudara, alamat, kota, jenisKelamin, statusKeluarga, hobi, email, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $koneksi->prepare($sqll);
$stmt->bind_param("ssssssssssss", $xnim, $xnama, $xtempatLahir, $xtgllahir, $xjmlSaudara, $xalamat, $xkota, $xjk, $xstatusKeluarga, $xhobi, $xemail, $hashed_password);

if ($stmt->execute()) {
    echo "<div style='text-align:center; margin-top:50px; font-family:Arial;'>";
    echo "<h2 style='color:green;'> Data berhasil disimpan!</h2>";
    echo "<p><strong>NIM:</strong> $xnim</p>";
    echo "<p><strong>Password:</strong> $xraw_password (Simpan password ini untuk login!)</p>";
    echo "<br><a href='login.php' style='background:#8B0000;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;'>Login Sekarang</a>";
    echo " <a href='tambahDataMhs.php' style='background:#555;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;'>Tambah Lagi</a>";
    echo "</div>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$koneksi->close();
?>