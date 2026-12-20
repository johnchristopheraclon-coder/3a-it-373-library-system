@extends('layouts.app')
@section('title', 'Borrow Requests')
@section('content')
    <h1>Borrow Requests</h1>

    <p>
        @foreach ($tabs as $key => $label)
            <a href="{{ route('borrow.index', ['status' => $key]) }}"
                role="button" class="{{ $key === $status ? '' : 'outline' }}">
                {{ $label }} @isset($counts[$key]) ({{ $counts[$key] }}) @endisset
            </a>
        @endforeach
    </p>

    <table>
        <thead>
            <tr>
                <th>Student</th>
                <th>Book</th>
                <th>Requested</th>
                <th>Message</th>
                <th>Status</th>
                <th>Due date</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($requests as $req)
                <tr>
                    <td>
                        {{ $req->user->name }}<br>
                        <small>{{ $req->user->email }}</small>
                    </td>
                    <td><a href="{{ route('books.show', $req->book) }}">{{ $req->book->title }}</a></td>
                    <td>{{ $req->created_at->diffForHumans() }}</td>
                    <td><small>{{ $req->note ?? '—' }}</small></td>
                    <td><span class="badge badge-{{ $req->statusClass() }}">{{ $req->statusLabel() }}</span></td>
                    <td>{{ $req->due_date?->format('M d, Y') ?? '—' }}</td>
                    <td class="actions">
                        @if ($req->status === 'pending')
                            <form method="POST" action="{{ route('borrow.approve', $req) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('borrow.reject', $req) }}"
                                onsubmit="return confirm('Reject this request?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="secondary">Reject</button>
                            </form>
                        @elseif ($req->status === 'approved')
                            <form method="POST" action="{{ route('borrow.return', $req) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit">Mark Returned</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No requests here.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $requests->links('pagination::bootstrap-4') }}
@endsection