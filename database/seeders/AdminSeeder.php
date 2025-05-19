<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\AdminRole;
use App\Models\AdminPermission;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // ایجاد دسترسی‌ها
        $permissions = [
            'view_dashboard',
            'manage_categories',
            'manage_users',
            'manage_roles',
        ];

        foreach ($permissions as $permission) {
            AdminPermission::firstOrCreate(['name' => $permission]);
        }

        // ایجاد نقش: مدیرکل
        $superAdminRole = AdminRole::firstOrCreate(['name' => 'مدیر سایت']);

        // اتصال همه دسترسی‌ها به این نقش
        $superAdminRole->permissions()->sync(
            AdminPermission::pluck('id')->toArray()
        );

        // ایجاد یک ادمین نمونه و اتصال نقش
        $admin = Admin::firstOrCreate(
            ['email' => 'donya@gmail.com'],
            [
                'name' => 'مدیر سایت',
                'password' => Hash::make('1'), // هش کردن پسورد
            ]
        );

        // اتصال نقش به ادمین
        $admin->roles()->syncWithoutDetaching([$superAdminRole->id]);
    }
}
