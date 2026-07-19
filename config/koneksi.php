<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "lifesync";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database gagal terhubung.");
}

mysqli_set_charset($conn, "utf8mb4");
date_default_timezone_set("Asia/Jakarta");