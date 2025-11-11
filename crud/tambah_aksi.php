<?php
// koneksi database
include 'koneksi.php';

// menangkap data yang di kirim dari form
$Kode = $_POST['Kode'];
$Nama = $_POST['Nama'];
$NIM = $_POST['NIM'];
$Jurusan = $_POST['Jurusan'];
$Alamat = $_POST['Alamat'];

// menginput data ke database
mysqli_query($koneksi,"insert into mahasiswa (Kode, Nama, NIM, Jurusan, Alamat) values('$Kode','$Nama','$NIM','$Jurusan','$Alamat')");

// mengalihkan halaman kembali ke index.php
header("location:index.php");

?>