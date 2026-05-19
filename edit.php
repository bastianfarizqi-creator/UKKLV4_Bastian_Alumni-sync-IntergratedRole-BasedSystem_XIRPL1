<?php
session_start();
include 'koneksi.php';

// Mengambil data alumni berdasarkan ID untuk ditampilkan di form
if(isset($_GET['id_alumni'])){
    // Amankan input GET
    $id_alumni = mysqli_real_escape_string($koneksi, $_GET['id_alumni']);
    
    $sql = mysqli_query($koneksi, "SELECT * FROM alumni WHERE id_alumni = '$id_alumni'");
    $data = mysqli_fetch_assoc($sql);
}

// Memproses perubahan data saat tombol simpan ditekan
if(isset($_POST['edit'])){
    // Amankan input POST dari SQL Injection
    $id_alumni = mysqli_real_escape_string($koneksi, $_POST['id_alumni']);
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $angkatan  = mysqli_real_escape_string($koneksi, $_POST['angkatan']);
    $jurusan   = mysqli_real_escape_string($koneksi, $_POST['jurusan']);

    mysqli_query($koneksi, "UPDATE alumni SET nama='$nama', angkatan='$angkatan', jurusan='$jurusan' WHERE id_alumni='$id_alumni'");
    header('location: dashboard_admin.php');
    exit(); // Menghentikan eksekusi script setelah redirect
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Alumni</title>
    <link rel="stylesheet" href="style/edit.css">
</head>
<body>
    <div class="container">
        <h2>Edit Data Alumni</h2>
        <form action="edit.php" method="post" class="form-box">
            <!-- Menampung ID Alumni -->
            <input type="hidden" name="id_alumni" value="<?= isset($data['id_alumni']) ? $data['id_alumni'] : '' ?>">
            
            <input type="text" name="nama" value="<?= isset($data['nama']) ? $data['nama'] : '' ?>" placeholder="Masukkan Nama" required>
            
            <input type="number" name="angkatan" value="<?= isset($data['angkatan']) ? $data['angkatan'] : '' ?>" placeholder="Masukkan Angkatan" required>
            
            <select name="jurusan" required>
                <option value="">Pilih Jurusan</option>
                <option value="Rekayasa Perangkat Lunak" <?= (isset($data['jurusan']) && $data['jurusan'] == 'Rekayasa Perangkat Lunak') ? 'selected' : '' ?>>Rekayasa Perangkat Lunak</option>
                <option value="Teknik Komputer dan Jaringan" <?= (isset($data['jurusan']) && $data['jurusan'] == 'Teknik Komputer dan Jaringan') ? 'selected' : '' ?>>Teknik Komputer dan Jaringan</option>
                <option value="Teknik Jaringan Akses Telekomunikasi" <?= (isset($data['jurusan']) && $data['jurusan'] == 'Teknik Jaringan Akses Telekomunikasi') ? 'selected' : '' ?>>Teknik Jaringan Akses Telekomunikasi</option>
                <option value="Animasi" <?= (isset($data['jurusan']) && $data['jurusan'] == 'Animasi') ? 'selected' : '' ?>>Animasi</option>
            </select>
            
            <div class="buttons">
                <input type="submit" name="edit" value="Simpan Perubahan" class="btn-primary">
                <!-- PERBAIKAN: href diubah ke dashboard_admin.php -->
                <a href="dashboard_admin.php" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>