<?php

use App\Http\Controllers\GetProductsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/api/products', [GetProductsController::class, 'index'])->name('products.index');
