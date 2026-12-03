<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $books = Book::with(['category', 'author', 'shelf'])
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%")
                        ->orWhere('publisher', 'like', "%{$search}%")
                        ->orWhereHas('shelf', function ($query) use ($search) {
                            $query->where('shelf_code', 'like', "%{$search}%")
                                ->orWhere('name', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('title')
            ->get();

        return Inertia::render('Employee/Books/Index', [
            'books' => $books,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function show(Book $book)
    {
        $book->load(['category', 'author', 'shelf']);

        return Inertia::render('Employee/Books/Show', [
            'book' => $book,
        ]);
    }
}