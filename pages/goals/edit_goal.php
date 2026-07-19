<?php

session_start();
require_once "../../config/koneksi.php";

if (!isset($_SESSION['id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['id'];
$id = (int)$_GET['id'];

$query = mysqli_query($conn,"
SELECT *
FROM goals
WHERE id='$id'
AND user_id='$user_id'
");

if(mysqli_num_rows($query)==0){
    die("Goals tidak ditemukan.");
}

$row = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Edit Goals</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<link rel="stylesheet" href="../../assets/css/goals.css">

</head>

<body class="edit-goal-page">

<div class="modal active">

<div class="modal-content">

<div class="modal-header">

<h2>

<i class="fa-solid fa-pen"></i>

Edit Goals

</h2>

</div>

<form
action="process_edit.php"
method="POST"
enctype="multipart/form-data">

<input
type="hidden"
name="id"
value="<?= $row['id']; ?>">

<input
type="hidden"
name="old_image"
value="<?= $row['image']; ?>">

<div class="form-group">

<label>Foto Goals</label>

<input
type="file"
name="image"
accept="image/*">

</div>

<?php if(!empty($row['image'])): ?>

<div style="margin-bottom:20px;">

<img
src="../../assets/images/goals/<?= $row['image']; ?>"
style="width:180px;border-radius:12px;">

</div>

<?php endif; ?>

<div class="form-group">

<label>Judul</label>

<input
type="text"
name="title"
value="<?= htmlspecialchars($row['title']); ?>"
required>

</div>

<div class="form-group">

<label>Kategori</label>

<select name="goal_type">

<option value="Barang" <?= $row['goal_type']=="Barang"?"selected":""; ?>>Barang</option>

<option value="Kendaraan" <?= $row['goal_type']=="Kendaraan"?"selected":""; ?>>Kendaraan</option>

<option value="Rumah" <?= $row['goal_type']=="Rumah"?"selected":""; ?>>Rumah</option>

<option value="Keuangan" <?= $row['goal_type']=="Keuangan"?"selected":""; ?>>Keuangan</option>

<option value="hubungan" <?= $row['goal_type']=="hubungan"?"selected":""; ?>>hubungan</option>

</select>

</div>

<div class="form-group">

<label>Deskripsi</label>

<textarea
name="description"
rows="5"><?= htmlspecialchars($row['description']); ?></textarea>

</div>

<button
type="submit"
class="save-btn">

<i class="fa-solid fa-floppy-disk"></i>

Update Goals

</button>

<br><br>

<a
href="../../index.php?page=goals"
class="delete-btn"
style="display:block;text-align:center;text-decoration:none;">

Kembali

</a>

</form>

</div>

</div>

</body>

</html>