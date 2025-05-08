// loader
window.addEventListener("load", () => {
    const loader = document.getElementById("hex-loader");
    const mainContent = document.getElementById("main-content");

    setTimeout(() => {
        loader.classList.add("fade-out");
    }, 100);

    setTimeout(() => {
        loader.style.display = "none";
        mainContent.style.display = "block";
    }, 600);

    document.documentElement.style.overflow = 'auto';
    document.body.style.overflow = 'auto';
});


// نمایش/مخفی کردن فرم افزودن آیتم
document.getElementById('add-item-btn').addEventListener('click', function () {
    const form = document.getElementById('show-add-item-form');
    if (form.style.display === 'none') {
        form.style.display = 'block';
        this.innerHTML = '<i class="fas fa-times"></i> انصراف';
    } else {
        form.style.display = 'none';
        this.innerHTML = '<i class="fas fa-plus"></i> افزودن آیتم جدید';
    }
});


// نمایش/مخفی کردن فرم افزودن دسته بندی
document.getElementById('add-category-btn').addEventListener('click', function () {
    const form = document.getElementById('show-add-category-form');
    if (form.style.display === 'none') {
        form.style.display = 'block';
        this.innerHTML = '<i class="fas fa-times"></i> انصراف';
    } else {
        form.style.display = 'none';
        this.innerHTML = '<i class="fas fa-plus"></i> افزودن دسته بندی جدید';
    }
});

document.getElementById('add-category-btn1').addEventListener('click', function () {
    const form = document.getElementById('show-add-category-form1');
    if (form.style.display === 'none') {
        form.style.display = 'block';
        this.innerHTML = '<i class="fas fa-times"></i> انصراف';
    } else {
        form.style.display = 'none';
        this.innerHTML = '<i class="fas fa-plus"></i> افزودن دسته بندی جدید';
    }
});


// نمایش/مخفی کردن منوی کناری در موبایل
const sidebar = document.querySelector('.sidebar');
const menuToggle = document.querySelector('.menu-toggle');

menuToggle.addEventListener('click', function (e) {
    sidebar.classList.toggle('active');

    // فعال کردن بستن با کلیک بیرون از منو
    if (sidebar.classList.contains('active')) {
        document.addEventListener('click', closeSidebarOnOutsideClick);
    } else {
        document.removeEventListener('click', closeSidebarOnOutsideClick);
    }
});

function closeSidebarOnOutsideClick(e) {
    if (!sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
        sidebar.classList.remove('active');
        document.removeEventListener('click', closeSidebarOnOutsideClick);
    }
}


// انیمیشن hover برای آیتم‌های منو
const menuItems = document.querySelectorAll('.sidebar-menu li');
menuItems.forEach(item => {
    item.addEventListener('mouseenter', function () {
        this.querySelector('a').style.transform = 'translateX(5px)';
    });

    item.addEventListener('mouseleave', function () {
        this.querySelector('a').style.transform = 'translateX(0)';
    });
});

// انیمیشن کلیک برای دکمه‌ها
const buttons = document.querySelectorAll('button');
buttons.forEach(button => {
    button.addEventListener('click', function () {
        this.style.transform = 'translateY(2px)';
        setTimeout(() => {
            this.style.transform = 'translateY(0)';
        }, 100);
    });
});


document.addEventListener('DOMContentLoaded', function () {
    // نمایش پاپ‌آپ تایید خروج
    document.querySelector('.logout-btn').addEventListener('click', function () {
        document.getElementById('logoutModal').style.display = 'flex';
    });

    // تایید خروج
    document.getElementById('confirmLogout').addEventListener('click', function () {
        // نمایش پیغام موفقیت
        document.getElementById('exitMessage').style.display = 'block';

        // بعد از 3 ثانیه، پیغام رو مخفی کنیم
        setTimeout(function () {
            document.getElementById('exitMessage').style.display = 'none';
        }, 3000); // 3 ثانیه

        // هدایت کاربر به صفحه خروج (در صورت نیاز)
        setTimeout(function () {
            window.location.href = "/logout"; // آدرس لاگ‌اوت خودت رو بزار اینجا
        }, 3000); // بعد از 3 ثانیه به صفحه خروج هدایت میشه
    });

    // لغو خروج
    document.getElementById('cancelLogout').addEventListener('click', function () {
        document.getElementById('logoutModal').style.display = 'none';
    });

    // بسته شدن modal با کلیک بیرون
    window.addEventListener('click', function (e) {
        const modal = document.getElementById('logoutModal');
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
});


// // نمایش/مخفی کردن منوی نوتیفیکیشن
// const notificationBtn = document.getElementById('notification-btn');
// const notificationMenu = document.getElementById('notification-menu');
// const notificationCount = document.getElementById('notification-count');

// // باز یا بسته کردن منوی نوتیفیکیشن
// notificationBtn.addEventListener('click', function () {
//     const isVisible = notificationMenu.style.display === 'block';
//     notificationMenu.style.display = isVisible ? 'none' : 'block';
//     notificationMenu.style.opacity = isVisible ? '0' : '1';
//     if (!isVisible) {
//         notificationMenu.style.animation = 'fadeInUp 0.4s ease-out forwards';
//     }

//     // پنهان کردن شمارنده بعد از باز شدن منو
//     if (notificationCount) {
//         notificationCount.style.display = 'none';
//     }
// });


const notificationToggle = document.getElementById('notification-toggle');
const notificationMenu = document.getElementById('notification-menu');
const notificationList = document.getElementById('notification-list');
const loadMoreBtn = document.getElementById('load-more-btn');
const showLessBtn = document.getElementById('show-less-btn');

// اعلان‌های نمونه همراه با آیکون‌ها
const notifications = [
    { text: 'سفارش جدید ثبت شد.', icon: 'fas fa-cash-register' },
    { text: 'آیتم جدید به منو اضافه شد.', icon: 'fas fa-utensils' },
    { text: 'کاربر جدید ثبت‌نام کرد.', icon: 'fas fa-user-plus' },
    { text: 'پرداخت موفق انجام شد.', icon: 'fas fa-credit-card' },
    { text: 'نظری جدید دریافت کردید.', icon: 'fas fa-comment-dots' },
    { text: 'تغییر وضعیت آیتم انجام شد.', icon: 'fas fa-sync-alt' },
    { text: 'رزرو جدید ثبت شد.', icon: 'fas fa-calendar-check' },
    { text: 'میز رزرو شده لغو شد.', icon: 'fas fa-calendar-times' },
    { text: 'کد تخفیف جدید فعال شد.', icon: 'fas fa-tag' },
    { text: 'درآمد امروز به‌روزرسانی شد.', icon: 'fas fa-dollar-sign' },
];

let shownCount = 5;

function renderNotifications(count) {
    notificationList.innerHTML = '';
    notifications.slice(0, count).forEach(notification => {
        const item = document.createElement('div');
        item.className = 'notification-item';

        // اضافه کردن آیکون و متن به اعلان
        item.innerHTML = `<i class="${notification.icon}"></i> ${notification.text}`;
        notificationList.appendChild(item);
    });

    loadMoreBtn.style.display = count >= notifications.length ? 'none' : 'inline-block';
    showLessBtn.style.display = count > 5 ? 'inline-block' : 'none';
}

// Toggle نمایش منو
notificationToggle.addEventListener('click', () => {
    notificationMenu.style.display = notificationMenu.style.display === 'block' ? 'none' : 'block';
});

// نمایش بیشتر
loadMoreBtn.addEventListener('click', () => {
    shownCount = notifications.length;
    renderNotifications(shownCount);
});

// نمایش کمتر
showLessBtn.addEventListener('click', () => {
    shownCount = 5;
    renderNotifications(shownCount);
});

// بستن منو با کلیک بیرون از اون
document.addEventListener('click', function (e) {
    if (!notificationMenu.contains(e.target) && !notificationToggle.contains(e.target)) {
        notificationMenu.style.display = 'none';
    }
});

// اجرای اولیه
renderNotifications(shownCount);


// بستن منو با کلیک خارج از منو یا دکمه
window.addEventListener('click', function (event) {
    if (
        !notificationMenu.contains(event.target) &&
        !notificationBtn.contains(event.target)
    ) {
        notificationMenu.style.display = 'none';
    }
});





// بستن مدال وقتی بیرون از آن کلیک شود
$(document).ready(function () {
    // زمانی که کاربر روی پس‌زمینه (modal-edit-overlay) کلیک می‌کند، مدال بسته شود
    $('.modal-edit-overlay').click(function (event) {
        if ($(event.target).hasClass('modal-edit-overlay')) {
            $('.editModal').hide();
        }
    });

    // جلوگیری از بستن مدال وقتی داخل مدال کلیک می‌شود
    $('.modal-edit-dialog').click(function (event) {
        event.stopPropagation();
    });
});
