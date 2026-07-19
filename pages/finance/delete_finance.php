<?php

session_start();
require_once "../../config/koneksi.php";

/* ==========================================
   CEK LOGIN
========================================== */

if (!isset($_SESSION['id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$user_id = (int) $_SESSION['id'];

/* ==========================================
   CEK ID
========================================== */

if (!isset($_GET['id'])) {
    header("Location: ../../index.php?page=finance");
    exit;
}

$id = (int) $_GET['id'];

/* ==========================================
   HAPUS TRANSAKSI
========================================== */

mysqli_query($conn, "
DELETE FROM finance_transactions
WHERE id = '$id'
AND user_id = '$user_id'
LIMIT 1
");

/* ==========================================
   KEMBALI KE HALAMAN FINANCE
========================================== */

header("Location: ../../index.php?page=finance");
exit;

?>