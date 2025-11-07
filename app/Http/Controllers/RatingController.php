<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RatingController extends Controller
{
    /**
     * Menampilkan form untuk memberi rating baru.
     */
    public function create(): View
    {
        $authors = Author::orderBy('name')->get();
        $books = Book::orderBy('title')->get();

        return view('rating.create', compact('authors', 'books'));
    }

    /**
     * Menyimpan rating ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'author_id' => ['required', 'exists:authors,id'],
            'book_id'   => ['required', 'exists:books,id'],
            'user_id'   => ['required', 'exists:users,id'],
            'score'     => ['required', 'integer', 'between:1,10'],
        ]);

        $book = Book::findOrFail($validated['book_id']);

        if ($book->author_id !== (int) $validated['author_id']) {
            return redirect()
                ->back()
                ->withErrors(['book_id' => 'Invalid combination: Book does not belong to the selected author.'])
                ->withInput();
        }

        Rating::create([
            'book_id' => $book->id,
            'user_id' => $validated['user_id'],
            'score'   => $validated['score'],
        ]);

        return redirect()
            ->route('rating.create')
            ->with('success', 'Your rating has been recorded!');
    }
}
