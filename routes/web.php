<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\cofeController;


Route::get('/', function () {
    return view('welcome');
});


Route::controller(PageController::class)->group(function () {
    Route::get("/home", 'Home')->name('Home');
    Route::get("/about", 'About')->name('about');
     Route::get("/contact", 'Contact')->name('Contact');
});
Route::get('/product', [cofeController::class, 'index'])->name('Product');

Route::resource('cafe',cofeController::class)->only(['index', 'show']);