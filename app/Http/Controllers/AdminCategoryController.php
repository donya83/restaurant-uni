<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('permission:manage_categories')->only([
            'index',
            'store',
            'edit',
            'update',
            'destroy'
        ]);
    }

    public function index(Request $request)
    {

        $query = Category::query();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            if ($request->status === 'other') {
                $query->whereNotIn('status', [0, 1]);
            } else {
                $query->where('status', $request->status);
            }
        }

        $categories = $query->paginate(8)->withQueryString();
        // $categories = Category::all();

        $totalItems = Product::count();
        $activeItems = Product::where('status', 1)->count();
        $inactiveItems = Product::where('status', 0)->count();
        $topProduct = Product::orderByDesc('rate_count')->first();

        return view('admin.categories.index', [
            'categories' => $categories,
            'totalItems' => $totalItems,
            'activeItems' => $activeItems,
            'topProduct' => $topProduct,
            'inactiveItems' => $inactiveItems,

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
        Category::create([
            'title' => $request->title,
            'type' => $request->type,
            'status' => $request->status,
        ]);
        return response()->json('success');
    }


    public function category_store(Request $request)
    {
        Category::create([
            'title' => $request->title,
            'type' => $request->type,
            'status' => $request->status,
        ]);

        return response()->json('success');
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
    public function get_category($id)
    {
        $category = Category::findOrFail($id);
        return response()->json($category);
    }

    public function update(Request $request, string $id)
    {

        $category = Category::findOrFail($id); // پیدا کردن دسته‌بندی بر اساس id
        $category->update([
            'title' => $request->title,
            'type' => $request->type,
            'status' => $request->status,
        ]);

        return response()->json(['message' => 'دسته‌بندی با موفقیت ویرایش شد.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        // بررسی وجود محصول وابسته
        if ($category->products()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'نمی‌توانید دسته‌بندی‌ای که دارای محصول است را حذف کنید.'
            ], 400); // ارسال پیام خطا به همراه کد وضعیت 400
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'دسته‌بندی با موفقیت حذف شد.'
        ]);
    }
}
