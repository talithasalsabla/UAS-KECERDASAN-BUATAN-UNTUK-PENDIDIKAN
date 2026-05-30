<?php
include "../config/koneksi.php";

if(isset($_POST['register'])){

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $role = "mahasiswa";

    mysqli_query($conn,"
        INSERT INTO users(
            username,
            email,
            password,
            role
        )
        VALUES(
            '$username',
            '$email',
            '$password',
            '$role'
        )
    ");

    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>

<html>

<head>
    <title>Register</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

<h2>Register Akun Mahasiswa</h2>

<form method="POST">

    <input
        type="text"
        name="username"
        placeholder="Username"
        required
    >

    <br><br>

    <input
        type="email"
        name="email"
        placeholder="Email"
        required
    >

    <br><br>

    <input
        type="password"
        name="password"
        placeholder="Password"
        required
    >

    <br><br>

    <button type="submit" name="register">
        Register
    </button>

</form>

<br>

<a href="login.php">
    Sudah punya akun? Login
</a>

</div>

</body>
</html>
