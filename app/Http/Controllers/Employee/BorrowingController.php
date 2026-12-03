<?php

namespace App\Http\Controllers\Employee;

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
            ->where('status', 'borrowed')
            ->orderBy('due_at')
            ->get();

        return Inertia::render('Employee/Borrowings/Index', [
            'borrowings' => $borrowings,
        ]);
    }

    public function create()
    {
        $members = Member::where('is_active', true)
            ->orderBy('full_name')
            ->get();

        $books = Book::with(['author', 'category', 'shelf'])
            ->where('available_copies', '>', 0)
            ->orderBy('title')
            ->get();

        return Inertia::render('Employee/Borrowings/Create', [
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
            ->route('dashboard')
            ->with('success', 'Book borrowed successfully.');
    }


    public function returnBook(Borrowing $borrowing)
    {
        DB::transaction(function () use ($borrowing) {

            $borrowing->load('book');

            if ($borrowing->status === 'returned') {
                abort(422, 'This book has already been returned.');
            }

            $book = Book::lockForUpdate()->findOrFail($borrowing->book_id);

            $borrowing->update([
                'returned_at' => now()->toDateString(),
                'status' => 'returned',
            ]);

            $book->increment('available_copies');
        });

        return redirect()
            ->route('employee.borrowings.index')
            ->with('success', 'Book returned successfully.');
    }
}