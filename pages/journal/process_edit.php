<?php

session_start();

require_once "../../config/koneksi.php";

if (!isset($_SESSION['id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$user_id = (int) $_SESSION['id'];

$id = (int) $_POST['id'];

$title = mysqli_real_escape_string($conn, $_POST['title']);

$content = mysqli_real_escape_string($conn, $_POST['content']);

$journal_date = $_POST['journal_date'];

$query = mysqli_query($conn, "

UPDATE journals

SET

title='$title',

content='$content',

journal_date='$journal_date'

WHERE id='$id'

AND user_id='$user_id'

");

if($query){

    header("Location: ../../index.php?page=journal");

    exit;

}else{

    echo mysqli_error($conn);

}