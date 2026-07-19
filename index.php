<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}

$page = $_GET['page'] ?? 'dashboard';

switch ($page) {

    case 'dashboard':
        $content = 'pages/dashboard/dashboard.php';
        break;

    case 'finance':
        $content = 'pages/finance/finance.php';
        break;

    case 'journal':
        $content = 'pages/journal/journal.php';
        break;

    case 'goals':
        $content = 'pages/goals/goals.php';
        break;

    case 'learning':
        $content = 'pages/learning/learning.php';
        break;

    case 'schedule':
        $content = 'pages/schedule/schedule.php';
        break;

    case 'profile':
        $content = 'pages/profile/profile.php';
        break;

    case 'settings':
        $content = 'pages/settings/settings.php';
        break;

    default:
        $content = 'pages/dashboard/dashboard.php';
        break;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>LifeSync</title>

    <!-- Google Font -->

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- CSS -->

<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/sidebar.css">
<link rel="stylesheet" href="assets/css/header.css">
<link rel="stylesheet" href="assets/css/dashboard.css">
<link rel="stylesheet" href="assets/css/finance.css">
<link rel="stylesheet" href="assets/css/journal.css">
<link rel="stylesheet" href="assets/css/goals.css">
<link rel="stylesheet" href="assets/css/schedule.css">
<link rel="stylesheet" href="assets/css/learning.css">
<link rel="stylesheet" href="assets/css/profile.css">


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="assets/js/schedule.js"></script>
<script src="assets/js/finance.js"></script>
<script src="assets/js/journal.js"></script>
<script src="assets/js/goals.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/learning.js"></script>
<script src="assets/js/settings.js"></script>
</head>

<body>

<div class="container">

    <?php include 'components/sidebar.php'; ?>

    <div class="main-content">

        <?php include 'components/header.php'; ?>

        <?php

        if(file_exists($content)){

            include $content;

        }else{

            echo "<h2>Halaman tidak ditemukan.</h2>";

        }

        ?>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="assets/js/script.js"></script>

</body>

</html>