document.addEventListener("DOMContentLoaded", function () {

    console.log("Schedule JS Loaded");

    /* ==========================================
       MODAL
    ========================================== */

    const modal = document.getElementById("scheduleModal");
    const openBtn = document.getElementById("openScheduleModal");
    const closeBtn = document.getElementById("closeScheduleModal");

    if(openBtn){

        openBtn.addEventListener("click",function(){

            modal.classList.add("active");

        });

    }

    if(closeBtn){

        closeBtn.addEventListener("click",function(){

            modal.classList.remove("active");

        });

    }

    window.addEventListener("click",function(e){

        if(e.target===modal){

            modal.classList.remove("active");

        }

    });

    /* ==========================================
       SEARCH
    ========================================== */

    const search=document.querySelector(".search-schedule");

    if(search){

        search.addEventListener("input",function(){

            const keyword=this.value.toLowerCase();

            document.querySelectorAll(".schedule-card-item").forEach(function(card){

                card.style.display=

                card.textContent.toLowerCase().includes(keyword)

                ? ""

                : "none";

            });

        });

    }

});