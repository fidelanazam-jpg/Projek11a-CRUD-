<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Akademik::Edit Data Mahasiswa</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>
    <?php
    require "koneksi.php";
    $id=$_GET['kode'];
    $sql="select * from mhs where id='$id'";
    $qry=mysqli_query($koneksi,$sql);
    $row1=mysqli_fetch_assoc($qry);
    ?>

<div class="container">
    <h2>Edit Data Mahasiswa</h2>
    <form action="simpanKoreksiDataMhs.php" method="POST">
        <label>NIM</label>
        <input type="text" name="nim" id="nim" value="<?php echo $row1['nim']?>" required>
        
        <label>Nama</label>
        <input type="text" name="nama" id="nama" value="<?php echo $row1['nama']?>" required>
        
        <label>Tempat Lahir</label>
        <input type="text" name="tempatLahir" id="tempatLahir" value="<?php echo $row1['tempatLahir']?>" required>
        
        <label>Tanggal Lahir</label>
        <input type="date" name="tanggalLahir" id="tanggalLahir" value="<?php echo $row1['tanggalLahir']?>" required>
        
        <label>Jumlah Saudara</label>
        <input type="number" name="jmlSaudara" id="jmlSaudara" value="<?php echo $row1['jmlSaudara']?>" required>
        
        <label>Alamat</label>
        <textarea name="alamat" id="alamat" rows="3" required><?php echo $row1['alamat']?></textarea>
        
        <label>Kota</label>
        <select name="kota" required>
            <option value="Semarang" <?= ($row1['kota']=='Semarang') ? 'selected' : ''; ?>>Semarang</option>
            <option value="Solo" <?= ($row1['kota']=='Solo') ? 'selected' : ''; ?>>Solo</option>
            <option value="Brebes" <?= ($row1['kota']=='Brebes') ? 'selected' : ''; ?>>Brebes</option>
            <option value="Kudus" <?= ($row1['kota']=='Kudus') ? 'selected' : ''; ?>>Kudus</option>
            <option value="Demak" <?= ($row1['kota']=='Demak') ? 'selected' : ''; ?>>Demak</option>
            <option value="Salatiga" <?= ($row1['kota']=='Salatiga') ? 'selected' : ''; ?>>Salatiga</option>
        </select>
        
        <label>Jenis Kelamin</label>
        <div class="form-group">
            <label>
                <input type="radio" name="jenisKelamin" value="L" <?= ($row1['jenisKelamin']=='L') ? 'checked' : ''; ?> required>
                Laki-laki
            </label>
            <label>
                <input type="radio" name="jenisKelamin" value="P" <?= ($row1['jenisKelamin']=='P') ? 'checked' : ''; ?> required>
                Perempuan
            </label>
        </div>
        
        <label>Status Keluarga</label>
        <div class="form-group">
            <label>
                <input type="radio" name="statusKeluarga" value="Belum Kawin" <?= ($row1['statusKeluarga']=='Belum Kawin') ? 'checked' : ''; ?> required>
                Belum Kawin
            </label>
            <label>
                <input type="radio" name="statusKeluarga" value="Kawin" <?= ($row1['statusKeluarga']=='Kawin') ? 'checked' : ''; ?> required>
                Kawin
            </label>
        </div>
        
        <label>Hobi</label>
        <div class="form-group">
            <?php
              $hobi_dr_db = $row1['hobi'];
              $hobi_array = explode(',', $hobi_dr_db);
              $semua_hobi = ["Membaca", "Olahraga", "Musik", "Traveling", "Memasak"];
              foreach ($semua_hobi as $hobi) {
                $is_checked = in_array($hobi, $hobi_array) ? 'checked' : '';
                echo "<label>";
                echo "<input type='checkbox' name='hobi[]' value='$hobi' $is_checked>";
                echo "$hobi</label>";
              }
            ?>
        </div>
        
        <label>Email</label>
        <input type="email" name="email" id="email" value="<?php echo $row1['email']?>" required>
        
        <input type="Submit" id="Submit" value="Simpan Perubahan">
        <input type="hidden" name="id" value ="<?php echo $id ?>">
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="tampilDataMhs.php" class="btn" style="background: #555;">Batal</a>
        </div>
    </form>
</div>

<div class="watermark">
    <p>Dibuat oleh: <strong>A12.2024.07181</strong> - <strong>Fidela Aulia Nazam</strong></p>
    <p>© 2025 Pemrograman Web Dasar Projek 11</p>
</div>
</body>
</html>