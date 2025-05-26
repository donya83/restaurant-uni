<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\AdminRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class AdminUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function __construct()
    {
        $this->middleware('permission:manage_users')->only([
            'index',
            'store',
            'edit',
            'update',
            'destroy'
        ]);
    }

    public function index(Request $request)
    {
        $query = Admin::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('role_id')) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('id', $request->role_id);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $admins = $query->with('roles')->latest()->paginate(10);
        $roles = AdminRole::all();

        return view('admin.user.index', [
            'admins' => $admins,
            'roles'  => $roles,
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
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $file_type = $file->extension();
            $file_base_name = rand(100, 999);
            $file_name = $file_base_name . '-' . time() . '.' . $file_type;

            $path = 'uploads/admins/';
            $destination = public_path($path);

            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0777, true);
            }

            $file->move($destination, $file_name);
            $image_path = '/' . $path . $file_name;
        } else {
            $image_path = null;
        }

        $admin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            // 'role_id' => $request->role_id,
            'image_url' => $image_path,
            'status' => $request->status,
        ]);

                if ($request->filled('role_id')) {
            // اگر فقط یک نقش دارید و role_id عدد است
            $admin->roles()->sync([$request->role_id]);
            // اگر چند نقش است: $admin->roles()->sync($request->role_ids);
        }


        return response()->json(['message' => 'کاربر با موفقیت ایجاد شد.']);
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
    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        return response()->json($admin);
    }

    public function update(Request $request)
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $file_type = $file->extension();
            $file_base_name = rand(100, 999);
            $file_name = $file_base_name . '-' . time() . '.' . $file_type;

            $path = 'uploads/admins/';
            $destination = public_path($path);

            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0777, true);
            }

            $file->move($destination, $file_name);
            $image_path = '/' . $path . $file_name;
        } else {
            $image_path = null;
        }
        $admin = Admin::findOrFail($request->id);
        $admin->update([
            'name' => $request->name,
            'email' => $request->email,
            // 'role_id' => $request->role_id,
            'image_url' => $image_path,
            'status' => $request->status,
        ]);

                // به‌روزرسانی نقش(ها)
        if ($request->filled('role_id')) {
            $admin->roles()->sync([$request->role_id]);
        }


        return response()->json(['message' => 'ویرایش انجام شد.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();

        return response()->json(['message' => 'کاربر حذف شد']);
    }
}
