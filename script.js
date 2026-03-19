let timers = {};

document.addEventListener("DOMContentLoaded", function () {

    // --- REAL TIME CLOCK + DATE ---
    function updateClock() {
        const now = new Date();

        let hours = now.getHours();
        let minutes = now.getMinutes();
        let seconds = now.getSeconds();

        let ampm = hours >= 12 ? "PM" : "AM";
        hours = hours % 12;
        hours = hours ? hours : 12;

        hours = hours < 10 ? "0" + hours : hours;
        minutes = minutes < 10 ? "0" + minutes : minutes;
        seconds = seconds < 10 ? "0" + seconds : seconds;

        const timeString = `${hours}:${minutes}:${seconds} ${ampm}`;

        const dateString = now.toLocaleDateString(undefined, {
            weekday: "long",
            year: "numeric",
            month: "long",
            day: "numeric"
        });

        const clock = document.getElementById("clock");
        if (clock) {
            clock.innerHTML = `
                ${timeString}<br>
                <span class="clock-date">${dateString}</span>
            `;
        }
    }

    updateClock();
    setInterval(updateClock, 1000);

    // --- NAV LINK TAP ANIMATION ---
    document.querySelectorAll(".nav-link").forEach(link => {
        link.addEventListener("click", function (e) {
            e.preventDefault();
            const targetUrl = this.href;

            this.classList.add("nav-tap");

            setTimeout(() => {
                window.location.href = targetUrl;
            }, 400);
        });
    });

    // --- LOGOUT MODAL ELEMENTS ---
    const logoutModal = document.getElementById("logoutModal");
    const logoutConfirmBtn = document.getElementById("confirmLogoutBtn");
    const logoutCancelBtn = document.getElementById("cancelLogoutBtn");
    const logoutCloseBtn = document.getElementById("closeLogoutModal");

    let logoutTargetUrl = "logout.php";

    function openLogoutModal(targetUrl) {
        if (!logoutModal) return;
        logoutTargetUrl = targetUrl || "logout.php";
        logoutModal.classList.add("show");
        document.body.classList.add("modal-open");
    }

    function closeLogoutModal() {
        if (!logoutModal) return;
        logoutModal.classList.remove("show");
        document.body.classList.remove("modal-open");
    }

    // --- LOGOUT CONFIRMATION MODAL ---
    document.querySelectorAll(".logout-btn").forEach(btn => {
        btn.addEventListener("click", function (e) {
            e.preventDefault();
            openLogoutModal(this.getAttribute("href"));
        });
    });

    if (logoutConfirmBtn) {
        logoutConfirmBtn.addEventListener("click", function () {
            window.location.href = logoutTargetUrl;
        });
    }

    if (logoutCancelBtn) {
        logoutCancelBtn.addEventListener("click", closeLogoutModal);
    }

    if (logoutCloseBtn) {
        logoutCloseBtn.addEventListener("click", closeLogoutModal);
    }

    if (logoutModal) {
        logoutModal.addEventListener("click", function (e) {
            if (e.target === logoutModal) {
                closeLogoutModal();
            }
        });
    }

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && logoutModal && logoutModal.classList.contains("show")) {
            closeLogoutModal();
        }
    });

    // --- EXISTING TIMER LOGIC ---
    document.querySelectorAll(".timer").forEach(td => {
        const id = td.dataset.id;
        let seconds = parseInt(td.dataset.seconds);
        let status = td.dataset.status;

        timers[id] = {
            seconds: seconds,
            originalSeconds: seconds,
            interval: null,
            element: td
        };

        updateDisplay(id);

        if (status === "running") {
            runTimer(id);
        }
    });
});

function updateDisplay(id) {
    let sec = timers[id].seconds;
    let el = timers[id].element;

    if (sec <= 0) {
        el.innerHTML = "<span class='time-up'>⛔ TIME UP</span>";
        el.style.color = "#ff4b5c";
        el.style.fontWeight = "bold";
        return;
    }

    let h = Math.floor(sec / 3600);
    let m = Math.floor((sec % 3600) / 60);
    let s = sec % 60;

    el.innerHTML = `<span class="time-display">${h}h ${m}m ${s}s</span>`;
}

function runTimer(id) {
    if (timers[id].interval) return;

    timers[id].interval = setInterval(() => {
        if (timers[id].seconds <= 0) {
            clearInterval(timers[id].interval);
            timers[id].interval = null;
            updateDisplay(id);
            return;
        }

        timers[id].seconds--;
        updateDisplay(id);
    }, 1000);
}

function startTimer(id) {
    runTimer(id);
    saveTimer(id, timers[id].seconds, "running");
}

function stopTimer(id) {
    clearInterval(timers[id].interval);
    timers[id].interval = null;
    saveTimer(id, timers[id].seconds, "stopped");
}

function resetTimer(id) {
    fetch("reset_timer.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + id
    }).then(() => location.reload());
}

function saveTimer(id, seconds, status) {
    fetch("update_timer.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + id + "&seconds=" + seconds + "&status=" + status
    });
}