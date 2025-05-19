@extends('layout.admin_master')

@section('title')
    <title>پنل مدیریت منوی رستوران | لوکس</title>
@endsection

@section('styles')
    <style>
        #createUserWrapper {
            background-color: #fdfaf6;
            border: 1px solid #a97f53;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 600px;
        }

        #createUserWrapper .form-group {
            margin-bottom: 15px;
        }

        #createUserWrapper label {
            font-weight: bold;
            color: #a97f53;
        }

        #createUserWrapper input,
        #createUserWrapper select {
            border: 1px solid #a97f53;
            background-color: #fff;
            border-radius: 8px;
            padding: 8px 12px;
            width: 100%;
            transition: border-color 0.3s;
        }

        #createUserWrapper input:focus,
        #createUserWrapper select:focus {
            border-color: #7b5c35;
            outline: none;
        }

        #createUserWrapper button[type="submit"] {
            background-color: #a97f53;
            color: #fff;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        #createUserWrapper button[type="submit"]:hover {
            background-color: #8d6843;
        }
    </style>

@endsection

@section('content')

    <!-- resources/views/admin/users/index.blade.php -->
    <div class="content-section">
        <div class="section-header">
            <h3 class="section-title">
                <i class="fas fa-users-cog"></i>
                لیست ادمین‌ها
            </h3>
        </div>


        <!-- دکمه ایجاد کاربر -->
        <button class="shine filter-btn mb-3" id="toggleCreateUserForm">
            <i class="fas fa-plus mr-1" id="toggleIcon"></i>
            ایجاد کاربر جدید
        </button>

        <!-- فرم ایجاد کاربر (ابتدا مخفی است) -->
        <div id="createUserWrapper" style="display: none; margin-bottom: 20px;">
            <form id="createUserForm">
                @csrf
                <div class="form-group">
                    <label>نام:</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>ایمیل:</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>رمز عبور:</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>نقش:</label>
                    <select name="role_id" class="form-control">
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>تصویر پروفایل</label>
                    <input type="file" name="image" class="modal-edit-input">
                </div>
                <div class="form-group">
                    <label>وضعیت:</label>
                    <select name="status" class="form-control">
                        <option value="1">فعال</option>
                        <option value="0">غیرفعال</option>
                    </select>
                </div>
                <button type="submit" class="shine filter-btn">ذخیره</button>
            </form>
        </div>


        <!-- فیلتر -->
        <form method="GET" action="{{--{{ route('admin.users.index') }}--}}" class="filter-form">
            <div class="filter-row">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="جستجو نام کاربر..."
                    class="filter-input">

                <select name="role_id" class="filter-select">
                    <option value="">همه نقش‌ها</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ request('role_id') == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>

                <select name="status" class="filter-select">
                    <option value="">همه وضعیت‌ها</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>فعال</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>غیرفعال</option>
                </select>

                <button type="submit" class="shine filter-btn">
                    <i class="fas fa-filter"></i> فیلتر
                </button>
            </div>
        </form>


        <div class="table-responsive">
            <table class="menu-table">
                <thead>
                    <tr>
                        <th>تصویر</th>
                        <th>نام</th>
                        <th>ایمیل</th>
                        <th>نقش</th>
                        <th>تاریخ ایجاد</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($admins as $admin)
                        <tr>
                            <td>
                                <img src="{{ $admin->image_url ?? '/assets/img/default.png' }}" alt="{{ $admin->name }}"
                                    class="menu-item-img"
                                    style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                            </td>

                            <td>{{ $admin->name }}</td>
                            <td>{{ $admin->email }}</td>
                            {{-- <td>{{ $admin->role->name ?? '---' }}</td> --}}
                            <td>
                                @if($admin->roles->isNotEmpty())
                                    {{ $admin->roles->pluck('name')->implode('، ') }}
                                @else
                                    ---
                                @endif
                            </td>

                            <td>{{ jdate($admin->created_at)->format('Y/m/d') }}</td>
                            @php
                                switch ($admin->status) {
                                    case 0:
                                        $statusText = 'غیرفعال';
                                        $statusClass = 'badge-soft bg-soft-danger';
                                        $statusIcon = 'fas fa-times-circle';
                                        break;
                                    case 1:
                                        $statusText = 'فعال';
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
                            <td>
                                <span class="badge {{ $statusClass }}">
                                    <i class="{{ $statusIcon }}"></i> {{ $statusText }}
                                </span>
                            </td>

                            <td>
                                <div class="actions">
                                    <button class="action-btn edit-btn" data-id="{{ $admin->id }}" title="ویرایش">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="action-btn delete-btn" title="حذف" data-id="{{ $admin->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination-wrapper">
                {{ $admins->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>




    <!-- Modal ویرایش کاربر -->
    <div id="editUserModal" class="editModal modal-edit-overlay" style="display:none;">
        <div class="modal-edit-dialog">
            <div class="modal-edit-content">
                <div class="modal-edit-header">
                    <h5 class="modal-edit-title">ویرایش کاربر</h5>
                    <button type="button" class="modal-edit-close" onclick="$('#editUserModal').hide()">×</button>
                </div>
                <div class="modal-edit-body">
                    <form id="edit-user-form">
                        @csrf
                        <input type="hidden" name="id" id="edit-id">

                        <div class="modal-edit-form-group">
                            <label>نام</label>
                            <input type="text" name="name" id="edit-name" class="modal-edit-input">
                        </div>

                        <div class="modal-edit-form-group">
                            <label>ایمیل</label>
                            <input type="email" name="email" id="edit-email" class="modal-edit-input">
                        </div>

                        <div class="modal-edit-form-group">
                            <label>نقش</label>
                            <select name="role_id" id="edit-role" class="modal-edit-input">
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>تصویر پروفایل</label>
                            <input type="file" name="image" class="modal-edit-input">
                        </div>

                        <div class="modal-edit-form-group">
                            <label>وضعیت</label>
                            <select name="status" id="edit-status" class="modal-edit-input">
                                <option value="1">فعال</option>
                                <option value="0">غیرفعال</option>
                            </select>
                        </div>

                        <div class="modal-edit-actions">
                            <button type="submit" class="shine filter-btn">ذخیره تغییرات</button>
                        </div>
                    </form>
                    <div id="edit-errors" class="modal-edit-errors"></div>
                </div>
            </div>
        </div>
    </div>


@endsection

@section('scripts')

    <script>
        $(document).ready(function () {
            // باز و بسته کردن فرم
            $('#toggleCreateUserForm').on('click', function () {
                $('#createUserWrapper').slideToggle();

                const icon = $('#toggleIcon');
                const button = $(this);

                if (icon.hasClass('fa-plus')) {
                    icon.removeClass('fa-plus').addClass('fa-times');
                    button.contents().filter(function () {
                        return this.nodeType === 3;
                    }).last().replaceWith(' بستن فرم');
                } else {
                    icon.removeClass('fa-times').addClass('fa-plus');
                    button.contents().filter(function () {
                        return this.nodeType === 3;
                    }).last().replaceWith(' ایجاد کاربر جدید');
                }
            });

            // ارسال فرم با Ajax
            $('#createUserForm').on('submit', function (e) {
                e.preventDefault();

                const formData = new FormData(this);

                $.ajax({
                    type: 'POST',
                    url: '/admin/users/store',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function () {
                        Swal.fire({
                            icon: 'success',
                            title: 'موفق!',
                            text: 'کاربر با موفقیت ایجاد شد.',
                            showConfirmButton: false,
                            timer: 2000
                        });

                        $('#createUserWrapper').slideUp();

                        // بازگرداندن متن و آیکون به حالت اول
                        const icon = $('#toggleIcon');
                        icon.removeClass('fa-times').addClass('fa-plus');
                        $('#toggleCreateUserForm').contents().filter(function () {
                            return this.nodeType === 3;
                        }).last().replaceWith(' ایجاد کاربر جدید');

                        $('#createUserForm')[0].reset();
                        setTimeout(() => location.reload(), 2000);
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطا!',
                            text: 'مشکلی در ایجاد کاربر پیش آمد.'
                        });
                    }
                });
            });
        });



        $(document).ready(function () {
            // حذف با Ajax
            $('.delete-btn').on('click', function () {
                const adminId = $(this).data('id');
                const row = $(this).closest('tr');

                Swal.fire({
                    title: 'آیا از حذف این کاربر مطمئن هستید؟',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'بله، حذف کن',
                    cancelButtonText: 'خیر، منصرف شدم',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/admin/users/delete/' + adminId,
                            type: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function () {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'حذف شد!',
                                    text: 'کاربر با موفقیت حذف شد.',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                                // حذف ردیف جدول
                                row.fadeOut(500, function () {
                                    $(this).remove();
                                });
                            },
                            error: function () {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'خطا!',
                                    text: 'حذف کاربر انجام نشد.'
                                });
                            }
                        });
                    }
                });
            });
        });



        $('.edit-btn').on('click', function () {
            const row = $(this).closest('tr');
            const id = $(this).data('id');

            $.get('/admin/users/' + id + '/edit', function (data) {
                $('#edit-id').val(data.id);
                $('#edit-name').val(data.name);
                $('#edit-email').val(data.email);
                $('#edit-role').val(data.role_id);
                $('#edit-status').val(data.status);

                $('#editUserModal').fadeIn();
            });
        });



        $('#edit-user-form').on('submit', function (e) {
            e.preventDefault();

            const formData = $(this).serialize();

            $.ajax({
                type: 'POST',
                url: '/admin/users/update',
                data: formData,
                success: function () {
                    Swal.fire({
                        icon: 'success',
                        title: 'موفق!',
                        text: 'تغییرات ذخیره شد.',
                        timer: 1500,
                        showConfirmButton: false
                    });

                    $('#editUserModal').fadeOut();
                    setTimeout(() => location.reload(), 1500);
                },
                error: function (xhr) {
                    let errorText = 'خطایی رخ داد.';
                    if (xhr.responseJSON?.message) {
                        errorText = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'خطا!',
                        text: errorText
                    });
                }
            });
        });

    </script>


@endsection