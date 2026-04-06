<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — Mancingin')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ocean: {
                            50:'#f0f6ff', 100:'#d6e8ff', 200:'#afd0ff',
                            300:'#77b0fc', 400:'#3d85f7', 500:'#1a62e8',
                            600:'#0b4f9e', 700:'#07306a', 800:'#052247', 900:'#03152e',
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; }
        .wave-bg { background: linear-gradient(135deg, #07306a 0%, #0b4f9e 50%, #1a62e8 100%); }
        .sidebar-link { transition: all 0.2s; }
        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(255,255,255,0.15);
            padding-left: 1.25rem;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen">

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside id="sidebar" class="wave-bg w-64 flex-shrink-0 flex flex-col fixed inset-y-0 left-0 z-40 transform -translate-x-full md:translate-x-0 transition-transform duration-300">

        {{-- Logo --}}
        <div class="p-5 border-b border-ocean-700">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow">
                    <span class="text-xl">🎣</span>
                </div>
                <div>
                    <p class="text-white font-bold text-lg leading-tight">Mancingin</p>
                    <p class="text-ocean-300 text-xs">Panel Admin</p>
                </div>
            </a>
        </div>

        {{-- Admin Info --}}
        <div class="px-5 py-4 border-b border-ocean-700">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-ocean-500 rounded-full flex items-center justify-center font-bold text-white text-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-white font-semibold text-sm truncate">{{ auth()->user()->name }}</p>
                    <p class="text-ocean-300 text-xs">Administrator</p>
                </div>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            @php
            $navItems = [
                ['route' => 'admin.dashboard',        'icon' => 'fas fa-tachometer-alt', 'label' => 'Dashboard'],
                ['route' => 'admin.products.index',   'icon' => 'fas fa-fish',           'label' => 'Produk'],
                ['route' => 'admin.orders.index',     'icon' => 'fas fa-shopping-bag',   'label' => 'Pesanan'],
                ['route' => 'admin.users.index',      'icon' => 'fas fa-users',          'label' => 'Pengguna'],
                ['route' => 'admin.articles.index',   'icon' => 'fas fa-newspaper',      'label' => 'Artikel'],
                ['route' => 'admin.reports',          'icon' => 'fas fa-chart-bar',      'label' => 'Laporan'],
            ];
            @endphp

            @foreach($navItems as $item)
            <a href="{{ route($item['route']) }}"
               class="sidebar-link flex items-center gap-3 text-ocean-200 hover:text-white px-3 py-2.5 rounded-xl text-sm font-medium
                      {{ request()->routeIs($item['route'] . '*') ? 'active text-white' : '' }}">
                <i class="{{ $item['icon'] }} w-5 text-center"></i>
                {{ $item['label'] }}
            </a>
            @endforeach
        </nav>

        {{-- Logout --}}
        <div class="p-4 border-t border-ocean-700">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 text-ocean-300 hover:text-white px-3 py-2.5 rounded-xl text-sm font-medium sidebar-link">
                    <i class="fas fa-sign-out-alt w-5 text-center"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN --}}
    <div class="flex-1 md:ml-64 flex flex-col">

        {{-- TOP BAR --}}
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-4">
                <button id="sidebarToggle" class="md:hidden text-gray-500 hover:text-gray-700">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <div>
                    <h1 class="text-lg font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-xs text-gray-400">@yield('page-subtitle', 'Panel Admin Mancingin')</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" target="_blank"
                   class="text-xs text-ocean-600 hover:text-ocean-800 flex items-center gap-1 border border-ocean-200 px-3 py-1.5 rounded-lg hover:bg-ocean-50 transition">
                    <i class="fas fa-external-link-alt"></i> Lihat Toko
                </a>
                <span class="text-sm text-gray-500">{{ now()->format('d M Y') }}</span>
            </div>
        </header>

        {{-- Flash --}}
        @if(session('success'))
        <div class="mx-6 mt-4" id="flash-s">
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex justify-between items-center text-sm">
                <span><i class="fas fa-check-circle mr-2 text-green-500"></i>{{ session('success') }}</span>
                <button onclick="document.getElementById('flash-s').remove()" class="text-green-500 hover:text-green-700"><i class="fas fa-times"></i></button>
            </div>
        </div>
        @endif
        @if(session('error'))
        <div class="mx-6 mt-4" id="flash-e">
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl flex justify-between items-center text-sm">
                <span><i class="fas fa-exclamation-circle mr-2 text-red-500"></i>{{ session('error') }}</span>
                <button onclick="document.getElementById('flash-e').remove()" class="text-red-500 hover:text-red-700"><i class="fas fa-times"></i></button>
            </div>
        </div>
        @endif

        {{-- CONTENT --}}
        <main class="flex-1 p-6">
            @yield('content')
        </main>

        <footer class="text-center text-xs text-gray-400 py-4 border-t border-gray-100">
            Mancingin Admin Panel &copy; {{ date('Y') }}
        </footer>
    </div>
</div>

{{-- Sidebar overlay mobile --}}
<div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden md:hidden"></div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle  = document.getElementById('sidebarToggle');

    toggle?.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    });
    overlay?.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    });

    setTimeout(() => {
        ['flash-s','flash-e'].forEach(id => {
            const el = document.getElementById(id);
            if (el) { el.style.transition='opacity .5s'; el.style.opacity='0'; setTimeout(()=>el.remove(),500); }
        });
    }, 4000);
</script>
@stack('scripts')
</body>
</html>