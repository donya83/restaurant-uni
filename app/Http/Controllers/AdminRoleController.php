<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdminRole;
use App\Models\AdminPermission;

class AdminRoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
        public function __construct()
    {
        $this->middleware('permission:manage_roles')->only([
            'index',
            'store',
            'edit',
            'update',
            'destroy',
            'updatePermissions'
        ]);
    }

    public function index()
    {
        $roles = AdminRole::with('permissions')->get();
        $allPermissions = AdminPermission::all();

        return view('admin.roles.index', compact('roles', 'allPermissions'));
    }

    public function updatePermissions(Request $request, $id)
    {
        $role = AdminRole::findOrFail($id);

        // همون کاری که داشتی می‌کردی
        $role->permissions()->sync($request->permissions ?? []);

        // بازگرداندن پاسخ JSON به AJAX
        return response()->json([
            'status' => 'success',
            'message' => 'دسترسی‌ها با موفقیت به‌روزرسانی شدند.'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    // بدون ولیدیشن مستقیم ایجاد کن
    $role = AdminRole::create([
        'name' => $request->input('name'),
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'نقش با موفقیت اضافه شد.',
        'role' => $role,
    ]);
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $role = AdminRole::find($id);
        if (!$role) {
            return response()->json(['message' => 'نقش پیدا نشد.'], 404);
        }

        // اگه لازم باشه قبل حذف دسترسی‌ها رو جدا کنیم
        $role->permissions()->detach();

        $role->delete();

        return response()->json(['message' => 'نقش با موفقیت حذف شد.']);
    }
}
