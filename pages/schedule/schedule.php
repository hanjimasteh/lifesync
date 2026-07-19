<?php

require_once "config/koneksi.php";

if (!isset($_SESSION['id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['id'];

/* ==========================================
   SUMMARY
========================================== */

$qSummary = mysqli_query($conn, "

SELECT

COUNT(*) total,

SUM(CASE WHEN status='Belum' THEN 1 ELSE 0 END) belum,

SUM(CASE WHEN status='Selesai' THEN 1 ELSE 0 END) selesai,

SUM(CASE WHEN schedule_date=CURDATE() THEN 1 ELSE 0 END) hari_ini

FROM schedules

WHERE user_id='$user_id'

");

$summary = mysqli_fetch_assoc($qSummary);

$total = $summary['total'] ?? 0;
$belum = $summary['belum'] ?? 0;
$selesai = $summary['selesai'] ?? 0;
$hariIni = $summary['hari_ini'] ?? 0;

/* ==========================================
   DATA SCHEDULE
========================================== */

$qSchedule = mysqli_query($conn, "

SELECT *

FROM schedules

WHERE user_id='$user_id'

ORDER BY schedule_date ASC,start_time ASC

");

?>
<section class="schedule-page fade-up">

<div class="schedule-header">

    <div>

        <h1>📅 My Schedule</h1>

        <p>
            Atur seluruh aktivitas dan jadwalmu di sini.
        </p>

    </div>

    <div class="schedule-action">

        <input
        type="text"
        class="search-schedule"
        placeholder="Cari jadwal...">

        <button
        class="add-btn"
        id="openScheduleModal">

            <i class="fa-solid fa-plus"></i>

            Tambah Jadwal

        </button>

    </div>

</div>

<!-- ==========================================
     SUMMARY
========================================== -->

<div class="schedule-summary">

    <div class="schedule-card">

        <div class="icon blue">

            <i class="fa-solid fa-calendar-days"></i>

        </div>

        <h4>Total Jadwal</h4>

        <h2><?= $total; ?></h2>

    </div>

    <div class="schedule-card">

        <div class="icon yellow">

            <i class="fa-solid fa-clock"></i>

        </div>

        <h4>Hari Ini</h4>

        <h2><?= $hariIni; ?></h2>

    </div>

    <div class="schedule-card">

        <div class="icon green">

            <i class="fa-solid fa-circle-check"></i>

        </div>

        <h4>Selesai</h4>

        <h2><?= $selesai; ?></h2>

    </div>

    <div class="schedule-card">

        <div class="icon red">

            <i class="fa-solid fa-hourglass-half"></i>

        </div>

        <h4>Belum</h4>

        <h2><?= $belum; ?></h2>

    </div>

</div>
<!-- ==========================================
     SCHEDULE LIST
========================================== -->

<div class="schedule-container">

<?php if(mysqli_num_rows($qSchedule)>0): ?>

<?php while($row=mysqli_fetch_assoc($qSchedule)): ?>

<div class="schedule-card-item">

    <div class="schedule-top">

        <div>

            <h3>

                <?= htmlspecialchars($row['title']); ?>

            </h3>

            <span class="schedule-date">

                <i class="fa-solid fa-calendar"></i>

                <?= date('d F Y',strtotime($row['schedule_date'])); ?>

            </span>

        </div>

        <?php if($row['status']=="Selesai"): ?>

        <span class="status selesai">

            <i class="fa-solid fa-circle-check"></i>

            Selesai

        </span>

        <?php else: ?>

        <span class="status belum">

            <i class="fa-solid fa-hourglass-half"></i>

            Belum

        </span>

        <?php endif; ?>

    </div>

    <div class="schedule-time">

        <i class="fa-solid fa-clock"></i>

        <?= date('H:i',strtotime($row['start_time'])); ?>

        -

        <?= date('H:i',strtotime($row['end_time'])); ?>

    </div>

    <?php if(!empty($row['description'])): ?>

    <p class="schedule-description">

        <?= nl2br(htmlspecialchars($row['description'])); ?>

    </p>

    <?php endif; ?>

    <div class="schedule-footer">

        <a

        href="pages/schedule/edit_schedule.php?id=<?= $row['id']; ?>"

        class="edit-btn">

            <i class="fa-solid fa-pen"></i>

            Edit

        </a>

        <a

        href="pages/schedule/delete_schedule.php?id=<?= $row['id']; ?>"

        class="delete-btn"

        onclick="return confirm('Hapus jadwal ini?')">

            <i class="fa-solid fa-trash"></i>

            Hapus

        </a>

    </div>

</div>

<?php endwhile; ?>

<?php else: ?>

<div class="empty-schedule">

    <i class="fa-solid fa-calendar-xmark"></i>

    <h2>Belum Ada Jadwal</h2>

    <p>

        Klik tombol <b>Tambah Jadwal</b> untuk membuat jadwal pertamamu.

    </p>

</div>

<?php endif; ?>

</div>
<!-- ==========================================
     MODAL TAMBAH SCHEDULE
========================================== -->

<div class="modal" id="scheduleModal">

    <div class="modal-content">

        <div class="modal-header">

            <h2>

                <i class="fa-solid fa-calendar-plus"></i>

                Tambah Jadwal

            </h2>

            <button
                type="button"
                class="close-modal"
                id="closeScheduleModal">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>

        <form
            action="pages/schedule/process_add.php"
            method="POST">

            <div class="form-group">

                <label>Judul Jadwal</label>

                <input
                    type="text"
                    name="title"
                    maxlength="150"
                    placeholder="Contoh : Belajar Laravel"
                    required>

            </div>

            <div class="form-group">

                <label>Deskripsi</label>

                <textarea
                    name="description"
                    rows="4"
                    maxlength="1000"
                    placeholder="Tulis kegiatanmu..."></textarea>

            </div>

            <div class="form-group">

                <label>Tanggal</label>

                <input
                    type="date"
                    name="schedule_date"
                    value="<?= date('Y-m-d'); ?>"
                    required>

            </div>

            <div class="form-group">

                <label>Jam Mulai</label>

                <input
                    type="time"
                    name="start_time"
                    required>

            </div>

            <div class="form-group">

                <label>Jam Selesai</label>

                <input
                    type="time"
                    name="end_time"
                    required>

            </div>

            <div class="form-group">

                <label>Status</label>

                <select
                    name="status"
                    required>

                    <option value="Belum">Belum</option>
                    <option value="Selesai">Selesai</option>

                </select>

            </div>

            <button
                type="submit"
                class="save-btn">

                <i class="fa-solid fa-floppy-disk"></i>

                Simpan Jadwal

            </button>

        </form>

    </div>

</div>
<!-- ==========================================
     END PAGE
========================================== -->

</section>

<script>

const searchSchedule = document.querySelector(".search-schedule");

if(searchSchedule){

    searchSchedule.addEventListener("input",function(){

        const keyword=this.value.toLowerCase();

        document.querySelectorAll(".schedule-card-item").forEach(function(card){

            card.style.display=

            card.textContent.toLowerCase().includes(keyword)

            ? ""

            : "none";

        });

    });

}

</script>