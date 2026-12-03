<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['member', 'book'])
            ->orderByDesc('borrowed_at')
            ->get();

        foreach ($borrowings as $borrowing) {
            if (
                $borrowing->status === 'borrowed' &&
                $borrowing->due_at < now()->toDateString()
            ) {
                $borrowing->status = 'overdue';
            }
        }

        return Inertia::render('Admin/Borrowings/Index', [
            'borrowings' => $borrowings,
        ]);
    }

    public function create()
    {
        $members = Member::where('is_active', true)
            ->orderBy('full_name')
            ->get();

        $books = Book::where('available_copies', '>', 0)
            ->orderBy('title')
            ->get();

        return Inertia::render('Admin/Borrowings/Create', [
            'members' => $members,
            'books' => $books,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'book_id' => ['required', 'exists:books,id'],
            'borrowed_at' => ['required', 'date'],
            'due_at' => ['required', 'date', 'after_or_equal:borrowed_at'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            $book = Book::lockForUpdate()->findOrFail($validated['book_id']);

            if ($book->available_copies <= 0) {
                abort(422, 'This book is not currently available.');
            }

            Borrowing::create([
                'member_id' => $validated['member_id'],
                'book_id' => $validated['book_id'],
                'borrowed_at' => $validated['borrowed_at'],
                'due_at' => $validated['due_at'],
                'status' => 'borrowed',
                'notes' => $validated['notes'] ?? null,
            ]);

            $book->decrement('available_copies');
        });

        return redirect()
            ->route('admin.borrowings.index')
            ->with('success', 'Book borrowed successfully.');
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['member', 'book']);

        return Inertia::render('Admin/Borrowings/Show', [
            'borrowing' => $borrowing,
        ]);
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return redirect()
                ->route('admin.borrowings.index')
                ->with('error', 'This book has already been returned.');
        }

        DB::transaction(function () use ($borrowing) {
            $book = Book::lockForUpdate()->findOrFail($borrowing->book_id);

            $borrowing->update([
                'returned_at' => now()->toDateString(),
                'status' => 'returned',
            ]);

            $book->increment('available_copies');
        });

        return redirect()
            ->route('admin.borrowings.index')
            ->with('success', 'Book returned successfully.');
    }

    public function destroy(Borrowing $borrowing)
    {
        $borrowing->delete();

        return redirect()
            ->route('admin.borrowings.index')
            ->with('success', 'Borrowing record deleted successfully.');
    }
}