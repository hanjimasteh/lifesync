<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once "../config/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = mysqli_real_escape_string($conn, trim($_POST['fullname']));
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // Cek password
    if ($password !== $confirm) {

        die("Password dan Konfirmasi Password tidak sama!");

    }

    // Cek username / email
    $cek = mysqli_query($conn, "
        SELECT id
        FROM users
        WHERE username='$username'
        OR email='$email'
        LIMIT 1
    ");

    if (mysqli_num_rows($cek) > 0) {

        die("Username atau Email sudah digunakan!");

    }

    // Hash password
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Simpan user
    $insert = mysqli_query($conn, "

        INSERT INTO users
        (
            fullname,
            username,
            email,
            password,
            created_at
        )

        VALUES
        (
            '$fullname',
            '$username',
            '$email',
            '$passwordHash',
            NOW()
        )

    ");

    if ($insert) {

        header("Location: login.php?success=1");
        exit;

    } else {

        die("Register gagal : " . mysqli_error($conn));

    }

} else {

    header("Location: register.php");
    exit;

}