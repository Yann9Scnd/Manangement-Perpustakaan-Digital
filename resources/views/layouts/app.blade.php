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
    
    <style type="text/tailwindcss">
        body { font-family: 'Poppins', sans-serif; }
        .sidebar-link { @apply flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 transition-all duration-300 text-sm; }
        .sidebar-link:hover { @apply bg-orange-500/10 text-orange-500; }
        .sidebar-link.active { @apply bg-orange-500 text-white font-bold shadow-lg shadow-orange-500/40; }
        .sidebar-link.active svg { @apply text-white; }
        .sidebar-link:active { @apply scale-95; }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-700">
    <div class="flex min-h-screen">
        
        {{-- ===== SIDEBAR ===== --}}
        <aside class="w-64 bg-[#1e293b] flex flex-col fixed h-full z-10 shadow-2xl" id="sidebar">
            {{-- Logo / Header Sidebar --}}
            <div class="p-6 mb-2">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 bg-[#f97316] rounded-2xl flex items-center justify-center shadow-lg shadow-orange-500/20">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-white font-bold text-base tracking-tight">Management</h1>
                        <p class="text-slate-400 text-[10px] uppercase font-medium tracking-widest">Digital Library</p>
                    </div>
                </div>
            </div>
            
            {{-- Navigasi Sidebar --}}
            <nav class="flex-1 p-4 space-y-2">
                <p class="text-slate-500 text-[10px] font-bold uppercase tracking-[0.2em] px-4 mb-4">Menu</p>
                
                <a href="{{ route('dashboard') }}" 
                   class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span class="font-medium">Dashboard</span>
                </a>
                
                <a href="{{ route('books.index') }}" 
                   class="sidebar-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                    <span class="font-medium">Data Buku</span>
                </a>
                
                <a href="{{ route('books.create') }}" 
                   class="sidebar-link {{ request()->routeIs('books.create') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v16m8-8H4"/>
                    </svg>
                    <span class="font-medium">Tambah Buku</span>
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
            <header class="bg-white/80 backdrop-blur-md border-b border-slate-200 shadow-sm px-6 py-4 flex items-center justify-between sticky top-0 z-10">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">@yield('page-title', 'Dashboard')</h2>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">@yield('page-subtitle', 'Selamat datang di sistem perpustakaan digital')</p>
                </div>
                <div class="flex items-center gap-3 bg-white px-3 py-1.5 rounded-full border border-slate-100 shadow-sm">
                    <div class="w-8 h-8 bg-orange-500 rounded-full flex items-center justify-center shadow-md shadow-orange-500/20">
                        <span class="text-white text-xs font-bold">M</span>
                    </div>
                    <span class="text-sm text-slate-700 font-semibold pr-1">Mardiansyah</span>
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
