<?php
$conn = mysqli_connect("localhost", "root", "", "tiket_pesawat");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}

function query($query){
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }
    return $rows;
}

function upload(){
    if(!isset($_FILES['gambar']) || $_FILES['gambar']['error'] === 4){
        return "default.png";
    }

    $namaFile = $_FILES['gambar']['name'];
    $tmpName  = $_FILES['gambar']['tmp_name'];
    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png'];

    if(!in_array($ext, $allowed)){
        echo "<script>alert('File harus jpg/jpeg/png!');</script>";
        return false;
    }

    $namaBaru = uniqid() . '.' . $ext;

    if(!is_dir('img')){
        mkdir('img');
    }

    if(!move_uploaded_file($tmpName, 'img/' . $namaBaru)){
        echo "<script>alert('Upload gagal!');</script>";
        return false;
    }

    return $namaBaru;
}

function tambah($data){
    global $conn;

    $maskapai = htmlspecialchars($data['maskapai']);
    $tujuan = htmlspecialchars($data['tujuan']);
    $asal = htmlspecialchars($data['asal']);
    $stok = intval($data['stok']);
    $harga = intval($data['harga']);

    $gambar = upload();
    if(!$gambar) return 0;

    $query = "INSERT INTO pesawat (maskapai, tujuan, asal, stok, harga, gambar) 
              VALUES ('$maskapai', '$tujuan', '$asal', '$stok', '$harga', '$gambar')";
    
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

function edit($data){
    global $conn;

    $id = intval($data['id']);
    $maskapai = htmlspecialchars($data['maskapai']);
    $tujuan = htmlspecialchars($data['tujuan']);
    $asal = htmlspecialchars($data['asal']);
    $stok = intval($data['stok']);
    $harga = intval($data['harga']);

    if($_FILES['gambar']['error'] === 4){
        $gambar = $data['gambar_lama'];
    } else {
        $gambar = upload();
        if(!$gambar) return 0;
    }

    $query = "UPDATE pesawat SET 
              maskapai='$maskapai', 
              tujuan='$tujuan', 
              asal='$asal', 
              stok='$stok', 
              harga='$harga', 
              gambar='$gambar' 
              WHERE id=$id";
    
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

function hapus($id){
    global $conn;
    $id = intval($id);
    
    $data = query("SELECT * FROM pesawat WHERE id=$id");
    if($data){
        $gambar = $data[0]['gambar'];
        if($gambar != "default.png" && file_exists("img/".$gambar)){
            unlink("img/".$gambar);
        }
    }
    
    mysqli_query($conn, "DELETE FROM pesawat WHERE id=$id");
    return mysqli_affected_rows($conn);
}
?>