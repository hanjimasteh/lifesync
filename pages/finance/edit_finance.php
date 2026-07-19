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
   AMBIL DATA TRANSAKSI
========================================== */

$data = mysqli_query($conn, "
SELECT *
FROM finance_transactions
WHERE id='$id'
AND user_id='$user_id'
LIMIT 1
");

if (!$data || mysqli_num_rows($data) == 0) {
    header("Location: ../../index.php?page=finance");
    exit;
}

$row = mysqli_fetch_assoc($data);

/* ==========================================
   UPDATE DATA
========================================== */

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $title = trim(mysqli_real_escape_string($conn, $_POST['title']));
    $category = trim(mysqli_real_escape_string($conn, $_POST['category']));
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $amount = (float) $_POST['amount'];
    $transaction_date = $_POST['transaction_date'];
    $note = trim(mysqli_real_escape_string($conn, $_POST['note']));

    if (
        empty($title) ||
        empty($category) ||
        empty($transaction_date) ||
        $amount <= 0
    ) {

        $error = "Data tidak valid.";

    } else {

        mysqli_query($conn, "
        UPDATE finance_transactions
        SET
            title='$title',
            category='$category',
            type='$type',
            amount='$amount',
            note='$note',
            transaction_date='$transaction_date'
        WHERE id='$id'
        AND user_id='$user_id'
        ");

        header("Location: ../../index.php?page=finance");
        exit;
    }

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Transaksi</title>

<link rel="stylesheet"
href="../../assets/css/finance.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<div class="finance-form">

<h2>

<i class="fa-solid fa-pen-to-square"></i>

Edit Transaksi

</h2>

<?php if(isset($error)): ?>

<div class="error-message">

<?= $error; ?>

</div>

<?php endif; ?>

<form method="POST">

<div class="form-group">

<label>Judul</label>

<input
type="text"
name="title"
maxlength="150"
value="<?= htmlspecialchars($row['title']); ?>"
required>

</div>

<div class="form-group">

<label>Nominal</label>

<input
type="number"
name="amount"
min="1"
value="<?= $row['amount']; ?>"
required>

</div>

<div class="form-group">

<label>Jenis</label>

<select name="type">

<option
value="Pemasukan"
<?= $row['type']=="Pemasukan" ? "selected" : ""; ?>>

Pemasukan

</option>

<option
value="Pengeluaran"
<?= $row['type']=="Pengeluaran" ? "selected" : ""; ?>>

Pengeluaran

</option>

</select>

</div>

<div class="form-group">

<label>Kategori</label>

<input
type="text"
name="category"
maxlength="100"
value="<?= htmlspecialchars($row['category']); ?>"
required>

</div>

<div class="form-group">

<label>Tanggal</label>

<input
type="date"
name="transaction_date"
value="<?= $row['transaction_date']; ?>"
required>

</div>

<div class="form-group">

<label>Catatan</label>

<textarea
name="note"
rows="5"
maxlength="500"><?= htmlspecialchars($row['note']); ?></textarea>

</div>

<div class="form-action">

<button
type="submit"
class="save-btn">

<i class="fa-solid fa-floppy-disk"></i>

Update Transaksi

</button>

<a
href="../../index.php?page=finance"
class="cancel-btn">

Batal

</a>

</div>

</form>

</div>

</body>

</html>