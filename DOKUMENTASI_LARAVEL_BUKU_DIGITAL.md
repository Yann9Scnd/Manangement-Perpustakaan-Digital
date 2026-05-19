# Sistem Manajemen Data Buku Digital
## Dokumentasi Lengkap Tugas Praktikum Laravel

---

## DAFTAR ISI

1. [Struktur Folder Project](#1-struktur-folder-project)
2. [Cara Install Project](#2-cara-install-project)
3. [Migration Database](#3-migration-database)
4. [Model Book](#4-model-book)
5. [Controller BookController](#5-controller-bookcontroller)
6. [Routes](#6-routes)
7. [Layout Utama (app.blade.php)](#7-layout-utama)
8. [Dashboard (dashboard.blade.php)](#8-dashboard)
9. [Daftar Buku (books/index.blade.php)](#9-daftar-buku)
10. [Tambah Buku (books/create.blade.php)](#10-tambah-buku)
11. [Edit Buku (books/edit.blade.php)](#11-edit-buku)
12. [Detail Buku (books/show.blade.php)](#12-detail-buku)
13. [Penjelasan Alur MVC](#13-penjelasan-alur-mvc)
14. [Best Practice Laravel](#14-best-practice-laravel)

---

## 1. STRUKTUR FOLDER PROJECT

```
sistem-buku-digital/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── BookController.php        ← Controller utama CRUD
│   │
│   └── Models/
│       └── Book.php                      ← Model Eloquent ORM
│
├── database/
│   └── migrations/
│       └── xxxx_create_books_table.php   ← Struktur tabel database
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php             ← Template utama (sidebar + navbar)
│       │
│       ├── dashboard.blade.php           ← Halaman dashboard
│       │
│       └── books/
│           ├── index.blade.php           ← Daftar buku + search + pagination
│           ├── create.blade.php          ← Form tambah buku
│           ├── edit.blade.php            ← Form edit buku
│           └── show.blade.php            ← Detail buku
│
├── routes/
│   └── web.php                           ← Definisi routing
│
├── storage/
│   └── app/
│       └── public/
│           └── books/                    ← Penyimpanan cover buku
│
└── public/
    └── storage/                          ← Symlink ke storage/app/public
```

---

## 2. CARA INSTALL PROJECT

### Langkah-langkah instalasi:

```bash
# 1. Buat project Laravel baru
composer create-project laravel/laravel sistem-buku-digital

# 2. Masuk ke folder project
cd sistem-buku-digital

# 3. Salin file .env
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Konfigurasi database di file .env
# Buka .env dan sesuaikan:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_buku_digital
DB_USERNAME=root
DB_PASSWORD=

# 6. Buat database di MySQL (via phpMyAdmin atau terminal)
# CREATE DATABASE db_buku_digital;

# 7. Jalankan migration
php artisan migrate

# 8. Buat storage link (untuk upload gambar)
php artisan storage:link

# 9. Install Tailwind CSS via CDN (sudah diinclude di layout)
# Tidak perlu install npm untuk metode CDN

# 10. Jalankan server development
php artisan serve

# Akses aplikasi di: http://localhost:8000
```

---

## 3. MIGRATION DATABASE

**File:** `database/migrations/xxxx_xx_xx_create_books_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration - membuat tabel books
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();                           // Primary key auto increment
            $table->string('title');                // Judul buku
            $table->string('author');               // Nama pengarang
            $table->string('publisher');            // Penerbit
            $table->integer('year');                // Tahun terbit
            $table->string('category');             // Kategori buku
            $table->text('description');            // Deskripsi buku
            $table->string('cover')->nullable();    // Path gambar cover (boleh kosong)
            $table->timestamps();                   // created_at dan updated_at
        });
    }

    /**
     * Batalkan migration - hapus tabel books
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
```

**Penjelasan Field:**
- `id` → Primary key, auto increment, bertipe bigint
- `title` → String max 255 karakter, wajib diisi
- `author` → Nama pengarang, string max 255 karakter
- `publisher` → Nama penerbit, string max 255 karakter
- `year` → Tahun terbit, tipe integer
- `category` → Kategori buku (Fiksi, Non-fiksi, Teknologi, dll.)
- `description` → Deskripsi panjang, menggunakan tipe TEXT
- `cover` → Path file gambar, nullable (boleh kosong jika tidak upload)
- `timestamps` → Otomatis membuat kolom created_at dan updated_at

---

## 4. MODEL BOOK

**File:** `app/Models/Book.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan model ini
     * Opsional jika nama tabel sesuai konvensi Laravel (books)
     */
    protected $table = 'books';

    /**
     * Field yang boleh diisi secara massal (mass assignment)
     * Wajib didefinisikan untuk keamanan
     */
    protected $fillable = [
        'title',
        'author',
        'publisher',
        'year',
        'category',
        'description',
        'cover',
    ];

    /**
     * Cast tipe data field
     */
    protected $casts = [
        'year' => 'integer',
    ];
}
```

---

## 5. CONTROLLER BOOKCONTROLLER

**File:** `app/Http/Controllers/BookController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * index() — Menampilkan daftar semua buku
     * Fitur: search berdasarkan judul/pengarang, pagination 10 per halaman
     */
    public function index(Request $request)
    {
        $query = Book::query();

        // Fitur search: cari berdasarkan judul atau pengarang
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('author', 'like', '%' . $search . '%');
            });
        }

        // Pagination: 10 buku per halaman, pertahankan query search
        $books = $query->latest()->paginate(10)->appends($request->query());

        return view('books.index', compact('books'));
    }

    /**
     * create() — Menampilkan form tambah buku baru
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * store() — Menyimpan data buku baru ke database
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'publisher'   => 'required|string|max:255',
            'year'        => 'required|integer|min:1000|max:' . date('Y'),
            'category'    => 'required|string|max:100',
            'description' => 'required|string',
            'cover'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Proses upload gambar cover jika ada
        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')
                ->store('books', 'public');
        }

        // Simpan ke database menggunakan mass assignment
        Book::create($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * show() — Menampilkan detail satu buku
     */
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    /**
     * edit() — Menampilkan form edit buku
     */
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    /**
     * update() — Memperbarui data buku di database
     */
    public function update(Request $request, Book $book)
    {
        // Validasi input
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'publisher'   => 'required|string|max:255',
            'year'        => 'required|integer|min:1000|max:' . date('Y'),
            'category'    => 'required|string|max:100',
            'description' => 'required|string',
            'cover'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Proses upload gambar baru jika ada
        if ($request->hasFile('cover')) {
            // Hapus gambar lama dari storage jika ada
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            // Simpan gambar baru
            $validated['cover'] = $request->file('cover')
                ->store('books', 'public');
        }

        // Update data buku
        $book->update($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil diperbarui!');
    }

    /**
     * destroy() — Menghapus data buku dari database
     */
    public function destroy(Book $book)
    {
        // Hapus gambar cover dari storage jika ada
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        // Hapus record dari database
        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil dihapus!');
    }
}
```

---

## 6. ROUTES

**File:** `routes/web.php`

```php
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
```

---

## 7. LAYOUT UTAMA

**File:** `resources/views/layouts/app.blade.php`

```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Digital')</title>
    
    {{-- Tailwind CSS via CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- Google Fonts: Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .sidebar-link { @apply flex items-center gap-3 px-4 py-2.5 rounded-lg text-slate-300 hover:bg-orange-500/20 hover:text-orange-400 transition-all duration-200 text-sm; }
        .sidebar-link.active { @apply bg-orange-500/20 text-orange-400 font-medium; }
    </style>
</head>
<body class="bg-gray-50 text-slate-700">
    <div class="flex min-h-screen">
        
        {{-- ===== SIDEBAR ===== --}}
        <aside class="w-64 bg-slate-800 flex flex-col fixed h-full z-10 shadow-xl" id="sidebar">
            {{-- Logo / Header Sidebar --}}
            <div class="p-6 border-b border-slate-700">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-orange-500 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-white font-semibold text-sm">Perpustakaan</h1>
                        <p class="text-slate-400 text-xs">Digital Library</p>
                    </div>
                </div>
            </div>
            
            {{-- Navigasi Sidebar --}}
            <nav class="flex-1 p-4 space-y-1">
                <p class="text-slate-500 text-xs font-medium uppercase tracking-wider px-4 mb-2">Menu</p>
                
                <a href="{{ route('dashboard') }}" 
                   class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 7h18M3 12h18M3 17h18"/>
                    </svg>
                    Dashboard
                </a>
                
                <a href="{{ route('books.index') }}" 
                   class="sidebar-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Data Buku
                </a>
                
                <a href="{{ route('books.create') }}" 
                   class="sidebar-link {{ request()->routeIs('books.create') ? 'active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Buku
                </a>
            </nav>
            
            {{-- Footer Sidebar --}}
            <div class="p-4 border-t border-slate-700">
                <p class="text-slate-500 text-xs text-center">Tugas Praktikum Laravel</p>
            </div>
        </aside>
        
        {{-- ===== KONTEN UTAMA ===== --}}
        <div class="flex-1 ml-64 flex flex-col">
            
            {{-- Navbar Atas --}}
            <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between sticky top-0 z-10">
                <div>
                    <h2 class="text-base font-semibold text-slate-700">@yield('page-title', 'Dashboard')</h2>
                    <p class="text-xs text-slate-400">@yield('page-subtitle', 'Selamat datang di sistem perpustakaan digital')</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center">
                        <span class="text-orange-600 text-xs font-semibold">AD</span>
                    </div>
                    <span class="text-sm text-slate-600 font-medium">Admin</span>
                </div>
            </header>
            
            {{-- Flash Messages --}}
            <div class="px-6 pt-4">
                @if(session('success'))
                    <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm mb-4"
                         x-data="{ show: true }" x-show="show">
                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-4">
                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ session('error') }}
                    </div>
                @endif
            </div>
            
            {{-- Konten Halaman --}}
            <main class="flex-1 p-6">
                @yield('content')
            </main>
            
            {{-- Footer --}}
            <footer class="border-t border-gray-200 px-6 py-3 bg-white">
                <p class="text-xs text-slate-400 text-center">
                    Sistem Manajemen Buku Digital &copy; {{ date('Y') }} — Tugas Praktikum Laravel
                </p>
            </footer>
        </div>
    </div>
</body>
</html>
```

---

## 8. DASHBOARD

**File:** `resources/views/dashboard.blade.php`

```html
@extends('layouts.app')

@section('title', 'Dashboard — Perpustakaan Digital')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data perpustakaan digital')

@section('content')
<div class="space-y-6">
    
    {{-- Statistik Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        {{-- Total Buku --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <p class="text-sm text-slate-500 font-medium">Total Buku</p>
                <div class="w-9 h-9 bg-orange-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-slate-800">{{ $totalBooks }}</p>
            <p class="text-xs text-slate-400 mt-1">buku tersedia</p>
        </div>
        
        {{-- Total Kategori --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <p class="text-sm text-slate-500 font-medium">Kategori Buku</p>
                <div class="w-9 h-9 bg-amber-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-slate-800">{{ $totalCategory }}</p>
            <p class="text-xs text-slate-400 mt-1">kategori berbeda</p>
        </div>
        
        {{-- Buku Terbaru --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <p class="text-sm text-slate-500 font-medium">Buku Terbaru</p>
                <div class="w-9 h-9 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-xl font-bold text-slate-800 truncate">
                {{ $latestBooks->first() ? $latestBooks->first()->title : '-' }}
            </p>
            <p class="text-xs text-slate-400 mt-1">buku paling baru ditambahkan</p>
        </div>
    </div>
    
    {{-- Daftar Buku Terbaru --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-slate-700 text-sm">Buku Terbaru Ditambahkan</h3>
            <a href="{{ route('books.index') }}" 
               class="text-orange-500 hover:text-orange-600 text-xs font-medium transition-colors">
                Lihat semua →
            </a>
        </div>
        
        @if($latestBooks->isEmpty())
            {{-- Empty State --}}
            <div class="py-12 text-center">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13"/>
                </svg>
                <p class="text-slate-400 text-sm">Belum ada buku yang ditambahkan</p>
                <a href="{{ route('books.create') }}" 
                   class="inline-block mt-3 bg-orange-500 hover:bg-orange-600 text-white text-xs font-medium px-4 py-2 rounded-lg transition-colors">
                    Tambah Buku Pertama
                </a>
            </div>
        @else
            <div class="divide-y divide-gray-50">
                @foreach($latestBooks as $book)
                    <div class="flex items-center gap-4 px-5 py-3 hover:bg-gray-50 transition-colors">
                        {{-- Cover Buku --}}
                        <div class="w-10 h-13 flex-shrink-0">
                            @if($book->cover)
                                <img src="{{ Storage::url($book->cover) }}" 
                                     alt="{{ $book->title }}"
                                     class="w-10 h-13 object-cover rounded-md shadow-sm">
                            @else
                                <div class="w-10 h-13 bg-orange-100 rounded-md flex items-center justify-center">
                                    <span class="text-orange-400 text-xs font-bold">
                                        {{ substr($book->title, 0, 1) }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        
                        {{-- Info Buku --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-700 truncate">{{ $book->title }}</p>
                            <p class="text-xs text-slate-400">{{ $book->author }} · {{ $book->year }}</p>
                        </div>
                        
                        {{-- Badge Kategori --}}
                        <span class="flex-shrink-0 bg-orange-50 text-orange-600 text-xs font-medium px-2.5 py-1 rounded-full">
                            {{ $book->category }}
                        </span>
                        
                        {{-- Link Detail --}}
                        <a href="{{ route('books.show', $book) }}" 
                           class="flex-shrink-0 text-slate-400 hover:text-orange-500 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
    
    {{-- Daftar Kategori --}}
    @if($categories->isNotEmpty())
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <h3 class="font-semibold text-slate-700 text-sm mb-3">Kategori Tersedia</h3>
        <div class="flex flex-wrap gap-2">
            @foreach($categories as $category)
                <span class="bg-slate-100 text-slate-600 text-xs font-medium px-3 py-1.5 rounded-full hover:bg-orange-100 hover:text-orange-600 transition-colors cursor-default">
                    {{ $category }}
                </span>
            @endforeach
        </div>
    </div>
    @endif
    
</div>
@endsection
```

---

## 9. DAFTAR BUKU

**File:** `resources/views/books/index.blade.php`

```html
@extends('layouts.app')

@section('title', 'Data Buku — Perpustakaan Digital')
@section('page-title', 'Data Buku')
@section('page-subtitle', 'Kelola semua koleksi buku perpustakaan digital')

@section('content')
<div class="space-y-4">
    
    {{-- Header: Search + Tombol Tambah --}}
    <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
        {{-- Search Form --}}
        <form action="{{ route('books.index') }}" method="GET" class="flex gap-2 flex-1 max-w-md">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari judul atau pengarang..."
                   class="flex-1 border border-gray-200 rounded-lg px-4 py-2 text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-400 transition-all">
            <button type="submit"
                    class="bg-slate-700 hover:bg-slate-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('books.index') }}"
                   class="bg-gray-100 hover:bg-gray-200 text-slate-600 px-3 py-2 rounded-lg text-sm transition-colors">
                    Reset
                </a>
            @endif
        </form>
        
        {{-- Tombol Tambah --}}
        <a href="{{ route('books.create') }}"
           class="flex-shrink-0 bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2 shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Buku
        </a>
    </div>
    
    {{-- Info Hasil Pencarian --}}
    @if(request('search'))
        <p class="text-sm text-slate-500">
            Menampilkan hasil pencarian untuk 
            <span class="font-medium text-slate-700">"{{ request('search') }}"</span>
            · {{ $books->total() }} buku ditemukan
        </p>
    @endif
    
    {{-- Tabel Buku --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @if($books->isEmpty())
            {{-- Empty State --}}
            <div class="py-16 text-center">
                <svg class="w-14 h-14 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253"/>
                </svg>
                <p class="text-slate-500 font-medium text-sm">
                    {{ request('search') ? 'Buku tidak ditemukan' : 'Belum ada buku' }}
                </p>
                <p class="text-slate-400 text-xs mt-1">
                    {{ request('search') ? 'Coba kata kunci yang berbeda' : 'Mulai tambahkan buku ke perpustakaan' }}
                </p>
                @if(!request('search'))
                    <a href="{{ route('books.create') }}"
                       class="inline-block mt-4 bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition-colors">
                        Tambah Buku
                    </a>
                @endif
            </div>
        @else
            {{-- Header Tabel --}}
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">No</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Cover</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Judul & Pengarang</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Kategori</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Tahun</th>
                            <th class="text-center px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($books as $index => $book)
                            <tr class="hover:bg-orange-50/30 transition-colors">
                                {{-- Nomor --}}
                                <td class="px-4 py-3 text-sm text-slate-400">
                                    {{ $books->firstItem() + $index }}
                                </td>
                                
                                {{-- Cover --}}
                                <td class="px-4 py-3">
                                    @if($book->cover)
                                        <img src="{{ Storage::url($book->cover) }}"
                                             alt="{{ $book->title }}"
                                             class="w-10 h-14 object-cover rounded-md shadow-sm">
                                    @else
                                        <div class="w-10 h-14 bg-orange-100 rounded-md flex items-center justify-center">
                                            <span class="text-orange-400 text-sm font-bold">
                                                {{ substr($book->title, 0, 1) }}
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                
                                {{-- Judul & Pengarang --}}
                                <td class="px-4 py-3">
                                    <p class="text-sm font-medium text-slate-700">{{ $book->title }}</p>
                                    <p class="text-xs text-slate-400 mt-0.5">{{ $book->author }}</p>
                                    <p class="text-xs text-slate-400">{{ $book->publisher }}</p>
                                </td>
                                
                                {{-- Kategori --}}
                                <td class="px-4 py-3">
                                    <span class="bg-orange-50 text-orange-600 text-xs font-medium px-2.5 py-1 rounded-full">
                                        {{ $book->category }}
                                    </span>
                                </td>
                                
                                {{-- Tahun --}}
                                <td class="px-4 py-3 text-sm text-slate-600">{{ $book->year }}</td>
                                
                                {{-- Aksi --}}
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-center gap-2">
                                        {{-- Tombol Detail --}}
                                        <a href="{{ route('books.show', $book) }}"
                                           class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-700 transition-all"
                                           title="Detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>
                                        
                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('books.edit', $book) }}"
                                           class="w-8 h-8 flex items-center justify-center rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-600 hover:text-amber-700 transition-all"
                                           title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                        
                                        {{-- Tombol Hapus --}}
                                        <button onclick="confirmDelete({{ $book->id }}, '{{ addslashes($book->title) }}')"
                                                class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-100 hover:bg-red-200 text-red-500 hover:text-red-700 transition-all"
                                                title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                        
                                        {{-- Form Hapus (tersembunyi) --}}
                                        <form id="delete-form-{{ $book->id }}"
                                              action="{{ route('books.destroy', $book) }}"
                                              method="POST" class="hidden">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            @if($books->hasPages())
                <div class="px-4 py-4 border-t border-gray-100">
                    {{ $books->links() }}
                </div>
            @endif
        @endif
    </div>
</div>

{{-- Modal Konfirmasi Hapus --}}
<div id="delete-modal"
     class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden"
     onclick="closeDeleteModal(event)">
    <div class="bg-white rounded-2xl p-6 w-full max-w-sm mx-4 shadow-xl">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-semibold text-slate-700">Konfirmasi Hapus</h3>
                <p class="text-xs text-slate-400">Tindakan ini tidak dapat dibatalkan</p>
            </div>
        </div>
        <p class="text-sm text-slate-600 mb-5">
            Apakah kamu yakin ingin menghapus buku 
            <span id="book-title-modal" class="font-semibold text-slate-800"></span>?
        </p>
        <div class="flex gap-3">
            <button onclick="closeModal()" 
                    class="flex-1 border border-gray-200 text-slate-600 py-2.5 rounded-xl text-sm font-medium hover:bg-gray-50 transition-colors">
                Batal
            </button>
            <button onclick="submitDelete()"
                    class="flex-1 bg-red-500 hover:bg-red-600 text-white py-2.5 rounded-xl text-sm font-medium transition-colors">
                Hapus
            </button>
        </div>
    </div>
</div>

<script>
let deleteBookId = null;

function confirmDelete(id, title) {
    deleteBookId = id;
    document.getElementById('book-title-modal').textContent = '"' + title + '"';
    document.getElementById('delete-modal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('delete-modal').classList.add('hidden');
    deleteBookId = null;
}

function closeDeleteModal(event) {
    if (event.target === document.getElementById('delete-modal')) {
        closeModal();
    }
}

function submitDelete() {
    if (deleteBookId) {
        document.getElementById('delete-form-' + deleteBookId).submit();
    }
}
</script>
@endsection
```

---

## 10. TAMBAH BUKU

**File:** `resources/views/books/create.blade.php`

```html
@extends('layouts.app')

@section('title', 'Tambah Buku — Perpustakaan Digital')
@section('page-title', 'Tambah Buku')
@section('page-subtitle', 'Tambahkan buku baru ke perpustakaan digital')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-slate-700 text-sm">Form Data Buku</h3>
        </div>
        
        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf
            
            {{-- Judul Buku --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">
                    Judul Buku <span class="text-red-400">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title') }}"
                       placeholder="Masukkan judul buku"
                       class="w-full border @error('title') border-red-400 bg-red-50 @else border-gray-200 @enderror 
                              rounded-lg px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400
                              focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-400 transition-all">
                @error('title')
                    <p class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>
            
            {{-- Pengarang & Penerbit (2 kolom) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">
                        Pengarang <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="author" value="{{ old('author') }}"
                           placeholder="Nama pengarang"
                           class="w-full border @error('author') border-red-400 bg-red-50 @else border-gray-200 @enderror
                                  rounded-lg px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400
                                  focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-400 transition-all">
                    @error('author')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">
                        Penerbit <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="publisher" value="{{ old('publisher') }}"
                           placeholder="Nama penerbit"
                           class="w-full border @error('publisher') border-red-400 bg-red-50 @else border-gray-200 @enderror
                                  rounded-lg px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400
                                  focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-400 transition-all">
                    @error('publisher')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            {{-- Tahun & Kategori (2 kolom) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">
                        Tahun Terbit <span class="text-red-400">*</span>
                    </label>
                    <input type="number" name="year" value="{{ old('year') }}"
                           placeholder="{{ date('Y') }}" min="1000" max="{{ date('Y') }}"
                           class="w-full border @error('year') border-red-400 bg-red-50 @else border-gray-200 @enderror
                                  rounded-lg px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400
                                  focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-400 transition-all">
                    @error('year')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">
                        Kategori <span class="text-red-400">*</span>
                    </label>
                    <select name="category"
                            class="w-full border @error('category') border-red-400 bg-red-50 @else border-gray-200 @enderror
                                   rounded-lg px-4 py-2.5 text-sm text-slate-700
                                   focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-400 transition-all">
                        <option value="">Pilih kategori...</option>
                        @foreach(['Fiksi', 'Non-fiksi', 'Teknologi', 'Sains', 'Sejarah', 'Biografi', 'Pendidikan', 'Agama', 'Seni', 'Olahraga'] as $cat)
                            <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            {{-- Deskripsi --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">
                    Deskripsi <span class="text-red-400">*</span>
                </label>
                <textarea name="description" rows="4"
                          placeholder="Deskripsi singkat isi buku..."
                          class="w-full border @error('description') border-red-400 bg-red-50 @else border-gray-200 @enderror
                                 rounded-lg px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400
                                 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-400 transition-all resize-none">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
            
            {{-- Upload Cover --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Cover Buku</label>
                <div class="flex items-start gap-4">
                    {{-- Area Upload --}}
                    <label for="cover-input" 
                           class="flex-1 border-2 border-dashed border-gray-200 rounded-xl p-5 text-center cursor-pointer hover:border-orange-400 hover:bg-orange-50 transition-all group">
                        <input type="file" id="cover-input" name="cover" accept="image/jpg,image/jpeg,image/png"
                               class="hidden" onchange="previewCover(this)">
                        <svg class="w-8 h-8 text-gray-300 mx-auto mb-2 group-hover:text-orange-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-sm text-slate-400 group-hover:text-orange-500 transition-colors">Klik untuk upload gambar</p>
                        <p class="text-xs text-slate-300 mt-1">JPG, JPEG, PNG · Maks. 2MB</p>
                    </label>
                    
                    {{-- Preview Gambar --}}
                    <div id="cover-preview" class="w-24 h-32 hidden flex-shrink-0">
                        <img id="cover-img" src="" alt="Preview" class="w-24 h-32 object-cover rounded-xl shadow-md">
                        <button type="button" onclick="removeCover()"
                                class="mt-2 w-full text-xs text-red-400 hover:text-red-600 transition-colors text-center">
                            Hapus
                        </button>
                    </div>
                </div>
                @error('cover')
                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
            
            {{-- Tombol Aksi --}}
            <div class="flex gap-3 pt-2">
                <a href="{{ route('books.index') }}"
                   class="flex-1 border border-gray-200 text-slate-600 py-2.5 rounded-xl text-sm font-medium text-center hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="flex-1 bg-orange-500 hover:bg-orange-600 text-white py-2.5 rounded-xl text-sm font-medium transition-colors shadow-sm">
                    Simpan Buku
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewCover(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('cover-img').src = e.target.result;
            document.getElementById('cover-preview').classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function removeCover() {
    document.getElementById('cover-input').value = '';
    document.getElementById('cover-img').src = '';
    document.getElementById('cover-preview').classList.add('hidden');
}
</script>
@endsection
```

---

## 11. EDIT BUKU

**File:** `resources/views/books/edit.blade.php`

```html
@extends('layouts.app')

@section('title', 'Edit Buku — Perpustakaan Digital')
@section('page-title', 'Edit Buku')
@section('page-subtitle', 'Perbarui informasi buku yang sudah ada')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-slate-700 text-sm">Form Edit Buku</h3>
            <p class="text-xs text-slate-400 mt-0.5">Memperbarui: {{ $book->title }}</p>
        </div>
        
        <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf
            @method('PUT')
            
            {{-- Judul Buku --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">
                    Judul Buku <span class="text-red-400">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title', $book->title) }}"
                       class="w-full border @error('title') border-red-400 bg-red-50 @else border-gray-200 @enderror
                              rounded-lg px-4 py-2.5 text-sm text-slate-700
                              focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-400 transition-all">
                @error('title')
                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
            
            {{-- Pengarang & Penerbit --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Pengarang <span class="text-red-400">*</span></label>
                    <input type="text" name="author" value="{{ old('author', $book->author) }}"
                           class="w-full border @error('author') border-red-400 bg-red-50 @else border-gray-200 @enderror
                                  rounded-lg px-4 py-2.5 text-sm text-slate-700
                                  focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-400 transition-all">
                    @error('author')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Penerbit <span class="text-red-400">*</span></label>
                    <input type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}"
                           class="w-full border @error('publisher') border-red-400 bg-red-50 @else border-gray-200 @enderror
                                  rounded-lg px-4 py-2.5 text-sm text-slate-700
                                  focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-400 transition-all">
                    @error('publisher')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            {{-- Tahun & Kategori --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Tahun Terbit <span class="text-red-400">*</span></label>
                    <input type="number" name="year" value="{{ old('year', $book->year) }}"
                           min="1000" max="{{ date('Y') }}"
                           class="w-full border @error('year') border-red-400 bg-red-50 @else border-gray-200 @enderror
                                  rounded-lg px-4 py-2.5 text-sm text-slate-700
                                  focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-400 transition-all">
                    @error('year')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Kategori <span class="text-red-400">*</span></label>
                    <select name="category"
                            class="w-full border @error('category') border-red-400 bg-red-50 @else border-gray-200 @enderror
                                   rounded-lg px-4 py-2.5 text-sm text-slate-700
                                   focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-400 transition-all">
                        @foreach(['Fiksi', 'Non-fiksi', 'Teknologi', 'Sains', 'Sejarah', 'Biografi', 'Pendidikan', 'Agama', 'Seni', 'Olahraga'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $book->category) == $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            {{-- Deskripsi --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi <span class="text-red-400">*</span></label>
                <textarea name="description" rows="4"
                          class="w-full border @error('description') border-red-400 bg-red-50 @else border-gray-200 @enderror
                                 rounded-lg px-4 py-2.5 text-sm text-slate-700
                                 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-400 transition-all resize-none">{{ old('description', $book->description) }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
            
            {{-- Cover Buku --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Cover Buku</label>
                <div class="flex items-start gap-4">
                    {{-- Preview Cover Lama / Baru --}}
                    <div class="w-24 h-32 flex-shrink-0">
                        @if($book->cover)
                            <img id="cover-img" src="{{ Storage::url($book->cover) }}" 
                                 alt="{{ $book->title }}"
                                 class="w-24 h-32 object-cover rounded-xl shadow-md">
                        @else
                            <div id="cover-placeholder" class="w-24 h-32 bg-orange-100 rounded-xl flex items-center justify-center">
                                <span class="text-orange-400 text-2xl font-bold">{{ substr($book->title, 0, 1) }}</span>
                            </div>
                            <img id="cover-img" src="" alt="Preview" class="w-24 h-32 object-cover rounded-xl shadow-md hidden">
                        @endif
                        <p class="text-xs text-slate-400 text-center mt-1">Cover saat ini</p>
                    </div>
                    
                    {{-- Upload Cover Baru --}}
                    <label for="cover-input" 
                           class="flex-1 border-2 border-dashed border-gray-200 rounded-xl p-5 text-center cursor-pointer hover:border-orange-400 hover:bg-orange-50 transition-all group">
                        <input type="file" id="cover-input" name="cover" accept="image/jpg,image/jpeg,image/png"
                               class="hidden" onchange="previewCover(this)">
                        <svg class="w-7 h-7 text-gray-300 mx-auto mb-1 group-hover:text-orange-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-xs text-slate-400 group-hover:text-orange-500 transition-colors">Ganti cover buku</p>
                        <p class="text-xs text-slate-300 mt-0.5">JPG, PNG · Maks. 2MB</p>
                    </label>
                </div>
                @error('cover')
                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
            
            {{-- Tombol Aksi --}}
            <div class="flex gap-3 pt-2">
                <a href="{{ route('books.index') }}"
                   class="flex-1 border border-gray-200 text-slate-600 py-2.5 rounded-xl text-sm font-medium text-center hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="flex-1 bg-orange-500 hover:bg-orange-600 text-white py-2.5 rounded-xl text-sm font-medium transition-colors shadow-sm">
                    Perbarui Buku
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewCover(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('cover-img');
            const placeholder = document.getElementById('cover-placeholder');
            img.src = e.target.result;
            img.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
```

---

## 12. DETAIL BUKU

**File:** `resources/views/books/show.blade.php`

```html
@extends('layouts.app')

@section('title', $book->title . ' — Perpustakaan Digital')
@section('page-title', 'Detail Buku')
@section('page-subtitle', 'Informasi lengkap buku')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="p-6">
            <div class="flex flex-col sm:flex-row gap-6">
                {{-- Cover Buku --}}
                <div class="flex-shrink-0">
                    @if($book->cover)
                        <img src="{{ Storage::url($book->cover) }}"
                             alt="{{ $book->title }}"
                             class="w-36 h-48 object-cover rounded-xl shadow-md">
                    @else
                        <div class="w-36 h-48 bg-orange-100 rounded-xl flex items-center justify-center shadow-md">
                            <span class="text-orange-400 text-5xl font-bold">
                                {{ substr($book->title, 0, 1) }}
                            </span>
                        </div>
                    @endif
                </div>
                
                {{-- Informasi Buku --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <h2 class="text-xl font-bold text-slate-800 leading-tight">{{ $book->title }}</h2>
                        <span class="flex-shrink-0 bg-orange-100 text-orange-600 text-xs font-semibold px-3 py-1 rounded-full">
                            {{ $book->category }}
                        </span>
                    </div>
                    
                    <div class="space-y-2 text-sm mb-4">
                        <div class="flex gap-2">
                            <span class="text-slate-400 w-20 flex-shrink-0">Pengarang</span>
                            <span class="text-slate-700 font-medium">{{ $book->author }}</span>
                        </div>
                        <div class="flex gap-2">
                            <span class="text-slate-400 w-20 flex-shrink-0">Penerbit</span>
                            <span class="text-slate-700">{{ $book->publisher }}</span>
                        </div>
                        <div class="flex gap-2">
                            <span class="text-slate-400 w-20 flex-shrink-0">Tahun</span>
                            <span class="text-slate-700">{{ $book->year }}</span>
                        </div>
                        <div class="flex gap-2">
                            <span class="text-slate-400 w-20 flex-shrink-0">Ditambahkan</span>
                            <span class="text-slate-700">{{ $book->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                    
                    {{-- Tombol Aksi --}}
                    <div class="flex gap-2 mt-4">
                        <a href="{{ route('books.edit', $book) }}"
                           class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit
                        </a>
                        <a href="{{ route('books.index') }}"
                           class="border border-gray-200 text-slate-600 hover:bg-gray-50 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            ← Kembali
                        </a>
                    </div>
                </div>
            </div>
            
            {{-- Deskripsi --}}
            <div class="mt-6 pt-5 border-t border-gray-100">
                <h3 class="text-sm font-semibold text-slate-700 mb-2">Deskripsi</h3>
                <p class="text-sm text-slate-600 leading-relaxed">{{ $book->description }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
```

---

## 13. PENJELASAN ALUR MVC

```
ALUR MVC (Model - View - Controller)
=====================================

Browser/User
    │
    │  HTTP Request (misal: GET /books)
    ▼
┌─────────────────────────────────────┐
│            ROUTING (web.php)        │
│    Route::resource('books', ...)    │
│    Menentukan controller + method   │
└──────────────────┬──────────────────┘
                   │
                   ▼
┌─────────────────────────────────────┐
│       CONTROLLER (BookController)   │
│    Method: index(), store(), dll.   │
│    - Menerima request               │
│    - Memanggil Model untuk data     │
│    - Mengirim data ke View          │
└──────┬──────────────────────┬───────┘
       │                      │
       ▼                      ▼
┌────────────┐      ┌──────────────────┐
│   MODEL    │      │    VIEW          │
│  (Book.php)│      │ (blade templates)│
│            │      │                  │
│ Eloquent   │      │ Menerima $books  │
│ ORM query  │      │ dari controller  │
│ ke MySQL   │      │ Render HTML      │
└────────────┘      └──────────────────┘
       │                      │
       ▼                      ▼
  Database              HTTP Response
  (MySQL)              (HTML ke Browser)

CONTOH ALUR MENYIMPAN BUKU:
1. User mengisi form → klik "Simpan"
2. Browser kirim POST /books
3. web.php → arahkan ke BookController@store()
4. Controller → validasi input
5. Controller → panggil Book::create($data)
6. Model → jalankan INSERT ke tabel books di MySQL
7. Controller → redirect ke /books dengan flash message
8. Browser tampilkan halaman daftar buku + pesan sukses
```

---

## 14. BEST PRACTICE LARAVEL

### 1. Mass Assignment Protection
```php
// Di Model, selalu definisikan $fillable
protected $fillable = ['title', 'author', ...];
// JANGAN gunakan $guarded = [] kecuali kamu tau risikonya
```

### 2. Validasi di Controller, Bukan di Model
```php
// BENAR: validasi di controller sebelum simpan ke DB
$validated = $request->validate([...]);
Book::create($validated);
```

### 3. Route Model Binding
```php
// Laravel otomatis inject model berdasarkan ID
// Tidak perlu: Book::find($id); atau Book::findOrFail($id);
public function show(Book $book) { // otomatis query DB
    return view('books.show', compact('book'));
}
```

### 4. Redirect dengan Flash Message
```php
// Selalu redirect setelah POST/PUT/DELETE (PRG Pattern)
return redirect()->route('books.index')->with('success', 'Berhasil!');
```

### 5. Storage untuk File Upload
```php
// BENAR: gunakan Storage facade
$path = $request->file('cover')->store('books', 'public');

// JANGAN: simpan file secara manual ke public/
```

### 6. Hapus File Lama Saat Update/Delete
```php
if ($book->cover) {
    Storage::disk('public')->delete($book->cover);
}
```

### 7. Pagination dengan appends()
```php
// Pertahankan query string saat ganti halaman
$books = Book::paginate(10)->appends($request->query());
```

### 8. Eloquent Query Scoping
```php
// Gunakan query() untuk query yang fleksibel
$query = Book::query();
if ($search) {
    $query->where('title', 'like', '%'.$search.'%');
}
$books = $query->latest()->paginate(10);
```

---

## CARA MENJALANKAN PROJECT (Ringkasan)

```bash
# Clone / buat project
composer create-project laravel/laravel sistem-buku-digital
cd sistem-buku-digital

# Konfigurasi .env (database)
cp .env.example .env
php artisan key:generate

# Buat file-file project (salin kode dari dokumentasi ini)

# Jalankan migration
php artisan migrate

# Buat storage link
php artisan storage:link

# Jalankan server
php artisan serve

# Buka browser
# http://localhost:8000
```

---

*Dokumentasi ini dibuat untuk Tugas Praktikum Laravel — Sistem Manajemen Buku Digital*
