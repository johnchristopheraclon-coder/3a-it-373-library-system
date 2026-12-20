@extends('layouts.app')
@section('title', 'Edit Category')
@section('content')
    <h1>Edit Category</h1>

    <form method="POST" action="{{ route('categories.update', $category) }}">
        @csrf
        @method('PUT')
        <label>Name
            <input type="text" name="name" value="{{ old('name', $category->name) }}"
                @error('name') aria-invalid="true" @enderror>
        </label>
        @error('name')
            <small>{{ $message }}</small>
        @enderror

        <button type="submit">Update</button>
        <a href="{{ route('categories.index') }}">Cancel</a>
    </form>
@endsection