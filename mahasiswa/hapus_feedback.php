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

mysqli_query($conn,"
DELETE FROM feedback
WHERE id='$id'
AND user_id='$user_id'
");

header("Location: dashboard.php");
exit;