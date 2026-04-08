
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Middleware\CheckAgeMiddleware;

// Task 1: Homepage route
Route::get('/', function () {
    return view('welcome');
});

// Task 1 & 4: Books list route using BookController
Route::get('/books', [BookController::class, 'index']);

// Task 1, 2 & 4: Book details route with required {id} and optional {category?}
Route::get('/books/{id}/{category?}', [BookController::class, 'show']);

// Task 1 & 2: Named route for Contact Us page
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Task 3: Restricted route with CheckAgeMiddleware applied
Route::get('/restricted', function () {
    return view('restricted');
})->middleware(CheckAgeMiddleware::class);