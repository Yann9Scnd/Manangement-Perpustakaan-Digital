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
