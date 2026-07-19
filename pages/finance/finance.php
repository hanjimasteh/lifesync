<?php

require_once "config/koneksi.php";

if (!isset($_SESSION['id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['id'];

/* ==========================================
   RINGKASAN
========================================== */

$qSummary = mysqli_query($conn,"
SELECT
COALESCE(SUM(CASE WHEN type='Pemasukan' THEN amount ELSE 0 END),0) AS income,
COALESCE(SUM(CASE WHEN type='Pengeluaran' THEN amount ELSE 0 END),0) AS expense,
COUNT(*) AS total
FROM finance_transactions
WHERE user_id='$user_id'
");

if(!$qSummary){
    die(mysqli_error($conn));
}

$dataSummary = mysqli_fetch_assoc($qSummary);

$income = (int)$dataSummary['income'];
$expense = (int)$dataSummary['expense'];
$total = (int)$dataSummary['total'];
$saldo = $income - $expense;


/* ==========================================
   DATA TRANSAKSI
========================================== */

$qFinance = mysqli_query($conn,"
SELECT *
FROM finance_transactions
WHERE user_id='$user_id'
ORDER BY transaction_date DESC,id DESC
");

if(!$qFinance){
    die(mysqli_error($conn));
}


/* ==========================================
   DATA CHART
========================================== */

$bulan = [];
$pemasukan = [];
$pengeluaran = [];

$qChart = mysqli_query($conn,"
SELECT
MONTH(transaction_date) AS bulan,
SUM(CASE WHEN type='Pemasukan' THEN amount ELSE 0 END) AS pemasukan,
SUM(CASE WHEN type='Pengeluaran' THEN amount ELSE 0 END) AS pengeluaran
FROM finance_transactions
WHERE user_id='$user_id'
GROUP BY MONTH(transaction_date)
ORDER BY MONTH(transaction_date)
");

if(!$qChart){
    die(mysqli_error($conn));
}

while($c=mysqli_fetch_assoc($qChart)){

    $bulan[] = date("M",mktime(0,0,0,$c['bulan'],1));

    $pemasukan[] = (int)$c['pemasukan'];

    $pengeluaran[] = (int)$c['pengeluaran'];

}

?>
<section class="finance-page fade-up">

    <!-- HEADER -->

    <div class="finance-header">

        <div>

            <h1>💰 Finance Manager</h1>

            <p>
                Kelola seluruh pemasukan dan pengeluaran
                dalam satu tempat.
            </p>

        </div>

        <button
            type="button"
            class="add-btn"
            id="openModal">

            <i class="fa-solid fa-plus"></i>

            Tambah Transaksi

        </button>

    </div>


    <!-- SUMMARY -->

    <div class="finance-summary">

        <div class="finance-card">

            <div class="icon income">

                <i class="fa-solid fa-wallet"></i>

            </div>

            <h4>Total Saldo</h4>

            <h2>

                Rp <?= number_format($saldo,0,",","."); ?>

            </h2>

        </div>


        <div class="finance-card">

            <div class="icon green">

                <i class="fa-solid fa-arrow-trend-up"></i>

            </div>

            <h4>Pemasukan</h4>

            <h2>

                Rp <?= number_format($income,0,",","."); ?>

            </h2>

        </div>


        <div class="finance-card">

            <div class="icon red">

                <i class="fa-solid fa-arrow-trend-down"></i>

            </div>

            <h4>Pengeluaran</h4>

            <h2>

                Rp <?= number_format($expense,0,",","."); ?>

            </h2>

        </div>


        <div class="finance-card">

            <div class="icon blue">

                <i class="fa-solid fa-receipt"></i>

            </div>

            <h4>Total Transaksi</h4>

            <h2>

                <?= $total ?>

            </h2>

        </div>

    </div>


    <!-- CHART -->

    <div class="finance-chart">

        <div class="section-header">

            <h2>📊 Statistik Keuangan</h2>

        </div>

        <canvas id="financeChart"></canvas>

    </div>


    <!-- TABLE -->

    <div class="finance-table">

        <div class="section-header">

            <h2>📄 Riwayat Transaksi</h2>

            <input
                type="text"
                class="search-box"
                placeholder="Cari transaksi...">

        </div>

        <table>

            <thead>

                <tr>

                    <th>Tanggal</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Jenis</th>
                    <th>Nominal</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>
                <?php if(mysqli_num_rows($qFinance) > 0): ?>

    <?php while($row = mysqli_fetch_assoc($qFinance)): ?>

    <tr>

        <td>
            <?= date('d M Y', strtotime($row['transaction_date'])) ?>
        </td>

        <td>
            <?= htmlspecialchars($row['title']) ?>
        </td>

        <td>
            <?= htmlspecialchars($row['category']) ?>
        </td>

        <td>

            <?php if($row['type'] == "Pemasukan"): ?>

                <span class="badge income">

                    <i class="fa-solid fa-arrow-trend-up"></i>

                    Pemasukan

                </span>

            <?php else: ?>

                <span class="badge expense">

                    <i class="fa-solid fa-arrow-trend-down"></i>

                    Pengeluaran

                </span>

            <?php endif; ?>

        </td>

        <td>

            <?php if($row['type'] == "Pemasukan"): ?>

                <span class="money-income">

                    + Rp <?= number_format($row['amount'],0,",",".") ?>

                </span>

            <?php else: ?>

                <span class="money-expense">

                    - Rp <?= number_format($row['amount'],0,",",".") ?>

                </span>

            <?php endif; ?>

        </td>

        <td class="action-buttons">

            <a
                href="pages/finance/edit_finance.php?id=<?= $row['id'] ?>"
                class="edit-btn"
                title="Edit">

                <i class="fa-solid fa-pen-to-square"></i>

            </a>

            <a
                href="pages/finance/delete_finance.php?id=<?= $row['id'] ?>"
                class="delete-btn"
                title="Hapus"
                onclick="return confirm('Yakin ingin menghapus transaksi ini?');">

                <i class="fa-solid fa-trash"></i>

            </a>

        </td>

    </tr>

    <?php endwhile; ?>

<?php else: ?>

    <tr>

        <td colspan="6" class="empty">

            Belum ada transaksi.

        </td>

    </tr>

<?php endif; ?>

</tbody>

</table>

</div>
<!-- ==========================================
     MODAL TAMBAH TRANSAKSI
========================================== -->

<div class="modal" id="transactionModal">

    <div class="modal-content">

        <div class="modal-header">

            <h2>

                <i class="fa-solid fa-wallet"></i>

                Tambah Transaksi

            </h2>

            <button
                type="button"
                class="close-modal"
                id="closeModal">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>

        <form action="pages/finance/process_add.php" method="POST">

            <div class="form-group">

                <label>Judul Transaksi</label>

                <input
                    type="text"
                    name="title"
                    maxlength="150"
                    placeholder="Contoh : Gaji Bulanan"
                    required>

            </div>

            <div class="form-group">

                <label>Nominal</label>

                <input
                    type="number"
                    name="amount"
                    min="1"
                    required>

            </div>

            <div class="form-group">

                <label>Jenis Transaksi</label>

                <select name="type" required>

                    <option value="Pemasukan">Pemasukan</option>

                    <option value="Pengeluaran">Pengeluaran</option>

                </select>

            </div>

            <div class="form-group">

                <label>Kategori</label>

                <input
                    type="text"
                    name="category"
                    maxlength="100"
                    placeholder="Contoh : Makanan"
                    required>

            </div>

            <div class="form-group">

                <label>Tanggal</label>

                <input
                    type="date"
                    name="transaction_date"
                    value="<?= date('Y-m-d'); ?>"
                    required>

            </div>

            <div class="form-group">

                <label>Catatan</label>

                <textarea
                    name="note"
                    rows="4"
                    maxlength="500"
                    placeholder="Opsional..."></textarea>

            </div>

            <button
                type="submit"
                class="save-btn">

                <i class="fa-solid fa-floppy-disk"></i>

                Simpan Transaksi

            </button>

        </form>

    </div>

</div>
</form>

    </div>

</div>

<script>

const financeLabels = <?= json_encode($bulan); ?>;

const financeIncome = <?= json_encode($pemasukan); ?>;

const financeExpense = <?= json_encode($pengeluaran); ?>;

</script>

</section>