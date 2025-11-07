<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\BookCategory;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $statuses = [
            'available' => 'Available',
            'rented' => 'Rented',
            'reserved' => 'Reserved',
        ];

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

        // 🧍‍♂️ Filter by Author
        if ($request->filled('author')) {
            $query->where('author_id', $request->author);
        }

        // 🏷️ Filter by Category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // 📅 Filter by Year Range
        if ($request->filled('year_min')) {
            $query->where('published_year', '>=', $request->year_min);
        }
        if ($request->filled('year_max')) {
            $query->where('published_year', '<=', $request->year_max);
        }

        // 🟢 Filter by Availability Status
        if ($request->filled('status')) {
            $query->where('availability_status', $request->status);
        }

        // 📍 Filter by Store Location
        if ($request->filled('location')) {
            $query->where('store_location', $request->location);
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
            default: // rating
                $query->orderByDesc('ratings_avg_score');
                break;
        }

        // 📊 Pagination
        $perPage = 20;
        $booksPaginator = $query->paginate($perPage)->appends($request->query());

        $items = $booksPaginator->items();

        // 💡 Trend berdasarkan rata-rata nilai saat ini (threshold = 5)
        $collection = collect($items)->map(function ($book) {
            $recentAvg = $book->ratings()->where('created_at', '>=', now()->subDays(7))->avg('score') ?? 0;
            $book->recent_avg = round($recentAvg, 2);

            if ($recentAvg > 5) {
                $book->trend = 'up';
            } elseif ($recentAvg == 5) {
                $book->trend = 'stable';
            } else {
                $book->trend = 'down';
            }

            return $book;
        });

        // 🔁 Buat paginator baru tanpa setCollection
        $total = $booksPaginator->total();
        $perPageReal = $booksPaginator->perPage();
        $currentPage = $booksPaginator->currentPage();

        $booksPaginator = new LengthAwarePaginator(
            $collection,
            $total,
            $perPageReal,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        // Dropdown data
        $authors = Author::select('id', 'name')->orderBy('name')->get();
        $categories = BookCategory::select('id', 'name')->orderBy('name')->get();
        $locations = Book::select('store_location')->distinct()->pluck('store_location');

        return view('books.index', [
            'books' => $booksPaginator,
            'authors' => $authors,
            'categories' => $categories,
            'statuses' => $statuses,
            'locations' => $locations,
        ]);
    }
}
