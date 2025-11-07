<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\RatingController;

Route::get('/', function () {
    return redirect()->route('books.index');
});

Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/author/top', [AuthorController::class, 'top'])->name('author.top');
Route::get('/rating/create', [RatingController::class, 'create'])->name('rating.create');
Route::post('/rating', [RatingController::class, 'store'])->name('rating.store');
