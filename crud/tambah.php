<!DOCTYPE html>
<html>
<head>
    <title>CRUD MAHASISWA</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
<br/>
<br/>
<br/>
    <h3>Tambah data Mahasiswa</h3>
    <div class="form-container">
    <form method="post" action="tambah_aksi.php">
        <fieldset>
            <legend>Form Input</legend>
            <table>
            <tr>
                <td>Kode Mahasiswa</td>
                <td><input type="text" name="Kode"></td>
            </tr>
            <tr>
                <td>Nama Mahasiswa</td>
                <td><input type="text" name="Nama"></td>
            </tr>
            <tr>
                <td>NIM</td>
                <td><input type="number" name="NIM"></td>
            </tr>
            <tr>
                <td>Jurusan</td>
                <td><input type="text" name="Jurusan"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="Alamat"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="SIMPAN"></td>
            </tr>
            </table>
        </fieldset>
    </form>
    </div>
    <a href="index.php">Kembali</a>
</body>
</html>