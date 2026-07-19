<?php

require_once "config/koneksi.php";

/* ==========================================
   AUTH
========================================== */

if(!isset($_SESSION['id'])){

    header("Location: auth/login.php");
    exit;

}

$user_id = (int)$_SESSION['id'];

/* ==========================================
   USER DATA
========================================== */

$qUser = mysqli_query($conn, "

SELECT *

FROM users

WHERE id='$user_id'

LIMIT 1

");

$user = mysqli_fetch_assoc($qUser);

/* ==========================================
   SUMMARY
========================================== */

function totalData($conn,$table,$user_id){

    $q = mysqli_query($conn,"
        SELECT COUNT(*) total
        FROM $table
        WHERE user_id='$user_id'
    ");

    $d = mysqli_fetch_assoc($q);

    return $d['total'] ?? 0;

}

$totalGoals     = totalData($conn,"goals",$user_id);
$totalLearning  = totalData($conn,"learning",$user_id);
$totalSchedule  = totalData($conn,"schedules",$user_id);
$totalJournal   = totalData($conn,"journals",$user_id);
$totalFinance   = totalData($conn,"finance_transactions",$user_id);

/* ==========================================
   PRODUCTIVITY SCORE
========================================== */

$score = (
    $totalGoals +
    $totalLearning +
    $totalSchedule +
    $totalJournal +
    $totalFinance
);

if($score > 100){

    $score = 100;

}

?>

<section class="profile-page fade-up">

<div class="profile-header">

    <div class="profile-avatar">

        <?php if(!empty($user['photo'])): ?>

            <img
            src="assets/images/profile/<?= htmlspecialchars($user['photo']); ?>"
            alt="Profile">

        <?php else: ?>

            <div class="avatar-placeholder">

                <i class="fa-solid fa-user"></i>

            </div>

        <?php endif; ?>

    </div>

    <div class="profile-info">

        <h1>

            <?= htmlspecialchars($user['fullname']); ?>

        </h1>

        <span>

            @<?= htmlspecialchars($user['username']); ?>

        </span>

        <p>

            <?= htmlspecialchars($user['email']); ?>

        </p>

    </div>

    <div class="profile-action">

        <a
        href="pages/profile/edit_profile.php"
        class="edit-btn">

            <i class="fa-solid fa-pen"></i>

            Edit Profile

        </a>

    </div>

</div>

<!-- ==========================================
     SUMMARY
========================================== -->

<div class="profile-summary">

    <div class="summary-card">

        <i class="fa-solid fa-bullseye"></i>

        <h3><?= $totalGoals; ?></h3>

        <span>Goals</span>

    </div>

    <div class="summary-card">

        <i class="fa-solid fa-book-open"></i>

        <h3><?= $totalLearning; ?></h3>

        <span>Learning</span>

    </div>

    <div class="summary-card">

        <i class="fa-solid fa-calendar-days"></i>

        <h3><?= $totalSchedule; ?></h3>

        <span>Schedule</span>

    </div>

    <div class="summary-card">

        <i class="fa-solid fa-book"></i>

        <h3><?= $totalJournal; ?></h3>

        <span>Journal</span>

    </div>

    <div class="summary-card">

        <i class="fa-solid fa-wallet"></i>

        <h3><?= $totalFinance; ?></h3>

        <span>Finance</span>

    </div>

</div>

<!-- ==========================================
     PROFILE DETAIL
========================================== -->

<div class="profile-grid">

    <div class="profile-card">

        <h2>

            <i class="fa-solid fa-user"></i>

            Informasi Akun

        </h2>

        <div class="profile-detail">

            <span>Nama Lengkap</span>

            <strong>

                <?= htmlspecialchars($user['fullname']); ?>

            </strong>

        </div>

        <div class="profile-detail">

            <span>Username</span>

            <strong>

                @<?= htmlspecialchars($user['username']); ?>

            </strong>

        </div>

        <div class="profile-detail">

            <span>Email</span>

            <strong>

                <?= htmlspecialchars($user['email']); ?>

            </strong>

        </div>

        <div class="profile-detail">

            <span>Bergabung</span>

            <strong>

                <?= date("d F Y",strtotime($user['created_at'])); ?>

            </strong>

        </div>

    </div>

    <!-- ======================================
         PRODUCTIVITY
    ======================================= -->

    <div class="profile-card">

        <h2>

            <i class="fa-solid fa-chart-line"></i>

            Productivity Score

        </h2>

        <div class="score-circle">

            <span>

                <?= $score; ?>%

            </span>

        </div>

        <div class="progress-bar">

            <div
                class="progress-fill"
                style="width:<?= $score; ?>%;">

            </div>

        </div>

        <p class="score-desc">

            Berdasarkan aktivitas Goals,
            Learning,
            Schedule,
            Journal,
            dan Finance.

        </p>

    </div>

</div>

<!-- ==========================================
     ACHIEVEMENT
========================================== -->

<div class="profile-card achievement-card">

    <h2>

        <i class="fa-solid fa-trophy"></i>

        Achievement

    </h2>

    <div class="achievement-list">

        <?php if($totalGoals>=1): ?>

        <div class="achievement-item">

            🥇 First Goal

        </div>

        <?php endif; ?>

        <?php if($totalLearning>=3): ?>

        <div class="achievement-item">

            📚 Learning Addict

        </div>

        <?php endif; ?>

        <?php if($totalJournal>=5): ?>

        <div class="achievement-item">

            📖 Journal Writer

        </div>

        <?php endif; ?>

        <?php if($totalSchedule>=10): ?>

        <div class="achievement-item">

            📅 Time Master

        </div>

        <?php endif; ?>

        <?php if($totalFinance>=10): ?>

        <div class="achievement-item">

            💰 Money Manager

        </div>

        <?php endif; ?>

        <?php

        if(
            $totalGoals==0 &&
            $totalLearning==0 &&
            $totalJournal==0 &&
            $totalSchedule==0 &&
            $totalFinance==0
        ):

        ?>

        <div class="achievement-empty">

            Belum ada achievement.

        </div>

        <?php endif; ?>

    </div>

</div>
<!-- ==========================================
     QUICK ACTION
========================================== -->

<div class="profile-card quick-action-card">

    <h2>

        <i class="fa-solid fa-bolt"></i>

        Quick Action

    </h2>

    <div class="quick-action-grid">

        <a
        href="pages/profile/edit_profile.php"
        class="quick-btn edit">

            <i class="fa-solid fa-user-pen"></i>

            Edit Profil

        </a>

        <a
        href="pages/profile/change_password.php"
        class="quick-btn password">

            <i class="fa-solid fa-key"></i>

            Ganti Password

        </a>

        <a
        href="pages/profile/export_profile.php"
        class="quick-btn export">

            <i class="fa-solid fa-download"></i>

            Export Data

        </a>

        <a
        href="auth/logout.php"
        class="quick-btn logout"
        onclick="return confirm('Yakin ingin logout?')">

            <i class="fa-solid fa-right-from-bracket"></i>

            Logout

        </a>

    </div>

</div>

</section>