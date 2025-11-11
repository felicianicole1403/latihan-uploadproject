<?php


session_start();//
include 'koneksi.php';//


if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];


    $query = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($koneksi, $query);
    $user = mysqli_fetch_assoc($result);


    if($user AND $password == $user['password']){
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_)lengkap'] = $user['nama_lengkap'];
        header("Location: home.php");
    } else {
        echo "<script>alert('Username atau password salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="conlog">
    <h2>Login</h2>
    <form method="POST">
        <table>
            <tr>
                <td>
                    <label for "username">Masukkan Username : </label>
                </td>
                <td>
                    <label></label>
                </td>
                <td>
                    <input type="text" name="username" placeholder="Username" required><br>
                </td>
            </tr>
            <tr>
                <td>
                    <label for "password">Masukkan Password : </label>
                </td>
                <td>
                    <label></label>
                </td>
                <td>
                    <input type="password" name="password" placeholder="Password" required><br>
                </td>
            </tr>
            <tr colspan="2" style="text-align: right">
                <td>
                    <button type="submit" name="login">Login</button>
                </td>
            </tr>
        </table>
    </form>
    <p>Create Account | <a href="register.php">Daftar di sini</a></p>
    <div>
</body>
</html>