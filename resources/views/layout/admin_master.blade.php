<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>پنل مدیریت منوی رستوران | لوکس</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="icon" href="/assets/img/logo.ico">
    <link href="https://fonts.googleapis.com/css2?family=Vazir:wght@400;500;600&display=swap" rel="stylesheet" />
    <!-- اضافه کردن لینک بوت‌استرپ -->
    <link rel="stylesheet" href="/assets/bootstrap-5.3/css/bootstrap.min.css" />
    <!-- fontawesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <!-- fontawesome pro -->
    <link rel="stylesheet" href="/assets/fontawesome/css/all.css">
    <!-- لینک انیمیشن ها -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <!-- لینک owlcarousel -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    {{--
    <link rel="stylesheet" href="/assets/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="/assets/css/owl.theme.default.min.css" /> --}}
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
    <!-- لینک استایل اصلی سایت -->
    <link rel="stylesheet" href="/assets/admin_src/assets/css/index.css">

    @yield('title')

    @yield('styles')

</head>

<body class="hex-loader--active">
    <!-- loader -->
    <div id="hex-loader" class="hex-loader__wrapper">
        <div class="hex-loader__hexagon" aria-label="Animated hexagonal ripples">
            <!-- 6 groups of 6 sectors -->
            <div class="hex-loader__group">
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
            </div>
            <div class="hex-loader__group">
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
            </div>
            <div class="hex-loader__group">
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
            </div>
            <div class="hex-loader__group">
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
            </div>
            <div class="hex-loader__group">
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
            </div>
            <div class="hex-loader__group">
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
                <div class="hex-loader__sector"></div>
            </div>
        </div>
        <!-- <p style="text-align:center; font-family:sans-serif; color:var(--hex-loader-fg);">در حال بارگذاری...</p> -->
    </div>


    <div class="admin-container">
        <!-- نوار کناری -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>
                    <i class="fas fa-crown"></i>
                    رستوران لوکس
                </h2>
            </div>

            <ul class="sidebar-menu">
                @if(auth('admin')->user()->hasPermission('view_dashboard'))
                    <li>
                        <a href="/admin">
                            <i class="fas fa-tachometer-alt"></i>
                            داشبورد
                        </a>
                    </li>
                @endif
                {{-- <li>
                    <a href="#">
                        <i class="fas fa-utensils"></i>
                        منوی غذاها
                    </a>
                </li> --}}
                @if(auth('admin')->user()->hasPermission('manage_categories'))
                    <li>
                        <a href="/admin/categories">
                            <i class="fas fa-list-alt"></i>
                            دسته‌بندی‌ها
                        </a>
                    </li>
                @endif
                {{-- <li>
                    <a href="#">
                        <i class="fas fa-shopping-basket"></i>
                        سفارشات
                    </a>
                </li> --}}
                {{-- <li>
                    <a href="#">
                        <i class="fas fa-users"></i>
                        مشتریان
                    </a>
                </li> --}}
                {{-- <li>
                    <a href="#">
                        <i class="fas fa-chart-line"></i>
                        آمار و گزارشات
                    </a>
                </li> --}}
                @if(auth('admin')->user()->hasPermission('manage_users'))
                    <li>
                        <a href="/admin/users">
                            <i class="fa-solid fa-users-gear"></i>
                            ادمین ها
                        </a>
                    </li>
                @endif
                @if(auth('admin')->user()->hasPermission('manage_roles'))
                    <li>
                        <a href="/admin/roles">
                            <i class="fa-solid fa-user-gear"></i>
                            نقش ها
                        </a>
                    </li>
                @endif
                <li>
                    <a href="/admin/logout">
                        <i class="fa-solid fa-person-from-portal"></i>
                        خروج از حساب
                    </a>
                </li>
            </ul>

            @php
                $admin = Auth::guard('admin')->user();
            @endphp

            <div class="sidebar-footer">
                <div class="user-profile">
                    <img src="{{ $admin->image_url ?? 'https://randomuser.me/api/portraits/men/32.jpg' }}"
                        alt="{{ $admin->name }}" class="user-avatar floating">
                    <h4 class="user-name">{{ $admin->name }}</h4>
                    <span class="user-role">{{ $admin->role->name ?? 'مدیر' }}</span>
                </div>
            </div>

        </div>


        <div class="main-content">
            <div class="header">
                <div class="page-title">
                    <i class="fas fa-utensils"></i>
                    مدیریت منوی رستوران
                </div>

                <div class="user-actions">

                    <!-- منوی نوتیفیکیشن -->
                    <!-- آیکون نوتیفیکیشن -->
                    {{-- <div class="notification-container">
                        <div class="notification-btn" id="notification-toggle">
                            <i class="fas fa-bell"></i>
                            <span class="notification-badge" id="notification-badge">3</span>
                        </div>

                        <!-- منوی اعلان -->
                        <div id="notification-menu" class="notification-menu">
                            <div class="notification-header">
                                <span>اعلان‌ها</span>
                            </div>
                            <div id="notification-list" class="notification-list">
                                <!-- اعلان‌ها به صورت داینامیک بارگذاری می‌شوند -->
                            </div>
                            <div class="load-more-wrapper">
                                <button id="load-more-btn" class="load-more-btn">نمایش بیشتر</button>
                                <button id="show-less-btn" class="load-more-btn" style="display: none;">نمایش
                                    کمتر</button>
                            </div>
                        </div>
                    </div> --}}


                    <div class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <div class="menu-toggle">
                        <i class="fas fa-bars"></i>
                    </div>
                </div>
            </div>
            @yield('content')
        </div>


    </div>



    <!-- مدال تایید خروج -->
    <div id="logoutModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>آیا مطمئن هستید؟</h3>
            </div>
            <div class="modal-body">
                <p>برای خروج از سیستم، روی دکمه "خروج" کلیک کنید.</p>
            </div>
            <div class="modal-actions">
                <button class="cancel-btn" id="cancelLogout">لغو</button>
                <button class="confirm-btn" id="confirmLogout">خروج</button>
            </div>

            <!-- پیغام موفقیت داخل مدال -->
            <div id="exitMessage" class="exit-message" style="display: none;">
                <p>شما با موفقیت از حساب خود خارج شدید!</p>
            </div>
        </div>
    </div>


    <!--scripts-->
    <script src="/assets/jquery-3.7.1.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <script src="/assets/bootstrap-5.3/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap" async defer></script>

    <script src="/assets/admin_src/assets/js/index.js"></script>

    <script>

        document.addEventListener('DOMContentLoaded', function () {
            const links = document.querySelectorAll('.sidebar-menu a');
            const currentPath = window.location.pathname;

            links.forEach(link => {
                const href = link.getAttribute('href');

                // فقط لینک‌هایی که دقیقا با آدرس فعلی برابرند active می‌شن
                if (href !== '#' && href === currentPath) {
                    link.classList.add('active');
                }

                link.addEventListener('click', function () {
                    links.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                });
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
                    window.location.href = "/admin/logout"; // آدرس لاگ‌اوت خودت رو بزار اینجا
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

    </script>

    @yield('scripts')

</body>

</html>