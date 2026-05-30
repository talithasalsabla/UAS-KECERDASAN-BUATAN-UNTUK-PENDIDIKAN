<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_sentimen"
);

if (!$conn) {
    die("Koneksi database gagal");
}