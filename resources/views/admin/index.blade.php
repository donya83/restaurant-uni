@extends('layout.admin_master')

@section('title')
    <title>پنل مدیریت منوی رستوران | لوکس</title>
@endsection

@section('content')

    <!-- محتویات اصلی -->
    <div class="main-content">

        <!-- کارت‌های آماری -->
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-card-header">
                    <span class="stat-card-title">تعداد کل آیتم‌ها</span>
                    <div class="stat-card-icon">
                        <i class="fas fa-hamburger"></i>
                    </div>
                </div>
                <div class="stat-card-value">{{ $totalItems }}</div>
                <div class="stat-card-change">
                    <i class="fas fa-arrow-up"></i>
                    تعداد کل آیتم‌ها درحال حاضر
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-card-header">
                    <span class="stat-card-title">آیتم‌های فعال</span>
                    <div class="stat-card-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="stat-card-value">{{ $activeItems }}</div>
                <div class="stat-card-change">
                    <i class="fas fa-arrow-up"></i>
                    در حال حاضر فعال هستند
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-card-header">
                    <span class="stat-card-title">بالا ترین امتیاز</span>
                    <div class="stat-card-icon">
                        <i class="fas fa-fire"></i>
                    </div>
                </div>
                <div class="stat-card-value">{{ $topProduct?->title ?? '---' }}</div>
                <div class="stat-card-change">
                    <i class="fas fa-arrow-up"></i>
                    بر اساس تعداد نظرات
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-card-header">
                    <span class="stat-card-title">تعداد آیتم‌های غیر فعال</span>
                    <div class="stat-card-icon">
                        <i class="fa-solid fa-ban"></i>
                    </div>
                </div>
                <div class="stat-card-value">{{ $inactiveItems }}</div>
                <div class="stat-card-change">
                    <i class="fas fa-arrow-down"></i>
                    در حال حاضر غیر فعال هستند
                </div>
            </div>

        </div>

        <!-- بخش لیست منو -->
        <div class="content-section">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-list-ul"></i>
                    لیست منو
                </h3>
                <div class="section-actions">
                    <button class="shine" id="add-item-btn">
                        <i class="fas fa-plus"></i>
                        افزودن آیتم جدید
                    </button>
                    <button class="shine" id="add-category-btn">
                        <i class="fas fa-plus"></i>
                        افزودن دسته‌بندی
                    </button>
                </div>
            </div>


            <form method="GET" action="{{--{{ route('admin.index') }}--}}" class="filter-form">
                <div class="filter-row">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="جستجو نام محصول..."
                        class="filter-input">

                    <select name="category" class="filter-select">
                        <option value="">همه دسته‌ها</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->title }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status" class="filter-select">
                        <option value="">همه وضعیت‌ها</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>غیرفعال</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>موجود</option>
                        <option value="2" {{ request('status') === '2' ? 'selected' : '' }}>ناموجود</option>
                        <option value="other" {{ request('status') === 'other' ? 'selected' : '' }}>نامشخص</option>
                    </select>

                    <button type="submit" class="shine filter-btn">
                        <i class="fas fa-filter"></i>
                        فیلتر
                    </button>
                </div>
            </form>


            <div class="table-responsive">
                <table class="menu-table">
                    <thead>
                        <tr>
                            <th>تصویر</th>
                            <th>نام آیتم</th>
                            <th>قیمت</th>
                            <th>دسته‌بندی</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                                                @php
                                                    switch ($product->status) {
                                                        case 0:
                                                            $statusText = 'غیرفعال';
                                                            $statusClass = 'badge-soft bg-soft-danger';
                                                            $statusIcon = 'fas fa-times-circle';
                                                            break;
                                                        case 1:
                                                            $statusText = 'موجود';
                                                            $statusClass = 'badge-soft bg-soft-success';
                                                            $statusIcon = 'fas fa-check-circle';
                                                            break;
                                                        case 2:
                                                            $statusText = 'ناموجود';
                                                            $statusClass = 'badge-soft bg-soft-warning';
                                                            $statusIcon = 'fas fa-exclamation-circle';
                                                            break;
                                                        default:
                                                            $statusText = 'نامشخص';
                                                            $statusClass = 'badge-soft bg-soft-secondary';
                                                            $statusIcon = 'fas fa-question-circle';
                                                            break;
                                                    }
                                                @endphp
                            <tr id="product-row-{{ $product->id }}">
                                                    <td>
                                                        <img src="{{ $product->image_url ?? '/assets/img/default.png' }}"
                                                            alt="{{ $product->title }}" class="menu-item-img"
                                                            style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                                    </td>
                                                    <td>
                                                        <div class="menu-item">
                                                            <div>
                                                                <div class="menu-item-name">{{ $product->title }}</div>
                                                                <span class="menu-item-category">{{ $product->get_category->title ?? '---' }}</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="price">{{ number_format($product->price) }} تومان</td>
                                                    <td>{{ $product->get_category->title ?? '---' }}</td>
                                                    <td>
                                                        <span class="{{ $statusClass }}">
                                                            <i class="{{ $statusIcon }} me-1"></i> {{ $statusText }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="actions">
                                                            <button class="action-btn edit-btn" onclick="editProduct({{ $product->id }})"
                                                                title="ویرایش">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <button class="action-btn delete-btn" onclick="deleteProduct({{ $product->id }})"
                                                                title="حذف">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="pagination-wrapper">
                    {{ $products->links('pagination::bootstrap-4') }}
                </div>


            </div>
        </div>

        <!-- فرم افزودن آیتم جدید (مخفی شده) -->
        <div class="content-section" id="show-add-item-form" style="display: none;">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-plus-circle"></i>
                    افزودن آیتم جدید به منو
                </h3>
            </div>

            <form id="add-item-form" method="POST">
                <div class="form-group">
                    <label for="item-name">نام آیتم</label>
                    <input type="text" id="item-name" name="title" class="form-control" placeholder="مثال: سالاد سزار ویژه">
                </div>

                <div class="form-group">
                    <label for="item-price">قیمت (تومان)</label>
                    <input type="number" id="item-price" name="price" class="form-control" placeholder="مثال: 85000">
                </div>

                <div class="form-group">
                    <label for="item-category">دسته‌بندی</label>
                    <select id="item-category" name="category_id" class="form-control">
                        <option value="">-- انتخاب کنید --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="item-status">وضعیت</label>
                    <select id="item-status" name="status" class="form-control">
                        <option value="1">موجود</option>
                        <option value="2">ناموجود</option>
                        <option value="0">غیرفعال</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="item-image">تصویر آیتم</label>
                    <input type="file" id="item-image" name="image" class="form-control">
                </div>

                <div class="form-group">
                    <label for="item-description">توضیحات</label>
                    <textarea id="item-description" name="description" class="form-control" rows="3"
                        placeholder="توضیحات درباره این آیتم..."></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="submit-btn shine">
                        <i class="fas fa-save"></i>
                        ذخیره آیتم
                    </button>
                </div>
            </form>

            <!-- این div رو بذار برای نمایش ارور ها -->
            <ul id="errors_place"></ul>

            <!-- یه صفحه لودینگ ساده هم برای نمایش -->
            <div id="page_loading" style="display: none;">در حال پردازش...</div>
        </div>

        <!-- فرم افزودن دسته‌بندی جدید (مخفی شده) -->
        <div class="content-section" id="show-add-category-form" style="display: none;">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-folder-plus"></i>
                    افزودن دسته‌بندی جدید
                </h3>
            </div>

            <form id="add-category-form">
                <div class="form-group">
                    <label for="category-title">عنوان دسته‌بندی</label>
                    <input type="text" id="category-title" name="title" class="form-control" placeholder="مثال: غذای اصلی">
                </div>

                <div class="form-group">
                    <label for="category-type">نوع دسته‌بندی</label>
                    <input type="text" id="category-type" name="type" class="form-control"
                        placeholder="مثال: food, drink, dessert...">
                </div>

                <div class="form-actions">
                    <button type="submit" class="submit-btn shine">
                        <i class="fas fa-save"></i>
                        ذخیره دسته‌بندی
                    </button>
                </div>
            </form>

        </div>


    </div>






@endsection

@section('scripts')

    <script>

        // ارسال آیتم ها سمت سرور 
        $('#add-item-form').submit(function (e) {
            e.preventDefault();

            document.getElementById('page_loading').style.display = 'block';

            var formdata = new FormData(this);

            $.ajax({
                url: '/admin/products/store',  // روتی که تعریف کردی
                data: formdata,
                datatype: 'JSON',
                processData: false,
                contentType: false,
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function (response) {
                    if (response == 'success') {
                        location.reload(); // یا انتقال بده به صفحه دیگه
                    } else {
                        document.getElementById('page_loading').style.display = 'none';
                    }
                },
                fail: function (response) {
                    document.getElementById('page_loading').style.display = 'none';
                },
                error: function (xhr, status, error) {
                    $("#errors_place").empty();
                    document.getElementById('page_loading').style.display = 'none';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function (key, item) {
                            $("#errors_place").append("<li class='alert alert-danger'>" + item + "</li>");
                        });
                    }
                }
            })
        });


        // ارسال دسته بندی ها سمت سرور
        $('#add-category-form').submit(function (e) {
            e.preventDefault();
            document.getElementById('page_loading').style.display = 'block';

            var formdata = new FormData(this);

            $.ajax({
                url: '/admin/categories/store',
                data: formdata,
                datatype: 'JSON',
                processData: false,
                contentType: false,
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function (response) {
                    if (response === 'success') {
                        location.reload();
                    } else {
                        document.getElementById('page_loading').style.display = 'none';
                    }
                },
                error: function () {
                    document.getElementById('page_loading').style.display = 'none';
                }
            });
        });


        // حذف آیتم
        function deleteProduct(productId) {
            if (confirm('آیا مطمئن هستید که می‌خواهید این محصول را حذف کنید؟')) {

                document.getElementById('page_loading').style.display = 'block'; // نمایش انیمیشن لودینگ

                $.ajax({
                    url: '/admin/products/' + productId,  // روتی که برای حذف تعریف کردیم
                    method: 'DELETE',
                    datatype: 'JSON',
                    data: {
                        _token: '{{ csrf_token() }}' // توکن CSRF برای امنیت
                    },
                    success: function (response) {
                        if (response.success) {
                            $('#product-row-' + productId).remove();  // حذف ردیف از جدول
                            document.getElementById('page_loading').style.display = 'none'; // مخفی کردن انیمیشن لودینگ
                            alert('محصول با موفقیت حذف شد!');
                        } else {
                            document.getElementById('page_loading').style.display = 'none'; // مخفی کردن انیمیشن لودینگ
                            alert('خطا در حذف محصول');
                        }
                    },
                    error: function (xhr, status, error) {
                        document.getElementById('page_loading').style.display = 'none'; // مخفی کردن انیمیشن لودینگ
                        alert('خطا در ارسال درخواست!');
                    }
                });
            }
        }

    </script>

@endsection