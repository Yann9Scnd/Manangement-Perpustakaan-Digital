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
