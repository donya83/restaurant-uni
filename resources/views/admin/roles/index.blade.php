@extends('layout.admin_master')

@section('title')
    <title>پنل مدیریت منوی رستوران | لوکس</title>
@endsection

@section('styles')
<style>
.role-box {
    background: #fdfaf6;
    border: 1px solid #a97f53;
    padding: 1.5rem;
    margin-bottom: 2rem;
    border-radius: 1rem;
    box-shadow: 0 0 10px rgba(0,0,0,0.05);
}
.role-box h4 {
    margin-bottom: 1rem;
    color: #333;
}
.permissions-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
}
.permission-checkbox {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: #fff;
    padding: 0.5rem 1rem;
    border-radius: 0.5rem;
    box-shadow: 0 0 5px rgba(0,0,0,0.05);
}


.form-container {
    background: #fdfaf6;
    border: 1px solid #a97f53;
    padding: 1.5rem 2rem;
    border-radius: 1rem;
    box-shadow: 0 0 15px rgba(169,127,83,0.3);
    animation: fadeIn 0.3s ease forwards;
}

.role-form label {
    font-weight: 600;
    margin-bottom: 6px;
    display: block;
    color: #4b3b1a;
}

.role-form input[type="text"] {
    width: 100%;
    padding: 10px 12px;
    font-size: 1rem;
    border-radius: 10px;
    border: 1px solid #a97f53;
    outline: none;
    transition: border-color 0.3s ease;
    box-sizing: border-box;
    color: #4b3b1a;
}

.role-form input[type="text"]:focus {
    border-color: #7c5e3a;
    box-shadow: 0 0 6px rgba(124,94,58,0.5);
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(-5px);}
    to {opacity: 1; transform: translateY(0);}
}
.delete-role-btn {
    background-color: #e74c3c;
    border: none;
    color: white;
    cursor: pointer;
    border-radius: 5px;
    padding: 10px 15px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 600;
    transition: background-color 0.3s ease;
}

.delete-role-btn:hover {
    background-color: #c0392b;
}

</style>
@endsection

@section('content')
    <div class="main-content">
        <div class="content-section">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-user-shield"></i>
                    لیست نقش‌های ادمین
                </h3>
            </div>


            <!-- دکمه اضافه نقش -->
    <div class="mb-4 text-end">
        <button id="toggleRoleFormBtn" class=" shine filter-btn" style="cursor:pointer;">
            <i class="fas fa-plus btn-icon"></i> اضافه کردن نقش جدید
        </button>
    </div>

    <!-- فرم پنهان اضافه کردن نقش -->
    <div id="addRoleFormContainer" class="form-container" style="display:none; max-width: 400px; margin-bottom: 2rem;">
        <form id="addRoleFormSimple" class="role-form" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="roleNameSimple" class="form-label">نام نقش</label>
                <input type="text" id="roleNameSimple" name="name" class="form-control" required autocomplete="off" />
            </div>
            <button type="submit" class="shine filter-btn">ذخیره نقش</button>
        </form>
    </div>


            @foreach($roles as $role)
                        <div class="role-box">
                            <h4>{{ $role->name }}</h4>

                <form class="permission-form" data-role-id="{{ $role->id }}" autocomplete="off">
                    @csrf

                    <div class="permissions-grid">
                        @foreach($allPermissions as $permission)
                            <label class="permission-checkbox">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                    {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                                {{ $permission->name }}
                            </label>
                        @endforeach
                    </div>
                <div style="display: inline-flex">
                    <button type="submit" class="shine filter-btn mt-4">ذخیره دسترسی‌ها</button>

                        <!-- دکمه حذف نقش -->
                        <button type="button" class="delete-role-btn shine filter-btn mt-4" style="margin-right: 10px;">
                            <i class="fas fa-trash-alt"></i> حذف نقش
                        </button>
                    </div>
                </form>


                </div>
            @endforeach
        </div>
    </div>
@endsection

@section('scripts')
<script>

//     window.addEventListener('load', () => {
//     // همه چک‌باکس‌ها را هنگام بارگذاری صفحه uncheck کن
//     document.querySelectorAll('.permission-checkbox input[type="checkbox"]').forEach(checkbox => {
//         checkbox.checked = false;
//     });
// });


      const toggleBtn = document.getElementById('toggleRoleFormBtn');
    const formContainer = document.getElementById('addRoleFormContainer');
    const btnIcon = toggleBtn.querySelector('.btn-icon');

    toggleBtn.addEventListener('click', () => {
        const isVisible = formContainer.style.display === 'block';

        formContainer.style.display = isVisible ? 'none' : 'block';
        toggleBtn.classList.toggle('active');
        btnIcon.classList.remove(isVisible ? 'fa-times' : 'fa-plus');
        btnIcon.classList.add(isVisible ? 'fa-plus' : 'fa-times');
        if (!isVisible) document.getElementById('roleNameSimple').focus();
    });

// document.getElementById('addRoleFormSimple').addEventListener('submit', function(e) {
//     e.preventDefault();
//     alert('اطلاعات نقش ارسال شد: ' + this.name.value);
//     this.reset();
//     formContainer.style.display = 'none';
//     toggleBtn.classList.remove('active');
//     btnIcon.classList.remove('fa-times');
//     btnIcon.classList.add('fa-plus');
// });


$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

    

    $('.permission-form').on('submit', function (e) {
        e.preventDefault();

        const form = $(this);
        const roleId = form.data('role-id');
        const formData = new FormData(this);

        $.ajax({
            type: 'POST',
            url: '/admin/roles/update-permissions/' + roleId,
            data: formData,
            processData: false,
            contentType: false,
            success: function () {
                Swal.fire({
                    icon: 'success',
                    title: 'موفق!',
                    text: 'دسترسی‌ها با موفقیت به‌روزرسانی شدند.',
                    showConfirmButton: false,
                    timer: 3000
                });
            },
            error: function (xhr) {
                let errorMsg = 'خطایی رخ داد.';
                if (xhr.responseJSON?.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'خطا!',
                    text: errorMsg
                });
            }
        });
    });




    $('#addRoleFormSimple').on('submit', function (e) {
        e.preventDefault();

        const form = $(this);
        const formData = form.serialize();

        $.ajax({
            type: 'POST',
            url: '/admin/roles/store',
            data: formData,
            success: function (response) {
                Swal.fire({
                    icon: 'success',
                    title: 'موفق!',
                    text: response.message,
                    showConfirmButton: false,
                    timer: 2500
                }).then(() => {
                    location.reload();  // رفرش صفحه بعد از بسته شدن پیام
                });

                // اگه میخوای فرم رو قبل رفرش پاک کنی هم اینجا بذار
                form.trigger('reset');
                $('#addRoleFormContainer').slideUp(200);
                $('#toggleRoleFormBtn').removeClass('active');
                $('#toggleRoleFormBtn .btn-icon').removeClass('fa-times').addClass('fa-plus');
            },
            error: function (xhr) {
                let errorMsg = 'خطایی رخ داد.';
                if (xhr.responseJSON?.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'خطا!',
                    text: errorMsg
                });
            }
        });
    });


$(document).on('click', '.delete-role-btn', function() {
    const form = $(this).closest('form.permission-form');
    const roleId = form.data('role-id');

    Swal.fire({
        title: 'آیا مطمئن هستید؟',
        text: "نقش حذف خواهد شد و این عملیات غیرقابل بازگشت است!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'بله، حذف کن!',
        cancelButtonText: 'خیر'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/roles/delete/' + roleId,
                type: 'DELETE',
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'حذف شد!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });

                    // حذف کردن div نقش از صفحه
                    form.closest('.role-box').fadeOut(500, function() {
                        $(this).remove();
                    });
                },
                error: function(xhr) {
                    let errorMsg = 'خطایی رخ داد.';
                    if (xhr.responseJSON?.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'خطا!',
                        text: errorMsg
                    });
                }
            });
        }
    });
});

</script>
@endsection
