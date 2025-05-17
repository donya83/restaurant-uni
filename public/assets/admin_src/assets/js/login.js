
const body = document.body;
const modal = document.querySelector(".modal");
const modalButton = document.querySelector(".modal-button");
const closeButton = document.querySelector(".close-button");
const scrollDown = document.querySelector(".scroll-down");
const loginBtn = document.getElementById("login-btn");

const emailInput = document.getElementById("email");
const passwordInput = document.getElementById("password");

let isOpened = false;

const openModal = () => {
    modal.classList.add("is-open");
    body.style.overflow = "hidden";
};

const closeModal = () => {
    modal.classList.remove("is-open");
    body.style.overflow = "auto";
};

window.addEventListener("scroll", () => {
    if (window.scrollY > window.innerHeight / 3 && !isOpened) {
        isOpened = true;
        scrollDown.style.display = "none";
        openModal();
    }
});

modalButton.addEventListener("click", openModal);
closeButton.addEventListener("click", closeModal);
document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") closeModal();
});

loginBtn.addEventListener("click", () => {
    const loginAnimation = document.querySelector(".login-animation");

    loginBtn.addEventListener("click", () => {
        const email = emailInput.value.trim();
        const pass = passwordInput.value.trim();

        // تابع نمایش انیمیشن با پیام و کلاس مخصوص
        function showAnimation(message, className) {
            loginAnimation.textContent = message;      // متن پیام
            loginAnimation.className = "login-animation show " + className;  // اضافه کردن کلاس انیمیشن
            // بعد از 3 ثانیه انیمیشن مخفی شود
            setTimeout(() => {
                loginAnimation.className = "login-animation";
            }, 3000);
        }

        if (email === "admin@example.com" && pass === "123456") {
            playSuccessSound();
            showAnimation("ورود موفقیت‌آمیز بود!", "success");
            setTimeout(closeModal, 1500);  // بعد از نیم ثانیه مودال بسته شود
        } else {
            playErrorSound();
            showAnimation("اطلاعات وارد شده نادرست است!", "error");
        }
    });
});

// Toggle password visibility
document.querySelector('.toggle-password').addEventListener('click', function () {
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
    this.textContent = type === 'password' ? '👁️' : '🙈';
});

// 🔊 Success sound
function playSuccessSound() {
    const ctx = new (window.AudioContext || window.webkitAudioContext)();
    const o = ctx.createOscillator();
    const g = ctx.createGain();
    o.type = "sine";
    o.frequency.setValueAtTime(880, ctx.currentTime);
    o.connect(g);
    g.connect(ctx.destination);
    o.start();
    g.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + 0.4);
    o.stop(ctx.currentTime + 0.4);
}

// 🔊 Error sound
function playErrorSound() {
    const ctx = new (window.AudioContext || window.webkitAudioContext)();
    const o = ctx.createOscillator();
    const g = ctx.createGain();
    o.type = "square";
    o.frequency.setValueAtTime(220, ctx.currentTime);
    o.connect(g);
    g.connect(ctx.destination);
    o.start();
    g.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + 0.4);
    o.stop(ctx.currentTime + 0.4);
}
// ======= 🔵 Form Progress Logic =======
const progressBar = document.getElementById("progressBar");

// بررسی پر بودن فرم
function updateProgress() {
    let filled = 0;
    if (emailInput.value.trim()) filled += 1;
    if (passwordInput.value.trim()) filled += 1;

    const percent = (filled / 2) * 100;
    progressBar.style.width = percent + "%";
}

// آپدیت لحظه‌ای نوار
emailInput.addEventListener("input", updateProgress);
passwordInput.addEventListener("input", updateProgress);

