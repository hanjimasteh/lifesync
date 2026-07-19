<?php

session_start();

require_once "../../config/koneksi.php";

if(!isset($_SESSION['id'])){

    header("Location: ../../auth/login.php");
    exit;

}

$user_id = (int)$_SESSION['id'];

$id = (int)$_POST['id'];

$title = mysqli_real_escape_string($conn,$_POST['title']);
$description = mysqli_real_escape_string($conn,$_POST['description']);
$schedule_date = $_POST['schedule_date'];
$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];
$status = mysqli_real_escape_string($conn,$_POST['status']);

$query = mysqli_query($conn,"

UPDATE schedules SET

title='$title',

description='$description',

schedule_date='$schedule_date',

start_time='$start_time',

end_time='$end_time',

status='$status'

WHERE id='$id'

AND user_id='$user_id'

");

if($query){

    header("Location: ../../index.php?page=schedule");
    exit;

}else{

    die(mysqli_error($conn));

}

?>