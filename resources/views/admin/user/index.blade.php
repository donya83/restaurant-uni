@extends('layout.admin_master')

@section('title')
    <title>پنل مدیریت منوی رستوران | لوکس</title>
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

    <div class="table-responsive">
        <table class="menu-table">
            <thead>
                <tr>
                    <th>نام</th>
                    <th>ایمیل</th>
                    <th>نقش</th>
                    <th>تاریخ ایجاد</th>
                </tr>
            </thead>
            <tbody>
                @foreach($admins as $admin)
                    <tr>
                        <td>{{ $admin->name }}</td>
                        <td>{{ $admin->email }}</td>
                        <td>{{ $admin->role->name ?? '---' }}</td>
                        <td>{{ jdate($admin->created_at)->format('Y/m/d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-wrapper">
            {{ $admins->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

@endsection

@section('scripts')

@endsection