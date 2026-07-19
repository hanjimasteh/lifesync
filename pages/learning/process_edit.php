<?php

session_start();

require_once "../../config/koneksi.php";

if(!isset($_SESSION['id'])){

    header("Location: ../../auth/login.php");
    exit;

}

$user_id=(int)$_SESSION['id'];

$id=(int)$_POST['id'];

$title=mysqli_real_escape_string($conn,$_POST['title']);
$description=mysqli_real_escape_string($conn,$_POST['description']);

$target_days=(int)$_POST['target_days'];
$current_days=(int)$_POST['current_days'];
$daily_minutes=(int)$_POST['daily_minutes'];

$start_date=$_POST['start_date'];
$target_date=$_POST['target_date'];

$status=mysqli_real_escape_string($conn,$_POST['status']);

/* ==========================================
   AUTO STATUS
========================================== */

if($current_days >= $target_days){

    $status="Selesai";

}

/* ==========================================
   UPDATE
========================================== */

$query=mysqli_query($conn,"

UPDATE learning SET

title='$title',

description='$description',

target_days='$target_days',

current_days='$current_days',

daily_minutes='$daily_minutes',

start_date='$start_date',

target_date='$target_date',

status='$status'

WHERE id='$id'

AND user_id='$user_id'

");

if($query){

    header("Location: ../../index.php?page=learning");
    exit;

}else{

    echo mysqli_error($conn);

}

?>