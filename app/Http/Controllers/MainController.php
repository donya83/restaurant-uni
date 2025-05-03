<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductLike;
use Illuminate\Http\Request;

class MainController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function like(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $ip = $request->ip();

        $existing = ProductLike::where('product_id', $product->id)->where('ip', $ip)->first();

        if ($request->action === 'like') {
            if (!$existing) {
                ProductLike::create([
                    'product_id' => $product->id,
                    'ip' => $ip,
                    'type' => 'like',
                ]);
                $product->increment('total_good_likes');
            } elseif ($existing->type === 'dislike') {
                $existing->update(['type' => 'like']);
                $product->increment('total_good_likes');
                $product->decrement('total_bad_likes');
            }
        }

        if ($request->action === 'unlike' && $existing && $existing->type === 'like') {
            $existing->delete();
            $product->decrement('total_good_likes');
        }

        $product->refresh();

        return response()->json([
            'total_good_likes' => $product->total_good_likes,
            'total_bad_likes' => $product->total_bad_likes,
        ]);
    }



    public function dislike(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $ip = $request->ip();

        $existing = ProductLike::where('product_id', $product->id)->where('ip', $ip)->first();

        if ($request->action === 'dislike') {
            if (!$existing) {
                ProductLike::create([
                    'product_id' => $product->id,
                    'ip' => $ip,
                    'type' => 'dislike',
                ]);
                $product->increment('total_bad_likes');
            } elseif ($existing->type === 'like') {
                $existing->update(['type' => 'dislike']);
                $product->increment('total_bad_likes');
                $product->decrement('total_good_likes');
            }
        }

        if ($request->action === 'undislike' && $existing && $existing->type === 'dislike') {
            $existing->delete();
            $product->decrement('total_bad_likes');
        }

        $product->refresh(); 

        return response()->json([
            'total_good_likes' => $product->total_good_likes,
            'total_bad_likes' => $product->total_bad_likes,
        ]);
    }

    

    public function rate(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rate' => 'required|integer|min:1|max:5',
        ]);
        
        $product = Product::findOrFail($request->product_id);
        
        // به‌روز کردن مجموع امتیازها و تعداد امتیازها
        $product->rate_total += $request->rate;
        $product->rate_count += 1;
        
        // محاسبه میانگین امتیاز
        $averageRate = round($product->rate_total / $product->rate_count, 1);
        
        // اطمینان از اینکه میانگین بین 1 و 5 باشه
        $averageRate = max(1, min($averageRate, 5));
        
        // ذخیره میانگین جدید در دیتابیس
        $product->rate = $averageRate;
    
        $product->save();
        
        return response()->json([
            'success' => true,
            'new_average_rate' => $averageRate,
            'rate_count' => $product->rate_count,
        ]);
    }
            

    public function index()
    {

        // $categories = Category::all();

        $foodCategories = Category::whereIn('type', ['food', 'appetizer'])->with('get_product')->get();
        $drinkCategories = Category::whereIn('type', ['drink', 'dessert', 'ice_cream', 'cake', 'coffee', 'tea', 'milkshake', 'smoothie', 'kids', 'diet', 'vegan'])->with('get_product')->get();
        
        return view('index', [
            'foodCategories' => $foodCategories,
            'drinkCategories' => $drinkCategories,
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
        //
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
}
