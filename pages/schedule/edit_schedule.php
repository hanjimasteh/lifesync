<?php

session_start();

require_once "../../config/koneksi.php";

if(!isset($_SESSION['id'])){
    header("Location: ../../auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['id'];

$id = (int)$_GET['id'];

$query = mysqli_query($conn,"
SELECT *
FROM schedules
WHERE id='$id'
AND user_id='$user_id'
");

if(mysqli_num_rows($query)==0){

    die("Jadwal tidak ditemukan.");

}

$row = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<title>Edit Schedule</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<link rel="stylesheet"
href="../../assets/css/schedule.css">

</head>

<body>

<div class="modal active">

<div class="modal-content">

<div class="modal-header">

<h2>

<i class="fa-solid fa-pen"></i>

Edit Jadwal

</h2>

</div>

<form
action="process_edit.php"
method="POST">

<input
type="hidden"
name="id"
value="<?= $row['id']; ?>">

<div class="form-group">

<label>Judul</label>

<input
type="text"
name="title"
value="<?= htmlspecialchars($row['title']); ?>"
required>

</div>

<div class="form-group">

<label>Deskripsi</label>

<textarea
name="description"
rows="4"><?= htmlspecialchars($row['description']); ?></textarea>

</div>

<div class="form-group">

<label>Tanggal</label>

<input
type="date"
name="schedule_date"
value="<?= $row['schedule_date']; ?>"
required>

</div>

<div class="form-group">

<label>Jam Mulai</label>

<input
type="time"
name="start_time"
value="<?= substr($row['start_time'],0,5); ?>"
required>

</div>

<div class="form-group">

<label>Jam Selesai</label>

<input
type="time"
name="end_time"
value="<?= substr($row['end_time'],0,5); ?>"
required>

</div>

<div class="form-group">

<label>Status</label>

<select name="status">

<option value="Belum"
<?= $row['status']=="Belum"?"selected":""; ?>>

Belum

</option>

<option value="Selesai"
<?= $row['status']=="Selesai"?"selected":""; ?>>

Selesai

</option>

</select>

</div>

<button
type="submit"
class="save-btn">

<i class="fa-solid fa-floppy-disk"></i>

Update Jadwal

</button>

<br><br>

<a
href="../../index.php?page=schedule"
class="delete-btn"
style="display:block;text-align:center;text-decoration:none;">

Kembali

</a>

</form>

</div>

</div>

</body>

</html>