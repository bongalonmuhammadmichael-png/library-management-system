<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_books' => Book::count(),

            'total_members' => Member::count(),

            'borrowed_books' => Borrowing::where('status', 'borrowed')
                ->count(),

            'overdue_books' => Borrowing::where('status', 'borrowed')
                ->whereDate('due_at', '<', now()->toDateString())
                ->count(),
        ];

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
        ]);
    }
}
