<?php
require 'functions.php';

if(isset($_POST['submit'])){
    if(tambah($_POST) > 0){
        header("Location: admin.php");
        exit;
    } else {
        echo "<script>alert('Gagal tambah data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pesawat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>✈️ Tambah Pesawat</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="maskapai" placeholder="Maskapai" required><br>
        <input type="text" name="asal" placeholder="Asal" required><br>
        <input type="text" name="tujuan" placeholder="Tujuan" required><br>
        <input type="number" name="harga" placeholder="Harga (Rp)" required><br>
        <input type="number" name="stok" placeholder="Stok" required><br>
        <input type="file" name="gambar"><br>
        <button name="submit">Tambah</button>
    </form>
    <a href="admin.php">Kembali</a>
</body>
</html>