<?php
session_start();

include "../config/koneksi.php";

if(
    !isset($_SESSION['id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] != 'mahasiswa'
){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['id'];

$data = mysqli_query($conn,"
SELECT
    feedback.*,
    lecturers.name AS lecturer_name
FROM feedback
LEFT JOIN lecturers
ON feedback.lecturer_id = lecturers.id
WHERE feedback.user_id='$user_id'
ORDER BY feedback.id DESC
");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard Mahasiswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

    <div class="welcome-box">

        <h1>Dashboard Mahasiswa</h1>

        <p>
            Selamat datang,
            <b><?= ucwords($_SESSION['username']); ?></b>
        </p>

    </div>

    <h2>Berikan Feedback untuk Dosen</h2>

    <div class="card">

        <form action="kirim_feedback.php" method="POST">

            <select name="lecturer_id" required>

                <option value="">
                    Pilih Dosen
                </option>

                <?php

                $dosen = mysqli_query($conn,"
                SELECT *
                FROM lecturers
                ORDER BY name ASC
                ");

                while($d = mysqli_fetch_assoc($dosen)){
                ?>

                <option value="<?= $d['id']; ?>">
                    <?= $d['name']; ?>
                </option>

                <?php } ?>

            </select>

            <br><br>

            <textarea
                name="message"
                rows="5"
                placeholder="Tulis pengalaman atau masukan Anda terhadap dosen..."
                required
            ></textarea>

            <br><br>

            <button type="submit">
                Kirim Feedback
            </button>

        </form>

    </div>

    <h2>Riwayat Feedback</h2>

    <?php if(mysqli_num_rows($data) > 0){ ?>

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

            <b><?= $d['lecturer_name']; ?></b>

            <br><br>

            <?= $d['message']; ?>

            <br><br>

            <a
                class="action-link"
                href="hapus_feedback.php?id=<?= $d['id']; ?>"
                onclick="return confirm('Yakin ingin menghapus feedback ini?')"
            >
                Hapus
            </a>

            |

            <a
                class="action-link"
                href="edit_feedback.php?id=<?= $d['id']; ?>"
            >
                Edit
            </a>

        </div>

        <?php } ?>

    <?php }else{ ?>

        <div class="feedback-item">
            Belum ada feedback yang dikirim.
        </div>

    <?php } ?>

    <br>

    <a class="logout" href="../auth/logout.php">
        Logout
    </a>

</div>

</body>
</html>