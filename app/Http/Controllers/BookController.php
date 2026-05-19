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
