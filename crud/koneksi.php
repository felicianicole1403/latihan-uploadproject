<?php
$koneksi = mysqli_connect("localhost","root","mysql","crud");
echo "YEY BERHASIL";
//cek koneksi
if(mysqli_connect_error()){
    echo "Koneksi database gagal : " . mysqli_connect_error();
}
?>