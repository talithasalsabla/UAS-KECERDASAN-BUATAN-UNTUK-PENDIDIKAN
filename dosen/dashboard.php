<?php
session_start();
include "../config/koneksi.php";

if(
    !isset($_SESSION['id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] != 'dosen'
){
    header("Location: ../auth/login.php");
    exit;
}

$lecturer_id = $_SESSION['lecturer_id'];

$total = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM feedback
WHERE lecturer_id='$lecturer_id'
"));

$positive = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM feedback
WHERE lecturer_id='$lecturer_id'
AND sentiment='positive'
"));

$negative = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM feedback
WHERE lecturer_id='$lecturer_id'
AND sentiment='negative'
"));

$neutral = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM feedback
WHERE lecturer_id='$lecturer_id'
AND sentiment='neutral'
"));

$data = mysqli_query($conn,"
SELECT feedback.*, lecturers.name AS nama_dosen
FROM feedback
LEFT JOIN lecturers
ON feedback.lecturer_id = lecturers.id
WHERE feedback.lecturer_id='$lecturer_id'
ORDER BY feedback.id DESC
");

$nama_dosen = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT name
FROM lecturers
WHERE id='$lecturer_id'
"));
?>

<!DOCTYPE html>

<html>
<head>
    <title>Dashboard Dosen</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<div class="container">

<div class="welcome-box">

<h1>Dashboard Dosen</h1>

<p>
Selamat datang,
<b><?= $_SESSION['username']; ?></b>
</p>

</div>

<h2>Statistik Sentimen</h2>

<div class="stats">

    <div class="card">
        <h3>Total</h3>
        <p><?= $total ?></p>
    </div>

    <div class="card">
        <h3>Positif</h3>
        <p><?= $positive ?></p>
    </div>

    <div class="card">
        <h3>Negatif</h3>
        <p><?= $negative ?></p>
    </div>

    <div class="card">
        <h3>Netral</h3>
        <p><?= $neutral ?></p>
    </div>

</div>

<h3>Grafik Sentimen</h3>

<div class="card">
    <canvas id="sentimentChart"></canvas>
</div>

<hr>

<h2>Daftar Feedback Mahasiswa</h2>

<?php while($d = mysqli_fetch_assoc($data)){ ?>

    <div class="feedback-item">

<span class="
<?php
if($d['sentiment'] == 'positive'){
    echo 'badge-positive';
}elseif($d['sentiment'] == 'negative'){
    echo 'badge-negative';
}else{
    echo 'badge-neutral';
}
?>
">
<?= strtoupper($d['sentiment']); ?>
</span>

        <br><br>

        <?= $d['message']; ?>

    </div>

<?php } ?>

<a class="logout" href="../auth/logout.php">
    Logout
</a>

</div>

<script>

const ctx = document
    .getElementById('sentimentChart')
    .getContext('2d');

new Chart(ctx,{
    type:'bar',
    data:{
        labels:[
            'Positif',
            'Negatif',
            'Netral'
        ],
        datasets:[{
            label:'Jumlah Feedback',
            data:[
                <?= $positive ?>,
                <?= $negative ?>,
                <?= $neutral ?>
            ],
            backgroundColor:[
                '#4CAF50',
                '#F44336',
                '#FFC107'
            ]
        }]
    }
});

</script>

</body>
</html>