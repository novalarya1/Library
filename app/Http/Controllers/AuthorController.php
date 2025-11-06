<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Support\Facades\DB;

class AuthorController extends Controller
{
    public function top()
    {
        // Most Popular (score > 5)
        $popularAuthors = Author::select('authors.id', 'authors.name')
            ->selectRaw('COUNT(ratings.id) as total_ratings')
            ->leftJoin('books', 'books.author_id', '=', 'authors.id')
            ->leftJoin('ratings', function ($join) {
                $join->on('ratings.book_id', '=', 'books.id')
                     ->where('ratings.score', '>', 5);
            })
            ->groupBy('authors.id', 'authors.name')
            ->orderByDesc('total_ratings')
            ->take(20)
            ->get();

        // By Average Rating
        $topRatedAuthors = Author::select('authors.id', 'authors.name')
            ->selectRaw('AVG(ratings.score) as avg_score, COUNT(ratings.id) as voters_count')
            ->leftJoin('books', 'books.author_id', '=', 'authors.id')
            ->leftJoin('ratings', 'ratings.book_id', '=', 'books.id')
            ->groupBy('authors.id', 'authors.name')
            ->orderByDesc('avg_score')
            ->take(20)
            ->get();

        // Trending (simplified dummy logic)
        $trendingAuthors = $topRatedAuthors->map(function ($a) {
            $a->trending_score = rand(0, 100) / 10;
            $a->trend_change = rand(-5, 5);
            return $a;
        });

        return view('author.top', compact('popularAuthors', 'topRatedAuthors', 'trendingAuthors'));
    }
}
