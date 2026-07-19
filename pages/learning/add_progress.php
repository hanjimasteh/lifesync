<?php

session_start();

require_once "../../config/koneksi.php";

if(!isset($_SESSION['id'])){

    header("Location: ../../auth/login.php");
    exit;

}

$user_id=(int)$_SESSION['id'];

$id=(int)$_GET['id'];

$q=mysqli_query($conn,"

SELECT *

FROM learning

WHERE id='$id'

AND user_id='$user_id'

");

$data=mysqli_fetch_assoc($q);

if(!$data){

    die("Data tidak ditemukan");

}

$current=$data['current_days']+1;

$status="Berjalan";

if($current >= $data['target_days']){

    $current=$data['target_days'];

    $status="Selesai";

}

mysqli_query($conn,"

UPDATE learning

SET

current_days='$current',

status='$status'

WHERE id='$id'

");

header("Location: ../../index.php?page=learning");

exit;

?>