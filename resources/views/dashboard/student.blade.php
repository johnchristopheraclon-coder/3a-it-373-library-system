@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <h1>Dashboard</h1>
    <p>Welcome back, <strong>{{ auth()->user()->name }}</strong></p>

    <div class="grid">
        <article>
            <header>Waiting for approval</header>
            <h2>{{ $stats['pending'] }}</h2>
        </article>
        <article>
            <header>Borrowed now</header>
            <h2>{{ $stats['borrowed'] }}</h2>
        </article>
        <article>
            <header>Overdue</header>
            <h2>{{ $stats['overdue'] }}</h2>
        </article>
        <article>
            <header>Books available</header>
            <h2>{{ $stats['available'] }}</h2>
        </article>
    </div>

    <p>
        <a href="{{ route('books.index') }}" role="button">Borrow a Book</a>
        <a href="{{ route('borrow.mine') }}" role="button" class="secondary">My Borrowings</a>
    </p>

    @if ($stats['overdue'] > 0)
        <article role="alert" class="alert-error">
            You have {{ $stats['overdue'] }} overdue book(s). Please return them to the library as soon as possible.
        </article>
    @endif

    <article>
        <header><strong>Books I'm borrowing</strong></header>
        <table>
            <thead>
                <tr>
                    <th>Book</th>
                    <th>Approved on</th>
                    <th>Return by</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $loan)
                    <tr>
                        <td><a href="{{ route('books.show', $loan->book) }}">{{ $loan->book->title }}</a></td>
                        <td>{{ $loan->approved_at?->format('M d, Y') }}</td>
                        <td>{{ $loan->due_date?->format('M d, Y') }}</td>
                        <td><span class="badge badge-{{ $loan->statusClass() }}">{{ $loan->statusLabel() }}</span></td>
                        <td class="actions">
                            <form method="POST" action="{{ route('borrow.student-return', $loan) }}"
                                onsubmit="return confirm('Return this book?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit">Return Book</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            You're not borrowing any books right now.
                            <a href="{{ route('books.index') }}">Borrow a book</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </article>

    <p><small>
        Loan period: {{ \App\Models\BorrowRequest::LOAN_DAYS }} days from the day the librarian approves your request.
        You can have up to {{ \App\Models\BorrowRequest::MAX_ACTIVE }} requests or borrowed books at a time.
    </small></p>
@endsection