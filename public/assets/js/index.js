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



    
  let liked = {};
  let rated = {};

  const likeBtn = document.getElementById('likeBtn');
  const starsContainer = document.getElementById('stars');
  const modalEl = document.getElementById('productModal');

  // توضیحات اختصاصی
  const drinkDescriptions = [
    'چای لیمو تازه با رایحه لیموی طبیعی',
    'آب پرتقال طبیعی و خنک',
    'لیموناد خونگی با یخ',
    'هات چاکلت خوش‌عطر و گرم',
    'نوشیدنی استوایی هاوایی با میوه‌های تازه',
    'نوشیدنی توت فرنگی خنک و شیرین'
  ];

  const cardDescriptions = [
    'کارت شماره 1 - معرفی محصول خاص',
    'کارت شماره 2 - تجربه‌ای متفاوت',
    'کارت شماره 3 - ترکیب طعم و هنر',
    'کارت شماره 4 - لذت واقعی',
    'کارت شماره 5 - کیفیت بی‌نظیر',
    'کارت شماره 6 - محصول ویژه امروز'
  ];

  // Toast setup
  const messageToastEl = document.getElementById('messageToast');
  const messageToast = new bootstrap.Toast(messageToastEl, { delay: 3000 });
  const messageToastBody = document.getElementById('messageToastBody');

  function showMessage(message, type = 'info') {
    messageToastEl.classList.remove('bg-success', 'bg-danger', 'bg-warning', 'bg-info');
    messageToastEl.classList.add(`bg-${type}`);
    messageToastBody.textContent = message;

    messageToastEl.classList.add('showing');
    messageToast.show();
    setTimeout(() => {
      messageToastEl.classList.remove('showing');
    }, 3500);
  }

  // تابع باز کردن مدال
  function openModalWithItem(item, index, type = 'drink') {
    const img = item.querySelector('img').src;
    const title = item.querySelector('h3, h4').textContent;
    const price = item.querySelector('.price').textContent;

    document.getElementById('modalImage').src = img;
    document.getElementById('modalTitle').textContent = title;

    // توضیح بر اساس نوع
    if (type === 'drink') {
      document.getElementById('modalDescription').textContent = drinkDescriptions[index] || 'نوشیدنی خوشمزه!';
    } else {
      document.getElementById('modalDescription').textContent = cardDescriptions[index] || 'محصول ویژه!';
    }

    document.getElementById('modalPrice').textContent = price;
    modalEl.dataset.index = (type === 'drink' ? index : index + 1000);

    document.getElementById('likeCount').textContent = liked[modalEl.dataset.index]?.count || 0;
    renderStars(modalEl.dataset.index);

    const modal = new bootstrap.Modal(modalEl);
    modal.show();
  }

  document.addEventListener('DOMContentLoaded', () => {
    // آیتم‌های Carousel
    const drinkItems = document.querySelectorAll('.drink-item');
    drinkItems.forEach((item, index) => {
      item.addEventListener('click', () => {
        openModalWithItem(item, index, 'drink');
      });
    });

    // کارت‌های کلاسیک
    const cardItems = document.querySelectorAll('.card');
    cardItems.forEach((card, index) => {
      card.addEventListener('click', () => {
        openModalWithItem(card, index, 'card');
      });
    });
  });

  // لایک
  likeBtn.addEventListener('click', () => {
    const index = modalEl.dataset.index;

    if (!liked[index]) liked[index] = { count: 0, done: false };

    if (liked[index].done) {
      liked[index].count = Math.max(0, liked[index].count - 1);
      liked[index].done = false;
      showMessage('❌ لایک شما لغو شد.', 'warning');
    } else {
      liked[index].count++;
      liked[index].done = true;
      showMessage('❤️ لایک شما ثبت شد.', 'success');
    }

    document.getElementById('likeCount').textContent = liked[index]?.count || 0;
  });

  // امتیازدهی
  function renderStars(index) {
    starsContainer.innerHTML = '';
    const rating = rated[index] || 0;

    for (let i = 1; i <= 5; i++) {
      const star = document.createElement('span');
      star.textContent = i <= rating ? '★' : '☆';
      star.style.cursor = 'pointer';
      star.style.fontSize = '1.6rem';
      star.style.color = i <= rating ? '#ffc107' : '#ccc';

      star.addEventListener('click', () => {
        if (rated[index] === i) {
          rated[index] = 0;
          showMessage('⭐ امتیاز حذف شد.', 'danger');
        } else {
          rated[index] = i;
          showMessage(`⭐ امتیاز ${i} ستاره ثبت شد.`, 'info');
        }
        renderStars(index);
      });

      starsContainer.appendChild(star);
    }
  }

  // سفارش
  const orderToast = new bootstrap.Toast(document.getElementById('orderToast'));
  document.getElementById('orderBtn').addEventListener('click', () => {
    orderToast.show();
  });
  

  
