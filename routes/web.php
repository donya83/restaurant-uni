<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('index');
// });

Route::get('/',[\App\Http\Controllers\MainController::class,'index']);

Route::post('/product/like', [\App\Http\Controllers\MainController::class, 'like']);
Route::post('/product/dislike', [\App\Http\Controllers\MainController::class, 'dislike']);
Route::post('/product/rate', [\App\Http\Controllers\MainController::class, 'rate']);


Route::middleware(\App\Http\Middleware\AdminMiddleware::class)->prefix('/admin')->group(function(){
    Route::get('/',[\App\Http\Controllers\AdminController::class,'index']);

});

