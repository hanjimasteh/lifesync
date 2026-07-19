<?php

session_start();

require_once "../../config/koneksi.php";

if(!isset($_SESSION['id'])){
    header("Location: ../../auth/login.php");
    exit;
}

$user_id=(int)$_SESSION['id'];

$fullname=mysqli_real_escape_string($conn,$_POST['fullname']);
$username=mysqli_real_escape_string($conn,$_POST['username']);
$email=mysqli_real_escape_string($conn,$_POST['email']);

$oldPhoto=$_POST['old_photo'];
$photo=$oldPhoto;

/* ==========================================
   UPLOAD FOTO BARU
========================================== */

if(isset($_FILES['photo']) && $_FILES['photo']['error']==0){

    $folder="../../assets/images/profile/";

    if(!is_dir($folder)){
        mkdir($folder,0777,true);
    }

    $ext=strtolower(pathinfo($_FILES['photo']['name'],PATHINFO_EXTENSION));

    $allowed=["jpg","jpeg","png","webp"];

    if(in_array($ext,$allowed)){

        if(
            $oldPhoto!="default.png" &&
            file_exists($folder.$oldPhoto)
        ){
            unlink($folder.$oldPhoto);
        }

        $photo=time()."_".uniqid().".".$ext;

        move_uploaded_file(
            $_FILES['photo']['tmp_name'],
            $folder.$photo
        );

    }

}

/* ==========================================
   UPDATE USER
========================================== */

$query=mysqli_query($conn,"

UPDATE users SET

fullname='$fullname',

username='$username',

email='$email',

photo='$photo'

WHERE id='$user_id'

");

if($query){

    $_SESSION['username']=$username;

    header("Location: ../../index.php?page=profile");
    exit;

}else{

    die(mysqli_error($conn));

}