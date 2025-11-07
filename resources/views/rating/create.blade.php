@extends('app.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="card-title mb-3">Rate a Book</h4>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                🎉 <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>⚠️ {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('rating.store') }}" method="POST">
            @csrf

            {{-- Select Author --}}
            <div class="mb-3">
                <label for="author_id" class="form-label fw-bold">Select Author</label>
                <select name="author_id" id="author_id" class="form-select" required>
                    <option value="">Choose author</option>
                    @foreach($authors as $author)
                        <option value="{{ $author->id }}">{{ $author->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Select Book --}}
            <div class="mb-3">
                <label for="book_id" class="form-label fw-bold">Select Book</label>
                <select id="book_id" name="book_id" class="form-select" required disabled>
                    <option value="">Select author first...</option>
                </select>
            </div>

            {{-- Select User (Simulasi tanpa login) --}}
            <div class="mb-3">
                <label for="user_id" class="form-label fw-semibold">🙋‍♂ User</label>
                <select id="user_id" name="user_id" class="form-select" required>
                    <option value="">Select User</option>
                    @for ($i = 1; $i <= 5000; $i++)
                        <option value="{{ $i }}" {{ old('user_id') == $i ? 'selected' : '' }}>
                            User {{ $i }}
                        </option>
                    @endfor
                </select>
                <div class="form-text">* Simulasi user dari 1–5000</div>
            </div>

            {{-- Rating --}}
            <div class="mb-3">
                <label for="score" class="form-label fw-bold">Rating</label>
                <select name="score" id="score" class="form-select" required>
                    <option value="">Choose rating</option>
                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Submit Rating</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const authorSelect = document.getElementById('author_id');
    const bookSelect = document.getElementById('book_id');

    authorSelect.addEventListener('change', async function () {
        const authorId = this.value;

        bookSelect.innerHTML = '<option value="">Loading books...</option>';
        bookSelect.disabled = true;

        if (!authorId) {
            bookSelect.innerHTML = '<option value="">Select author first...</option>';
            return;
        }

        try {
            const response = await fetch(`/api/author/${authorId}/books`);
            const result = await response.json();

            bookSelect.innerHTML = '';

            if (response.ok && Array.isArray(result.data) && result.data.length > 0) {
                bookSelect.innerHTML = '<option value="">Choose book</option>';
                result.data.forEach(book => {
                    const opt = document.createElement('option');
                    opt.value = book.id;
                    opt.textContent = book.title;
                    bookSelect.appendChild(opt);
                });
                bookSelect.disabled = false;
            } else {
                bookSelect.innerHTML = '<option value="">No books found for this author</option>';
            }
        } catch (error) {
            console.error('Error fetching books:', error);
            bookSelect.innerHTML = '<option value="">Failed to load books. Please try again.</option>';
        }
    });
});
</script>
@endpush
