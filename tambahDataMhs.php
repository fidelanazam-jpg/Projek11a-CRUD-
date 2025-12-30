<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Form Input Data Mahasiswa</h2>
        
        <form action="simpanDataMhs.php" method="POST">
            <label>NIM *</label>
            <input type="text" name="nim" pattern="[A-Za-z0-9.]+" placeholder="Contoh: A12.2024.07181 atau 2024001" required maxlength="20">
            <small style="color: #666; display: block; margin-top: -10px;">Format: Huruf, angka, dan titik</small>
            
            <label>Nama Lengkap *</label>
            <input type="text" name="nama" placeholder="Masukkan Nama Lengkap" required>
            
            <label>Tempat Lahir *</label>
            <input type="text" name="tempatLahir" placeholder="Masukkan Tempat Lahir" required>
            
            <label>Tanggal Lahir *</label>
            <input type="date" name="tanggalLahir" required>
            
            <label>Jumlah Saudara *</label>
            <input type="number" name="jmlSaudara" placeholder="0" min="0" required>
            
            <label>Alamat *</label>
            <textarea rows="4" name="alamat" placeholder="Masukkan Alamat Lengkap" required></textarea>
            
            <label>Kota *</label>
            <select name="kota" required>
                <option value="">-- Pilih Kota --</option>
                <option value="Semarang">Semarang</option>
                <option value="Solo">Solo</option>
                <option value="Brebes">Brebes</option>
                <option value="Kudus">Kudus</option>
                <option value="Demak">Demak</option>
                <option value="Salatiga">Salatiga</option>
            </select>
            
            <label>Jenis Kelamin *</label>
            <div class="form-group">
                <label>
                    <input type="radio" name="jenisKelamin" value="L" required>
                    Laki-laki
                </label>
                <label>
                    <input type="radio" name="jenisKelamin" value="P" required>
                    Perempuan
                </label>
            </div>
            
            <label>Status Perkawinan *</label>
            <div class="form-group">
                <label>
                    <input type="radio" name="statusKeluarga" value="K" required>
                    Kawin
                </label>
                <label>
                    <input type="radio" name="statusKeluarga" value="B" required>
                    Belum Kawin
                </label>
            </div>
            
            <label>Hobi (boleh lebih dari satu)</label>
            <div class="form-group">
                <label>
                    <input type="checkbox" name="hobi[]" value="Membaca">
                    Membaca
                </label>
                <label>
                    <input type="checkbox" name="hobi[]" value="Olahraga">
                    Olahraga
                </label>
                <label>
                    <input type="checkbox" name="hobi[]" value="Musik">
                    Musik
                </label>
                <label>
                    <input type="checkbox" name="hobi[]" value="Traveling">
                    Traveling
                </label>
                <label>
                    <input type="checkbox" name="hobi[]" value="Memasak">
                    Memasak
                </label>
            </div>
            
            <label>Email *</label>
            <input type="email" name="email" placeholder="contoh@email.com" required>
            
            <label>Password * (minimal 10 karakter)</label>
            <input type="password" name="password" placeholder="Masukkan Password" required minlength="10">
            <small style="color: #8B0000; display: block; margin-top: -10px;">⚠️ Catat password ini untuk login!</small>
            
            <input type="submit" value="Simpan Data">
        </form>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="login.php" class="btn" style="background: #555;">Sudah Punya Akun? Login</a>
        </div>
        
        <div class="watermark">
            <p>Dibuat oleh: <strong>A12.2024.07181</strong> - <strong>Fidela Aulia Nazam</strong></p>
            <p>© 2025 Pemrograman Web Dasar Projek 11</p>
        </div>
    </div>
</body>
</html>