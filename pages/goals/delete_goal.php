<?php

session_start();

require_once "../../config/koneksi.php";

if(!isset($_SESSION['id'])){
    header("Location: ../../auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['id'];

$id = (int)$_GET['id'];

/* ==========================================
   AMBIL DATA FOTO
========================================== */

$query = mysqli_query($conn,"
SELECT image
FROM goals
WHERE id='$id'
AND user_id='$user_id'
");

if(mysqli_num_rows($query)==0){

    header("Location: ../../index.php?page=goals");
    exit;

}

$data = mysqli_fetch_assoc($query);

$image = $data['image'];

/* ==========================================
   HAPUS FOTO
========================================== */

if($image != ""){

    $path = "../../assets/images/goals/".$image;

    if(file_exists($path)){

        unlink($path);

    }

}

/* ==========================================
   HAPUS DATABASE
========================================== */

$delete = mysqli_query($conn,"
DELETE FROM goals
WHERE id='$id'
AND user_id='$user_id'
");

if($delete){

    header("Location: ../../index.php?page=goals");
    exit;

}else{

    echo mysqli_error($conn);

}