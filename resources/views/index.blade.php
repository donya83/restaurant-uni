@extends('layout.master')

@section('title')
<title>منوی رستوران</title>
@endsection


@section('content')

    <!--foods-->
    <div class="menu mt-4">
      <h1>🍜 منوی لارانا رامِن</h1>

      <!--hr-->
      <div id="pastas" class="sharp-hr-container">
        <hr class="sharp-hr" />
        <span class="highlight-text">⊹⊱پاستاها⊰⊹</span>
        <hr class="sharp-hr" />
      </div>

      <!-- استفاده از Owl Carousel -->
      <div class="owl-carousel owl-theme" id="owl-carousel1-1">
        <div class="item pt-4">
          <div class="row g-4 h-100">
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish1.png"
                  alt="شیو رامِن"
                />
                <h3>شیو رامِن</h3>
                <p>طعم یک سوپ سبک دریایی</p>
                <div class="price">$28.000</div>
              </div>
            </div>
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish2.png"
                  alt="شویو رامِن"
                />
                <h3>شویو رامِن</h3>
                <p>سوپ مرغ با ادویه‌ها و سس سویا</p>
                <div class="price">$30.000</div>
              </div>
            </div>
          </div>
        </div>
        <div class="item pt-4">
          <div class="row g-4 h-100">
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish5.png"
                  alt="رامِن کوبه"
                />
                <h3>رامِن کوبه</h3>
                <p>برش‌های گوشت با ترشی کلم و پیازچه پر شده است</p>
                <div class="price">$28.000</div>
              </div>
            </div>
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish4.png"
                  alt="هاکوداته رامِن"
                />
                <h3>هاکوداته رامِن</h3>
                <p>استفاده از پودر پنیر به عنوان طعم‌دهنده برای رامِن</p>
                <div class="price">$27.000</div>
              </div>
            </div>
          </div>
        </div>
        <div class="item pt-4">
          <div class="row g-4 h-100">
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish1.png"
                  alt="میسو رامِن"
                />
                <h3>میسو رامِن</h3>
                <p>پاستای میسو طعم شور به سوپ رامِن می‌دهد</p>
                <div class="price">$25.000</div>
              </div>
            </div>
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish4.png"
                  alt="تونکوتسو رامِن"
                />
                <h3>تونکوتسو رامِن</h3>
                <p>این رامِن سفید رنگ است و بافت غلیظی دارد</p>
                <div class="price">$32.000</div>
              </div>
            </div>
          </div>
        </div>
        <div class="item pt-4">
          <div class="row g-4 h-100">
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish1.png"
                  alt="شیو رامِن"
                />
                <h3>شیو رامِن</h3>
                <p>طعم یک سوپ سبک دریایی</p>
                <div class="price">$28.000</div>
              </div>
            </div>
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish2.png"
                  alt="شویو رامِن"
                />
                <h3>شویو رامِن</h3>
                <p>سوپ مرغ با ادویه‌ها و سس سویا</p>
                <div class="price">$30.000</div>
              </div>
            </div>
          </div>
        </div>
        <div class="item pt-4">
          <div class="row g-4 h-100">
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish5.png"
                  alt="رامِن کوبه"
                />
                <h3>رامِن کوبه</h3>
                <p>برش‌های گوشت با ترشی کلم و پیازچه پر شده است</p>
                <div class="price">$28.000</div>
              </div>
            </div>
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish4.png"
                  alt="هاکوداته رامِن"
                />
                <h3>هاکوداته رامِن</h3>
                <p>استفاده از پودر پنیر به عنوان طعم‌دهنده برای رامِن</p>
                <div class="price">$27.000</div>
              </div>
            </div>
          </div>
        </div>
        <div class="item pt-4">
          <div class="row row-cols-lg-3 row-cols-md-2 row-cols-sm-2 g-4">
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish2.png"
                  alt="میسو رامِن"
                />
                <h3>میسو رامِن</h3>
                <p>پاستای میسو طعم شور به سوپ رامِن می‌دهد</p>
                <div class="price">$25.000</div>
              </div>
            </div>
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish4.png"
                  alt="تونکوتسو رامِن"
                />
                <h3>تونکوتسو رامِن</h3>
                <p>این رامِن سفید رنگ است و بافت غلیظی دارد</p>
                <div class="price">$32.000</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!--hr-->
      <div id="pizzas" class="sharp-hr-container">
        <hr class="sharp-hr" />
        <span class="highlight-text">⊹⊱پیتزاها⊰⊹</span>
        <hr class="sharp-hr" />
      </div>

      <div class="owl-carousel owl-theme" id="owl-carousel1-2">
        <div class="item pt-4">
          <div class="row g-4 h-100">
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish1.png"
                  alt="شیو رامِن"
                />
                <h3>شیو رامِن</h3>
                <p>طعم یک سوپ سبک دریایی</p>
                <div class="price">$28.000</div>
              </div>
            </div>
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish2.png"
                  alt="شویو رامِن"
                />
                <h3>شویو رامِن</h3>
                <p>سوپ مرغ با ادویه‌ها و سس سویا</p>
                <div class="price">$30.000</div>
              </div>
            </div>
          </div>
        </div>
        <div class="item pt-4">
          <div class="row g-4 h-100">
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish5.png"
                  alt="رامِن کوبه"
                />
                <h3>رامِن کوبه</h3>
                <p>برش‌های گوشت با ترشی کلم و پیازچه پر شده است</p>
                <div class="price">$28.000</div>
              </div>
            </div>
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish4.png"
                  alt="هاکوداته رامِن"
                />
                <h3>هاکوداته رامِن</h3>
                <p>استفاده از پودر پنیر به عنوان طعم‌دهنده برای رامِن</p>
                <div class="price">$27.000</div>
              </div>
            </div>
          </div>
        </div>
        <div class="item pt-4">
          <div class="row g-4 h-100">
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish1.png"
                  alt="میسو رامِن"
                />
                <h3>میسو رامِن</h3>
                <p>پاستای میسو طعم شور به سوپ رامِن می‌دهد</p>
                <div class="price">$25.000</div>
              </div>
            </div>
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish4.png"
                  alt="تونکوتسو رامِن"
                />
                <h3>تونکوتسو رامِن</h3>
                <p>این رامِن سفید رنگ است و بافت غلیظی دارد</p>
                <div class="price">$32.000</div>
              </div>
            </div>
          </div>
        </div>
        <div class="item pt-4">
          <div class="row g-4 h-100">
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish1.png"
                  alt="شیو رامِن"
                />
                <h3>شیو رامِن</h3>
                <p>طعم یک سوپ سبک دریایی</p>
                <div class="price">$28.000</div>
              </div>
            </div>
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish2.png"
                  alt="شویو رامِن"
                />
                <h3>شویو رامِن</h3>
                <p>سوپ مرغ با ادویه‌ها و سس سویا</p>
                <div class="price">$30.000</div>
              </div>
            </div>
          </div>
        </div>
        <div class="item pt-4">
          <div class="row g-4 h-100">
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish5.png"
                  alt="رامِن کوبه"
                />
                <h3>رامِن کوبه</h3>
                <p>برش‌های گوشت با ترشی کلم و پیازچه پر شده است</p>
                <div class="price">$28.000</div>
              </div>
            </div>
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish4.png"
                  alt="هاکوداته رامِن"
                />
                <h3>هاکوداته رامِن</h3>
                <p>استفاده از پودر پنیر به عنوان طعم‌دهنده برای رامِن</p>
                <div class="price">$27.000</div>
              </div>
            </div>
          </div>
        </div>
        <div class="item pt-4">
          <div class="row row-cols-lg-3 row-cols-md-2 row-cols-sm-2 g-4">
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish2.png"
                  alt="میسو رامِن"
                />
                <h3>میسو رامِن</h3>
                <p>پاستای میسو طعم شور به سوپ رامِن می‌دهد</p>
                <div class="price">$25.000</div>
              </div>
            </div>
            <div class="col-lg-12 col-md-6" style="cursor: pointer">
              <div class="card h-100">
                <img
                  src="/assets/img/dish4.png"
                  alt="تونکوتسو رامِن"
                />
                <h3>تونکوتسو رامِن</h3>
                <p>این رامِن سفید رنگ است و بافت غلیظی دارد</p>
                <div class="price">$32.000</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!--drinks-->
      <h2 class="section-title">🥤 نوشیدنی‌ها</h2>
      <!--hr-->
      <div id="cold_drinks" class="sharp-hr-container">
        <hr class="sharp-hr" />
        <span class="highlight-text">⊹⊱نوشیدنی‌های خنک⊰⊹</span>
        <hr class="sharp-hr" />
      </div>
      <!-- drinks section 1-->
      <div class="beverage-bar owl-carousel owl-theme" id="owl-carousel2-1">
        <div class="drink-item item" style="cursor: pointer">
          <img
            src="/assets/img/drink1.png"
            alt="چای لیمو"
          />
          <h4>چای لیمو</h4>
          <p class="price">$12.000</p>
        </div>
        <div class="drink-item item" style="cursor: pointer">
          <img
            src="/assets/img/drink1.png"
            alt="آب پرتقال"
          />
          <h4>آب پرتقال</h4>
          <p class="price">$15.000</p>
        </div>
        <div class="drink-item item" style="cursor: pointer">
          <img src="/assets/img/drink2.png" alt="لیموناد" />
          <h4>لیموناد</h4>
          <p class="price">$14.000</p>
        </div>
        <div class="drink-item item" style="cursor: pointer">
          <img src="/assets/img/drink3.png" alt="شکلات" />
          <h4>شکلات</h4>
          <p class="price">$15.000</p>
        </div>
        <div class="drink-item item" style="cursor: pointer">
          <img src="/assets/img/drink4.png" alt="هاوایی" />
          <h4>هاوایی</h4>
          <p class="price">$17.000</p>
        </div>
        <div class="drink-item item" style="cursor: pointer">
          <img
            src="/assets/img/drink5.png"
            alt="توت فرنگی"
          />
          <h4>توت فرنگی</h4>
          <p class="price">$18.000</p>
        </div>
      </div>

      <!--hr-->
      <div id="hot_drinks" class="sharp-hr-container">
        <hr class="sharp-hr" />
        <span class="highlight-text">⊹⊱نوشیدنی‌های گرم⊰⊹</span>
        <hr class="sharp-hr" />
      </div>
      <!-- drinks section 2-->
      <div class="beverage-bar owl-carousel owl-theme" id="owl-carousel2-2">
        <div class="drink-item item" style="cursor: pointer">
          <img
            src="/assets/img/drink1.png"
            alt="چای لیمو"
          />
          <h4>چای لیمو</h4>
          <p class="price">$12.000</p>
        </div>
        <div class="drink-item item" style="cursor: pointer">
          <img
            src="/assets/img/drink1.png"
            alt="آب پرتقال"
          />
          <h4>آب پرتقال</h4>
          <p class="price">$15.000</p>
        </div>
        <div class="drink-item item" style="cursor: pointer">
          <img src="/assets/img/drink2.png" alt="لیموناد" />
          <h4>لیموناد</h4>
          <p class="price">$14.000</p>
        </div>
        <div class="drink-item item" style="cursor: pointer">
          <img src="/assets/img/drink3.png" alt="شکلات" />
          <h4>شکلات</h4>
          <p class="price">$15.000</p>
        </div>
        <div class="drink-item item" style="cursor: pointer">
          <img src="/assets/img/drink4.png" alt="هاوایی" />
          <h4>هاوایی</h4>
          <p class="price">$17.000</p>
        </div>
        <div class="drink-item item" style="cursor: pointer">
          <img
            src="/assets/img/drink5.png"
            alt="توت فرنگی"
          />
          <h4>توت فرنگی</h4>
          <p class="price">$18.000</p>
        </div>
      </div>

    </div>

    <!-- Modal for Product Details -->
    <div
      class="modal fade"
      id="productModal"
      tabindex="-1"
      aria-labelledby="productModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark text-white rounded-4 p-3">
          <div class="modal-header border-0">
            <h5 class="modal-title" id="productModalLabel">جزئیات محصول</h5>
            <button
              type="button"
              class="btn-close btn-close-white me-auto m-0"
              data-bs-dismiss="modal"
              aria-label="بستن"
            ></button>
          </div>

          <div class="modal-body d-flex gap-4 flex-wrap align-items-center">
            <!-- بخش تصویر -->
            <div class="w-100 w-md-auto">
              <img
                id="modalImage"
                src=""
                alt=""
                class="rounded modal-img"
                style="width: 250px; height: 200px; object-fit: cover"
              />

              <!-- HR زیر عکس -->
              <div class="sharp-hr-container text-center my-3">
                <hr class="sharp-hr" />
                <span class="highlight-text" style="color: #b88c4a"
                  >⊹⊱≼≽⊰⊹</span
                >
                <hr class="sharp-hr" />
              </div>
            </div>

            <!-- متن‌ها و دکمه‌ها -->
            <div>
              <h3 id="modalTitle"></h3>
              <p id="modalDescription"></p>
              <p>
                لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با
                استفاده از طراحان گرافیک است...
              </p>
              <div class="price" id="modalPrice"></div>

              <div class="mt-3">
                <button class="btn btn-outline-warning me-2" id="likeBtn">
                  ❤️ لایک <span id="likeCount">0</span>
                </button>

                <div id="ratingSection" class="d-inline-block">
                  <span>⭐ امتیاز شما:</span>
                  <div id="stars" class="d-inline-block ms-2"></div>
                </div>
              </div>

              <!-- دکمه سفارش -->
              <div class="mt-4">
                <button class="btn price" id="orderBtn">📦 ثبت سفارش</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- modal for navbar -->

    <!-- about us modal -->
    <div
      class="modal fade"
      id="aboutModal"
      tabindex="-1"
      aria-labelledby="aboutModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div
          class="modal-content glass-modal animate__animated animate__fadeInDown"
        >
          <div class="modal-header">
            <h5 class="modal-title fw-bold text-white" id="aboutModalLabel">
              <i class="fas fa-info-circle glow_icon me-2"></i> درباره ما
            </h5>
            <button
              type="button"
              class="btn-close"
              style="margin-right: auto; margin-left: 0"
              data-bs-dismiss="modal"
              aria-label="بستن"
            ></button>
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
    <div
      class="modal fade"
      id="contactModal"
      tabindex="-1"
      aria-labelledby="contactModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-md modal-dialog-centered">
        <div
          class="modal-content glass-modal animate__animated animate__fadeInUp"
        >
          <div class="modal-header">
            <h5 class="modal-title fw-bold text-white" id="contactModalLabel">
              <i class="fas fa-phone-alt glow_icon me-2"></i> تماس با ما
            </h5>
            <button
              type="button"
              class="btn-close"
              style="margin-right: auto; margin-left: 0"
              data-bs-dismiss="modal"
              aria-label="بستن"
            ></button>
          </div>
          <div class="modal-body text-center">
            <p>با ما در شبکه‌های اجتماعی در ارتباط باشید:</p>
            <div class="d-flex justify-content-center gap-4 mt-3">
              <a href="#" class="fs-4 social-icon text-primary"
                ><i class="fab fa-instagram"></i
              ></a>
              <a href="#" class="fs-4 social-icon text-info"
                ><i class="fab fa-telegram"></i
              ></a>
              <a href="#" class="fs-4 social-icon text-danger"
                ><i class="fab fa-youtube"></i
              ></a>
              <a href="#" class="fs-4 social-icon text-primary"
                ><i class="fab fa-facebook"></i
              ></a>
            </div>
          </div>

          <div class="modal-body text-center">
            <p>شماره تماس و ایمیل ما:</p>
            <div class="d-grid justify-content-center gap-3 mt-3">
              <a
                href="#"
                class="btn btn-outline-primary rounded-pill px-4 py-2"
              >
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
                allowfullscreen
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
              ></iframe>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Toast massage-->
    <div
      class="toast-container position-fixed bottom-0 end-0 p-3"
      style="z-index: 9999"
    >
      <div
        id="messageToast"
        class="toast align-items-center text-white bg-danger border-0"
        role="alert"
        aria-live="assertive"
        aria-atomic="true"
      >
        <div class="d-flex">
          <div class="toast-body" id="messageToastBody">
            ⚠️ شما قبلاً امتیاز داده‌اید!
          </div>
          <button
            type="button"
            class="btn-close btn-close-white me-2 m-auto"
            data-bs-dismiss="toast"
            aria-label="بستن"
          ></button>
        </div>
      </div>
    </div>

    <!-- Toast برای پیام سفارش -->
    <div
      class="toast-container position-fixed bottom-0 end-0 p-3"
      style="z-index: 9999"
    >
      <div
        id="orderToast"
        class="toast align-items-center text-white bg-success border-0"
        role="alert"
        aria-live="assertive"
        aria-atomic="true"
      >
        <div class="d-flex">
          <div class="toast-body">✅ سفارش شما با موفقیت ثبت شد!</div>
          <button
            type="button"
            class="btn-close btn-close-white me-2 m-auto"
            data-bs-dismiss="toast"
            aria-label="بستن"
          ></button>
        </div>
      </div>
    </div>

    @endsection

