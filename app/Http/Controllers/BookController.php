<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Shelf;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');
        $shelfId = $request->input('shelf_id');
        $shelves = Shelf::orderBy('shelf_code')->get();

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
            ->when($categoryId, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($shelfId, function ($query, $shelfId) {
                $query->where('shelf_id', $shelfId);
            })
            ->orderBy('title')
            ->get();

        $categories = Category::orderBy('name')->get();

        return Inertia::render('Admin/Books/Index', [
            'books' => $books,
            'categories' => $categories,
            'shelves' => $shelves,
            'filters' => [
                'search' => $request->search,
                'category_id' => $request->category_id,
                'shelf_id' => $request->shelf_id,
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        $authors = Author::orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $shelves = Shelf::orderBy('shelf_code')->get();

        return Inertia::render('Admin/Books/Create', [
            'categories' => $categories,
            'authors' => $authors,
            'shelves' => $shelves,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'author_id' => ['nullable', 'exists:authors,id'],
            'shelf_id' => ['nullable', 'exists:shelves,id'],
            'title' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:50', 'unique:books,isbn'],
            'description' => ['nullable', 'string'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'publication_year' => ['nullable', 'integer', 'min:1000', 'max:2100'],
            'total_copies' => ['required', 'integer', 'min:1'],
            'available_copies' => ['required', 'integer', 'min:0', 'lte:total_copies'],
        ]);

        Book::create($validated);

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Book created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        $book->load(['category', 'author', 'shelf']);

        return Inertia::render('Admin/Books/Show', [
            'book' => $book,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();

        $authors = Author::orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $shelves = Shelf::orderBy('shelf_code')->get();

        return Inertia::render('Admin/Books/Edit', [
            'book' => $book,
            'categories' => $categories,
            'authors' => $authors,
            'shelves' => $shelves,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'author_id' => ['nullable', 'exists:authors,id'],
            'title' => ['required', 'string', 'max:255'],
            'shelf_id' => ['nullable', 'exists:shelves,id'],
            'isbn' => [
                'nullable',
                'string',
                'max:50',
                'unique:books,isbn,' . $book->id,
            ],
            'description' => ['nullable', 'string'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'publication_year' => [
                'nullable',
                'integer',
                'min:1000',
                'max:2100',
            ],
            'total_copies' => [
                'required',
                'integer',
                'min:1',
            ],
            'available_copies' => [
                'required',
                'integer',
                'min:0',
                'lte:total_copies',
            ],
        ]);

        $book->update($validated);

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Book updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Book deleted successfully.');
    }
}
