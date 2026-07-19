<?php

session_start();
require_once "../../config/koneksi.php";

if(!isset($_SESSION['id'])){
    exit;
}

$user_id=(int)$_SESSION['id'];

$theme=$_POST['theme'] ?? "dark";
$notifications=isset($_POST['notifications']) ? 1 : 0;

/* ===============================
   UPDATE SETTINGS
================================ */

mysqli_query($conn,"
UPDATE settings
SET
theme='$theme',
notifications='$notifications'
WHERE user_id='$user_id'
");

echo "success";