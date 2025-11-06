@extends('app.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark">🏆 Top 20 Most Famous Authors</h2>
</div>

<ul class="nav nav-tabs mb-4" id="authorTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="popularity-tab" data-bs-toggle="tab" data-bs-target="#popularity" type="button" role="tab">
            By Popularity
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="rating-tab" data-bs-toggle="tab" data-bs-target="#rating" type="button" role="tab">
            By Average Score
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="trending-tab" data-bs-toggle="tab" data-bs-target="#trending" type="button" role="tab">
            Trending
        </button>
    </li>
</ul>

<div class="tab-content" id="authorTabsContent">
    <div class="tab-pane fade show active" id="popularity" role="tabpanel">
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Author</th>
                    <th>Total Ratings (score > 5)</th>
                    <th>Best Book</th>
                    <th>Worst Book</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($popularAuthors as $index => $author)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-bold">{{ $author->name }}</td>
                    <td>{{ $author->total_ratings }}</td>
                    <td>{{ $author->best_book ?? '-' }}</td>
                    <td>{{ $author->worst_book ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="tab-pane fade" id="rating" role="tabpanel">
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Author</th>
                    <th>Average Score</th>
                    <th>Total Votes</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($topRatedAuthors as $index => $author)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-bold">{{ $author->name }}</td>
                    <td>⭐ {{ number_format($author->avg_score, 2) }}</td>
                    <td>{{ $author->voters_count }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="tab-pane fade" id="trending" role="tabpanel">
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Author</th>
                    <th>Trending Score</th>
                    <th>Change (Last 30d vs Previous 30d)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($trendingAuthors as $index => $author)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-bold">{{ $author->name }}</td>
                    <td>{{ number_format($author->trending_score, 2) }}</td>
                    <td>
                        <span class="{{ $author->trend_change > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $author->trend_change > 0 ? '+' : '' }}{{ number_format($author->trend_change, 2) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
