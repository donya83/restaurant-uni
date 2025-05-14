<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\AdminRole;
use App\Models\AdminPermission;

class AdminRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $viewDashboard = AdminPermission::firstOrCreate(['name' => 'view-dashboard']);
        $manageProducts = AdminPermission::firstOrCreate(['name' => 'manage-products']);
        $manageCategories = AdminPermission::firstOrCreate(['name' => 'manage-categories']);

        $admin = AdminRole::firstOrCreate(['name' => 'admin']);
        $productAdmin = AdminRole::firstOrCreate(['name' => 'product-admin']);

        $admin->permissions()->sync([$viewDashboard->id, $manageProducts->id, $manageCategories->id]);
        $productAdmin->permissions()->sync([$viewDashboard->id, $manageProducts->id]);

        $user = User::first();
        $user?->adminRoles()->sync([$admin->id]);
    }
}
