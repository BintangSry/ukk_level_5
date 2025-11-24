<?php
session_start();
include 'db.php';
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Inventaris Barang</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/dashboard.css">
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
        <div class="top">
            <p class="fullname"><?= $_SESSION['fullname'] ?></p>
        </div>
        <div class="header">
            <h1>Data Inventaris Barang</h1>
            <a href="tambah.php" class="btn-add">+ Tambah Barang</a> 
        </div>
        <div class="table-container">
            <table>
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>   
                    <th>Satuan</th>
                    <th>Stok</th>
                    <th>Action</th>
                </tr>
                <?php
                $no = 1;
                $sql = mysqli_query($conn, "SELECT * FROM barang");
                while ($data = mysqli_fetch_assoc($sql)) {
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $data['kode'] ?></td>
                        <td><?= $data['nama'] ?></td>
                        <td><?= $data['satuan'] ?></td>
                        <td><?= $data['stok'] ?></td>
                        <td class="actions">
                            <a class="btn edit" href="edit.php?id_barang=<?= $data['id_barang'] ?>">Edit</a>
                            <a class="btn delete" href="delete.php?id_barang=<?= $data['id_barang'] ?>">Hapus</a>
                            <a class="btn pinjam" href="tambah_transaksi.php?id_barang=<?= $data['id_barang'] ?>">Pinjam</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</body>
</html>