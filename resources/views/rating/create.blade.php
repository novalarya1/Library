@extends('app.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark">⭐ Give Book Rating</h2>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('rating.store') }}" class="card shadow-sm p-4 border-0">
    @csrf

    <div class="mb-3">
        <label for="author_id" class="form-label fw-bold">Select Author</label>
        <select name="author_id" id="author_id" class="form-select" required>
            <option value="">Choose an author</option>
            @foreach($authors as $author)
                <option value="{{ $author->id }}">{{ $author->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="book_id" class="form-label fw-bold">Select Book</label>
        <select name="book_id" id="book_id" class="form-select" required>
            <option value="">Choose book</option>
            @foreach($books as $book)
                <option value="{{ $book->id }}" data-author="{{ $book->author_id }}">
                    {{ $book->title }}
                </option>
            @endforeach
        </select>
        <small class="text-muted">* Only books by the selected author will be valid.</small>
    </div>

    <div class="mb-3">
        <label for="score" class="form-label fw-bold">Score (1-10)</label>
        <select name="score" id="score" class="form-select" required>
            @for($i=1; $i<=10; $i++)
                <option value="{{ $i }}">{{ $i }}</option>
            @endfor
        </select>
    </div>

    <div class="mb-3">
        <label for="user_name" class="form-label fw-bold">Your Name</label>
        <input type="text" name="user_name" id="user_name" class="form-control" placeholder="Enter your name" required>
    </div>

    <div class="text-end">
        <button type="submit" class="btn btn-dark px-4">
            <i class="fa fa-paper-plane"></i> Submit Rating
        </button>
    </div>
</form>

@push('scripts')
<script>
    document.getElementById('author_id').addEventListener('change', function() {
        const authorId = this.value;
        document.querySelectorAll('#book_id option').forEach(opt => {
            if (!opt.value) return;
            opt.hidden = authorId && opt.dataset.author !== authorId;
        });
        document.getElementById('book_id').value = '';
    });
</script>
@endpush
@endsection
