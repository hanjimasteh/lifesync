<?php

require_once "config/koneksi.php";

$user_id = (int)$_SESSION['id'];

/* ==========================================
   FINANCE
========================================== */

$qFinance = mysqli_query($conn,"
SELECT
COALESCE(SUM(CASE WHEN type='Pemasukan' THEN amount END),0) income,
COALESCE(SUM(CASE WHEN type='Pengeluaran' THEN amount END),0) expense
FROM finance_transactions
WHERE user_id='$user_id'
");


if(!$qFinance){

    die("Finance Error : ".mysqli_error($conn));

}

$finance = mysqli_fetch_assoc($qFinance);
/* ==========================================
   GOALS
========================================== */

$qGoals = mysqli_query($conn,"
SELECT
COUNT(*) total,
SUM(CASE WHEN status='Selesai' THEN 1 ELSE 0 END) selesai
FROM goals
WHERE user_id='$user_id'
");
if(!$qGoals){

    die("Goals Error : ".mysqli_error($conn));

}
$goals = mysqli_fetch_assoc($qGoals);

/* ==========================================
   LEARNING
========================================== */

$qLearning = mysqli_query($conn,"
SELECT
COUNT(*) total,
SUM(CASE WHEN status='Selesai' THEN 1 ELSE 0 END) selesai
FROM learning
WHERE user_id='$user_id'
");
if(!$qLearning){

    die("Learning Error : ".mysqli_error($conn));

}
$learning = mysqli_fetch_assoc($qLearning);

/* ==========================================
   JOURNAL
========================================== */

$qjournals = mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM journals
WHERE user_id='$user_id'
");

if(!$qjournals){

    die("Journal Error : ".mysqli_error($conn));

}

$journals = mysqli_fetch_assoc($qjournals);
/* ==========================================
   SCHEDULE
========================================== */

$qSchedule = mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM schedules
WHERE user_id='$user_id'
");

if(!$qSchedule){

    die("Schedule Error : ".mysqli_error($conn));

}

$schedule = mysqli_fetch_assoc($qSchedule);