<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ورود ادمین</title>
    <link rel="stylesheet" href="/assets/admin_src/assets/css/login.css">
</head>

<body>

    <div class="scroll-down">اسکرول کنید
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32">
            <path
                d="M16 3C8.832031 3 3 8.832031 3 16s5.832031 13 13 13 13-5.832031 13-13S23.167969 3 16 3zm0 2c6.085938 0 11 4.914063 11 11 0 6.085938-4.914062 11-11 11-6.085937 0-11-4.914062-11-11C5 9.914063 9.914063 5 16 5zm-1 4v10.28125l-4-4-1.40625 1.4375L16 23.125l6.40625-6.40625L21 15.28125l-4 4V9z" />
        </svg>
    </div>

    <div class="container"></div>

    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle" aria-describedby="modalDesc">

        <div class="modal-container">
            <!-- 🔵 Global Progress Bar -->
            <div class="progress-bar-container">
                <div class="progress-bar-fill" id="progressBar"></div>
            </div>
            <!-- انیمیشن لاگین (مخفی به‌صورت پیش‌فرض) -->
            <div class="login-animation"></div>

            <div class="modal-left">
                <h1 class="modal-title" id="modalTitle">خوش آمدید!</h1>
                <p class="modal-desc" id="modalDesc">برای ورود اطلاعات خود را وارد کنید.</p>

                @if ($errors->any())
                    <div style="color: red; margin-bottom: 15px;">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{--{{ route('admin.login.submit') }}--}}">
                    @csrf
                    <div class="input-block">
                        <label for="email" class="input-label">ایمیل</label>
                        <input type="email" name="email" id="email" placeholder="ایمیل" value="{{ old('email') }}" required autofocus />
                    </div>
                    <div class="input-block" style="position: relative;">
                        <label for="password" class="input-label">رمز عبور</label>
                        <input type="password" name="password" id="password" placeholder="رمز عبور" required />
                        <button type="button" class="toggle-password" aria-label="نمایش/مخفی کردن رمز عبور" 
                            style="position: absolute; top: 50%; right: 240px; transform: translateY(-50%); background: none; border: none; cursor: pointer;">👁️
                        </button>
                    </div>
                    <div class="modal-buttons">
                        <button type="submit" class="input-button" id="login-btn">ورود</button>
                    </div>
                </form>

            </div>
            <div class="modal-right">
                <img src="/assets/admin_src/assets/img/food.jpg" alt="تصویر مدال" />
            </div>
            <button class="icon-button close-button" aria-label="بستن مدال" style="display:none;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 50 50">
                    <path
                        d="M 25 3 C 12.86158 3 3 12.86158 3 25 C 3 37.13842 12.86158 47 25 47 C 37.13842 47 47 37.13842 47 25 C 47 12.86158 37.13842 3 25 3 z M 25 5 C 36.05754 5 45 13.94246 45 25 C 45 36.05754 36.05754 45 25 45 C 13.94246 45 5 36.05754 5 25 C 5 13.94246 13.94246 5 25 5 z M 16.990234 15.990234 A 1.0001 1.0001 0 0 0 16.292969 17.707031 L 23.585938 25 L 16.292969 32.292969 A 1.0001 1.0001 0 1 0 17.707031 33.707031 L 25 26.414062 L 32.292969 33.707031 A 1.0001 1.0001 0 1 0 33.707031 32.292969 L 26.414062 25 L 33.707031 17.707031 A 1.0001 1.0001 0 0 0 32.980469 15.990234 A 1.0001 1.0001 0 0 0 32.292969 16.292969 L 25 23.585938 L 17.707031 16.292969 A 1.0001 1.0001 0 0 0 16.990234 15.990234 z" />
                </svg>
            </button>
        </div>
        <button class="modal-button" style="display:none;">برای ورود اینجا کلیک کنید</button>
    </div>

    <script src="/assets/admin_src/assets/js/login.js"></script>
</body>

</html>
