document.addEventListener("DOMContentLoaded", function () {

    console.log("Goals JS Loaded");

    /* ==========================================
       MODAL
    ========================================== */

    const modal = document.getElementById("goalModal");
    const openBtn = document.getElementById("openGoalModal");
    const closeBtn = document.getElementById("closeGoalModal");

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

    const search = document.querySelector(".search-goals");

    if (search) {

        search.addEventListener("input", function () {

            const keyword = this.value.toLowerCase();

            const cards = document.querySelectorAll(".goal-card");

            cards.forEach(function (card) {

                const text = card.textContent.toLowerCase();

                if (text.includes(keyword)) {

                    card.style.display = "";

                } else {

                    card.style.display = "none";

                }

            });

        });

    }

});