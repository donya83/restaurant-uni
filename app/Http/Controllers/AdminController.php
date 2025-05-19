<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;


class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function __construct()
    {
        $this->middleware('permission:view_dashboard')->only('index');
        $this->middleware('permission:manage_products')->only([
            'product_store',
            'delete_product',
            'update_product'
        ]);
        $this->middleware('permission:manage_categories')->only('category_store');
    }


    public function index(Request $request)
    {
        
        $query = Product::with('get_category')->latest();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            if ($request->status === 'other') {
                $query->whereNotIn('status', [0, 1, 2]);
            } else {
                $query->where('status', $request->status);
            }
        }



        $products = $query->paginate(8)->withQueryString();
        $categories = Category::all();

        $totalItems = Product::count();
        $activeItems = Product::where('status', 1)->count();
        $inactiveItems = Product::where('status', 0)->count();
        $topProduct = Product::orderByDesc('rate_count')->first();


        return view('admin.index', [
            'products' => $products,
            'categories' => $categories,
            'totalItems' => $totalItems,
            'activeItems' => $activeItems,
            'topProduct' => $topProduct,
            'inactiveItems' => $inactiveItems,
        ]);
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
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function product_store(Request $request)
    {
        $image_path = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            $file_type = $file->extension();
            $file_base_name = rand(1, 100);
            $file_name = $file_base_name . '-' . Carbon::now()->timestamp . '.' . $file_type;

            $path = 'uploads/products/';
            $destination = public_path($path);

            // اگر پوشه وجود نداشت، بساز
            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0777, true);
            }

            $file->move($destination, $file_name);
            $image_path = '/' . $path . $file_name; // => /uploads/products/filename.jpg
        }

        Product::create([
            'title' => $request->title,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'description' => $request->description ?? '',
            'content' => '',
            'discount_price' => null,
            'rate' => 0,
            'rate_total' => 0,
            'rate_count' => 0,
            'total_good_likes' => 0,
            'total_bad_likes' => 0,
            'image_url' => $image_path,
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function delete_product($id)
    {
        // پیدا کردن محصول بر اساس ID
        $product = Product::findOrFail($id);

        // حذف محصول
        $product->delete();

        // بازگشت پاسخ JSON برای تأیید عملیات موفق
        return response()->json(['success' => true]);
    }

    public function get_product($id)
    {
        $product = Product::findOrFail($id);
        return response()->json($product);
    }

    public function update_product(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $product->update([
            'title' => $request->title,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'status' => $request->status,
            'description' => $request->description,
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $product->image_url = '/storage/' . $path;
            $product->save();
        }

        return response()->json(['message' => 'محصول با موفقیت به‌روزرسانی شد.']);
    }
}
