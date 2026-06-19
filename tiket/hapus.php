<?php
require 'functions.php';

$id = $_GET['id'];

if(hapus($id) > 0){
    header("Location: admin.php");
} else {
    echo "<script>
        alert('Gagal hapus data!');
        window.location='admin.php';
    </script>";
}
?>