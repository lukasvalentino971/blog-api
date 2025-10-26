<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('products', [ProductController::class, 'index']);

// [CREATE] - (POST) /products -> ProductController@store
// Menyimpan produk baru
Route::post('products', [ProductController::class, 'store']);

// [READ ONE] - (GET) /products/{product} -> ProductController@show
// Menampilkan satu produk spesifik
// {product} adalah parameter untuk Route Model Binding
Route::get('products/{product}', [ProductController::class, 'show']);

// [UPDATE] - (PUT/PATCH) /products/{product} -> ProductController@update
// Mengupdate produk
// {product} adalah parameter untuk Route Model Binding
// Kita daftarkan PUT dan PATCH, keduanya akan mengarah ke metode update()
Route::put('products/{product}', [ProductController::class, 'update']);
Route::patch('products/{product}', [ProductController::class, 'update']);

// [DELETE] - (DELETE) /products/{product} -> ProductController@destroy
// Menghapus produk
// {product} adalah parameter untuk Route Model Binding
Route::delete('products/{product}', [ProductController::class, 'destroy']);