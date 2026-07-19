<?php

require_once "config/koneksi.php";

if (!isset($_SESSION['id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = (int) $_SESSION['id'];

/* ==============================
   AMBIL DATA JOURNAL
============================== */

$qJournal = mysqli_query($conn,"
SELECT *
FROM journals
WHERE user_id='$user_id'
ORDER BY journal_date DESC, id DESC
");

$totalJournal = mysqli_num_rows($qJournal);

?>

<section class="journal-page fade-up">
    <!-- ==========================================
     HEADER
========================================== -->

<div class="journal-header">

    <div>

        <h1>📖 My Journal</h1>

        <p>

            Tulis aktivitas, cerita, pengalaman,
            dan refleksi harianmu.

        </p>

    </div>

    <button
        class="add-btn"
        id="openJournalModal">

        <i class="fa-solid fa-plus"></i>

        Tulis Journal

    </button>

</div>

<!-- ==========================================
     SUMMARY
========================================== -->

<div class="journal-summary">

    <div class="journal-card">

        <div class="journal-icon">

            <i class="fa-solid fa-book-open"></i>

        </div>

        <div>

            <h4>Total Journal</h4>

            <h2><?= $totalJournal ?></h2>

        </div>

    </div>

</div>

<!-- ==========================================
     LIST JOURNAL
========================================== -->

<div class="journal-list">
    <?php if(mysqli_num_rows($qJournal) > 0): ?>

<?php while($row = mysqli_fetch_assoc($qJournal)): ?>

<div class="journal-card-item">

    <div class="journal-top">

        <h3>

            <?= htmlspecialchars($row['title']); ?>

        </h3>

        <span>

            <?= date('d M Y', strtotime($row['journal_date'])); ?>

        </span>

    </div>

    <div class="journal-content">

        <?= nl2br(htmlspecialchars($row['content'])); ?>

    </div>

    <div class="journal-action">

        <a
            href="pages/journal/edit_journal.php?id=<?= $row['id']; ?>"
            class="edit-btn">

            <i class="fa-solid fa-pen"></i>

        </a>

        <a
            href="pages/journal/delete_journal.php?id=<?= $row['id']; ?>"
            class="delete-btn"
            onclick="return confirm('Hapus journal ini?');">

            <i class="fa-solid fa-trash"></i>

        </a>

    </div>

</div>

<?php endwhile; ?>

<?php else: ?>

<div class="empty-journal">

    <i class="fa-solid fa-book"></i>

    <h3>Belum ada Journal</h3>

    <p>

        Mulai tulis cerita, pengalaman,
        target, atau refleksi harianmu.

    </p>

</div>

<?php endif; ?>

</div>
<!-- ==========================================
     MODAL TAMBAH JOURNAL
========================================== -->

<div class="modal" id="journalModal">

    <div class="modal-content">

        <div class="modal-header">

            <h2>

                <i class="fa-solid fa-book"></i>

                Tambah Journal

            </h2>

            <button
                type="button"
                class="close-modal"
                id="closeJournalModal">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>

        <form action="pages/journal/process_add.php" method="POST">

            <div class="form-group">

                <label>Judul</label>

                <input
                    type="text"
                    name="title"
                    maxlength="150"
                    placeholder="Contoh : Hari Pertama Kerja"
                    required>

            </div>

            <div class="form-group">

                <label>Tanggal</label>

                <input
                    type="date"
                    name="journal_date"
                    value="<?= date('Y-m-d'); ?>"
                    required>

            </div>

            <div class="form-group">

                <label>Isi Journal</label>

                <textarea
                    name="content"
                    rows="8"
                    maxlength="5000"
                    placeholder="Tulis cerita harimu..."
                    required></textarea>

            </div>

            <button
                type="submit"
                class="save-btn">

                <i class="fa-solid fa-floppy-disk"></i>

                Simpan Journal

            </button>

        </form>

    </div>

</div>
<?php

$journalCount = mysqli_num_rows($qJournal);

?>

<script>

const totalJournal = <?= $journalCount ?>;

</script>

</section>