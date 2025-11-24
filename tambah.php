<?php
session_start();
include 'db.php';
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['tambah'])) {
    mysqli_query($conn, "INSERT INTO barang(
        kode, nama, satuan)
    VALUES(
        '$_POST[kode]',
        '$_POST[nama]',
        '$_POST[satuan]'
    )");

    header('location: kelola_barang.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang | Inventaris Barang</title>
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
        <h1>Tambah Barang</h1>
        <div class="form-container">
            <form action="tambah.php" method="post">
                <input type="text" name="kode" placeholder="Kode Barang" required>
                <input type="text" name="nama" placeholder="Nama Barang" required>
                <input type="text" name="satuan" placeholder="Satuan" required>
                <button type="submit" name="tambah" class="btn-submit">Tambah</button>
                <a href="kelola_barang.php" class="btn-back">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>