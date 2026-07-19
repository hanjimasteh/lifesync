document.addEventListener("DOMContentLoaded", function () {

    console.log("Journal JS Loaded");

    /* ==========================================
       MODAL JOURNAL
    ========================================== */

    const modal = document.getElementById("journalModal");
    const openBtn = document.getElementById("openJournalModal");
    const closeBtn = document.getElementById("closeJournalModal");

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

});