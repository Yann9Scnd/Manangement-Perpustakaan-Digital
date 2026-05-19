<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

// Redirect halaman utama ke daftar buku
Route::get('/', function () {
    return redirect()->route('books.index');
});

// Route dashboard
Route::get('/dashboard', function () {
    $totalBooks     = \App\Models\Book::count();
    $latestBooks    = \App\Models\Book::latest()->take(5)->get();
    $categories     = \App\Models\Book::distinct()->pluck('category');
    $totalCategory  = $categories->count();

    return view('dashboard', compact('totalBooks', 'latestBooks', 'categories', 'totalCategory'));
})->name('dashboard');

// Resource route otomatis membuat 7 route CRUD
Route::resource('books', BookController::class);

/*
 * Route yang dihasilkan oleh Route::resource:
 * GET    /books           → index()   → books.index
 * GET    /books/create    → create()  → books.create
 * POST   /books           → store()   → books.store
 * GET    /books/{book}    → show()    → books.show
 * GET    /books/{book}/edit → edit()  → books.edit
 * PUT    /books/{book}    → update()  → books.update
 * DELETE /books/{book}    → destroy() → books.destroy
 */
