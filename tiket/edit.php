<?php
require 'functions.php';

$id = $_GET['id'];
$data = query("SELECT * FROM pesawat WHERE id=$id")[0];

if(isset($_POST['submit'])){
    $_POST['id'] = $id;
    if(edit($_POST) > 0){
        header("Location: admin.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pesawat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>✈️ Edit Pesawat</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">
        <input type="hidden" name="gambar_lama" value="<?= $data['gambar'] ?>">

        <input type="text" name="maskapai" value="<?= $data['maskapai'] ?>" required><br>
        <input type="text" name="asal" value="<?= $data['asal'] ?>" required><br>
        <input type="text" name="tujuan" value="<?= $data['tujuan'] ?>" required><br>
        <input type="number" name="harga" value="<?= $data['harga'] ?>" required><br>
        <input type="number" name="stok" value="<?= $data['stok'] ?>" required><br>
        
        <img src="img/<?= $data['gambar'] ?>" width="100"><br>
        <input type="file" name="gambar"><br>
        
        <button name="submit">Update</button>
    </form>
    <a href="admin.php">Kembali</a>
</body>
</html>