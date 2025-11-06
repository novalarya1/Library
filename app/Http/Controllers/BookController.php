<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\BookCategory;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['author', 'category'])
            ->withAvg('ratings', 'score')
            ->withCount('ratings');

        // 🔍 Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('author', fn($a) => $a->where('name', 'like', "%{$search}%"));
            });
        }

        // 🧍 Filter Author
        if ($request->filled('author')) {
            $query->where('author_id', $request->author);
        }

        // 🏷️ Filter Category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // 📅 Filter Tahun
        if ($request->filled('year_min')) {
            $query->where('published_year', '>=', $request->year_min);
        }
        if ($request->filled('year_max')) {
            $query->where('published_year', '<=', $request->year_max);
        }

        // 🔽 Sorting
        switch ($request->get('sort')) {
            case 'votes':
                $query->orderByDesc('ratings_count');
                break;
            case 'recent':
                $query->orderByDesc('created_at');
                break;
            case 'alpha':
                $query->orderBy('title');
                break;
            default:
                $query->orderByDesc('ratings_avg_score');
                break;
        }

        $books = $query->paginate(20)->appends($request->query());
        $authors = Author::select('id', 'name')->orderBy('name')->get();
        $categories = BookCategory::select('id', 'name')->orderBy('name')->get();

        return view('books.index', compact('books', 'authors', 'categories'));
    }
}
