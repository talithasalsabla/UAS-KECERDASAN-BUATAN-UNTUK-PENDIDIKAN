<?php
session_start();
include "../config/koneksi.php";

$id = $_POST['id'];
$message = trim($_POST['message']);
$user_id = $_SESSION['id'];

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

mysqli_query($conn,"
UPDATE feedback
SET
    message='$message',
    sentiment='$sentiment'
WHERE id='$id'
AND user_id='$user_id'
");

header("Location: dashboard.php");
exit;