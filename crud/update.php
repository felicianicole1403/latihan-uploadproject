<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD MAHASISWA</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
    <br/>
    <br/>
    <br/>
    <h3>Edit data Siswa</h3>

    <?php
    include 'koneksi.php';
    $Kode = $_GET['id'];
    $crud = mysqli_query($koneksi,"select * from mahasiswa where Kode='$Kode'");
    while($c = mysqli_fetch_array($crud)){
        ?>
        <div class="form-container">
        <form method="post" action="ubah.php">
            <fieldset>
            <legend>Form Input</legend>
            <table>
                <tr>
                    <td>Kode Mahasiswa</td>
                    <td>
                        <input type="hidden" name="KodeLama" value="<?php echo $c['Kode']; ?>">
                        <input type="text" name="KodeBaru" value="<?php echo $c['Kode']; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Nama Mahasiswa</td>
                    <td>
                        <input type="text" name="Nama" value="<?php echo $c['Nama']; ?>">
                    </td>
                </tr>
                <tr>
                    <td>NIM</td>
                    <td><input type="number" name="NIM" value="<?php echo $c['NIM']; ?>"></td>
                </tr>
                <tr>
                    <td>Jurusan</td>
                    <td><input type="text" name="Jurusan" value="<?php echo $c['Jurusan']; ?>"></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td><input type="text" name="Alamat" value="<?php echo $c['Alamat']; ?>"></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" value="SIMPAN"</td>
                    <input type="hidden" name="Kode" value="<?php echo $c['Kode']; ?>">
                </tr>
            </table>
            </fieldset>
        </form>
    </div>
    <a href="index.php">Kembali</a>
    <?php

    }
    ?>
    
</body>
</html>