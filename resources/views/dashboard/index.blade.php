@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <h1>Dashboard</h1>
    <p>Welcome back, <strong>{{ auth()->user()->name }}</strong></p>

    <div class="grid">
        <article>
            <header>Total books</header>
            <h2>{{ $stats['books'] }}</h2>
        </article>
        <article>
            <header>Categories</header>
            <h2>{{ $stats['categories'] }}</h2>
        </article>
        <article>
            <header>Added this month</header>
            <h2>{{ $stats['newThisMonth'] }}</h2>
        </article>
        @if (auth()->user()->isAdmin())
            <article>
                <header>Users</header>
                <h2>{{ $stats['users'] }}</h2>
                <small>{{ $stats['admins'] }} admin(s), {{ $stats['students'] }} student(s)</small>
            </article>
        @endif
    </div>

    <div class="grid">
        <article>
            <header>Pending requests</header>
            <h2>{{ $stats['pending'] }}</h2>
            <a href="{{ route('borrow.index', ['status' => 'pending']) }}">Review →</a>
        </article>
        <article>
            <header>Borrowed now</header>
            <h2>{{ $stats['borrowed'] }}</h2>
            <a href="{{ route('borrow.index', ['status' => 'approved']) }}">View →</a>
        </article>
        <article>
            <header>Overdue</header>
            <h2>{{ $stats['overdue'] }}</h2>
            <a href="{{ route('borrow.index', ['status' => 'overdue']) }}">View →</a>
        </article>
    </div>

    <p>
        <a href="{{ route('books.create') }}" role="button">Add Book</a>
        <a href="{{ route('borrow.index') }}" role="button">Borrow Requests</a>
        <a href="{{ route('books.index') }}" role="button" class="secondary">View All Books</a>
        <a href="{{ route('books.export') }}" role="button" class="secondary">Export CSV</a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('categories.index') }}" role="button" class="contrast">Manage Categories</a>
            <a href="{{ route('users.index') }}" role="button" class="contrast">Manage Users</a>
        @endif
    </p>

    <div class="grid">
        <article>
            <header><strong>Books per category</strong></header>
            @forelse ($categories as $category)
                <div>
                    {{ $category->name }} <small>({{ $category->books_count }})</small>
                    <progress value="{{ $category->books_count }}" max="{{ max($stats['books'], 1) }}"></progress>
                </div>
            @empty
                <p>No categories yet.</p>
            @endforelse
        </article>

        <article>
            <header><strong>Needs attention</strong></header>
            <ul>
                <li>{{ $stats['noCategory'] }} book(s) without a category</li>
                <li>{{ $stats['noCover'] }} book(s) without a cover</li>
                <li>{{ $stats['noIsbn'] }} book(s) without an ISBN</li>
            </ul>
        </article>
    </div>

    <article>
        <header><strong>Recently added</strong></header>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Added</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentBooks as $book)
                    <tr>
                        <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category->name ?? '—' }}</td>
                        <td>{{ $book->created_at?->diffForHumans() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No books yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </article>
@endsection