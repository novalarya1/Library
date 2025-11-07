@extends('app.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">📚 Book List</h2>
    </div>

    <form method="GET" action="{{ route('books.index') }}" class="row g-3 mb-4">
        <div class="col-md-3">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                placeholder="Search book or author...">
        </div>

        <div class="col-md-2">
            <select name="author" class="form-select">
                <option value="">All Authors</option>
                @foreach ($authors as $author)
                    <option value="{{ $author->id }}" {{ request('author') == $author->id ? 'selected' : '' }}>
                        {{ $author->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select name="category" class="form-select">
                <option value="">All Categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Availability Status -->
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Store Location -->
        <div class="col-md-2">
            <select name="location" class="form-select">
                <option value="">All Locations</option>
                @foreach($locations as $loc)
                    <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>
                        {{ $loc }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-1 text-end">
            <button type="submit" class="btn btn-dark px-3">
                <i class="fa fa-search"></i>
            </button>
        </div>
    </form>

    @if ($books->count())
        <div class="row g-4">
            @foreach ($books as $book)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $book->title }}</h5>
                            <p class="card-text text-muted mb-1">
                                ✍️ Author: {{ $book->author->name ?? 'Unknown' }}
                            </p>
                            <p class="card-text text-muted mb-1">
                                🏷️ Category: {{ $book->category->name ?? 'Uncategorized' }}
                            </p>
                            <p class="card-text text-muted mb-1">
                                📅 Year: {{ $book->published_year }}
                            </p>
                            <p class="card-text mb-2">
                                💰 <strong>${{ number_format($book->price, 2) }}</strong>
                            </p>
                            <p class="text-warning mb-0">
                                ⭐ {{ number_format($book->ratings_avg_score ?? 0, 1) }} / 10  
                                <small class="text-muted">({{ $book->ratings_count }} votes)</small>

                                @if($book->trend === 'up')
                                    <span class="text-success">↑ Trending</span>
                                @elseif($book->trend === 'down')
                                    <span class="text-danger">↓ Falling</span>
                                @else
                                    <span class="text-secondary">→ Stable</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $books->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="alert alert-warning text-center">
            No books found for your filter.
        </div>
    @endif
@endsection
