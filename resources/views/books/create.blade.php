@extends('layouts.app')

@section('title', 'Tambah Buku — Perpustakaan Digital')
@section('page-title', 'Tambah Buku')
@section('page-subtitle', 'Tambahkan buku baru ke perpustakaan digital')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 max-w-6xl">
    {{-- Kolom Kiri: Form --}}
    <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 overflow-hidden">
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
    
    {{-- Kolom Kanan: Panduan / Info --}}
    <div class="lg:col-span-1 space-y-6">
        {{-- Card Panduan --}}
        <div class="bg-blue-50/50 rounded-xl border border-blue-100 p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-blue-900 text-sm">Panduan Pengisian</h3>
            </div>
            
            <ul class="space-y-3 text-sm text-blue-800/80">
                <li class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-blue-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Pastikan <b>Judul Buku</b> ditulis dengan ejaan yang benar dan kapitalisasi yang sesuai.</span>
                </li>
                <li class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-blue-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Tahun terbit tidak boleh melebihi tahun saat ini ({{ date('Y') }}).</span>
                </li>
                <li class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-blue-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Gunakan resolusi cover yang baik (rasio portrait seperti 3:4 atau 2:3) agar tampilan maksimal.</span>
                </li>
                <li class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-blue-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Semua kolom yang memiliki tanda bintang merah (<span class="text-red-500">*</span>) wajib diisi.</span>
                </li>
            </ul>
        </div>
        
        {{-- Ilustrasi atau Info Tambahan --}}
        <div class="bg-orange-50 rounded-xl border border-orange-100 p-6 text-center">
            <svg class="w-16 h-16 text-orange-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            <h4 class="text-sm font-semibold text-orange-800 mb-1">Perpustakaan Digital</h4>
            <p class="text-xs text-orange-600/80">
                Menambah buku baru akan langsung memperbarui katalog utama dan dapat dilihat oleh semua pembaca.
            </p>
        </div>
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
