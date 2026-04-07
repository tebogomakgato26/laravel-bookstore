<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

// Homepage
Route::get('/', function () {
    return view('welcome');
});

// Books list (controller)
Route::get('/books', [BookController::class, 'index']);

// Book details (optional category)
Route::get('/books/{id}/{category?}', [BookController::class, 'show']);

// Contact page
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Restricted page with middleware
Route::get('/restricted', function () {
    return "Restricted page";
})->middleware('check.age');

