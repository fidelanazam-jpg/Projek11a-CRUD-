<?php 
session_start();
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}
    include "koneksi.php";
    $data = mysqli_query($koneksi, "SELECT * FROM mhs ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" type= "text/css" href="style.css">
</head>  
<body>
    <div class="container">
        <h2>Daftar Data Mahasiswa</h2>
        
        <div class="action-bar">
            <a href="tambahDataMhs.php" class="btn"> + Tambah Data Baru</a>
            <a href="cetakDataMhs.php" class="btn" target="_blank">Cetak PDF</a>
        </div>
        
        <div class="table-wrapper">
            <?php if (mysqli_num_rows($data) > 0) : ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Tempat Lahir</th>
                            <th>Tanggal Lahir</th>
                            <th>Jml Saudara</th>
                            <th>Alamat</th>
                            <th>Kota</th>
                            <th>Jenis Kelamin</th>
                            <th>Status</th>
                            <th>Hobi</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($data)) : 
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['nim']) ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['tempatLahir']) ?></td>
                                <td><?= date('d-m-Y', strtotime($row['tanggalLahir'])) ?></td>
                                <td><?= htmlspecialchars($row['jmlSaudara']) ?></td>
                                <td><?= htmlspecialchars($row['alamat']) ?></td>
                                <td><?= htmlspecialchars($row['kota']) ?></td>
                                <td><?= $row['jenisKelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                                <td><?= $row['statusKeluarga'] == 'K' ? 'Kawin' : 'Belum Kawin' ?></td>
                                <td><?= htmlspecialchars($row['hobi']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><a href="koreksi.php?kode=<?php echo $row["id"]?>">Koreksi</a></td>
                                <td><a href="hapusDataMhs.php?kode=<?php echo $row["id"]?>">Hapus</a></td>
                                <td><a href="koreksi.php?kode=<?= $row['id'] ?>" class="btn" style="padding: 5px 10px; font-size: 12px;">Edit</a></td>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <div class="no-data">
                    <p><strong>Belum ada data mahasiswa.</strong></p>
                    <p>Silakan tambah data baru menggunakan tombol di atas.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="watermark">
            <p>Dibuat oleh: <strong>A12.2024.07181</strong> - <strong>Fidela Aulia Nazam</strong></p>
            <p>© 2025 Pemrograman Web Dasar Projek 11</p>
        </div>
    </div>
</body>
</html>