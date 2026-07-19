<?php

require_once "pages/dashboard/dashboard_query.php";
require_once "pages/dashboard/dashboard_stats.php";
require_once "pages/dashboard/dashboard_chart.php";

date_default_timezone_set('Asia/Jakarta');

$hour = date("H");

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
    "Sunday"=>"Minggu",
    "Monday"=>"Senin",
    "Tuesday"=>"Selasa",
    "Wednesday"=>"Rabu",
    "Thursday"=>"Kamis",
    "Friday"=>"Jumat",
    "Saturday"=>"Sabtu"
];

$bulan = [
    "01"=>"Januari",
    "02"=>"Februari",
    "03"=>"Maret",
    "04"=>"April",
    "05"=>"Mei",
    "06"=>"Juni",
    "07"=>"Juli",
    "08"=>"Agustus",
    "09"=>"September",
    "10"=>"Oktober",
    "11"=>"November",
    "12"=>"Desember"
];

$tanggal =
$hari[date("l")] . ", " .
date("d") . " " .
$bulan[date("m")] . " " .
date("Y");

?>

<section class="dashboard-page fade-up">

    <!-- HERO -->
    <div class="dashboard-hero">

        <div class="hero-left">
            <span class="hero-badge">
                🚀 LifeSync Dashboard
            </span>

            <h1>
                <?= $greeting; ?>,
                <strong><?= htmlspecialchars($_SESSION['username']); ?></strong> 👋
            </h1>

            <p><?= $tanggal; ?></p>
        </div>

        <div class="hero-score">
            <h2><?= $score; ?>%</h2>
            <p><?= $productivity; ?></p>
        </div>

    </div>

    <!-- SUMMARY -->
    <div class="summary-grid">

        <div class="summary-card">
            <div class="summary-icon finance">
                <i class="fa-solid fa-wallet"></i>
            </div>

            <div class="summary-content">
                <h4>Total Saldo</h4>
                <h2>
                    Rp <?= number_format($finance['income'] - $finance['expense'],0,",","."); ?>
                </h2>
                <p>Total saldo saat ini</p>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon goals">
                <i class="fa-solid fa-bullseye"></i>
            </div>

            <div class="summary-content">
                <h4>Goals</h4>
                <h2><?= $goals['total']; ?></h2>
                <p>Target aktif</p>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon learning">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>

            <div class="summary-content">
                <h4>Learning</h4>
                <h2><?= $learning['total']; ?></h2>
                <p>Total materi</p>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon schedule">
                <i class="fa-solid fa-calendar-days"></i>
            </div>

            <div class="summary-content">
                <h4>Schedule</h4>
                <h2><?= $schedule['total']; ?></h2>
                <p>Agenda hari ini</p>
            </div>
        </div>

    </div>

    <!-- ANALYTICS -->
    <div class="dashboard-card">

        <div class="dashboard-card-header">

            <div>
                <h2>
                    <i class="fa-solid fa-chart-column"></i>
                    Analytics
                </h2>

                <p>Ringkasan aktivitas LifeSync kamu.</p>
            </div>

        </div>

        <canvas id="analyticsChart"></canvas>

        <div class="chart-footer">
            <span>Update terakhir</span>
            <strong><?= date("H:i"); ?></strong>
        </div>

    </div>

    <!-- QUICK ACTION -->
    <div class="quick-action">

        <h2 class="section-title">
            ⚡ Quick Action
        </h2>

        <div class="action-grid">

            <a href="index.php?page=finance" class="action-card">
                <i class="fa-solid fa-wallet"></i>
                <h3>Finance</h3>
                <p>Kelola pemasukan dan pengeluaran.</p>
            </a>

            <a href="index.php?page=journal" class="action-card">
                <i class="fa-solid fa-book"></i>
                <h3>Journal</h3>
                <p>Catat aktivitas dan cerita harian.</p>
            </a>

            <a href="index.php?page=goals" class="action-card">
                <i class="fa-solid fa-bullseye"></i>
                <h3>Goals</h3>
                <p>Kelola target dan impianmu.</p>
            </a>

            <a href="index.php?page=learning" class="action-card">
                <i class="fa-solid fa-graduation-cap"></i>
                <h3>Learning</h3>
                <p>Pantau perkembangan belajar.</p>
            </a>

        </div>

    </div>

    <!-- ACHIEVEMENT -->
    <div class="achievement-section">

        <h2 class="section-title">
            🏆 Achievement
        </h2>

        <div class="achievement-grid">

            <div class="achievement-card">
                <div class="achievement-icon">💰</div>

                <h3>Money Manager</h3>

                <p>
                    Berhasil mencatat transaksi keuangan.
                </p>

                <span class="achievement-status">
                    Unlocked
                </span>
            </div>

            <div class="achievement-card">

                <div class="achievement-icon">🎯</div>

                <h3>Goal Crusher</h3>

                <p>
                    Selesaikan minimal satu target.
                </p>

                <span class="achievement-status locked">
                    Locked
                </span>

            </div>

            <div class="achievement-card">

                <div class="achievement-icon">📚</div>

                <h3>Learning Master</h3>

                <p>
                    Selesaikan materi pembelajaran.
                </p>

                <span class="achievement-status locked">
                    Locked
                </span>

            </div>

            <div class="achievement-card">

                <div class="achievement-icon">🔥</div>

                <h3>7 Days Streak</h3>

                <p>
                    Aktif menggunakan LifeSync selama 7 hari.
                </p>

                <span class="achievement-status locked">
                    Locked
                </span>

            </div>

        </div>

    </div>

    <!-- FOOTER -->
    <div class="dashboard-footer">
        <p>© <?= date("Y"); ?> LifeSync</p>
        <span>Made with ❤️ for Better Productivity</span>
    </div>

</section>

<script>

const analyticsChart = document.getElementById("analyticsChart");

if (analyticsChart) {

    new Chart(analyticsChart, {

        type: "bar",

        data: {

            labels: <?= json_encode($chartLabels); ?>,

            datasets: [{

                data: <?= json_encode($chartData); ?>,

                backgroundColor: [
                    "#800020",
                    "#3B82F6",
                    "#10B981",
                    "#F59E0B",
                    "#8B5CF6"
                ],

                borderRadius: 12

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                y: {
                    beginAtZero: true
                }
            }

        }

    });

}

</script>