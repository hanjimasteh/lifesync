<?php

session_start();

require_once "../../config/koneksi.php";

if(!isset($_SESSION['id'])){

    header("Location: ../../auth/login.php");
    exit;

}

$user_id=(int)$_SESSION['id'];

$title=mysqli_real_escape_string($conn,$_POST['title']);
$description=mysqli_real_escape_string($conn,$_POST['description']);

$target_days=(int)$_POST['target_days'];

$daily_minutes=(int)$_POST['daily_minutes'];

$start_date=$_POST['start_date'];

$target_date=$_POST['target_date'];

$status=mysqli_real_escape_string($conn,$_POST['status']);

mysqli_query($conn,"

INSERT INTO learning(

user_id,

title,

description,

target_days,

current_days,

daily_minutes,

start_date,

target_date,

status

)

VALUES(

'$user_id',

'$title',

'$description',

'$target_days',

0,

'$daily_minutes',

'$start_date',

'$target_date',

'$status'

)

");

header("Location: ../../index.php?page=learning");

exit;

?>