<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | Tiket Pesawat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h1>✈️ TIKET PESAWAT</h1>
        <h2>Login</h2>
        <form action="login.php" method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="login">Login</button>
        </form>
    </div>
</body>
</html>