<?php
include 'koneksi.php';

if(isset($_POST['register'])){

    // Mengamankan input string dari SQL Injection sederhana
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $angkatan = mysqli_real_escape_string($koneksi, $_POST['angkatan']);
    $jurusan  = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
    
    // SOLUSI MASALAH 1: Set otomatis role menjadi 'user' agar tidak undefined
    $role     = 'user'; 
    $pass     = $_POST['password'];

    // Validasi minimal password
    if(strlen($pass) < 6){
        echo "<script>alert('Password minimal 6 karakter!');</script>";
    } else {

        // SOLUSI MASALAH 2: Cek apakah username sudah terdaftar
        $cek_username = mysqli_query($koneksi, "SELECT username FROM users WHERE username = '$username'");
        
        if(mysqli_num_rows($cek_username) > 0) {
            // Jika username sudah ada di database
            echo "<script>alert('Username sudah digunakan! Silakan cari username lain.');</script>";
        } else {
            // Jika username belum ada, lanjutkan proses pendaftaran
            
            // Hash password menggunakan bcrypt
            $hashed_pass = password_hash($pass, PASSWORD_BCRYPT);

            // Simpan ke tabel users
            $insert_user = mysqli_query($koneksi, "
                INSERT INTO users(username, password, role)
                VALUES ('$username', '$hashed_pass', '$role')
            ");

            if($insert_user) {
                // Kalau sukses dan role-nya 'user' -> masuk ke tabel alumni
                if($role == 'user'){
                    mysqli_query($koneksi, "
                        INSERT INTO alumni(nama, angkatan, jurusan)
                        VALUES ('$nama', '$angkatan', '$jurusan')
                    ");
                }

                echo "<script>
                        alert('Registrasi Berhasil!');
                        window.location.href='login.php';
                      </script>";
                exit;
            } else {
                echo "<script>alert('Gagal melakukan registrasi.');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style/register.css">
</head>
<body>

<div class="register-container">
    <h2>Daftar Akun</h2>

    <form method="POST" class="register-form">
        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" placeholder="Password" required>

        <input type="text" name="nama" placeholder="Nama Lengkap" required>

        <input type="number" name="angkatan" placeholder="Angkatan" required>

        <select name="jurusan" required>
            <option value="">Pilih Jurusan</option>
            <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
            <option value="Teknik Komputer dan Jaringan">Teknik Komputer dan Jaringan</option>
            <option value="Teknik Jaringan Akses Telekomunikasi">Teknik Jaringan Akses Telekomunikasi</option>
            <option value="Animasi">Animasi</option>
        </select>

        <button name="register">Daftar</button>
    </form>

    <a href="login.php">Sudah punya akun? Login</a>
</div>

</body>
</html>