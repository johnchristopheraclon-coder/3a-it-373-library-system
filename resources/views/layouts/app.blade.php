<html lang="en" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Library System')</title>
    <link rel="stylesheet" href="{{ asset('css/pico.min.css') }}">
    <style>
        .alert-success { background: #d1f2dc; color: #0f5132; }
        .alert-error   { background: #f8d7da; color: #842029; }

        .badge { display: inline-block; padding: .1rem .55rem; border-radius: 999px;
                 font-size: .8rem; font-weight: 600; white-space: nowrap; }
        .badge-pending   { background: #fff3cd; color: #7a5b00; }
        .badge-approved  { background: #d1e7ff; color: #0b4a8b; }
        .badge-overdue,
        .badge-rejected  { background: #f8d7da; color: #842029; }
        .badge-returned,
        .badge-available { background: #d1f2dc; color: #0f5132; }
        .badge-cancelled,
        .badge-borrowed  { background: #e2e3e5; color: #41464b; }

        td.actions form   { display: inline; margin: 0; }
        td.actions button { padding: .25rem .7rem; font-size: .85rem; margin: 0 .2rem .2rem 0; width: auto; }
    </style>
</head>

<body>
    <nav class="container">
        <ul>
            <li><strong>Library System</strong></li>
        </ul>
        <ul>
            @auth
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li><a href="{{ route('books.index') }}">Books</a></li>

                @if (auth()->user()->isStudent())
                    <li><a href="{{ route('borrow.mine') }}">My Borrowings</a></li>
                @endif

                @if (auth()->user()->isLibraryStaff())
                    @php($pendingCount = \App\Models\BorrowRequest::where('status', 'pending')->count())
                    <li>
                        <a href="{{ route('borrow.index') }}">
                            Borrow Requests @if ($pendingCount > 0) ({{ $pendingCount }}) @endif
                        </a>
                    </li>
                @endif

                @if (auth()->user()->isAdmin())
                    <li><a href="{{ route('categories.index') }}">Categories</a></li>
                    <li><a href="{{ route('users.index') }}">Users</a></li>
                @endif
            @endauth
        </ul>
        @auth
            <span>Signed in as {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Sign out</button>
            </form>
        @else
            <a href="{{ route('login') }}">Sign in</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth

    </nav>
    <main class="container">
        @if (session('success'))
            <article role="alert" class="alert-success">{{ session('success') }}</article>
        @endif
        @if (session('error'))
            <article role="alert" class="alert-error">{{ session('error') }}</article>
        @endif
        @yield('content')
    </main>

</body>

</html>