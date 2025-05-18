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
                    لیست دسته بندی ها
                </h3>
                <button class="shine filter-btn" id="add-category-btn">
                    <i class="fas fa-plus"></i>
                    افزودن دسته‌بندی
                </button>

            </div>


            <form method="GET" action="{{--{{ route('admin.categories.index') }}--}}" class="filter-form">
                <div class="filter-row">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="جستجو نام دسته‌بندی..."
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
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>فعال</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>غیرفعال</option>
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
                            <th>نام دسته‌بندی</th>
                            <th>نوع</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>{{ $category->title }}</td>
                                <td>{{ $category->type }}</td>
                                <td>
                                    <span
                                        class="{{ $category->status == 1 ? 'badge-soft bg-soft-success' : 'badge-soft bg-soft-danger' }}">
                                        {{ $category->status == 1 ? 'فعال' : 'غیرفعال' }}
                                    </span>
                                </td>
                                <td>
                                    <!-- عملیات (ویرایش/حذف) -->
                                    <div class="actions">
                                        <button class="action-btn edit-btn" onclick="editCategory({{ $category->id }})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="action-btn delete-btn" onclick="deleteCategory({{ $category->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">دسته‌بندی‌ای یافت نشد.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="pagination-wrapper">
                    {{ $categories->links('pagination::bootstrap-4') }}
                </div>
            </div>

            <!-- یه صفحه لودینگ ساده هم برای نمایش -->
            <div id="page_loading" style="display: none;">در حال پردازش...</div>


        </div>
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


    <!-- Modal ویرایش دسته‌بندی -->
    <div id="editCategoryModal" class="editModal modal-edit-overlay" style="display:none;">
        <div class="modal-edit-dialog">
            <div class="modal-edit-content">
                <div class="modal-edit-header">
                    <h5 class="modal-edit-title">ویرایش دسته‌بندی</h5>
                    <button type="button" class="modal-edit-close" onclick="$('.editModal').hide()">×</button>
                </div>
                <div class="modal-edit-body">
                    <form id="edit-category-form" method="POST" action="/categories/update">
                        @csrf
                        <input type="hidden" name="id" id="cat-id">

                        <div class="modal-edit-form-group">
                            <label>عنوان</label>
                            <input type="text" name="title" id="cat-title" class="modal-edit-input">
                        </div>

                        <div class="modal-edit-form-group">
                            <label>نوع</label>
                            <select name="type" id="cat-type" class="modal-edit-input">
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

                        <div class="modal-edit-form-group">
                            <label>وضعیت</label>
                            <select name="status" id="cat-status" class="modal-edit-input">
                                <option value="1">فعال</option>
                                <option value="0">غیرفعال</option>
                            </select>
                        </div>

                        <button type="submit" class="shine filter-btn">ذخیره تغییرات</button>
                    </form>
                </div>
            </div>
        </div>
    </div>



@endsection

@section('scripts')
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>






        // حذف دسته‌بندی
        // حذف دسته‌بندی
        function deleteCategory(categoryId) {
            Swal.fire({
                title: 'آیا مطمئن هستید؟',
                text: 'این دسته‌بندی برای همیشه حذف خواهد شد!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، حذف کن',
                cancelButtonText: 'لغو',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {

                    document.getElementById('page_loading').style.display = 'block';

                    $.ajax({
                        url: '/admin/categories/' + categoryId, // مسیر حذف دسته‌بندی
                        method: 'DELETE',
                        datatype: 'JSON',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            document.getElementById('page_loading').style.display = 'none';

                            if (response.success) {
                                $('#category-row-' + categoryId).remove(); // حذف از DOM
                                Swal.fire({
                                    icon: 'success',
                                    title: 'دسته‌بندی حذف شد',
                                    text: response.message
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        // رفرش صفحه پس از حذف موفقیت‌آمیز
                                        location.reload();
                                    }
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'خطا',
                                    text: response.message // نمایش پیام خطا از سمت سرور
                                });
                            }
                        },
                        error: function (xhr) {
                            document.getElementById('page_loading').style.display = 'none';
                            let message = 'خطایی در حذف دسته‌بندی رخ داد.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message; // پیام خطا از سمت سرور
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'عملیات ناموفق',
                                text: message // نمایش پیغام خطا
                            });
                        }
                    });
                }
            });
        }





        // ویرایش دسته‌بندی
        function editCategory(id) {
            $.get('/admin/categories/' + id, function (data) {
                $('#cat-id').val(data.id);
                $('#cat-title').val(data.title);
                $('#cat-type').val(data.type);
                $('#cat-status').val(data.status);
                $('#editCategoryModal').show();
            });
        }


        $('#edit-category-form').on('submit', function (e) {
            e.preventDefault();

            let formData = new FormData(this);

            // ارسال درخواست POST به مسیر جدید با id در URL
            $.ajax({
                type: 'POST',
                url: '/admin/categories/update/' + $('#cat-id').val(), // افزودن id به URL
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'موفق!',
                        text: 'دسته‌بندی با موفقیت ویرایش شد.',
                        confirmButtonText: 'باشه',
                        timer: 4000,
                        showConfirmButton: false
                    });

                    setTimeout(() => {
                        $('.editModal').hide();
                        location.reload();
                    }, 4000);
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

        // نمایش/مخفی کردن فرم افزودن دسته بندی
        document.getElementById('add-category-btn').addEventListener('click', function () {
            const form = document.getElementById('show-add-category-form');
            if (form.style.display === 'none') {
                form.style.display = 'block';
                this.innerHTML = '<i class="fas fa-times"></i> انصراف';
            } else {
                form.style.display = 'none';
                this.innerHTML = '<i class="fas fa-plus"></i> افزودن دسته بندی جدید';
            }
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

    </script>

@endsection