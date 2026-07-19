<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once "../config/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    // Cari user berdasarkan username atau email
    $query = mysqli_query($conn, "
        SELECT *
        FROM users
        WHERE username='$username'
        OR email='$username'
        LIMIT 1
    ");

    if (mysqli_num_rows($query) == 1) {

        $user = mysqli_fetch_assoc($query);

        // Verifikasi password
        if (password_verify($password, $user['password'])) {

            // Simpan Session
            $_SESSION['login']    = true;
            $_SESSION['id']       = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['photo']    = $user['photo'];

            // Update login terakhir
            mysqli_query($conn, "
                UPDATE users
                SET last_login = NOW()
                WHERE id = '{$user['id']}'
            ");

            header("Location: ../index.php");
            exit;

        } else {

            die("Password salah!");

        }

    } else {

        die("Username atau Email tidak ditemukan!");

    }

} else {

    header("Location: login.php");
    exit;

}