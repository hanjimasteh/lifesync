<?php

require_once "config/koneksi.php";

/* ==========================================
   CEK LOGIN
========================================== */

if (!isset($_SESSION['id'])) {

    header("Location: auth/login.php");
    exit;

}

$user_id = (int)$_SESSION['id'];

/* ==========================================
   DATA GOALS
========================================== */

$qGoals = mysqli_query($conn, "

SELECT *

FROM goals

WHERE user_id='$user_id'

ORDER BY created_at DESC

");

if(!$qGoals){

    die(mysqli_error($conn));

}

?>

<section class="goals-page fade-up">
    <div class="goals-header">

    <div>

        <h1>🎯 My Goals</h1>

        <p>

            Semua mimpi yang ingin kamu wujudkan.

        </p>

    </div>

    <div class="goals-action">

        <input
        type="text"
        class="search-goals"
        placeholder="Cari Goals...">

        <button
        class="add-btn"
        id="openGoalModal">

            <i class="fa-solid fa-plus"></i>

            Tambah Goals

        </button>

    </div>

</div>
<!-- ==========================================
     GOALS LIST
========================================== -->

<div class="goals-container">

<?php if(mysqli_num_rows($qGoals) > 0): ?>

<?php while($row = mysqli_fetch_assoc($qGoals)): ?>

<div class="goal-card">

    <div class="goal-image">

        <?php if(!empty($row['image'])): ?>

            <img
            src="assets/images/goals/<?= htmlspecialchars($row['image']); ?>"
            alt="<?= htmlspecialchars($row['title']); ?>">

        <?php else: ?>

            <div class="no-image">

                <i class="fa-solid fa-image"></i>

                <span>Tidak ada foto</span>

            </div>

        <?php endif; ?>

    </div>

    <div class="goal-content">

        <span class="goal-type">

            <?= htmlspecialchars($row['goal_type']); ?>

        </span>

        <h3>

            <?= htmlspecialchars($row['title']); ?>

        </h3>

        <p>

            <?= nl2br(htmlspecialchars($row['description'])); ?>

        </p>

        <div class="goal-footer">

            <a
            href="pages/goals/edit_goal.php?id=<?= $row['id']; ?>"
            class="edit-btn">

                <i class="fa-solid fa-pen"></i>

                Edit

            </a>

            <a
            href="pages/goals/delete_goal.php?id=<?= $row['id']; ?>"
            class="delete-btn"
            onclick="return confirm('Yakin ingin menghapus goals ini?');">

                <i class="fa-solid fa-trash"></i>

                Hapus

            </a>

        </div>

    </div>

</div>

<?php endwhile; ?>

<?php else: ?>

<div class="empty-goals">

    <i class="fa-solid fa-bullseye"></i>

    <h2>Belum Ada Goals</h2>

    <p>

        Tambahkan impian pertamamu dengan menekan tombol
        <b>Tambah Goals</b>.

    </p>

</div>

<?php endif; ?>

</div>
<!-- ==========================================
     MODAL TAMBAH GOALS
========================================== -->

<div class="modal" id="goalModal">

    <div class="modal-content">

        <div class="modal-header">

            <h2>

                <i class="fa-solid fa-bullseye"></i>

                Tambah Goals

            </h2>

            <button
            type="button"
            class="close-modal"
            id="closeGoalModal">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>

        <form
        action="pages/goals/process_add.php"
        method="POST"
        enctype="multipart/form-data">

            <div class="form-group">

                <label>Foto Goals</label>

                <input
                type="file"
                name="image"
                accept="image/*">

            </div>

            <div class="form-group">

                <label>Judul</label>

                <input
                type="text"
                name="title"
                maxlength="150"
                placeholder="Contoh : Yamaha R15"
                required>

            </div>

            <div class="form-group">

                <label>Kategori</label>

                <select name="goal_type" required>

                    <option value="">-- Pilih Kategori --</option>

                    <option value="Barang">Barang</option>

                    <option value="Kendaraan">Kendaraan</option>

                    <option value="hubungan">hubungan</option>

                    <option value="Rumah">Rumah</option>

                    <option value="Keuangan">Keuangan</option>

                </select>

            </div>

            <div class="form-group">

                <label>Deskripsi</label>

                <textarea
                name="description"
                rows="5"
                maxlength="1000"
                placeholder="Ceritakan impianmu..."></textarea>

            </div>

            <button
            class="save-btn"
            type="submit">

                <i class="fa-solid fa-floppy-disk"></i>

                Simpan Goals

            </button>

        </form>

    </div>

</div>

</section>