<?php
session_start();
require 'functions.php';

if(!isset($_SESSION['login'])){
    header("Location: index.php");
    exit;
}

$data = query("SELECT * FROM pesawat");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin | Tiket Pesawat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>✈️ ADMIN - TIKET PESAWAT</h1>
    <p>Selamat datang, <b><?= $_SESSION['username'] ?></b></p>
    <a class="btn" href="tambah.php">+ Tambah Pesawat</a>
    <a class="btn logout" href="logout.php">Logout</a>
    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Maskapai</th>
            <th>Asal</th>
            <th>Tujuan</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>
        <?php $i = 1; foreach($data as $row): ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= $row['maskapai'] ?></td>
            <td><?= $row['asal'] ?></td>
            <td><?= $row['tujuan'] ?></td>
            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
            <td><?= $row['stok'] ?></td>
            <td>
                <img src="img/<?= $row['gambar'] ?>" width="50" height="50">
            </td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>