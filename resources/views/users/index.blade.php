@extends('layouts.app')
@section('title', 'Users')
@section('content')
    <h1>Users</h1>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if ($user->is(auth()->user()))
                            {{ $user->role }} (you)
                        @else
                            <form method="POST" action="{{ route('users.update', $user) }}">
                                @csrf
                                @method('PATCH')
                                <fieldset role="group">
                                    <select name="role">
                                        <option value="student" @selected($user->role === 'student')>student</option>
                                        <option value="staff" @selected($user->role === 'staff')>staff</option>
                                        <option value="admin" @selected($user->role === 'admin')>admin</option>
                                    </select>
                                    <button type="submit">Save</button>
                                </fieldset>
                            </form>
                        @endif
                    </td>
                    <td>{{ $user->created_at?->format('M d, Y') }}</td>
                    <td>
                        @unless ($user->is(auth()->user()))
                            <form method="POST" action="{{ route('users.destroy', $user) }}"
                                onsubmit="return confirm('Delete this user?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="secondary">Delete</button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $users->links('pagination::bootstrap-4') }}
@endsection