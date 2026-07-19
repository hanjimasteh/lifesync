document.addEventListener("DOMContentLoaded", function () {

    console.log("Learning JS Loaded");

    /* ==========================================
       MODAL
    ========================================== */

    const modal = document.getElementById("learningModal");
    const openBtn = document.getElementById("openLearningModal");
    const closeBtn = document.getElementById("closeLearningModal");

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

    const search = document.querySelector(".search-learning");

    if (search) {

        search.addEventListener("input", function () {

            const keyword = this.value.toLowerCase();

            document.querySelectorAll(".learning-card-item").forEach(function (card) {

                card.style.display =
                    card.textContent.toLowerCase().includes(keyword)
                    ? ""
                    : "none";

            });

        });

    }

});