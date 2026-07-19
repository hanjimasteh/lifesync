<?php

$page = $_GET['page'] ?? 'dashboard';

$pageTitle = [
    'dashboard' => 'Dashboard',
    'finance'   => 'Finance',
    'journal'   => 'Journal',
    'goals'     => 'Goals',
    'learning'  => 'Learning',
    'schedule'  => 'Schedule',
    'profile'   => 'Profile',
    'settings'  => 'Settings'
];

$title = $pageTitle[$page] ?? 'Dashboard';

date_default_timezone_set('Asia/Jakarta');

$hour = date('H');

if ($hour >= 5 && $hour < 12) {

    $greeting = "Selamat Pagi";

} elseif ($hour >= 12 && $hour < 15) {

    $greeting = "Selamat Siang";

} elseif ($hour >= 15 && $hour < 18) {

    $greeting = "Selamat Sore";

} else {

    $greeting = "Selamat Malam";

}

$hari = [
    "Sunday"    => "Minggu",
    "Monday"    => "Senin",
    "Tuesday"   => "Selasa",
    "Wednesday" => "Rabu",
    "Thursday"  => "Kamis",
    "Friday"    => "Jumat",
    "Saturday"  => "Sabtu"
];

$bulan = [
    "01" => "Januari",
    "02" => "Februari",
    "03" => "Maret",
    "04" => "April",
    "05" => "Mei",
    "06" => "Juni",
    "07" => "Juli",
    "08" => "Agustus",
    "09" => "September",
    "10" => "Oktober",
    "11" => "November",
    "12" => "Desember"
];

$tanggal = $hari[date("l")] . ", " .
            date("d") . " " .
            $bulan[date("m")] . " " .
            date("Y");

?>

<header class="header">

    <div class="header-left">

        <div class="page-title">

            <h2><?= $title; ?></h2>

            <span>

                <?= $greeting; ?>,

                <strong><?= htmlspecialchars($_SESSION['fullname']); ?></strong>

                👋

            </span>

            <small><?= $tanggal; ?></small>

        </div>

    </div>

    <div class="header-right">

        <button class="icon-btn" title="Search">

            <i class="fa-solid fa-magnifying-glass"></i>

        </button>

        <button class="icon-btn" title="Notification">

            <i class="fa-regular fa-bell"></i>

        </button>

        <div class="profile">

            <div class="profile-image">

                <?= strtoupper(substr($_SESSION['fullname'], 0, 1)); ?>

            </div>

            <div class="profile-info">

                <h4><?= htmlspecialchars($_SESSION['fullname']); ?></h4>

                <span>LifeSync User</span>

            </div>

        </div>

    </div>

</header>