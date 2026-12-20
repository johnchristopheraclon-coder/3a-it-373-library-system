@extends('layouts.app')
@section('title', $book->title)
@section('content')
    <h1>{{ $book->title }}</h1>
    @if ($book->cover)
        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" width="120">
    @endif

    <p>By {{ $book->author }}{{ $book->year ? ', ' . $book->year : '' }}</p>
    <p><strong>Category:</strong> {{ $book->category->name ?? 'None' }}</p>
    @if ($book->isbn)
        <p><strong>ISBN:</strong> {{ $book->isbn }}</p>
    @endif
    @if ($book->description)
        <p>{!! nl2br(e($book->description)) !!}</p>
    @endif

    <p>
        <strong>Status:</strong>
        @if ($book->isAvailable())
            <span class="badge badge-available">Available</span>
        @else
            <span class="badge badge-borrowed">Borrowed</span>
            @if (auth()->user()->isLibraryStaff())
                by {{ $book->activeLoan->user->name }},
                due {{ $book->activeLoan->due_date?->format('M d, Y') }}
            @endif
        @endif
    </p>

    @if (auth()->user()->isStudent())
        @if ($myRequest)
            <p>
                Your request:
                <span class="badge badge-{{ $myRequest->statusClass() }}">{{ $myRequest->statusLabel() }}</span>
                @if ($myRequest->due_date)
                    — return by <strong>{{ $myRequest->due_date->format('M d, Y') }}</strong>
                @endif
                — <a href="{{ route('borrow.mine') }}">see My Borrowings</a>
            </p>
            @if ($myRequest->status === 'approved')
                <form method="POST" action="{{ route('borrow.student-return', $myRequest) }}"
                    onsubmit="return confirm('Return this book?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit">Return Book</button>
                </form>
            @endif
        @elseif ($book->isAvailable())
            <article>
                <header><strong>Borrow this book</strong></header>
                <p>
                    Loan period: <strong>{{ \App\Models\BorrowRequest::LOAN_DAYS }} days</strong>.
                    The librarian has to approve your request first. The {{ \App\Models\BorrowRequest::LOAN_DAYS }} days
                    start on the day it is approved.
                </p>
                <form method="POST" action="{{ route('borrow.store', $book) }}">
                    @csrf
                    <label>Message to the librarian (optional)
                        <textarea name="note" rows="2" placeholder="e.g. I need this for my research paper"
                            @error('note') aria-invalid="true" @enderror>{{ old('note') }}</textarea>
                    </label>
                    @error('note')
                        <small>{{ $message }}</small>
                    @enderror
                    <button type="submit">Borrow Book</button>
                </form>
            </article>
        @else
            <p>This book is borrowed right now. Please check again later.</p>
        @endif
    @else
        <a href="{{ route('books.edit', $book) }}">Edit this book</a>
    @endif

    <p><a href="{{ route('books.index') }}">← Back to books</a></p>
@endsection