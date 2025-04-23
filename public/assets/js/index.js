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







//بخش مدا
let liked = {};
let disliked = {};
let userRated = {};
let productRated = {};

const likeBtn = document.getElementById('likeBtn');
const starsContainer = document.getElementById('stars');  // برای امتیاز محصول
const starsUser = document.getElementById('starsUser');  // برای امتیاز شما
const modalEl = document.getElementById('productModal');
const messageToastEl = document.getElementById('messageToast');
const messageToast = new bootstrap.Toast(messageToastEl, { delay: 3000 });
const messageToastBody = document.getElementById('messageToastBody');

// تابع برای نمایش پیام
function showMessage(message, type = 'info') {
    messageToastEl.className = `toast text-white bg-${type}`;
    messageToastBody.textContent = message;
    messageToast.show();
}

function openModalWithItem(item) {
  const img = item.dataset.image;
  const title = item.dataset.title;
  const description = item.dataset.description;
  const price = item.dataset.price;
  const likes = item.dataset.likes || 0;
  const dislikes = item.dataset.dislikes || 0;
  const rate = parseFloat(item.dataset.rate) || 0;
  const goodLikes = parseInt(item.dataset.goodLikes) || 0;
  const badLikes = parseInt(item.dataset.badLikes) || 0;
  const productId = item.dataset.id;

  // نمایش در مدال
  document.getElementById('modalImage').src = img;
  document.getElementById('modalTitle').textContent = title;
  document.getElementById('modalDescription').textContent = description;
  document.getElementById('modalPrice').textContent = price;
  document.getElementById('likeCount').textContent = likes;
  document.getElementById('goodLikeCount').textContent = goodLikes;
  document.getElementById('badLikeCount').textContent = badLikes;
  document.getElementById('dislikeCount').textContent = dislikes;
  document.getElementById('rateValue').textContent = `${rate.toFixed(1)} از 5`;

  // ذخیره آی‌دی برای استفاده در درخواست Ajax
  modalEl.dataset.index = productId;
  modalEl.dataset.productId = productId;

  // استفاده از productId به عنوان index یکتا
  const index = productId;

  liked[index] = { count: goodLikes, done: false };
  disliked[index] = { count: badLikes, done: false };
  productRated[index] = rate;
  if (!(index in userRated)) userRated[index] = 0;

  renderProductStars(index);
  renderUserStars(index);

  const modal = new bootstrap.Modal(modalEl);
  modal.show();
}



// تابع برای نمایش ستاره‌ها برای محصول
function renderProductStars(index) {
    starsContainer.innerHTML = '';
    const rating = productRated[index] || 0;

    for (let i = 1; i <= 5; i++) {
        const star = document.createElement('i');
        if (rating >= i) {
            star.className = 'fas fa-star';
        } else if (rating >= i - 0.5) {
            star.className = 'fas fa-star-half-alt';
        } else {
            star.className = 'far fa-star';
        }

        star.style.color = '#ffc107';
        star.style.fontSize = '1.6rem';
        star.style.cursor = 'pointer';
        star.style.marginLeft = '2px';
        starsContainer.appendChild(star);
    }
    document.getElementById('rateValue').textContent = `${parseFloat(rating).toFixed(1)} از 5`;

}

// تابع برای نمایش ستاره‌ها برای امتیاز شما
function renderUserStars(index) {
    starsUser.innerHTML = '';
    const userRating = userRated[index] || 0;
    const rateTextEl = document.getElementById('userRateValue');
    rateTextEl.textContent = `${userRating} از 5`;

    if (userRating <= 2) {
        rateTextEl.style.color = 'red';
    } else if (userRating === 3) {
        rateTextEl.style.color = '#ffc107'; // زرد
    } else if (userRating >= 4) {
        rateTextEl.style.color = 'limegreen'; // سبز
    }


    for (let i = 1; i <= 5; i++) {
        const star = document.createElement('i');
        if (userRating >= i) {
            star.className = 'fas fa-star';
        } else if (userRating >= i - 0.5) {
            star.className = 'fas fa-star-half-alt';
        } else {
            star.className = 'far fa-star';
        }

        star.style.color = '#ffc107';
        star.style.fontSize = '1.6rem';
        star.style.cursor = 'pointer';
        star.style.marginLeft = '2px';

        star.classList.add('star-animation');

        // امتیازدهی با کلیک
        star.addEventListener('click', () => {
            if (userRated[index] === i) {
                userRated[index] = 0;
                showMessage('❌ امتیاز حذف شد.', 'danger');
            } else {
                userRated[index] = i;
                showMessage(`⭐ امتیاز شما: ${i} ستاره ثبت شد.`, 'info');
            }
            renderUserStars(index);
        });

        starsUser.appendChild(star);
    }
    document.getElementById('userRateValue').textContent = `${userRating} از 5`;

}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.card, .drink-item').forEach(item => {
        item.addEventListener('click', () => {
            openModalWithItem(item);
        });
    });
});
  


// دکمه لایک
likeBtn.onclick = () => {
  const index = modalEl.dataset.index;
  const productId = modalEl.dataset.productId;

  const likeKey = `liked_${productId}`;
  const dislikeKey = `disliked_${productId}`;
  const isLiked = localStorage.getItem(likeKey);

  const action = isLiked ? 'unlike' : 'like';

  $.post('/product/like', {
      product_id: productId,
      action: action,
      _token: $('meta[name="csrf-token"]').attr('content')
  }, function (data) {
      updateCounts(data);

      if (isLiked) {
          liked[index].count -= 1;
          liked[index].done = false;
          localStorage.removeItem(likeKey);
          showMessage('❌ لایک شما حذف شد.', 'danger');
      } else {
          liked[index].count += 1;
          liked[index].done = true;
          disliked[index].done = false;
          localStorage.setItem(likeKey, true);
          localStorage.removeItem(dislikeKey);
          showMessage('❤️ لایک شما ثبت شد!', 'success');
      }

      document.getElementById('likeCount').textContent = data.total_good_likes;
      document.getElementById('goodLikeCount').textContent = data.total_good_likes;
      document.getElementById('dislikeCount').textContent = data.total_bad_likes;
      document.getElementById('badLikeCount').textContent = data.total_bad_likes;
  });
};



// دکمه دیسلایک
dislikeBtn.onclick = () => {
  const index = modalEl.dataset.index;
  const productId = modalEl.dataset.productId;

  const dislikeKey = `disliked_${productId}`;
  const likeKey = `liked_${productId}`;
  const isDisliked = localStorage.getItem(dislikeKey);

  const action = isDisliked ? 'undislike' : 'dislike';

  $.post('/product/dislike', {
      product_id: productId,
      action: action,
      _token: $('meta[name="csrf-token"]').attr('content')
  }, function (data) {
      updateCounts(data);

      if (isDisliked) {
          disliked[index].count -= 1;
          disliked[index].done = false;
          localStorage.removeItem(dislikeKey);
          showMessage('❌ دیسلایک شما حذف شد.', 'warning');
      } else {
          disliked[index].count += 1;
          disliked[index].done = true;
          liked[index].done = false;
          localStorage.setItem(dislikeKey, true);
          localStorage.removeItem(likeKey);
          showMessage('💔 دیسلایک شما ثبت شد.', 'info');
      }

      document.getElementById('dislikeCount').textContent = data.total_bad_likes;
      document.getElementById('badLikeCount').textContent = data.total_bad_likes;
      document.getElementById('likeCount').textContent = data.total_good_likes;
      document.getElementById('goodLikeCount').textContent = data.total_good_likes;
  });
};




// دکمه ثبت سفارش
const orderBtn = document.getElementById('orderBtn');
orderBtn.onclick = () => {
    const title = document.getElementById('modalTitle').textContent;
    showMessage(`📦 سفارش "${title}" ثبت شد!`, 'success');
};

