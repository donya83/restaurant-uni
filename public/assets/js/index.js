
//نوبار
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



  // فعال کردن منوی همبرگری
  document.querySelector('.hamburger-menu').addEventListener('click', function() {
    this.classList.toggle('active');
    document.querySelector('.mobile-menu').classList.toggle('active');
});

// بستن منو با دکمه بستن
document.querySelector('.close-menu').addEventListener('click', function() {
    document.querySelector('.hamburger-menu').classList.remove('active');
    document.querySelector('.mobile-menu').classList.remove('active');
});

// بستن منو با کلیک روی لینک‌ها
document.querySelectorAll('.mobile-menu .categories li a').forEach(link => {
    link.addEventListener('click', function() {
        document.querySelector('.hamburger-menu').classList.remove('active');
        document.querySelector('.mobile-menu').classList.remove('active');
    });
});

// تغییر استایل نوبار هنگام اسکرول
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.glass-navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const groupToggle = document.querySelector('.group-toggle');
    const menuGroup = document.querySelector('.menu-group');

    groupToggle.addEventListener('click', () => {
        menuGroup.classList.toggle('open');
    });
});

//smoot scroll
  document.querySelectorAll('.mobile-menu a[href^="#"]').forEach(link => {
    link.addEventListener('click', function (e) {
      e.preventDefault(); // جلوگیری از اسکرول فوری
      const targetId = this.getAttribute('href');
      const target = document.querySelector(targetId);

      if (target) {
        document.querySelector('.mobile-menu').classList.remove('open'); // اگه همچین کلاسی داری
        setTimeout(() => {
          target.scrollIntoView({ behavior: 'smooth' });
        }, 200); // یه تأخیر کوچیک برای اینکه منو بسته بشه
      }
    });
  });
//smoot scroll
  document.querySelectorAll('.desktop-menu a[href^="#"]').forEach(link => {
    link.addEventListener('click', function (e) {
      e.preventDefault(); // جلوگیری از اسکرول فوری
      const targetId = this.getAttribute('href');
      const target = document.querySelector(targetId);

      if (target) {
        document.querySelector('.desktop-menu').classList.remove('open'); // اگه همچین کلاسی داری
        setTimeout(() => {
          target.scrollIntoView({ behavior: 'smooth' });
        }, 200); // یه تأخیر کوچیک برای اینکه منو بسته بشه
      }
    });
  });


  
// کروسل ها
  $(document).ready(function () {
    function initCarousel(id) {
        const $owl = $(id);

        $owl.owlCarousel({
            rtl: true,
            loop: false,
            margin: 20,
            nav: true,
            dots: false,
            responsive: {
                0: {
                    items: 1.2,
                    margin: 10,
                    nav: false
                },
                576: {
                    items: 1.5,
                    margin: 15,
                    nav: false,
                },
                768: {
                    items: 1.5,
                    margin: 15,
                    nav: false,
                    dots:true,
                },
                992: {
                    items: 2,
                    margin: 20,
                    nav: false
                },
                1200: {
                    items: 3,
                    margin: 24,
                    nav: true
                }
            },
            navText: [
                '<span class="owl-prev-btn">&larr;</span>',
                '<span class="owl-next-btn">&rarr;</span>'
            ],
            onInitialized: updateNavButtons,
            onChanged: updateNavButtons
        });

        function updateNavButtons(event) {
            const current = event.item.index;
            const total = event.item.count;
            const $prev = $(id).find(".owl-prev");
            const $next = $(id).find(".owl-next");

            $prev.removeClass("disabled");
            $next.removeClass("disabled");

            if (current === 0) $prev.addClass("disabled");
            if (current >= total - event.page.size) $next.addClass("disabled");
        }
    }

    // همه‌ی کاروسل‌ها رو پیدا کن و initialize کن
    $(".carousel-category").each(function () {
        const id = "#" + $(this).attr("id");
        initCarousel(id);
    });
});



$(document).ready(function () {
  function initCarousel($carousel) {
    $carousel.owlCarousel({
      rtl: true,
      loop: false,
      margin: 16,
      nav: true,
      dots: false,
      items: 3,
      responsive: {
        0: {
          items: 2,
          margin: 8,
          nav: false,
        },
        576: {
          items: 3,
          nav: false,
        },
        768: {
          items: 4,
        },
        992: {
          items: 5,
        },
      },
      navText: [
        '<span class="owl-prev-btn">&larr;</span>',
        '<span class="owl-next-btn">&rarr;</span>',
      ],
    });
  }

  // همه‌ی carouselهایی که کلاس خاص دارن (نوشیدنی‌ها)
  $(".beverage-carousel").each(function () {
    initCarousel($(this));
  });
});





//بخش مدا
let liked = {};
let disliked = {};
let userRated = {};
let productRated = {};

const modalEl = document.getElementById('productModal');
const likeBtn = document.getElementById('likeBtn');
const starsContainer = document.getElementById('stars');
const starsUser = document.getElementById('starsUser');
const messageToastEl = document.getElementById('messageToast');
const messageToast = new bootstrap.Toast(messageToastEl, { delay: 3000 });
const messageToastBody = document.getElementById('messageToastBody');

// تابع نمایش پیام
function showMessage(message, type = 'info') {
    messageToastEl.className = `toast text-white bg-${type}`;
    messageToastBody.textContent = message;
    messageToast.show();
}

// تابع باز کردن مدال با اطلاعات محصول
function openModalWithItem(item) {
    const productId = item.dataset.id;
    const productVersion = item.dataset.productVersion;
    const rate = parseFloat(item.dataset.rate) || 0;
    const goodLikes = parseInt(item.dataset.goodLikes) || 0;
    const badLikes = parseInt(item.dataset.badLikes) || 0;
    const statusEl = document.getElementById('productStatus');
    const status = parseInt(item.dataset.status) || 0;
    
    switch (status) {
        case 0:
            statusEl.textContent = "غیرفعال";
            statusEl.className = "badge bg-danger rounded-pill px-3 py-2";
            break;
        case 1:
            statusEl.textContent = "موجود";
            statusEl.className = "badge bg-success rounded-pill px-3 py-2";
            break;
        case 2:
            statusEl.textContent = "ناموجود";
            statusEl.className = "badge bg-warning text-dark rounded-pill px-3 py-2";
            break;
        default:
            statusEl.textContent = "نامشخص";
            statusEl.className = "badge bg-secondary rounded-pill px-3 py-2";
    }
    
    modalEl.dataset.productId = productId;
    modalEl.dataset.productVersion = productVersion;

    document.getElementById('modalImage').src = item.dataset.image;
    document.getElementById('modalTitle').textContent = item.dataset.title;
    document.getElementById('modalDescription').textContent = item.dataset.description;
    document.getElementById('modalPrice').textContent = item.dataset.price;
    document.getElementById('likeCount').textContent = item.dataset.likes;
    document.getElementById('dislikeCount').textContent = item.dataset.dislikes;
    document.getElementById('goodLikeCount').textContent = goodLikes;
    document.getElementById('badLikeCount').textContent = badLikes;
    document.getElementById('rateValue').textContent = `${rate.toFixed(1)} از 5`;

    liked[productId] = { count: goodLikes, done: false };
    disliked[productId] = { count: badLikes, done: false };
    productRated[productId] = rate;

    if (!(productId in userRated)) userRated[productId] = 0;

    loadLocalRating(productId, productVersion);
    renderProductStars(productId);
    renderUserStars(productId);

    const modal = new bootstrap.Modal(modalEl);
    modal.show();

    
}

// بارگذاری امتیاز از لوکال‌استورج
function loadLocalRating(productId, productVersion) {
    const rateKey = `rated_${productId}`;
    const storedData = localStorage.getItem(rateKey);

    if (storedData) {
        const parsedData = JSON.parse(storedData);
        if (parsedData.version === productVersion) {
            userRated[productId] = parsedData.rate;
        } else {
            localStorage.removeItem(rateKey);
            userRated[productId] = 0;
        }
    }
}

// رسم ستاره‌های محصول
function renderProductStars(productId) {
    starsContainer.innerHTML = '';
    const rating = productRated[productId] || 0;

    for (let i = 1; i <= 5; i++) {
        const star = document.createElement('i');
        star.className = rating >= i ? 'fas fa-star' : (rating >= i - 0.5 ? 'fas fa-star-half-alt' : 'far fa-star');
        star.style.color = '#ffc107';
        star.style.fontSize = '1.6rem';
        star.style.marginLeft = '2px';
        starsContainer.appendChild(star);
    }
    document.getElementById('rateValue').textContent = `${rating.toFixed(1)} از 5`;
}

// رسم ستاره‌های امتیاز کاربر
function renderUserStars(productId) {
    starsUser.innerHTML = '';
    const userRating = userRated[productId] || 0;
    const rateTextEl = document.getElementById('userRateValue');
    rateTextEl.textContent = `${userRating} از 5`;

    rateTextEl.style.color = userRating <= 2 ? 'red' : (userRating === 3 ? '#ffc107' : 'limegreen');

    for (let i = 1; i <= 5; i++) {
        const star = document.createElement('i');
        star.className = userRating >= i ? 'fas fa-star' : (userRating >= i - 0.5 ? 'fas fa-star-half-alt' : 'far fa-star');
        star.style.color = '#ffc107';
        star.style.fontSize = '1.6rem';
        star.style.cursor = 'pointer';
        star.style.marginLeft = '2px';
        star.classList.add('star-animation');

        star.addEventListener('click', () => {
            userRated[productId] = (userRated[productId] === i) ? 0 : i;
            showMessage(userRated[productId] ? `⭐ امتیاز شما: ${i} ستاره ثبت شد.` : '❌ امتیاز حذف شد.', userRated[productId] ? 'info' : 'danger');
            renderUserStars(productId);
        });

        starsUser.appendChild(star);
    }
}

// ثبت سفارش
const orderBtn = document.getElementById('orderBtn');
orderBtn.onclick = () => {
    const title = document.getElementById('modalTitle').textContent;
    showMessage(`📦 سفارش "${title}" ثبت شد!`, 'success');
};

// رویداد کلیک روی محصولات
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.card, .drink-item').forEach(item => {
        item.addEventListener('click', () => {
            openModalWithItem(item);
        });
    });
});

