<?php

namespace App\Http\Controllers;

use App\Models\Shelf;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ShelfController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $shelves = Shelf::withCount('books')
        ->orderBy('shelf_code')
        ->get();

        return Inertia::render('Admin/Shelves/Index', [
            'shelves' => $shelves,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Admin/Shelves/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'shelf_code' => ['required', 'string', 'max:255', 'unique:shelves,shelf_code'],
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        Shelf::create($validated);

        return redirect()
            ->route('admin.shelves.index')
            ->with('success', 'Shelf created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Shelf $shelf)
    {
        return Inertia::render('Admin/Shelves/Edit', [
            'shelf' => $shelf,
        ]);
    }


    /**
     *
     * Update the specified resource in storage.
     */
    public function update(Request $request, Shelf $shelf)
    {
        $validated = $request->validate([
            'shelf_code' => [
                'required',
                'string',
                'max:255',
                'unique:shelves,shelf_code,' . $shelf->id,
            ],
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $shelf->update($validated);

        return redirect()
            ->route('admin.shelves.index')
            ->with('success', 'Shelf updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Shelf $shelf)
    {
        if ($shelf->books()->exists()) {
            return redirect()
                ->route('admin.shelves.index')
                ->with('error', 'This shelf cannot be deleted because it is being used by one or more books.');
        }

        $shelf->delete();

        return redirect()
            ->route('admin.shelves.index')
            ->with('success', 'Shelf deleted successfully.');
    }
}
