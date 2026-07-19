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
$goal_type = mysqli_real_escape_string($conn,$_POST['goal_type']);
$description = mysqli_real_escape_string($conn,$_POST['description']);

$oldImage = $_POST['old_image'];
$image = $oldImage;

/* ==========================================
   UPLOAD FOTO BARU
========================================== */

if(isset($_FILES['image']) && $_FILES['image']['error']==0){

    $folder = "../../assets/images/goals/";

    $ext = strtolower(pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION));

    $allowed = ["jpg","jpeg","png","webp"];

    if(in_array($ext,$allowed)){

        if($oldImage != "" && file_exists($folder.$oldImage)){

            unlink($folder.$oldImage);

        }

        $image = time()."_".uniqid().".".$ext;

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $folder.$image
        );

    }

}

/* ==========================================
   UPDATE DATABASE
========================================== */

$query = mysqli_query($conn,"

UPDATE goals SET

goal_type='$goal_type',

title='$title',

description='$description',

image='$image'

WHERE id='$id'

AND user_id='$user_id'

");

if($query){

    header("Location: ../../index.php?page=goals");
    exit;

}else{

    echo mysqli_error($conn);

}