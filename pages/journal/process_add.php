<?php

session_start();

require_once "../../config/koneksi.php";

if (!isset($_SESSION['id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$user_id = $_SESSION['id'];

$title = mysqli_real_escape_string($conn, $_POST['title']);
$content = mysqli_real_escape_string($conn, $_POST['content']);
$journal_date = $_POST['journal_date'];

$query = mysqli_query($conn, "
INSERT INTO journals
(
    user_id,
    title,
    content,
    journal_date
)
VALUES
(
    '$user_id',
    '$title',
    '$content',
    '$journal_date'
)
");

if($query){

    header("Location: ../../index.php?page=journal");

}else{

    echo mysqli_error($conn);

}