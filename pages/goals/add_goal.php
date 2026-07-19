<?php
session_start();
require_once "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['id'];

if(isset($_POST['save'])){

    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $target = $_POST['target'];
    $unit = $_POST['unit'];
    $deadline = $_POST['deadline'];

    mysqli_query($conn,"
    INSERT INTO goals
    (
        user_id,
        title,
        description,
        target,
        progress,
        unit,
        deadline,
        status
    )
    VALUES
    (
        '$user_id',
        '$title',
        '$description',
        '$target',
        '0',
        '$unit',
        '$deadline',
        'Belum'
    )
    ");

    header("Location: goals.php");
    exit;

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Goal</title>

<link rel="stylesheet" href="../assets/css/goals.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<div class="container">

<div class="header">

<h1>

<i class="fa-solid fa-plus"></i>

Tambah Goal

</h1>

<a href="goals.php" class="btn-add">

← Kembali

</a>

</div>

<form method="POST" class="goal-form">

<label>Nama Goal</label>

<input
type="text"
name="title"
required>

<label>Deskripsi</label>

<textarea
name="description"
rows="4"></textarea>

<label>Target</label>

<input
type="number"
step="0.01"
name="target"
required>

<label>Satuan</label>

<select name="unit">

<option value="Jam">Jam</option>

<option value="Hari">Hari</option>

<option value="Buku">Buku</option>

<option value="Kali">Kali</option>

<option value="Rupiah">Rupiah</option>

<option value="Kg">Kg</option>

<option value="Custom">Custom</option>

</select>

<label>Deadline</label>

<input
type="date"
name="deadline"
required>

<button
type="submit"
name="save"
class="btn-save">

<i class="fa-solid fa-floppy-disk"></i>

Simpan Goal

</button>

</form>

</div>

</body>

</html>