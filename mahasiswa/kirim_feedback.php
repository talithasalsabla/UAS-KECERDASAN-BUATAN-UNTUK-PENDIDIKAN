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

$message = trim($_POST['message']);
$lecturer_id = isset($_POST['lecturer_id']) ? $_POST['lecturer_id'] : NULL;

$text = strtolower($message);

$negativePhrases = [
    "kurang jelas",
    "ga jelas",
    "gak jelas",
    "tidak jelas",
    "banyak tugas",
    "terlalu banyak tugas",
    "sulit dipahami"
];

$sentiment = null;

foreach($negativePhrases as $phrase){
    if(strpos($text, $phrase) !== false){
        $sentiment = "negative";
        break;
    }
}

if($sentiment === null){

    $positive = [
        "bagus",
        "baik",
        "mantap",
        "cepat",
        "ramah",
        "membantu",
        "hebat",
        "puas",
        "mudah",
        "menyenangkan",
        "informatif",
        "terbaik"
    ];

    $negative = [
        "buruk",
        "jelek",
        "lama",
        "error",
        "kecewa",
        "parah",
        "susah",
        "kurang",
        "cape",
        "capek",
        "bingung",
        "sulit",
        "ribet"
    ];

    $scorePos = 0;
    $scoreNeg = 0;

    foreach($positive as $word){
        if(strpos($text, $word) !== false){
            $scorePos++;
        }
    }

    foreach($negative as $word){
        if(strpos($text, $word) !== false){
            $scoreNeg++;
        }
    }

    if($scorePos > $scoreNeg){
        $sentiment = "positive";
    }elseif($scoreNeg > $scorePos){
        $sentiment = "negative";
    }else{
        $sentiment = "neutral";
    }
}

$user_id = $_SESSION['id'];

$sql = "INSERT INTO feedback(
            user_id,
            lecturer_id,
            message,
            sentiment
        )
        VALUES(
            '$user_id',
            '$lecturer_id',
            '$message',
            '$sentiment'
        )";

mysqli_query($conn, $sql);

header("Location: dashboard.php");
exit;