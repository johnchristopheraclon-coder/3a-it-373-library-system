<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Models\Category;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with(['category', 'activeLoan'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%");
                });
            })
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        $myActiveBookIds = $request->user()->isStudent()
            ? $request->user()->borrowRequests()->active()->pluck('book_id')->all()
            : [];

        return view('books.index', compact('books', 'myActiveBookIds'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('books.create', compact('categories'));
    }

    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }
        Book::create($data);

        return redirect()->route('books.index')
            ->with('success', 'Book added.');
    }

    public function show(Request $request, Book $book)
    {
        $book->load(['category', 'activeLoan.user']);

        $myRequest = $request->user()->isStudent()
            ? $request->user()->borrowRequests()->where('book_id', $book->id)->active()->first()
            : null;

        return view('books.show', compact('book', 'myRequest'));
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(StoreBookRequest $request, Book $book)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            unset($data['cover']);
        }
        $book->update($data);

        return redirect()->route('books.index')
            ->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')
            ->with('success', 'Book deleted.');
    }

    public function export()
    {
        $fileName = 'books-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['ID', 'Title', 'Author', 'Year', 'ISBN', 'Category', 'Added'], ',', '"', '');

            Book::with('category')->orderBy('title')->chunk(200, function ($books) use ($out) {
                foreach ($books as $book) {
                    fputcsv($out, [
                        $book->id,
                        $book->title,
                        $book->author,
                        $book->year,
                        $book->isbn,
                        $book->category->name ?? '',
                        $book->created_at?->format('Y-m-d'),
                    ], ',', '"', '');
                }
            });

            fclose($out);
        }, $fileName, ['Content-Type' => 'text/csv']);
    }
}