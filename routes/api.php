<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Book;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Semua route di sini tidak memerlukan autentikasi.
| Kamu bisa akses langsung dari frontend atau Postman.
|
*/

Route::get('/author/{id}/books', function (int $id) {
    if ($id <= 0) {
        return response()->json(['status' => 'error', 'message' => 'Invalid author ID.'], 400);
    }

    $books = \App\Models\Book::where('author_id', $id)
        ->select('id', 'title')
        ->orderBy('title')
        ->get();

    return $books->isEmpty()
        ? response()->json(['status' => 'not_found', 'data' => []], 404)
        : response()->json(['status' => 'success', 'data' => $books]);
});
