/* ==========================================
   HABIT TRACKER - script.js
   PHP + HTML + CSS + JavaScript
========================================== */


/* ==========================================
   1. DELETE CONFIRMATION
========================================== */

function confirmDelete() {

    return confirm(
        "Are you sure you want to delete this habit?"
    );

}


/* ==========================================
   2. COMPLETE HABIT CONFIRMATION
========================================== */

function confirmComplete() {

    return confirm(
        "Do you want to mark this habit as completed?"
    );

}


/* ==========================================
   3. FORM VALIDATION
========================================== */

function validateHabitForm() {

    let habitName =
        document.getElementById("name");

    if (habitName &&
        habitName.value.trim() === "") {

        alert("Please enter habit name.");

        habitName.focus();

        return false;
    }

    return true;
}


/* ==========================================
   4. PASSWORD SHOW / HIDE
========================================== */

function togglePassword() {

    let password =
        document.getElementById("password");

    if (!password) {
        return;
    }

    if (password.type === "password") {

        password.type = "text";

    } else {

        password.type = "password";

    }

}


/* ==========================================
   5. PASSWORD CONFIRMATION
========================================== */

function validateRegister() {

    let password =
        document.getElementById("password");

    let confirmPassword =
        document.getElementById("confirm_password");


    if (!password || !confirmPassword) {

        return true;

    }


    if (
        password.value !==
        confirmPassword.value
    ) {

        alert(
            "Password and Confirm Password do not match."
        );

        confirmPassword.focus();

        return false;

    }


    return true;

}


/* ==========================================
   6. SEARCH HABITS
========================================== */

function searchHabits() {

    let input =
        document.getElementById("habitSearch");

    let cards =
        document.querySelectorAll(".habit-card");


    if (!input) {
        return;
    }


    let search =
        input.value.toLowerCase();


    cards.forEach(function(card) {

        let text =
            card.innerText.toLowerCase();


        if (text.includes(search)) {

            card.style.display = "";

        } else {

            card.style.display = "none";

        }

    });

}


/* ==========================================
   7. FILTER HABITS
========================================== */

function filterHabits(category) {

    let cards =
        document.querySelectorAll(".habit-card");


    cards.forEach(function(card) {

        let cardCategory =
            card.getAttribute("data-category");


        if (
            category === "all" ||
            cardCategory === category
        ) {

            card.style.display = "";

        } else {

            card.style.display = "none";

        }

    });

}


/* ==========================================
   8. PROGRESS BAR ANIMATION
========================================== */

function animateProgressBars() {

    let bars =
        document.querySelectorAll(
            ".progress-fill"
        );


    bars.forEach(function(bar) {

        let target =
            bar.getAttribute("data-progress");


        if (target) {

            setTimeout(function() {

                bar.style.width =
                    target + "%";

            }, 200);

        }

    });

}


/* ==========================================
   9. CURRENT DATE
========================================== */

function showCurrentDate() {

    let dateElement =
        document.getElementById("currentDate");


    if (!dateElement) {
        return;
    }


    let today = new Date();


    let options = {

        day: "2-digit",

        month: "long",

        year: "numeric"

    };


    dateElement.innerText =
        today.toLocaleDateString(
            "en-IN",
            options
        );

}


/* ==========================================
   10. DARK MODE
========================================== */

function toggleDarkMode() {

    document.body.classList.toggle(
        "dark-mode"
    );


    let darkMode =
        document.body.classList.contains(
            "dark-mode"
        );


    localStorage.setItem(
        "darkMode",
        darkMode
    );

}


/* ==========================================
   11. LOAD DARK MODE
========================================== */

function loadDarkMode() {

    let darkMode =
        localStorage.getItem(
            "darkMode"
        );


    if (darkMode === "true") {

        document.body.classList.add(
            "dark-mode"
        );

    }

}


/* ==========================================
   12. AUTO HIDE MESSAGE
========================================== */

function autoHideMessage() {

    let message =
        document.querySelector(
            ".message"
        );


    if (!message) {
        return;
    }


    setTimeout(function() {

        message.style.opacity = "0";

        setTimeout(function() {

            message.style.display =
                "none";

        }, 500);

    }, 3000);

}


/* ==========================================
   13. INITIALIZE
========================================== */

document.addEventListener(
    "DOMContentLoaded",
    function() {

        loadDarkMode();

        showCurrentDate();

        animateProgressBars();

        autoHideMessage();

    }
);