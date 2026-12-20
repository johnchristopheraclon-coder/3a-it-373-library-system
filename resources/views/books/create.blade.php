@extends('layouts.app')
@section('content')
    <h1>Add a Book</h1>
    <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data">
        @csrf
        <label>Cover photo</label>
        <input type="file" name="cover" accept="image/*">
        @error('cover')
            <span>{{ $message }}</span>
        @enderror

        <label>Title
            <input type="text" name="title" value="{{ old('title') }}" @error('title') aria-invalid="true" @enderror>
        </label>
        @error('title')
            <small>{{ $message }}</small>
        @enderror

        <label>Author
            <input type="text" name="author" value="{{ old('author') }}" @error('author') aria-invalid="true" @enderror>
        </label>
        @error('author')
            <small>{{ $message }}</small>
        @enderror

        <label>ISBN
            <input type="text" name="isbn" value="{{ old('isbn') }}" placeholder="e.g. 978-0-13-468599-1"
                @error('isbn') aria-invalid="true" @enderror>
        </label>
        @error('isbn')
            <small>{{ $message }}</small>
        @enderror

        <label>Year
            <input type="text" name="year" value="{{ old('year') }}" @error('year') aria-invalid="true" @enderror>
        </label>
        @error('year')
            <small>{{ $message }}</small>
        @enderror

        <label>Category
            <select name="category_id">
                <option value="">-- Choose a category --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </label>
        @error('category_id')
            <small>{{ $message }}</small>
        @enderror

        <label>Description
            <textarea name="description" rows="4" @error('description') aria-invalid="true" @enderror>{{ old('description') }}</textarea>
        </label>
        @error('description')
            <small>{{ $message }}</small>
        @enderror

        <button type="submit">Save</button>
    </form>
@endsection
