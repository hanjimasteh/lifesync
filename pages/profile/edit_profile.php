<?php

session_start();
require_once "../../config/koneksi.php";

if(!isset($_SESSION['id'])){
    header("Location: ../../auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['id'];

$query = mysqli_query($conn,"
SELECT *
FROM users
WHERE id='$user_id'
LIMIT 1
");

$user = mysqli_fetch_assoc($query);

if(!$user){
    die("User tidak ditemukan.");
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Profile</title>

<link rel="stylesheet" href="../../assets/css/style.css">
<link rel="stylesheet" href="../../assets/css/profile.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<div class="profile-edit-page">

<div class="profile-edit-card">

<div class="learning-form-grid">

<h1>

<i class="fa-solid fa-user-pen"></i>

Edit Profile

</h1>

<p>

Perbarui informasi akunmu.

</p>

</div>

<form
action="process_edit_profile.php"
method="POST"
enctype="multipart/form-data">

<input
type="hidden"
name="old_photo"
value="<?= $user['photo']; ?>">
<div class="learning-form-grid">

    <!-- FOTO -->

    <div class="learning-form-group full">

        <label>Foto Profil</label>

        <div class="profile-upload">

            <img
            src="../../assets/images/profile/<?= htmlspecialchars($user['photo']); ?>"
            class="profile-preview"
            id="previewImage"
            alt="Profile">

            <input
            type="file"
            name="photo"
            id="photoInput"
            accept=".jpg,.jpeg,.png,.webp">

        </div>

    </div>

    <!-- NAMA -->

   <div class="profile-form-group">

        <label>Nama Lengkap</label>

        <input
        type="text"
        name="fullname"
        value="<?= htmlspecialchars($user['fullname']); ?>"
        required>

    </div>

    <!-- USERNAME -->
<div class="profile-form-group">

        <label>Username</label>

        <input
        type="text"
        name="username"
        value="<?= htmlspecialchars($user['username']); ?>"
        required>

    </div>

    <!-- EMAIL -->

   <div class="profile-form-group full">

        <label>Email</label>

        <input
        type="email"
        name="email"
        value="<?= htmlspecialchars($user['email']); ?>"
        required>

    </div>

</div>

<div class="profile-action">

    <a
    href="../../index.php?page=profile"
    class="btn-cancel">

        Batal

    </a>

    <button
    type="submit"
    class="btn-save">

        <i class="fa-solid fa-floppy-disk"></i>

        Simpan Perubahan

    </button>

</div>

</form>

</div>

</div>

<script>

const photoInput=document.getElementById("photoInput");

const preview=document.getElementById("previewImage");

photoInput.addEventListener("change",function(){

    const file=this.files[0];

    if(file){

        preview.src=URL.createObjectURL(file);

    }

});

</script>

</body>

</html>