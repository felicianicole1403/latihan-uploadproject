<?php
//koneksi database
include "koneksi.php";

//menangkap data yang dikirim dari form
$KodeLama = $_POST['KodeLama'];
$KodeBaru = $_POST['KodeBaru'];
$Nama = $_POST['Nama'];
$NIM = $_POST['NIM'];
$Jurusan = $_POST['Jurusan'];
$Alamat = $_POST['Alamat'];

//update data ke database
mysqli_query($koneksi,"update mahasiswa set Kode='$KodeBaru', Nama='$Nama', NIM='$NIM', Jurusan='$Jurusan', Alamat='$Alamat' where Kode='$KodeLama'");

//mengalihkan halaman kembali ke index.php
header("location:index.php");

?>
