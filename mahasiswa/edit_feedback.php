<?php
session_start();
include "../config/koneksi.php";

if(
    !isset($_SESSION['id']) ||
    !isset($_SESSION['role'])
){
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['id'];

$data = mysqli_query($conn,"
SELECT *
FROM feedback
WHERE id='$id'
AND user_id='$user_id'
");

$d = mysqli_fetch_assoc($data);

if(!$d){
    die("Feedback tidak ditemukan");
}
?>

<!DOCTYPE html>

<html>

<head>
    <title>Edit Feedback</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="container">

<div class="card">

    <h2>Edit Feedback</h2>

    <form action="update_feedback.php" method="POST">

        <input
            type="hidden"
            name="id"
            value="<?= $d['id']; ?>"
        >

        <textarea
            name="message"
            rows="5"
            required
        ><?= $d['message']; ?></textarea>

        <br><br>

        <button type="submit">
            Update Feedback
        </button>

    </form>

    <br>

    <a
        class="action-link"
        href="dashboard.php"
    >
        Kembali ke Dashboard
    </a>

</div>

</div>

</body>
</html>
