<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;


Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('page.about');
    Route::get('/contact', 'contact')->name('page.contact');
});


Route::view('/hours', 'pages.hours')->name('page.hours');

Route::get('/products/category/{name}', [ProductController::class, 'byCategory'])
    ->whereIn('name', ['hot', 'cold', 'sweets'])
    ->name('products.category');

Route::resource('products', ProductController::class)->only(['index', 'show']);


Route::fallback(function () {
    return response()->view('not-found', [], 404);
});
