<?php
session_start();
require_once "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = (int)$_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM goals
WHERE id='$id'
"));

if(isset($_POST['update'])){

    $progress = $_POST['progress'];

    if($progress >= $data['target']){
        $status = "Selesai";
    }else{
        $status = "Belum";
    }

    mysqli_query($conn,"
    UPDATE goals
    SET
    progress='$progress',
    status='$status'
    WHERE id='$id'
    ");

    header("Location: goals.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Update Progress</title>

<link rel="stylesheet" href="../assets/css/goals.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<div class="container">

<div class="header">

<h1>

📈 Update Progress

</h1>

<a href="goals.php" class="btn-add">

← Kembali

</a>

</div>

<form method="POST" class="goal-form">

<label>Nama Goal</label>

<input
type="text"
value="<?= htmlspecialchars($data['title']); ?>"
readonly>

<label>Target</label>

<input
type="text"
value="<?= $data['target']." ".$data['unit']; ?>"
readonly>

<label>Progress Sekarang</label>

<input
type="number"
step="0.01"
name="progress"
value="<?= $data['progress']; ?>"
required>

<button
class="btn-save"
name="update">

Update Progress

</button>

</form>

</div>

</body>

</html>