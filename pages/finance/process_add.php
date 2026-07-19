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

/* ==========================================
   CEK METHOD
========================================== */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../index.php?page=finance");
    exit;
}

$user_id = (int) $_SESSION['id'];

/* ==========================================
   AMBIL DATA
========================================== */

$title = trim(mysqli_real_escape_string($conn, $_POST['title']));
$category = trim(mysqli_real_escape_string($conn, $_POST['category']));
$type = mysqli_real_escape_string($conn, $_POST['type']);
$amount = (float) $_POST['amount'];
$transaction_date = $_POST['transaction_date'];
$note = trim(mysqli_real_escape_string($conn, $_POST['note']));

/* ==========================================
   VALIDASI
========================================== */

if (
    empty($title) ||
    empty($category) ||
    empty($type) ||
    empty($transaction_date) ||
    $amount <= 0
) {
    header("Location: ../../index.php?page=finance");
    exit;
}

/* ==========================================
   SIMPAN DATA
========================================== */

$sql = "
INSERT INTO finance_transactions
(
    user_id,
    title,
    category,
    type,
    amount,
    note,
    transaction_date
)
VALUES
(
    '$user_id',
    '$title',
    '$category',
    '$type',
    '$amount',
    '$note',
    '$transaction_date'
)
";

$query = mysqli_query($conn, $sql);

/* ==========================================
   HASIL
========================================== */

if ($query) {

    header("Location: ../../index.php?page=finance");
    exit;

}

die("Gagal menyimpan transaksi : " . mysqli_error($conn));

?>