<?php
session_start();
include 'db.php';
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Superadmin | Inventaris Barang</title>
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
        <div class="header">
            <h1>Kelola User</h1>
            <a href="tambah_user.php" class="btn-add">+ Tambah User</a>
        </div>
        <div class="table-container">
            <table>
                <tr>
                    <th>NO</th>
                    <th>USERNAME</th>
                    <th>PASSWORD</th>
                    <th>FULLNAME</th>
                    <th>ROLE</th>
                    <th>ACTION</th>
                </tr>
                <?php
                $no = 1;
                $sql = mysqli_query($conn, "SELECT * FROM users");
                while ($data = mysqli_fetch_assoc($sql)) {
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $data['username'] ?></td>
                        <td>••••••••</td>
                        <td><?= $data['fullname'] ?></td>
                        <td><?= ucfirst($data['level']) ?></td>
                        <td class="actions">
                            <a class="btn edit" href="edit_user.php?user_id=<?= $data['user_id'] ?>">Edit</a>
                            <a class="btn delete" href="delete_user.php?user_id=<?= $data['user_id'] ?>">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</body>

</html>