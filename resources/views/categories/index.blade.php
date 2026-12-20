@extends('layouts.app')
@section('title', 'Categories')
@section('content')
    <h1>Categories</h1>

    <form method="POST" action="{{ route('categories.store') }}">
        @csrf
        <fieldset role="group">
            <input type="text" name="name" value="{{ old('name') }}" placeholder="New category name"
                @error('name') aria-invalid="true" @enderror>
            <button type="submit">Add</button>
        </fieldset>
        @error('name')
            <small>{{ $message }}</small>
        @enderror
    </form>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Books</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->books_count }}</td>
                    <td>
                        <a href="{{ route('categories.edit', $category) }}">Edit</a>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}"
                            onsubmit="return confirm('Delete this category? Its books will have no category.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="secondary">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No categories yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection