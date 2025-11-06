<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function create()
    {
        $authors = Author::orderBy('name')->get();
        $books = Book::orderBy('title')->get();
        return view('rating.create', compact('authors', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'author_id' => 'required|exists:authors,id',
            'book_id' => 'required|exists:books,id',
            'user_name' => 'required|string|max:255',
            'score' => 'required|integer|between:1,10',
        ]);

        $book = Book::findOrFail($validated['book_id']);
        if ($book->author_id != $validated['author_id']) {
            return back()->withErrors(['book_id' => 'Invalid combination: Book does not belong to the selected author.']);
        }

        Rating::create([
            'book_id' => $book->id,
            'user_name' => $validated['user_name'],
            'score' => $validated['score'],
        ]);

        return redirect()->route('books.index')->with('success', 'Your rating has been recorded!');
    }
}
