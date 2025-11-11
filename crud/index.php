<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD2</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
    </br>
    </br>
    </br>
    <a href="tambah.php">+ TAMBAH SISWA</a>
<br/>
<br/>
<table border="1" style="margin-left: auto; margin-right: auto;">
    <tr >
        <th>Kode Mahasiswa</th>
        <th>Nama Mahasiswa</th>
        <th>NIM</th>
        <th>Jurusan</th>
        <th>Alamat</th>
        <th>Opsi</th>
    </tr>   
    </div>
    <?php
    include 'koneksi.php';
    $crud = mysqli_query($koneksi,"select * from mahasiswa");
    while($c = mysqli_fetch_array($crud)){
        ?>
        <tr>
            <td><?php echo $c['Kode']; ?></td>
            <td><?php echo $c['Nama']; ?></td>
            <td><?php echo $c['NIM']; ?></td>
            <td><?php echo $c['Jurusan']; ?></td>
            <td><?php echo $c['Alamat']; ?></td>
            <td>
                <a href="update.php?id=<?php echo $c['Kode']; ?>">UPDATE</a>
                <a href="hapus.php?id=<?php echo $c['Kode']; ?>">DELETE</a>
            </td>
        </tr>   
        <?php
    }
    ?>
</table>
</body>
</html>