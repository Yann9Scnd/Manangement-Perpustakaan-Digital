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
