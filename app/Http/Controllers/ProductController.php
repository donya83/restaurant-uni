<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $categories = Category::all();

        // return view('index',[
        //     'categories'=>$categories,
        // ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $image_path = null;
    
        // if($request->file('image')){
        //     $file = $request->file('image');
        //     $file_name = Carbon::now()->timestamp.'.'.$file->extension();
        //     $image_path = $file->storeAs('/public',$file_name);
        //     //dd($image_path);
        //     $image_path = str_replace('public' , '/storage' , $image_path);
        // }

        // $product = Product::query()->create([
        //     'category_id' =>$request->get('category'),
        //     'title' =>$request->get('title'),
        //     'description' =>$request->get('description'),
        //     'content' =>$request->get('content'),
        //     'price' =>$request->get('price'),
        //     'discount_price' =>$request->get('discount_price'),
        //     'rate' =>$request->get('rate'),
        //     'total_likes' =>$request->get('total_likes'),
        //     'total_good_likes' =>$request->get('total_good_likes'),
        //     'total_bad_likes' =>$request->get('total_bad_likes'),
        //     'image_url' => $image_path,
        // ]);

        // if($product){
        //     return redirect('/');
        // }else{
        //     dd('falid');
        // }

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
