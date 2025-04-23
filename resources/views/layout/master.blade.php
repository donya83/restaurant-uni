    <!DOCTYPE html>
    <html lang="fa" dir="rtl">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>منوی لارانا رامِن</title>
        <link rel="icon" href="/assets/img/logo.ico">
        <link
        href="https://fonts.googleapis.com/css2?family=Vazir:wght@400;500;600&display=swap"
        rel="stylesheet"/>
        <!-- اضافه کردن لینک بوت‌استرپ -->
        <link rel="stylesheet" href="/assets/bootstrap-5.3/css/bootstrap.min.css"/>
        <!-- fontawesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
        <!-- fontawesome pro -->
        <link rel="stylesheet" href="/assets/fontawesome/css/all.css">
        <!-- لینک owlcarousel -->
        <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"/>
        {{-- <link
        rel="stylesheet"
        href="/public/assets/css/owl.carousel.min.css"/>
        <link
        rel="stylesheet"
        href="/public/assets/css/owl.theme.default.min.css"/> --}}
        <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"/>
        <!-- لینک استایل ها -->
        <link rel="stylesheet" href="/assets/css/index.css">

        @yield('title')

        @yield('styles')
    </head>


    <body class="hex-loader--active">
        <!-- glass navbar -->
            <nav class="glass-navbar navbar navbar-expand-lg">
            <div class="container-fluid">
                <!-- منوی دسکتاپ -->
                <div class="desktop-menu">
                <div class="dropdown ms-3 category-dropdown desktop-dropdown">
                    <button
                    class="luxury-btn dropdown-toggle"
                    type="button"
                    id="categoryMenu"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="fas fa-list"></i> دسته‌بندی
                    </button>
                    <ul
                    class="dropdown-menu dropdown-menu-end glass-dropdown"
                    aria-labelledby="categoryMenu">
                    @foreach($foodCategories as $category)
                        <li>
                        <a class="dropdown-item" href="#category-{{ $category->id }}">
                            <i class="fas fa-utensils"></i> {{ $category->title }}
                        </a>
                        </li>
                    @endforeach     
                    @foreach($drinkCategories as $category)
                        <li>
                        <a class="dropdown-item" href="#category-{{ $category->id }}">
                            <i class="fas fa-cocktail"></i> {{ $category->title }}
                        </a>
                        </li>
                    @endforeach               
                    </ul>
                </div>
                <a href="/" class="nav-link active">
                    <i class="fas fa-home glow_icon"></i>خانه</a>
                <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#aboutModal">
                    <i class="fas fa-info-circle glow_icon"></i> درباره ما
                </a>
        
                <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#contactModal">
                    <i class="fas fa-phone-alt glow_icon"></i> تماس با ما
                </a>
                </div>
        
                <a class="navbar-brand" href="#" style="height: 3rem">
                    <img src="/assets/img/logo.png" alt="لوگوی لارانا رامن" style="height: 6rem"/>
                </a>
        
                <!-- منوی همبرگری موبایل -->
                <div class="hamburger-menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                </div>
            </nav>
    
        <!-- mobile menu-->
            <div class="mobile-menu">
            <div class="close-menu">
                <i class="fas fa-times"></i>
            </div>
        
            <ul class="categories">
                <li class="menu-group">
                <div class="group-toggle">
                    <i class="fas fa-list"></i> دسته‌بندی
                    <i class="fas fa-chevron-down arrow-icon"></i>
                </div>
                <ul class="sub-categories">
                    @foreach($foodCategories as $category)
                        <li>
                        <a class="dropdown-item" href="#category-{{ $category->id }}">
                            <i class="fas fa-utensils"></i> {{ $category->title }}
                        </a>
                        </li>
                    @endforeach     
                    @foreach($drinkCategories as $category)
                    <li>
                    <a class="dropdown-item" href="#category-{{ $category->id }}">
                        <i class="fas fa-cocktail"></i> {{ $category->title }}
                    </a>
                    </li>
                @endforeach               
                </ul>
                </li>
                <li>
                <a href="#" data-bs-toggle="modal" data-bs-target="#aboutModal"
                    ><i class="fas fa-info-circle glow_icon"></i> درباره ما</a>
                </li>
                <li>
                <a href="#" data-bs-toggle="modal" data-bs-target="#contactModal"
                    ><i class="fas fa-phone-alt glow_icon"></i> تماس با ما</a>
                </li>
            </ul>
        
                <button class="luxury-btn mt-4">
                <i class="fas fa-shopping-cart"></i> سفارش آنلاین
                </button>
            </div>
    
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
    
        <!-- bg shape -->
        <div class="background-shapes">
            <div class="circle"></div>
            <div class="square"></div>
        </div>

        @yield('content')
        
        <!-- footer -->
    <div class="footer mb-3">
        📧 hamnadullahbangash25@gmail.com | 📞 0335-0965617 | 📍 خیابان 123 هر
        مکانی، هر شهری
    </div>


        <!--scripts-->
    <script src="/assets/jquery-3.7.1.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <script src="/assets/bootstrap-5.3/js/bootstrap.bundle.min.js"></script>

    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap" async defer ></script>

    <script src="/assets/js/index.js"></script>

    @yield('scripts')

</body>

</html>

    