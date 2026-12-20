@extends('layouts.app')
@section('title', 'Books')
@section('content')
    <h1>Books</h1>

    @if (auth()->user()->isLibraryStaff())
        <a href="{{ route('books.create') }}" role="button">Add Book</a>
        <a href="{{ route('books.export') }}" role="button" class="secondary">Export CSV</a>
    @else
        <p>
            Find a book and click <strong>Borrow Book</strong>. Once the librarian approves it,
            you can keep the book for <strong>{{ \App\Models\BorrowRequest::LOAN_DAYS }} days</strong>.
        </p>
        <a href="{{ route('borrow.mine') }}" role="button" class="secondary">My Borrowings</a>
    @endif

    <form method="GET" action="{{ route('books.index') }}">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title, author or ISBN">
        <button type="submit">Search</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Cover</th>
                <th>Title</th>
                <th>Author</th>
                <th>Year</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td>
                        @if ($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" width="60">
                        @endif
                    </td>
                    <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->year }}</td>
                    <td>
                        @if ($book->isAvailable())
                            <span class="badge badge-available">Available</span>
                        @else
                            <span class="badge badge-borrowed">Borrowed</span>
                        @endif
                    </td>
                    <td class="actions">
                        @if (auth()->user()->isStudent())
                            @if (in_array($book->id, $myActiveBookIds))
                                <a href="{{ route('borrow.mine') }}">Already requested</a>
                            @elseif ($book->isAvailable())
                                <form method="POST" action="{{ route('borrow.store', $book) }}">
                                    @csrf
                                    <button type="submit">Borrow Book</button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('books.edit', $book) }}">Edit</a>
                            @if (auth()->user()->isAdmin())
                                <form method="POST" action="{{ route('books.destroy', $book) }}"
                                    onsubmit="return confirm('Delete this book?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="secondary">Delete</button>
                                </form>
                            @endif
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No books found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $books->links('pagination::bootstrap-4') }}
@endsection