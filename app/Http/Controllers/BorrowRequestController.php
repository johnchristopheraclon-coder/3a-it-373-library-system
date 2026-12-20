<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BorrowRequest;
use Illuminate\Http\Request;

class BorrowRequestController extends Controller
{
    public function store(Request $request, Book $book)
    {
        $user = $request->user();
        abort_unless($user->isStudent(), 403);

        $data = $request->validate([
            'note' => 'nullable|string|max:500',
        ]);

        $alreadyRequested = $user->borrowRequests()
            ->where('book_id', $book->id)
            ->active()
            ->exists();

        if ($alreadyRequested) {
            return back()->with('error', 'You already asked to borrow this book.');
        }

        if ($user->borrowRequests()->active()->count() >= BorrowRequest::MAX_ACTIVE) {
            return back()->with('error', 'You can only have ' . BorrowRequest::MAX_ACTIVE . ' requests or borrowed books at a time.');
        }

        if (! $book->isAvailable()) {
            return back()->with('error', 'This book is borrowed right now. Please try again later.');
        }

        $user->borrowRequests()->create([
            'book_id' => $book->id,
            'status'  => 'pending',
            'note'    => $data['note'] ?? null,
        ]);

        return redirect()->route('borrow.mine')
            ->with('success', "Borrow request sent for \"{$book->title}\". Once the librarian approves it, you can borrow it for " . BorrowRequest::LOAN_DAYS . " days.");
    }

    public function mine(Request $request)
    {
        abort_unless($request->user()->isStudent(), 403);

        $requests = $request->user()->borrowRequests()
            ->with('book')
            ->latest()
            ->paginate(10);

        return view('borrow.mine', compact('requests'));
    }

    public function cancel(Request $request, BorrowRequest $borrowRequest)
    {
        abort_unless($request->user()->is($borrowRequest->user), 403);

        if ($borrowRequest->status !== 'pending') {
            return back()->with('error', 'Only pending requests can be cancelled.');
        }

        $borrowRequest->update(['status' => 'cancelled']);

        return back()->with('success', 'Request cancelled.');
    }

    public function returnBook(Request $request, BorrowRequest $borrowRequest)
    {
        abort_unless($request->user()->is($borrowRequest->user), 403);

        if ($borrowRequest->status !== 'approved') {
            return back()->with('error', 'Only books you are borrowing can be returned.');
        }

        $wasLate = $borrowRequest->isOverdue();

        $borrowRequest->update([
            'status'      => 'returned',
            'returned_at' => now(),
        ]);

        $message = "You returned \"{$borrowRequest->book->title}\". Thank you!";
        if ($wasLate) {
            $message .= ' It was returned after the due date.';
        }

        return back()->with('success', $message);
    }

    public function index(Request $request)
    {
        $tabs = [
            'pending'   => 'Pending',
            'approved'  => 'Borrowed',
            'overdue'   => 'Overdue',
            'returned'  => 'Returned',
            'rejected'  => 'Rejected',
            'cancelled' => 'Cancelled',
            'all'       => 'All',
        ];

        $status = $request->query('status', 'pending');
        if (! array_key_exists($status, $tabs)) {
            $status = 'pending';
        }

        $requests = BorrowRequest::with(['user', 'book'])
            ->when($status === 'overdue', function ($query) {
                $query->where('status', 'approved')->whereDate('due_date', '<', today());
            })
            ->when(! in_array($status, ['overdue', 'all']), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'pending'  => BorrowRequest::where('status', 'pending')->count(),
            'approved' => BorrowRequest::where('status', 'approved')->count(),
            'overdue'  => BorrowRequest::where('status', 'approved')->whereDate('due_date', '<', today())->count(),
        ];

        return view('borrow.index', compact('requests', 'tabs', 'status', 'counts'));
    }

    public function approve(BorrowRequest $borrowRequest)
    {
        if ($borrowRequest->status !== 'pending') {
            return back()->with('error', 'This request is no longer pending.');
        }

        if (! $borrowRequest->book->isAvailable()) {
            return back()->with('error', "\"{$borrowRequest->book->title}\" is still borrowed by someone else. Mark it as returned first.");
        }

        $borrowRequest->update([
            'status'      => 'approved',
            'approved_at' => now(),
            'due_date'    => today()->addDays(BorrowRequest::LOAN_DAYS),
        ]);

        return back()->with('success', "Approved for " . BorrowRequest::LOAN_DAYS . " days. {$borrowRequest->user->name} must return \"{$borrowRequest->book->title}\" by {$borrowRequest->due_date->format('M d, Y')}.");
    }

    public function reject(BorrowRequest $borrowRequest)
    {
        if ($borrowRequest->status !== 'pending') {
            return back()->with('error', 'This request is no longer pending.');
        }

        $borrowRequest->update(['status' => 'rejected']);

        return back()->with('success', 'Request rejected.');
    }

    public function markReturned(BorrowRequest $borrowRequest)
    {
        if ($borrowRequest->status !== 'approved') {
            return back()->with('error', 'Only borrowed books can be marked as returned.');
        }

        $borrowRequest->update([
            'status'      => 'returned',
            'returned_at' => now(),
        ]);

        return back()->with('success', "\"{$borrowRequest->book->title}\" is returned and available again.");
    }
}