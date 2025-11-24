<?php
session_start();
include 'db.php';
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

if(isset($_POST['tambah'])){
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO  users(username, password, fullname, level)
    VALUES ('$_POST[username]', '$password', '$_POST[fullname]','$_POST[level]')
    ");
    header('location: kelola_user.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User | Inventaris Barang</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/tambah.css">
</head>
<body>
    <div class="sidebar">
        <h2 class="logo">INVENTARIS</h2>
        <ul>
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="kelola_barang.php">Kelola Barang</a></li>
            <li><a href="transaksi.php">Transaksi</a></li>
            <?php
            if (isset($_SESSION['level']) && $_SESSION['level'] === 'admin') {
                echo '<li><a href="kelola_user.php">Kelola User</a></li>';
            }
            ?>
            <li><a href="logout.php" class="logout">Logout</a></li>
        </ul>
    </div>
    <div class="content">
        <h2>Tambah Admin</h2>
        <div class="form-container">
            <form action="tambah_user.php" method="post">
                <input type="text" name="username" placeholder="Masukkan Username" required>
                <input type="text" name="password" placeholder="Masukkan Password" required>
                <input type="text" name="fullname" placeholder="Fullname" required>
                <select name="level">
                    <option>Pilih Level</option>
                    <option value="admin">Admin</option>
                    <option value="petugas">petugas</option>
                </select>
                <button type="submit" name="tambah" class="btn-submit">Tambah</button>
                <a href="kelola_user.php" class="btn-back">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>