function updateClock() {

    const now = new Date();

    const clock = document.getElementById("clock");

    const date = document.getElementById("date");

    if(clock){

        clock.innerHTML =
        now.toLocaleTimeString("id-ID");

    }

    if(date){

        date.innerHTML =
        now.toLocaleDateString("id-ID",{
            weekday:"long",
            day:"numeric",
            month:"long",
            year:"numeric"
        });

    }
        now.toLocaleDateString("id-ID", {
            weekday: "long",
            day: "numeric",
            month: "long",
            year: "numeric"
        });

    // Salam
    const hour = now.getHours();

    let greeting = "Halo";

    if (hour >= 5 && hour < 11) {

        greeting = "Selamat Pagi";

    } else if (hour >= 11 && hour < 15) {

        greeting = "Selamat Siang";

    } else if (hour >= 15 && hour < 18) {

        greeting = "Selamat Sore";

    } else {

        greeting = "Selamat Malam";

    }

    const greetingElement = document.getElementById("greeting");

    if (greetingElement) {

        const fullName = greetingElement.dataset.name;

        greetingElement.innerHTML =
            greeting + ", " + fullName + " 👋";

    }

}

setInterval(updateClock, 1000);

updateClock();





