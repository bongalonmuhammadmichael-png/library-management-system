<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\ShelfController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\BorrowingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Employee\BookController as EmployeeBookController;
use App\Http\Controllers\Employee\BorrowingController as EmployeeBorrowingController;
use Illuminate\Support\Facades\Route;


Route::inertia('/', 'Welcome')->name('home');

Route::inertia('/dashboard', 'Dashboard')
    ->middleware('auth')
    ->name('dashboard');

Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.dashboard');

Route::get('/admin/categories', [CategoryController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.categories.index');

Route::get('/admin/categories/create', [CategoryController::class, 'create'])
    ->middleware(['auth', 'admin'])
    ->name('admin.categories.create');

Route::get('/admin/categories/{category}/edit', [CategoryController::class, 'edit'])
    ->middleware(['auth', 'admin'])
    ->name('admin.categories.edit');

Route::put('/admin/categories/{category}', [CategoryController::class, 'update'])
    ->middleware(['auth', 'admin'])
    ->name('admin.categories.update');

Route::delete('/admin/categories/{category}', [CategoryController::class, 'destroy'])
    ->middleware(['auth', 'admin'])
    ->name('admin.categories.destroy');

Route::post('/admin/categories', [CategoryController::class, 'store'])
    ->middleware(['auth', 'admin'])
    ->name('admin.categories.store');


Route::get('/admin/books', [BookController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.books.index');

Route::get('/admin/books/create', [BookController::class, 'create'])
    ->middleware(['auth', 'admin'])
    ->name('admin.books.create');

Route::post('/admin/books', [BookController::class, 'store'])
    ->middleware(['auth', 'admin'])
    ->name('admin.books.store');

Route::get('/admin/books/{book}/edit', [BookController::class, 'edit'])
    ->middleware(['auth', 'admin'])
    ->name('admin.books.edit');

Route::put('/admin/books/{book}', [BookController::class, 'update'])
    ->middleware(['auth', 'admin'])
    ->name('admin.books.update');

Route::delete('/admin/books/{book}', [BookController::class, 'destroy'])
    ->middleware(['auth', 'admin'])
    ->name('admin.books.destroy');

Route::get('/admin/books/{book}', [BookController::class, 'show'])
    ->middleware(['auth', 'admin'])
    ->name('admin.books.show');

Route::get('/admin/authors', [AuthorController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.authors.index');

Route::get('/admin/authors/create', [AuthorController::class, 'create'])
    ->middleware(['auth', 'admin'])
    ->name('admin.authors.create');

Route::post('/admin/authors', [AuthorController::class, 'store'])
    ->middleware(['auth', 'admin'])
    ->name('admin.authors.store');

Route::get('/admin/authors/{author}/edit', [AuthorController::class, 'edit'])
    ->middleware(['auth', 'admin'])
    ->name('admin.authors.edit');

Route::put('/admin/authors/{author}', [AuthorController::class, 'update'])
    ->middleware(['auth', 'admin'])
    ->name('admin.authors.update');

Route::delete('/admin/authors/{author}', [AuthorController::class, 'destroy'])
    ->middleware(['auth', 'admin'])
    ->name('admin.authors.destroy');


// Shelf Management

Route::get('/admin/shelves', [ShelfController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.shelves.index');

Route::get('/admin/shelves/create', [ShelfController::class, 'create'])
    ->middleware(['auth', 'admin'])
    ->name('admin.shelves.create');

Route::post('/admin/shelves', [ShelfController::class, 'store'])
    ->middleware(['auth', 'admin'])
    ->name('admin.shelves.store');

Route::get('/admin/shelves/{shelf}/edit', [ShelfController::class, 'edit'])
    ->middleware(['auth', 'admin'])
    ->name('admin.shelves.edit');

Route::put('/admin/shelves/{shelf}', [ShelfController::class, 'update'])
    ->middleware(['auth', 'admin'])
    ->name('admin.shelves.update');

Route::delete('/admin/shelves/{shelf}', [ShelfController::class, 'destroy'])
    ->middleware(['auth', 'admin'])
    ->name('admin.shelves.destroy');


// Member Management

Route::get('/admin/members', [MemberController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.members.index');

Route::get('/admin/members/create', [MemberController::class, 'create'])
    ->middleware(['auth', 'admin'])
    ->name('admin.members.create');

Route::post('/admin/members', [MemberController::class, 'store'])
    ->middleware(['auth', 'admin'])
    ->name('admin.members.store');

Route::get('/admin/members/{member}/edit', [MemberController::class, 'edit'])
    ->middleware(['auth', 'admin'])
    ->name('admin.members.edit');

Route::put('/admin/members/{member}', [MemberController::class, 'update'])
    ->middleware(['auth', 'admin'])
    ->name('admin.members.update');

Route::delete('/admin/members/{member}', [MemberController::class, 'destroy'])
    ->middleware(['auth', 'admin'])
    ->name('admin.members.destroy');

Route::get('/admin/members/{member}', [MemberController::class, 'show'])
    ->middleware(['auth', 'admin'])
    ->name('admin.members.show');


// Borrowing Management

Route::get('/admin/borrowings', [BorrowingController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.borrowings.index');

Route::get('/admin/borrowings/create', [BorrowingController::class, 'create'])
    ->middleware(['auth', 'admin'])
    ->name('admin.borrowings.create');

Route::post('/admin/borrowings', [BorrowingController::class, 'store'])
    ->middleware(['auth', 'admin'])
    ->name('admin.borrowings.store');

Route::put('/admin/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])
    ->middleware(['auth', 'admin'])
    ->name('admin.borrowings.return');

Route::get('/admin/borrowings/{borrowing}', [BorrowingController::class, 'show'])
    ->middleware(['auth', 'admin'])
    ->name('admin.borrowings.show');

Route::delete('/admin/borrowings/{borrowing}', [BorrowingController::class, 'destroy'])
    ->middleware(['auth', 'admin'])
    ->name('admin.borrowings.destroy');


// Employee Management

Route::get('/admin/employees', [EmployeeController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.employees.index');

Route::put('/admin/employees/{user}', [EmployeeController::class, 'update'])
    ->middleware(['auth', 'admin'])
    ->name('admin.employees.update');

Route::delete('/admin/employees/{user}', [EmployeeController::class, 'destroy'])
    ->middleware(['auth', 'admin'])
    ->name('admin.employees.destroy');


Route::get('/employee/books', [EmployeeBookController::class, 'index'])
    ->middleware('auth')
    ->name('employee.books.index');

Route::get('/employee/books/{book}', [EmployeeBookController::class, 'show'])
    ->middleware('auth')
    ->name('employee.books.show');

Route::get('/employee/borrowings/create', [EmployeeBorrowingController::class, 'create'])
    ->middleware('auth')
    ->name('employee.borrowings.create');

Route::post('/employee/borrowings', [EmployeeBorrowingController::class, 'store'])
    ->middleware('auth')
    ->name('employee.borrowings.store');

// Employee Return Routes

Route::get('/employee/borrowings', [EmployeeBorrowingController::class, 'index'])
    ->middleware('auth')
    ->name('employee.borrowings.index');

Route::put('/employee/borrowings/{borrowing}/return', [EmployeeBorrowingController::class, 'returnBook'])
    ->middleware('auth')
    ->name('employee.borrowings.return');