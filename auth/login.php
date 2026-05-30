<?php
session_start();
include "../config/koneksi.php";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn,"
        SELECT *
        FROM users
        WHERE email='$email'
        LIMIT 1
    ");

    $user = mysqli_fetch_assoc($query);

    if($user){

        if(password_verify($password, $user['password'])){

            session_regenerate_id(true);

            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['lecturer_id'] = $user['lecturer_id'];

            if($user['role'] == 'mahasiswa'){

                header("Location: ../mahasiswa/dashboard.php");
                exit;

            }elseif($user['role'] == 'dosen'){

                header("Location: ../dosen/dashboard.php");
                exit;

            }elseif($user['role'] == 'admin'){

                header("Location: ../admin/dashboard.php");
                exit;

            }

        }else{

            $error = "Password salah";

        }

    }else{

        $error = "Email tidak ditemukan";

    }

}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Sistem Analisis Sentimen</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

    <h2>Login Sistem Analisis Sentimen</h2>

    <?php if(isset($error)){ ?>
        <p style="color:red;">
            <?= $error ?>
        </p>
    <?php } ?>

    <form method="POST">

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

        <button type="submit" name="login">
            Login
        </button>

    </form>

    <br>

    <a href="register.php">
        Belum punya akun? Daftar di sini
    </a>

</div>

</body>
</html>