@extends('layout.master')

@section('title')
  <title>منوی رستوران</title>
@endsection


@section('content')

  <!--foods-->
  <div class="menu mt-4">
    <h1>🍜 منوی لارانا رامِن</h1>


    <!-- استفاده از Owl Carousel -->
<!-- غذا و پیش‌غذا -->
@foreach($foodCategories as $category)
    <div class="sharp-hr-container mt-5" id="category-{{ $category->id }}">
        <hr class="sharp-hr" />
        <span class="highlight-text">⊹⊱ {{ $category->title }} ⊰⊹</span>
        <hr class="sharp-hr" />
    </div>

    <div class="owl-carousel owl-theme carousel-category" id="owl-carousel1-{{ $category->id }}">
        @foreach($category->get_product->chunk(2) as $chunk)
            <div class="item pt-4">
                <div class="row g-4 h-100">
                    @foreach($chunk as $product)
                        <div class="col-lg-12 col-md-6" style="cursor: pointer">
                            <div class="card h-100" data-id="{{ $product->id }}"
                                data-title="{{ $product->title }}" data-description="{{ $product->description }}"
                                data-price="{{ number_format($product->price) }} تومان"
                                data-image="{{ $product->image_url ?? '/assets/img/default.png' }}"
                                data-likes="{{ $product->total_good_likes }}" data-dislikes="{{ $product->total_bad_likes }}"
                                data-rate="{{ $product->rate }}" data-status="{{ $product->status }}"
                                data-product-version="{{ $product->updated_at->timestamp ?? now()->timestamp }}">
                                <img src="{{ $product->image_url ?? '/assets/img/default.png' }}" alt="{{ $product->title }}">
                                <h3>{{ $product->title }}</h3>
                                <p>{{ $product->description }}</p>
                                <div class="price">{{ number_format($product->price) }} تومان</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endforeach





<!-- نوشیدنی، دسر، کافی‌شاپ و ویژه -->
@foreach($drinkCategories as $category)
    <div class="sharp-hr-container mt-5" id="category-{{ $category->id }}">
        <hr class="sharp-hr" />
        <span class="highlight-text">⊹⊱ {{ $category->title }} ⊰⊹</span>
        <hr class="sharp-hr" />
    </div>

    <div class="beverage-bar owl-carousel owl-theme beverage-carousel" id="owl-carousel2-{{ $category->id }}">
        @foreach($category->get_product as $product)
            <div class="drink-item item" style="cursor: pointer" data-id="{{ $product->id }}"
                data-title="{{ $product->title }}" data-description="{{ $product->description }}"
                data-price="{{ number_format($product->price) }} تومان"
                data-image="{{ $product->image_url ?? '/assets/img/default.png' }}"
                data-likes="{{ $product->total_good_likes }}" data-rate="{{ $product->rate }}"
                data-good-likes="{{ $product->total_good_likes }}" data-bad-likes="{{ $product->total_bad_likes }}"
                data-dislikes="{{ $product->total_bad_likes }}" onclick="openModalWithItem(this)"
                data-product-version="{{ $product->updated_at->timestamp ?? now()->timestamp }}"
                data-status="{{ $product->status }}">
                <img src="{{ $product->image_url ?? '/assets/img/default.png' }}" alt="{{ $product->title }}">
                <h4>{{ $product->title }}</h4>
                <p class="price">{{ number_format($product->price) }} تومان</p>
            </div>
        @endforeach
    </div>
@endforeach

  </div>


  <!-- Modal for Product Details -->
  <!-- HTML برای مدال -->
  <div class="modal fade" id="productModal" data-product-id="1" tabindex="-1" aria-labelledby="productModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-dark text-white rounded-4 p-3">
      <div class="modal-header border-0">
      <h5 class="modal-title" id="productModalLabel">جزئیات محصول</h5>
      <button type="button" class="btn-close btn-close-white me-auto m-0" data-bs-dismiss="modal"
        aria-label="بستن"></button>
      </div>

      <div class="modal-body d-flex gap-4 flex-wrap align-items-center">
      <div class="w-100 w-md-auto">
        <img id="modalImage" src="" alt="" class="rounded modal-img"
        style="width: 200px; height: 200px; object-fit: cover" />
        <div class="sharp-hr-container text-center my-3">
        <hr class="sharp-hr" />
        <span class="highlight-text" style="color: #b88c4a">⊹⊱≼≽⊰⊹</span>
        <hr class="sharp-hr" />
        </div>
      </div>

      <div>
        <h3 id="modalTitle"></h3>
        <p id="modalDescription"></p>
        <div class="price" id="modalPrice"></div>

        <div class="mt-3">
        <button class="btn btn-outline-warning me-2" id="likeBtn">
          ❤️ لایک <span id="likeCount"></span>
        </button>
        <button class="btn btn-outline-danger me-2" id="dislikeBtn">
          💔 دیسلایک <span id="dislikeCount"></span>
        </button>
        </div>


        <div class="mt-3 d-flex" id="likeDetails">
        <p class="ms-3">👍 لایک خوب: <span id="goodLikeCount"></span></p>
        <p>👎 لایک بد: <span id="badLikeCount"></span></p>
        </div>

        <div id="ratingSection" class="d-flex mt-3">
        <span>⭐ امتیاز کل:</span>
        <span id="rateValue" class="ms-2 me-2 text-warning fw-bold"></span>
        <div id="stars" class="d-inline-block ms-2" style="direction: ltr"></div>
        </div>

        <div id="yourRatingSection" class="d-flex mt-3 align-items-center">
        <span>⭐ امتیاز شما:</span>
        <span id="userRateValue" class="ms-2 me-2 fw-bold"></span>
        <div id="starsUser" class="d-inline-block ms-2"></div>
        </div>

        <div class="mt-3">
        <button id="submitRatingBtn" class="btn btn-sm price ms-3">ثبت امتیاز</button>
        </div>

        <div class="mt-3">
          <span class="fw-bold">📌 وضعیت:</span>
          <span id="productStatus" class="badge rounded-pill px-3 py-2 ms-2"></span>
        </div>
        

        <div class="mt-4">
        <button class="btn price" id="orderBtn">📦 ثبت سفارش</button>
        </div>
      </div>
      </div>
    </div>
    </div>
  </div>
  </div>


  <!-- modal for navbar -->

  <!-- about us modal -->
  <div class="modal fade" id="aboutModal" tabindex="-1" aria-labelledby="aboutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content glass-modal animate__animated animate__fadeInDown">
      <div class="modal-header">
      <h5 class="modal-title fw-bold text-white" id="aboutModalLabel">
        <i class="fas fa-info-circle glow_icon me-2"></i> درباره ما
      </h5>
      <button type="button" class="btn-close" style="margin-right: auto; margin-left: 0" data-bs-dismiss="modal"
        aria-label="بستن"></button>
      </div>
      <div class="modal-body text-end">
      <p>
        <i class="fas fa-utensils text-warning me-2"></i>
        رستوران لارانا رامن با هدف ارائه بهترین طعم‌ها در محیطی دلنشین
        راه‌اندازی شده است.
      </p>
      <p>
        <i class="fas fa-leaf text-success me-2"></i>
        استفاده از مواد اولیه با کیفیت و تیمی حرفه‌ای، تجربه‌ای متفاوت را
        برای شما رقم می‌زنیم.
      </p>
      </div>
    </div>
    </div>
  </div>

  <!-- contact us modal -->
  <div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content glass-modal animate__animated animate__fadeInUp">
      <div class="modal-header">
      <h5 class="modal-title fw-bold text-white" id="contactModalLabel">
        <i class="fas fa-phone-alt glow_icon me-2"></i> تماس با ما
      </h5>
      <button type="button" class="btn-close" style="margin-right: auto; margin-left: 0" data-bs-dismiss="modal"
        aria-label="بستن"></button>
      </div>
      <div class="modal-body text-center">
      <p>با ما در شبکه‌های اجتماعی در ارتباط باشید:</p>
      <div class="d-flex justify-content-center gap-4 mt-3">
        <a href="#" class="fs-4 social-icon text-primary"><i class="fab fa-instagram"></i></a>
        <a href="#" class="fs-4 social-icon text-info"><i class="fab fa-telegram"></i></a>
        <a href="#" class="fs-4 social-icon text-danger"><i class="fab fa-youtube"></i></a>
        <a href="#" class="fs-4 social-icon text-primary"><i class="fab fa-facebook"></i></a>
      </div>
      </div>

      <div class="modal-body text-center">
      <p>شماره تماس و ایمیل ما:</p>
      <div class="d-grid justify-content-center gap-3 mt-3">
        <a href="#" class="btn btn-outline-primary rounded-pill px-4 py-2">
        <i class="fa fa-phone me-2"></i> 021-123456789
        </a>
        <a href="#" class="btn btn-outline-info rounded-pill px-4 py-2">
        <i class="fa fa-envelope me-2"></i> resturant@gmail.com
        </a>
      </div>
      </div>

      <div class="modal-body text-center">
      <h6 class="mb-3">
        <i class="fas fa-map-marker-alt me-2 text-danger"></i> موقعیت ما:
      </h6>
      <div class="map-wrapper">
        <iframe
        src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d454.4750540276208!2d51.34778598110732!3d35.72302205347356!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1z2K7Ys9ix2Ygg2LTZhdin2YTbjA!5e0!3m2!1sde!2sde!4v1744802193850!5m2!1sde!2sde"
        allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
      </div>
    </div>
    </div>
  </div>

  <!-- Toast massage-->
  <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
    <div id="messageToast" class="toast align-items-center text-white bg-danger border-0" role="alert"
    aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body" id="messageToastBody">
      ⚠️ شما قبلاً امتیاز داده‌اید!
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
      aria-label="بستن"></button>
    </div>
    </div>
  </div>

  <!-- Toast برای پیام سفارش -->
  <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
    <div id="orderToast" class="toast align-items-center text-white bg-success border-0" role="alert"
    aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">✅ سفارش شما با موفقیت ثبت شد!</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
      aria-label="بستن"></button>
    </div>
    </div>
  </div>



@endsection

@section('scripts')

  <script>

    //like
    likeBtn.onclick = () => {
    const productId = modalEl.dataset.productId;
    const likeKey = `liked_${productId}`;
    const dislikeKey = `disliked_${productId}`;
    const isLiked = localStorage.getItem(likeKey);
    const action = isLiked ? 'unlike' : 'like';

    $.ajax({
      url: '/product/like', // URL درخواست
      method: 'POST', // نوع درخواست
      data: {
      product_id: productId,
      action: action,
      _token: $('meta[name="csrf-token"]').attr('content') // ارسال توکن CSRF
      },
      dataType: 'json', // نوع داده‌ای که از سرور انتظار داریم
      success: function (data) {
      if (isLiked) {
        localStorage.removeItem(likeKey);
        showMessage('❌ لایک حذف شد.', 'danger');
      } else {
        localStorage.setItem(likeKey, true);
        localStorage.removeItem(dislikeKey);
        showMessage('❤️ لایک ثبت شد!', 'success');
      }

      // به‌روزرسانی تعداد لایک‌ها و دیسلایک‌ها در صفحه
      $('#likeCount').text(data.total_good_likes);
      $('#goodLikeCount').text(data.total_good_likes);
      $('#dislikeCount').text(data.total_bad_likes);
      $('#badLikeCount').text(data.total_bad_likes);
      },
      error: function () {
      showMessage('❌ خطا در ارسال درخواست!', 'danger');
      }
    });
    };


    //dislike
    dislikeBtn.onclick = () => {
    const productId = modalEl.dataset.productId;
    const dislikeKey = `disliked_${productId}`;
    const likeKey = `liked_${productId}`;
    const isDisliked = localStorage.getItem(dislikeKey);
    const action = isDisliked ? 'undislike' : 'dislike';

    $.ajax({
      url: '/product/dislike', // URL درخواست
      method: 'POST', // نوع درخواست
      data: {
      product_id: productId,
      action: action,
      _token: $('meta[name="csrf-token"]').attr('content') // ارسال توکن CSRF
      },
      dataType: 'json', // نوع داده‌ای که از سرور انتظار داریم
      success: function (data) {
      if (isDisliked) {
        localStorage.removeItem(dislikeKey);
        showMessage('❌ دیسلایک حذف شد.', 'warning');
      } else {
        localStorage.setItem(dislikeKey, true);
        localStorage.removeItem(likeKey);
        showMessage('💔 دیسلایک ثبت شد.', 'info');
      }

      // به‌روزرسانی تعداد لایک‌ها و دیسلایک‌ها در صفحه
      $('#dislikeCount').text(data.total_bad_likes);
      $('#badLikeCount').text(data.total_bad_likes);
      $('#likeCount').text(data.total_good_likes);
      $('#goodLikeCount').text(data.total_good_likes);
      },
      error: function () {
      showMessage('❌ خطا در ارسال درخواست!', 'danger');
      }
    });
    };


    //user rate
    document.getElementById('submitRatingBtn').addEventListener('click', function () {
    const productId = modalEl.dataset.productId;
    const productVersion = modalEl.dataset.productVersion;
    const rateKey = `rated_${productId}`;
    const userRate = userRated[productId];

    if (localStorage.getItem(rateKey)) {
      showMessage('شما قبلاً امتیاز داده‌اید.', 'warning');
      return;
    }

    $.ajax({
      url: '/product/rate',
      method: 'POST',
      data: {
      product_id: productId,
      rate: userRate,
      _token: $('meta[name="csrf-token"]').attr('content')
      },
      success: function (data) {
      showMessage('✅ امتیاز شما ثبت شد.', 'success');
      // ذخیره در localStorage
      localStorage.setItem(rateKey, JSON.stringify({
        rate: userRate,
        version: productVersion
      }));

      document.getElementById('rateValue').textContent = data.new_average_rate;
      },
      error: function () {
      showMessage('❌ خطا در ثبت امتیاز.', 'danger');
      }
    });
    });

  </script>

@endsection