<?php

session_start();

require_once "../../config/koneksi.php";

if(!isset($_SESSION['id'])){

    header("Location: ../../auth/login.php");
    exit;

}

$user_id = (int)$_SESSION['id'];

$id = (int)$_GET['id'];

mysqli_query($conn,"

DELETE FROM schedules

WHERE id='$id'

AND user_id='$user_id'

");

header("Location: ../../index.php?page=schedule");

exit;

?>