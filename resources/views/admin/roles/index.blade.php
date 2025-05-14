@extends('layout.admin_master')

@section('title')
    <title>مدیریت نقش‌های ادمین | لوکس</title>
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

        @foreach($roles as $role)
        <div class="role-box">
            <h4>{{ $role->name }}</h4>

            <form class="permission-form" data-role-id="{{ $role->id }}">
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

                <button type="submit" class="shine filter-btn mt-4">ذخیره دسترسی‌ها</button>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endsection

@section('scripts')
<script>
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
</script>
@endsection
