@extends('layouts.app')
@section('title', 'My Borrowings')
@section('content')
    <h1>My Borrowings</h1>
    <p><small>
        You can have up to {{ \App\Models\BorrowRequest::MAX_ACTIVE }} requests or borrowed books at a time.
        Each loan lasts {{ \App\Models\BorrowRequest::LOAN_DAYS }} days.
    </small></p>

    <table>
        <thead>
            <tr>
                <th>Book</th>
                <th>Requested</th>
                <th>Status</th>
                <th>Due date</th>
                <th>Returned</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($requests as $req)
                <tr>
                    <td><a href="{{ route('books.show', $req->book) }}">{{ $req->book->title }}</a></td>
                    <td>{{ $req->created_at->format('M d, Y') }}</td>
                    <td><span class="badge badge-{{ $req->statusClass() }}">{{ $req->statusLabel() }}</span></td>
                    <td>{{ $req->due_date?->format('M d, Y') ?? '—' }}</td>
                    <td>{{ $req->returned_at?->format('M d, Y') ?? '—' }}</td>
                    <td class="actions">
                        @if ($req->status === 'pending')
                            <form method="POST" action="{{ route('borrow.cancel', $req) }}"
                                onsubmit="return confirm('Cancel this request?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="secondary">Cancel</button>
                            </form>
                        @elseif ($req->status === 'approved')
                            <form method="POST" action="{{ route('borrow.student-return', $req) }}"
                                onsubmit="return confirm('Return this book?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit">Return Book</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        You haven't requested any books yet.
                        <a href="{{ route('books.index') }}">Browse books</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $requests->links('pagination::bootstrap-4') }}
@endsection