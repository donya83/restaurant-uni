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

Route::get('/', [\App\Http\Controllers\MainController::class, 'index']);

Route::post('/product/like', [\App\Http\Controllers\MainController::class, 'like']);
Route::post('/product/dislike', [\App\Http\Controllers\MainController::class, 'dislike']);
Route::post('/product/rate', [\App\Http\Controllers\MainController::class, 'rate']);

Route::get('/admin/login', [\App\Http\Controllers\AdminLoginController::class, 'index'])->name('admin.login');
Route::post('/admin/login', [\App\Http\Controllers\AdminLoginController::class, 'login']);
Route::get('/admin/logout', [\App\Http\Controllers\AdminLoginController::class, 'logout']);

Route::middleware(\App\Http\Middleware\AdminMiddleware::class)->prefix('/admin')->group(function () {
    Route::get('/', [\App\Http\Controllers\AdminController::class, 'index']);
    Route::post('/products/store', [\App\Http\Controllers\AdminController::class, 'product_store']);
    Route::post('/categories/store', [\App\Http\Controllers\AdminController::class, 'category_store']);
    Route::get('/products/{id}', [\App\Http\Controllers\AdminController::class, 'get_product']);
    Route::post('/products/update', [\App\Http\Controllers\AdminController::class, 'update_product']);
    Route::delete('/products/{id}', [\App\Http\Controllers\AdminController::class, 'delete_product']);

    Route::get('/categories', [\App\Http\Controllers\AdminCategoryController::class, 'index']);
    Route::get('/categories/{id}', [\App\Http\Controllers\AdminCategoryController::class, 'get_category']);
    Route::post('/categories/update/{id}', [\App\Http\Controllers\AdminCategoryController::class, 'update']);
    Route::delete('/categories/{id}', [\App\Http\Controllers\AdminCategoryController::class, 'destroy']);

    Route::get('/roles', [\App\Http\Controllers\AdminRoleController::class, 'index']);
    Route::post('/roles/store', [\App\Http\Controllers\AdminRoleController::class, 'store']);
    Route::post('/roles/update-permissions/{id}', [\App\Http\Controllers\AdminRoleController::class, 'updatePermissions']);
    Route::delete('/roles/delete/{id}', [\App\Http\Controllers\AdminRoleController::class, 'destroy']);

    Route::get('/users', [\App\Http\Controllers\AdminUserController::class, 'index']);
    Route::post('/users/store', [\App\Http\Controllers\AdminUserController::class, 'store']);
    Route::get('/users/{id}/edit', [\App\Http\Controllers\AdminUserController::class, 'edit']);
    Route::post('/users/update', [\App\Http\Controllers\AdminUserController::class, 'update']);
    Route::delete('/users/delete/{id}', [\App\Http\Controllers\AdminUserController::class, 'destroy']);
});
