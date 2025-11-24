<?php 
session_start();
include 'db.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username' LIMIT 1");
    if($sql->num_rows > 0){
        $data = mysqli_fetch_assoc($sql);
        if(password_verify($password, $data['password'])){
            $_SESSION['username'] = $username;
            $_SESSION['level'] = $data['level'];
            $_SESSION['fullname'] = $data['fullname'];
            $_SESSION['user_id'] = $data['user_id'];
            header('location: dashboard.php'); 
        }else{
            echo '<script>alert("Password Salah");</script>';
        }
    }else{
        echo '<script>alert("Username tidak ditemukan");</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Inventaris Barang</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>LOGIN</h1>
            <p>Masuk ke sistem Inventaris Barang</p>
        </div>
        <form action="index.php" method="post">
            <div class="form-group">
                <input type="text" name="username" placeholder="Masukkan Username" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Masukkan Password" required>
            </div>
            <button type="submit" name="login" class="btn-login">LOGIN</button>
        </form>
        <div class="footer">
            <p>Belum punya akun? <a href="#">Hubungi admin</a></p>
        </div>
    </div>
</body>
</html>