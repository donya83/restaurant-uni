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
                    {{-- <button class="shine" id="add-category-btn">
                        <i class="fas fa-plus"></i>
                        افزودن دسته‌بندی
                    </button> --}}
                </div>
            </div>


            <form method="GET" action="{{--{{ route('admin.index') }}--}}" class="filter-form">
                <div class="filter-row">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="جستجو نام محصول..."
                        class="filter-input">

                        <select name="category" class="filter-select">
                            <option value="">همه دسته‌ها</option>
                            @foreach($categories as $category)
                                @if($category->status == 1) <!-- بررسی وضعیت فعال بودن دسته‌بندی -->
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->title }}
                                    </option>
                                @endif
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

            <form id="add-category-form" method="POST">
                @csrf
                <div class="form-group">
                    <label for="category-title">عنوان دسته‌بندی</label>
                    <input type="text" id="category-title" name="title" class="form-control" placeholder="مثال: غذای اصلی">
                </div>

                <div class="form-group">
                    <label for="category-type">نوع دسته‌بندی</label>
                    <select id="category-type" name="type" class="form-control">
                        <option value="">-- انتخاب نوع --</option>
                        <option value="food">غذا</option>
                        <option value="appetizer">پیش‌غذا</option>
                        <option value="drink">نوشیدنی</option>
                        <option value="dessert">دسر</option>
                        <option value="ice_cream">بستنی</option>
                        <option value="cake">کیک</option>
                        <option value="coffee">قهوه</option>
                        <option value="tea">چای</option>
                        <option value="milkshake">میلک‌شیک</option>
                        <option value="smoothie">اسموتی</option>
                        <option value="kids">کودک</option>
                        <option value="diet">رژیمی</option>
                        <option value="vegan">گیاه‌خواری</option>
                        <option value="special">ویژه</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="category-status">وضعیت</label>
                    <select id="category-status" name="status" class="form-control">
                        <option value="1">فعال</option>
                        <option value="0">غیرفعال</option>
                    </select>
                </div>
        
                <div class="form-actions">
                    <button type="submit" class="shine filter-btn">
                        <i class="fas fa-save"></i>
                        ذخیره دسته‌بندی
                    </button>
                </div>
            </form>
        </div>


    </div>


    <!-- Modal ویرایش محصول -->
    <div id="" class="editModal modal-edit-overlay" style="display:none;">
        <div class="modal-edit-dialog">
            <div class="modal-edit-content">
                <div class="modal-edit-header">
                    <h5 class="modal-edit-title">ویرایش محصول</h5>
                    <button type="button" class="modal-edit-close" onclick="$('.editModal').hide()">×</button>
                </div>
                <div class="modal-edit-body">
                    <form id="edit-product-form" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" id="edit-id">

                        <div class="modal-edit-form-group">
                            <label>نام آیتم</label>
                            <input type="text" name="title" id="edit-title" class="modal-edit-input">
                        </div>

                        <div class="modal-edit-form-group">
                            <label>قیمت</label>
                            <input type="number" name="price" id="edit-price" class="modal-edit-input">
                        </div>

                        <div class="modal-edit-form-group">
                            <label>دسته‌بندی</label>
                            <select name="category_id" id="edit-category" class="modal-edit-input">
                                <option value="">-- انتخاب کنید --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="modal-edit-form-group">
                            <label>وضعیت</label>
                            <select name="status" id="edit-status" class="modal-edit-input">
                                <option value="1">موجود</option>
                                <option value="2">ناموجود</option>
                                <option value="0">غیرفعال</option>
                            </select>
                        </div>

                        <div class="modal-edit-form-group">
                            <label>تصویر</label>
                            <input type="file" name="image" class="modal-edit-input">
                        </div>

                        <!-- نمایش مسیر تصویر -->
                        <div id="edit-image-path" style="display:none; margin-top: 10px;">
                            <strong>مسیر تصویر: </strong><span id="image-path"></span>
                        </div>

                        <div class="modal-edit-form-group">
                            <label>توضیحات</label>
                            <textarea name="description" id="edit-description" class="modal-edit-input"></textarea>
                        </div>

                        <div class="modal-edit-actions">
                            <button type="submit" class="shine filter-btn ">ذخیره تغییرات</button>
                        </div>
                    </form>
                    <div id="edit-errors" class="modal-edit-errors"></div>
                </div>
            </div>
        </div>
    </div>



@endsection

@section('scripts')
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
            Swal.fire({
                title: 'آیا مطمئن هستید؟',
                text: 'این محصول برای همیشه حذف خواهد شد!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، حذف کن',
                cancelButtonText: 'لغو',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {

                    document.getElementById('page_loading').style.display = 'block';

                    $.ajax({
                        url: '/admin/products/' + productId,
                        method: 'DELETE',
                        datatype: 'JSON',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            document.getElementById('page_loading').style.display = 'none';

                            if (response.success) {
                                $('#product-row-' + productId).remove();
                                Swal.fire({
                                    icon: 'success',
                                    title: 'محصول حذف شد',
                                    text: 'محصول مورد نظر با موفقیت حذف شد.'
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'خطا',
                                    text: 'مشکلی در حذف محصول به وجود آمد.'
                                });
                            }
                        },
                        error: function () {
                            document.getElementById('page_loading').style.display = 'none';
                            Swal.fire({
                                icon: 'error',
                                title: 'خطای شبکه',
                                text: 'در ارسال درخواست مشکلی به وجود آمده است.'
                            });
                        }
                    });
                }
            });
        }




        function editProduct(id) {
            $.get('/admin/products/' + id, function (product) {
                $('#edit-id').val(product.id);
                $('#edit-title').val(product.title);
                $('#edit-price').val(product.price);
                $('#edit-category').val(product.category_id);
                $('#edit-status').val(product.status);
                $('#edit-description').val(product.description);

                // نمایش مسیر تصویر
                if (product.image) {
                    $('#edit-image-path').html('<strong>مسیر تصویر: </strong>' + product.image);
                    $('#edit-image-path').show(); // نمایش مسیر تصویر
                } else {
                    $('#edit-image-path').hide(); // اگر تصویری نباشد، مسیر را مخفی کن
                }

                $('.editModal').show();
            });
        }

        $('#edit-product-form').on('submit', function (e) {
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                type: 'POST',
                url: '/admin/products/update', // مسیر آپدیت محصول
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'موفق!',
                        text: 'محصول با موفقیت ویرایش شد.',
                        confirmButtonText: 'باشه',
                        timer: 4000, // زمان بیشتر برای نمایش پیام موفقیت
                        showConfirmButton: false
                    });

                    // بسته شدن مدال بعد از نمایش پیغام
                    setTimeout(() => {
                        $('.editModal').hide(); // بستن مدال
                        location.reload(); // رفرش صفحه بعد از بسته شدن مدال
                    }, 4000); // هماهنگ کردن زمان بسته شدن مدال با زمان نمایش پیام
                },
                error: function (xhr) {
                    let errorMsg = 'خطایی رخ داده است.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'خطا!',
                        text: errorMsg,
                        confirmButtonText: 'باشه'
                    });
                }
            });
        });


    </script>

@endsection