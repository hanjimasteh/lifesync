<?php

session_start();

require_once "../../config/koneksi.php";

if(!isset($_SESSION['id'])){
    header("Location: ../../auth/login.php");
    exit;
}

$user_id=(int)$_SESSION['id'];

$old_password=$_POST['old_password'];
$new_password=$_POST['new_password'];
$confirm_password=$_POST['confirm_password'];

/* ==========================================
   AMBIL PASSWORD USER
========================================== */

$query=mysqli_query($conn,"
SELECT password
FROM users
WHERE id='$user_id'
LIMIT 1
");

$user=mysqli_fetch_assoc($query);

if(!$user){

    die("User tidak ditemukan.");

}

/* ==========================================
   PASSWORD LAMA SALAH
========================================== */

if(!password_verify($old_password,$user['password'])){

    echo "<script>

    alert('Password lama salah!');

    window.history.back();

    </script>";

    exit;

}

/* ==========================================
   PASSWORD BARU TIDAK SAMA
========================================== */

if($new_password!=$confirm_password){

    echo "<script>

    alert('Konfirmasi password tidak cocok!');

    window.history.back();

    </script>";

    exit;

}

/* ==========================================
   MINIMAL 6 KARAKTER
========================================== */

if(strlen($new_password)<6){

    echo "<script>

    alert('Password minimal 6 karakter!');

    window.history.back();

    </script>";

    exit;

}

/* ==========================================
   HASH PASSWORD
========================================== */

$password=password_hash($new_password,PASSWORD_DEFAULT);

/* ==========================================
   UPDATE DATABASE
========================================== */

$update=mysqli_query($conn,"

UPDATE users SET

password='$password'

WHERE id='$user_id'

");

if($update){

    echo "<script>

    alert('Password berhasil diperbarui.');

    window.location='../../index.php?page=profile';

    </script>";

}else{

    die(mysqli_error($conn));

}