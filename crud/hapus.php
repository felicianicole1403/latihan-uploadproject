<?php
//koneksi database
include 'koneksi.php';

//menangkap data id yang di kirim dari url
$Kode = $_GET['id'];

//menghapus data dari database
mysqli_query($koneksi,"delete from mahasiswa where Kode='$Kode'");

//mengalihkan halaman kembali ke index.php
header("location:index.php");

?>