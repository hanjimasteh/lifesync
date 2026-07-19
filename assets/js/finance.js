document.addEventListener("DOMContentLoaded", function () {

    console.log("Finance JS Loaded");

    /* ==========================================
       MODAL TAMBAH TRANSAKSI
    ========================================== */

    const modal = document.getElementById("transactionModal");
    const openBtn = document.getElementById("openModal");
    const closeBtn = document.getElementById("closeModal");

    if (openBtn && modal) {
        openBtn.addEventListener("click", function () {
            modal.classList.add("active");
        });
    }

    if (closeBtn && modal) {
        closeBtn.addEventListener("click", function () {
            modal.classList.remove("active");
        });
    }

    window.addEventListener("click", function (e) {
        if (e.target === modal) {
            modal.classList.remove("active");
        }
    });

    /* ==========================================
       SEARCH
    ========================================== */

    const search = document.querySelector(".search-box");

    if (search) {

        search.addEventListener("input", function () {

            const keyword = this.value.toLowerCase();

            const rows = document.querySelectorAll(".finance-table tbody tr");

            rows.forEach(function (row) {

                row.style.display =
                    row.textContent.toLowerCase().includes(keyword)
                        ? ""
                        : "none";

            });

        });

    }

    /* ==========================================
       CHART DATABASE
    ========================================== */

    const canvas = document.getElementById("financeChart");

    if (
        canvas &&
        typeof financeLabels !== "undefined" &&
        typeof financeIncome !== "undefined" &&
        typeof financeExpense !== "undefined"
    ) {

        new Chart(canvas, {

            type: "line",

            data: {

                labels: financeLabels,

                datasets: [

                    {
                        label: "Pemasukan",
                        data: financeIncome,
                        borderColor: "#22c55e",
                        backgroundColor: "rgba(34,197,94,.15)",
                        fill: true,
                        tension: .4
                    },

                    {
                        label: "Pengeluaran",
                        data: financeExpense,
                        borderColor: "#ef4444",
                        backgroundColor: "rgba(239,68,68,.15)",
                        fill: true,
                        tension: .4
                    }

                ]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {

                        labels: {
                            color: "#ffffff"
                        }

                    }

                },

                scales: {

                    x: {

                        ticks: {
                            color: "#ffffff"
                        },

                        grid: {
                            color: "#333"
                        }

                    },

                    y: {

                        beginAtZero: true,

                        ticks: {
                            color: "#ffffff"
                        },

                        grid: {
                            color: "#333"
                        }

                    }

                }

            }

        });

    }

});