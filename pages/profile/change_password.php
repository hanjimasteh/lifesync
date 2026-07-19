<?php

session_start();
require_once "../../config/koneksi.php";

if(!isset($_SESSION['id'])){
    header("Location: ../../auth/login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Ganti Password</title>

<link rel="stylesheet" href="../../assets/css/style.css">
<link rel="stylesheet" href="../../assets/css/profile.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<div class="profile-edit-page">

<div class="profile-edit-card">

<div class="profile-edit-header">

<h1>

<i class="fa-solid fa-lock"></i>

Ganti Password

</h1>

<p>

Gunakan password yang kuat agar akun tetap aman.

</p>

</div>

<form
action="process_change_password.php"
method="POST">
<div class="profile-form-grid">

    <!-- PASSWORD LAMA -->

    <div class="profile-form-group full">

        <label>Password Lama</label>

        <div class="password-input">

            <input
            type="password"
            name="old_password"
            id="oldPassword"
            placeholder="Masukkan password lama"
            required>

            <i
            class="fa-solid fa-eye toggle-password"
            data-target="oldPassword"></i>

        </div>

    </div>

    <!-- PASSWORD BARU -->

    <div class="profile-form-group full">

        <label>Password Baru</label>

        <div class="password-input">

            <input
            type="password"
            name="new_password"
            id="newPassword"
            placeholder="Masukkan password baru"
            required>

            <i
            class="fa-solid fa-eye toggle-password"
            data-target="newPassword"></i>

        </div>

    </div>

    <!-- KONFIRMASI -->

    <div class="profile-form-group full">

        <label>Konfirmasi Password Baru</label>

        <div class="password-input">

            <input
            type="password"
            name="confirm_password"
            id="confirmPassword"
            placeholder="Ulangi password baru"
            required>

            <i
            class="fa-solid fa-eye toggle-password"
            data-target="confirmPassword"></i>

        </div>

    </div>

</div>
<div class="password-note">

    <i class="fa-solid fa-shield-halved"></i>

    <div>

        <h4>Tips Password Aman</h4>

        <p>

            Gunakan minimal 8 karakter, kombinasi huruf besar, huruf kecil,
            angka, dan simbol agar akun LifeSync tetap aman.

        </p>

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

        Simpan Password

    </button>

</div>

</form>

</div>

</div>

<script>

document.querySelectorAll(".toggle-password").forEach(icon=>{

    icon.addEventListener("click",()=>{

        const input=document.getElementById(icon.dataset.target);

        if(input.type==="password"){

            input.type="text";

            icon.classList.remove("fa-eye");

            icon.classList.add("fa-eye-slash");

        }else{

            input.type="password";

            icon.classList.remove("fa-eye-slash");

            icon.classList.add("fa-eye");

        }

    });

});

</script>

</body>

</html>