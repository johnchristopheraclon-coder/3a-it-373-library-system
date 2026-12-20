<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BorrowRequest;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isStudent()) {
            return $this->studentDashboard($user);
        }

        $stats = [
            'books'        => Book::count(),
            'categories'   => Category::count(),
            'newThisMonth' => Book::where('created_at', '>=', now()->startOfMonth())->count(),
            'noCategory'   => Book::whereNull('category_id')->count(),
            'noCover'      => Book::whereNull('cover')->count(),
            'noIsbn'       => Book::whereNull('isbn')->count(),
            'users'        => User::count(),
            'admins'       => User::where('role', 'admin')->count(),
            'students'     => User::where('role', 'student')->count(),
            'pending'      => BorrowRequest::where('status', 'pending')->count(),
            'borrowed'     => BorrowRequest::where('status', 'approved')->count(),
            'overdue'      => BorrowRequest::where('status', 'approved')->whereDate('due_date', '<', today())->count(),
        ];

        $categories = Category::withCount('books')
            ->orderByDesc('books_count')
            ->take(8)
            ->get();

        $recentBooks = Book::with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact('stats', 'categories', 'recentBooks'));
    }

    private function studentDashboard(User $user)
    {
        $stats = [
            'pending'   => $user->borrowRequests()->where('status', 'pending')->count(),
            'borrowed'  => $user->borrowRequests()->where('status', 'approved')->count(),
            'overdue'   => $user->borrowRequests()->where('status', 'approved')->whereDate('due_date', '<', today())->count(),
            'available' => Book::whereDoesntHave('activeLoan')->count(),
        ];

        $loans = $user->borrowRequests()
            ->with('book')
            ->where('status', 'approved')
            ->orderBy('due_date')
            ->get();

        return view('dashboard.student', compact('stats', 'loans'));
    }
}