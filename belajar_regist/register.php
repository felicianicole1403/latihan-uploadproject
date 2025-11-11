<?php
// area PHP

include 'koneksi.php';

// Cek apakah form telah disubmit
if(isset($_POST['register'])){
    // Ambil data dari form
    $username = $_POST['username'];
    $nama = $_POST['nama_lengkap']; //Menangkap nama lengkap dari form
    $password = $_POST['password'];

    // Simpan data ke database
    $query = "INSERT INTO users (username, password, nama_lengkap) VALUES ('$username','$password','$nama')";
    // Eksekusi query
    $result = mysqli_query($koneksi, $query);

    // Cek apakah query berhasil
    if($result){
        // Redirect ke halaman login setelah registrasi sukses
        echo "<script>alert('Registrasi berhasil! Silahkan login.');
        window.location='login.php';</script>";
    } else {
        // Tampilkan pesan error jika registrasi gagal
        echo "Gagal mendaftar!";
    }
}
?>




<!DOCTYPE html>
<!-- area HTML -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="conlog">
    <h2>Form Registrasi</h2>
    <form method="POST">
        <fieldset>
        <table>
            <tr>
                <td>
                    <label for "nama_lengkap">Masukkan Nama</label>
                </td>
                <td>
                    <label>:</label>
                </td>
                <td>
                    <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required><br>
                </td>
            </tr>
            <tr>
                <td>
                    <label for "username">Masukkan Username</label>
                </td>
                <td>
                    <label>:</label>
                </td>
                <td>
                    <input type="text" name="username" placeholder="Username" required><br>
                </td>
            </tr>
            <tr>
                <td>
                    <label for "password">Masukkan Password</label>
                </td>
                <td>
                    <label>:</label>
                </td>
                <td>
                    <input type="password" name="password" placeholder="Password" required><br>
                </td>
            </tr>
        </table>
        </fieldset>
        <tr>
            <td colspan="2" style="text-align: center">
                <button type="submit" name="register">Daftar</button>
            </td>
        </tr>
        <p>Create Account | <a href="login.php">Login di sini</a></p>
</form>
    </div>
</body>
</html>