<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KulinerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\WisataController;
use App\Models\Kuliner;
use App\Models\Wisata;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home Page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Destinations
Route::get('/wisatas', [WisataController::class, 'index'])->name('wisatas.index');
Route::get('/wisatas/search', [WisataController::class, 'search'])->name('wisatas.search');
Route::get('/wisatas/{wisata:slug}', [WisataController::class, 'show'])->name('wisatas.show');

// Travel Guides (Articles)
Route::get('/guides', [KulinerController::class, 'index'])->name('Kuliners.index');

// Static Pages
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/countries', function () {
    return view('countries');
})->name('countries');

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');