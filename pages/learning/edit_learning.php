<?php

session_start();
require_once "../../config/koneksi.php";

if(!isset($_SESSION['id'])){
    header("Location: ../../auth/login.php");
    exit;
}

$user_id=(int)$_SESSION['id'];
$id=(int)$_GET['id'];

$query=mysqli_query($conn,"
SELECT *
FROM learning
WHERE id='$id'
AND user_id='$user_id'
");

$data=mysqli_fetch_assoc($query);

if(!$data){
    die("Data tidak ditemukan.");
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<title>Edit Learning</title>

<link rel="stylesheet" href="../../assets/css/style.css">
<link rel="stylesheet" href="../../assets/css/learning.css">

</head>

<body>

<div class="learning-edit-page">

    <div class="learning-edit-card">

        <div class="learning-edit-header">

            <h1>
                <i class="fa-solid fa-book-open"></i>
                Edit Materi
            </h1>

            <p>
                Perbarui materi belajarmu.
            </p>

        </div>

  <form action="process_edit.php" method="POST">

<input
type="hidden"
name="id"
value="<?= $data['id']; ?>">

<div class="learning-form-grid">

    <div class="learning-form-group full">

        <label>Judul Materi</label>

        <input
        type="text"
        name="title"
        value="<?= htmlspecialchars($data['title']); ?>"
        required>

    </div>

    <div class="learning-form-group full">

        <label>Deskripsi</label>

        <textarea
        name="description"
        rows="5"><?= htmlspecialchars($data['description']); ?></textarea>

    </div>

    <div class="learning-form-group">

        <label>Target Hari</label>

        <input
        type="number"
        name="target_days"
        value="<?= $data['target_days']; ?>"
        required>

    </div>

    <div class="learning-form-group">

        <label>Progress Hari</label>

        <input
        type="number"
        name="current_days"
        value="<?= $data['current_days']; ?>"
        required>

    </div>

    <div class="learning-form-group">

        <label>Durasi / Hari (Menit)</label>

        <input
        type="number"
        name="daily_minutes"
        value="<?= $data['daily_minutes']; ?>"
        required>

    </div>

    <div class="learning-form-group">

        <label>Status</label>

        <select name="status">

            <option
            value="Berjalan"
            <?= $data['status']=="Berjalan" ? "selected" : ""; ?>>

                Berjalan

            </option>

            <option
            value="Selesai"
            <?= $data['status']=="Selesai" ? "selected" : ""; ?>>

                Selesai

            </option>

        </select>

    </div>

    <div class="learning-form-group">

        <label>Tanggal Mulai</label>

        <input
        type="date"
        name="start_date"
        value="<?= $data['start_date']; ?>"
        required>

    </div>

    <div class="learning-form-group">

        <label>Tanggal Target</label>

        <        <input
        type="date"
        name="target_date"
        value="<?= $data['target_date']; ?>"
        required>

    </div>

</div>

<div class="learning-action">

    <a
    href="../../index.php?page=learning"
    class="btn-cancel">

        <i class="fa-solid fa-arrow-left"></i>

        Batal

    </a>

    <button
    type="submit"
    class="btn-save">

        <i class="fa-solid fa-floppy-disk"></i>

        Update Materi

    </button>

</div>

</form>

    </div>

</div>

</body>

</html>