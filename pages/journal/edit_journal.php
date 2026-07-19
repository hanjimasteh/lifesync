<?php

session_start();

require_once "../../config/koneksi.php";

if(!isset($_SESSION['id'])){
    header("Location: ../../auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['id'];
$id = (int)$_GET['id'];

$q = mysqli_query($conn,"
SELECT *
FROM journals
WHERE id='$id'
AND user_id='$user_id'
");

if(mysqli_num_rows($q)==0){
    die("Journal tidak ditemukan.");
}

$data = mysqli_fetch_assoc($q);

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<title>Edit Journal</title>

<link rel="stylesheet" href="../../assets/css/journal.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<div class="journal-page">

<h1>Edit Journal</h1>

<form action="process_edit.php" method="POST">

<input
type="hidden"
name="id"
value="<?= $data['id'] ?>">

<div class="form-group">

<label>Judul</label>

<input
type="text"
name="title"
value="<?= htmlspecialchars($data['title']) ?>"
required>

</div>

<div class="form-group">

<label>Tanggal</label>

<input
type="date"
name="journal_date"
value="<?= $data['journal_date'] ?>"
required>

</div>

<div class="form-group">

<label>Isi Journal</label>

<textarea
name="content"
rows="10"
required><?= htmlspecialchars($data['content']) ?></textarea>

</div>

<button
type="submit"
class="save-btn">

<i class="fa-solid fa-floppy-disk"></i>

Update Journal

</button>

</form>

</div>

</body>

</html>