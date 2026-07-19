<?php

require_once "config/koneksi.php";

/* ==========================================
   AUTH
========================================== */

if (!isset($_SESSION['id'])) {

    header("Location: auth/login.php");
    exit;

}

$user_id = (int) $_SESSION['id'];

/* ==========================================
   LEARNING SUMMARY
========================================== */

$qSummary = mysqli_query($conn, "

SELECT

COUNT(*) AS total,

SUM(CASE WHEN status='Berjalan' THEN 1 ELSE 0 END) AS berjalan,

SUM(CASE WHEN status='Selesai' THEN 1 ELSE 0 END) AS selesai

FROM learning

WHERE user_id='$user_id'

");

$summary = mysqli_fetch_assoc($qSummary);

$total      = $summary['total'] ?? 0;
$berjalan   = $summary['berjalan'] ?? 0;
$selesai    = $summary['selesai'] ?? 0;

/* ==========================================
   DATA LEARNING
========================================== */

$qLearning = mysqli_query($conn, "

SELECT *

FROM learning

WHERE user_id='$user_id'

ORDER BY created_at DESC

");

?>

<section class="learning-page fade-up">

    <!-- ==========================================
         HEADER
    ========================================== -->

    <div class="learning-header">

        <div>

            <h1>📚 Learning Tracker</h1>

            <p>

                Kelola semua materi belajar agar tetap konsisten setiap hari.

            </p>

        </div>

        <div class="learning-action">

            <input
                type="text"
                class="search-learning"
                placeholder="Cari materi...">

            <button
                type="button"
                class="add-btn"
                id="openLearningModal">

                <i class="fa-solid fa-plus"></i>

                Tambah Materi

            </button>

        </div>

    </div>

    <!-- ==========================================
         SUMMARY CARD
    ========================================== -->

    <div class="learning-summary">

        <div class="learning-card">

            <div class="icon blue">

                <i class="fa-solid fa-book"></i>

            </div>

            <div>

                <span>Total Materi</span>

                <h2><?= $total; ?></h2>

            </div>

        </div>

        <div class="learning-card">

            <div class="icon yellow">

                <i class="fa-solid fa-fire"></i>

            </div>

            <div>

                <span>Berjalan</span>

                <h2><?= $berjalan; ?></h2>

            </div>

        </div>

        <div class="learning-card">

            <div class="icon green">

                <i class="fa-solid fa-circle-check"></i>

            </div>

            <div>

                <span>Selesai</span>

                <h2><?= $selesai; ?></h2>

            </div>

        </div>

    </div>

    <!-- ==========================================
         LEARNING LIST
    ========================================== -->

    <div class="learning-container">

        <?php if(mysqli_num_rows($qLearning) > 0): ?>

        <?php while($row = mysqli_fetch_assoc($qLearning)): ?>

        <?php

            $progress = 0;

            if($row['target_days'] > 0){

                $progress = round(
                    ($row['current_days'] / $row['target_days']) * 100
                );

                if($progress > 100){

                    $progress = 100;

                }

            }

        ?>
        <div class="learning-card-item">

            <div class="learning-card-top">

                <div>

                    <h2 class="learning-title">

                        <?= htmlspecialchars($row['title']); ?>

                    </h2>

                    <?php if(!empty($row['description'])): ?>

                        <p class="learning-description">

                            <?= nl2br(htmlspecialchars($row['description'])); ?>

                        </p>

                    <?php endif; ?>

                </div>

                <?php if($row['status']=="Selesai"): ?>

                    <span class="status selesai">

                        <i class="fa-solid fa-circle-check"></i>

                        Selesai

                    </span>

                <?php else: ?>

                    <span class="status berjalan">

                        <i class="fa-solid fa-fire"></i>

                        Berjalan

                    </span>

                <?php endif; ?>

            </div>

            <!-- ===============================
                 INFO
            =============================== -->

            <div class="learning-info">

                <div class="info-item">

                    <i class="fa-solid fa-calendar-days"></i>

                    <div>

                        <span>Mulai</span>

                        <strong>

                            <?= date("d M Y", strtotime($row['start_date'])); ?>

                        </strong>

                    </div>

                </div>

                <div class="info-item">

                    <i class="fa-solid fa-flag-checkered"></i>

                    <div>

                        <span>Target</span>

                        <strong>

                            <?= date("d M Y", strtotime($row['target_date'])); ?>

                        </strong>

                    </div>

                </div>

                <div class="info-item">

                    <i class="fa-solid fa-clock"></i>

                    <div>

                        <span>Durasi</span>

                        <strong>

                            <?= $row['daily_minutes']; ?> Menit/Hari

                        </strong>

                    </div>

                </div>

            </div>

            <!-- ===============================
                 PROGRESS
            =============================== -->

            <div class="progress-wrapper">

                <div class="progress-title">

                    <span>

                        Progress Belajar

                    </span>

                    <strong>

                        <?= $progress; ?>%

                    </strong>

                </div>

                <div class="progress-bar">

                    <div
                        class="progress-fill"
                        style="width:<?= $progress; ?>%;">

                    </div>

                </div>

                <small>

                    <?= $row['current_days']; ?>

                    /

                    <?= $row['target_days']; ?>

                    Hari

                </small>

            </div>

            <!-- ===============================
                 BUTTON
            =============================== -->

            <div class="learning-footer">

                <a
                href="pages/learning/add_progress.php?id=<?= $row['id']; ?>"
                class="btn-progress"
                onclick="return confirm('Hari ini sudah belajar?')">

                    <i class="fa-solid fa-fire"></i>

                    Hari Ini Belajar

                </a>

                <a
                href="pages/learning/edit_learning.php?id=<?= $row['id']; ?>"
                class="edit-btn">

                    <i class="fa-solid fa-pen"></i>

                    Edit

                </a>

                <a
                href="pages/learning/delete_learning.php?id=<?= $row['id']; ?>"
                class="delete-btn"
                onclick="return confirm('Yakin ingin menghapus materi ini?')">

                    <i class="fa-solid fa-trash"></i>

                    Hapus

                </a>

            </div>

        </div>

        <?php endwhile; ?>

        <?php else: ?>

        <div class="empty-learning">

            <i class="fa-solid fa-book-open"></i>

            <h2>

                Belum Ada Materi

            </h2>

            <p>

                Tambahkan materi pertamamu dengan menekan tombol
                <b>Tambah Materi</b>

            </p>

        </div>

        <?php endif; ?>

    </div>
    <!-- ==========================================
     MODAL TAMBAH LEARNING
========================================== -->

<div class="modal" id="learningModal">

    <div class="modal-content">

        <div class="modal-header">

            <h2>

                <i class="fa-solid fa-book-open"></i>

                Tambah Materi Belajar

            </h2>

            <button
                type="button"
                class="close-modal"
                id="closeLearningModal">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>

        <form
            action="pages/learning/process_add.php"
            method="POST">

            <div class="form-group">

                <label>Judul Materi</label>

                <input
                    type="text"
                    name="title"
                    placeholder="Contoh : Belajar Laravel"
                    required>

            </div>

            <div class="form-group">

                <label>Deskripsi</label>

                <textarea
                    name="description"
                    rows="4"
                    placeholder="Apa yang ingin dipelajari?"></textarea>

            </div>

            <div class="form-row">

                <div class="form-group">

                    <label>Target Hari</label>

                    <input
                        type="number"
                        name="target_days"
                        min="1"
                        required>

                </div>

                <div class="form-group">

                    <label>Durasi / Hari</label>

                    <input
                        type="number"
                        name="daily_minutes"
                        min="1"
                        placeholder="Menit"
                        required>

                </div>

            </div>

            <div class="form-row">

                <div class="form-group">

                    <label>Tanggal Mulai</label>

                    <input
                        type="date"
                        name="start_date"
                        required>

                </div>

                <div class="form-group">

                    <label>Tanggal Target</label>

                    <input
                        type="date"
                        name="target_date"
                        required>

                </div>

            </div>

            <div class="form-group">

                <label>Status</label>

                <select name="status">

                    <option value="Berjalan">

                        Berjalan

                    </option>

                    <option value="Selesai">

                        Selesai

                    </option>

                </select>

            </div>

            <button
                type="submit"
                class="save-btn">

                <i class="fa-solid fa-floppy-disk"></i>

                Simpan Materi

            </button>

        </form>

    </div>

</div>

</section>

<script>

const searchLearning = document.querySelector(".search-learning");

if(searchLearning){

    searchLearning.addEventListener("keyup",function(){

        let keyword = this.value.toLowerCase();

        document.querySelectorAll(".learning-card-item").forEach(function(card){

            let text = card.innerText.toLowerCase();

            if(text.indexOf(keyword)>-1){

                card.style.display="block";

            }else{

                card.style.display="none";

            }

        });

    });

}

</script>