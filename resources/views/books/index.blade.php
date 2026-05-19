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
                                             class="w-24 h-36 object-cover rounded-lg shadow-md hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="w-24 h-36 bg-orange-100 rounded-lg flex items-center justify-center shadow-sm">
                                            <span class="text-orange-400 text-2xl font-bold">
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
