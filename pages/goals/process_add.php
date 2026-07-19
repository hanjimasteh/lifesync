<?php

session_start();

require_once "../../config/koneksi.php";

if(!isset($_SESSION['id'])){
    header("Location: ../../auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['id'];

$title = mysqli_real_escape_string($conn,$_POST['title']);
$goal_type = mysqli_real_escape_string($conn,$_POST['goal_type']);
$description = mysqli_real_escape_string($conn,$_POST['description']);

$image = "";

if(isset($_FILES['image']) && $_FILES['image']['error']==0){

    $folder="../../assets/images/goals/";

    if(!is_dir($folder)){
        mkdir($folder,0777,true);
    }

    $ext = strtolower(pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION));

    $allowed = ["jpg","jpeg","png","webp"];

    if(in_array($ext,$allowed)){

        $image = time()."_".uniqid().".".$ext;

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $folder.$image
        );

    }

}

$query = mysqli_query($conn,"
INSERT INTO goals
(
user_id,
goal_type,
title,
description,
image,
created_at
)
VALUES
(
'$user_id',
'$goal_type',
'$title',
'$description',
'$image',
NOW()
)
");

if($query){

    header("Location: ../../index.php?page=goals");
    exit;

}else{

    echo mysqli_error($conn);

}