<?php
session_start();
require 'functions.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $user = query("SELECT * FROM users WHERE username='$username'");

    if(!empty($user)){
        if(password_verify($password, $user[0]['password'])){
            $_SESSION['login'] = true;
            $_SESSION['username'] = $user[0]['username'];
            $_SESSION['role'] = 'user';

            header("Location: admin.php");
            exit;
        } else {
            echo "<script>alert('Password salah!'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!'); window.location='index.php';</script>";
    }
}
?>  