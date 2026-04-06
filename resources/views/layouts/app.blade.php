<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mancingin — Toko Alat Pancing')</title>
    <meta name="description" content="@yield('meta_description', 'Toko alat pancing terlengkap. Joran, Reel, Umpan, Kail, Aksesoris mancing.')">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ocean: {
                            50:  '#f0f6ff',
                            100: '#d6e8ff',
                            200: '#afd0ff',
                            300: '#77b0fc',
                            400: '#3d85f7',
                            500: '#1a62e8',
                            600: '#0b4f9e',
                            700: '#07306a',
                            800: '#052247',
                            900: '#03152e',
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; }
        .wave-bg {
            background: linear-gradient(135deg, #07306a 0%, #0b4f9e 50%, #1a62e8 100%);
        }
        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(11,79,158,0.15);
        }
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px; left: 0;
            width: 0; height: 2px;
            background: #afd0ff;
            transition: width 0.3s;
        }
        .nav-link:hover::after { width: 100%; }
    </style>
    @stack('styles')
</head>
<body class="bg-ocean-50 text-gray-800 min-h-screen flex flex-col">

    {{-- NAVBAR --}}
    <nav class="wave-bg shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-md group-hover:scale-110 transition">
                        <span class="text-ocean-700 text-xl">🎣</span>
                    </div>
                    <div>
                        <span class="text-white font-bold text-xl tracking-wide">Mancingin</span>
                        <p class="text-ocean-200 text-xs leading-none">Toko Alat Pancing</p>
                    </div>
                </a>

                {{-- Desktop Nav --}}
                <div class="hidden md:flex items-center gap-6">
                    <a href="{{ route('home') }}" class="nav-link text-white text-sm hover:text-ocean-200 transition">Beranda</a>
                    <a href="{{ route('products.index') }}" class="nav-link text-white text-sm hover:text-ocean-200 transition">Produk</a>
                    <a href="{{ route('articles.index') }}" class="nav-link text-white text-sm hover:text-ocean-200 transition">Artikel</a>
                </div>

                {{-- Right Side --}}
                <div class="flex items-center gap-3">
                    @auth
                        @if(!auth()->user()->isAdmin())
                        <a href="{{ route('cart.index') }}" class="relative text-white hover:text-ocean-200 transition">
                            <i class="fas fa-shopping-cart text-lg"></i>
                            @php $cartCount = auth()->user()->carts()->sum('quantity'); @endphp
                            @if($cartCount > 0)
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
                                {{ $cartCount > 9 ? '9+' : $cartCount }}
                            </span>
                            @endif
                        </a>
                        @endif

                        <div class="relative group">
                            <button class="flex items-center gap-2 text-white hover:text-ocean-200 transition text-sm">
                                <div class="w-8 h-8 bg-ocean-500 rounded-full flex items-center justify-center font-bold text-sm">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="hidden md:inline">{{ auth()->user()->name }}</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-ocean-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                                @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-ocean-50 rounded-t-xl">
                                    <i class="fas fa-tachometer-alt text-ocean-600 w-4"></i> Dashboard Admin
                                </a>
                                @else
                                <a href="{{ route('orders.history') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-ocean-50 rounded-t-xl">
                                    <i class="fas fa-box text-ocean-600 w-4"></i> Pesanan Saya
                                </a>
                                @endif
                                <hr class="border-gray-100">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-3 text-sm text-red-600 hover:bg-red-50 rounded-b-xl">
                                        <i class="fas fa-sign-out-alt w-4"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-white text-sm hover:text-ocean-200 transition">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-white text-ocean-700 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-ocean-100 transition shadow">
                            Daftar
                        </a>
                    @endauth

                    {{-- Mobile menu toggle --}}
                    <button id="mobileMenu" class="md:hidden text-white ml-2">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>

            {{-- Mobile Nav --}}
            <div id="mobileNav" class="hidden md:hidden pb-4 border-t border-ocean-600 mt-2">
                <div class="flex flex-col gap-2 pt-3">
                    <a href="{{ route('home') }}" class="text-white text-sm px-2 py-2 hover:bg-ocean-700 rounded-lg">🏠 Beranda</a>
                    <a href="{{ route('products.index') }}" class="text-white text-sm px-2 py-2 hover:bg-ocean-700 rounded-lg">🛒 Produk</a>
                    <a href="{{ route('articles.index') }}" class="text-white text-sm px-2 py-2 hover:bg-ocean-700 rounded-lg">📰 Artikel</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
    <div class="max-w-7xl mx-auto px-4 mt-4 w-full" id="flash-success">
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center justify-between">
            <span><i class="fas fa-check-circle mr-2 text-green-600"></i>{{ session('success') }}</span>
            <button onclick="document.getElementById('flash-success').remove()" class="text-green-600 hover:text-green-800">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    @endif
    @if(session('error'))
    <div class="max-w-7xl mx-auto px-4 mt-4 w-full" id="flash-error">
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl flex items-center justify-between">
            <span><i class="fas fa-exclamation-circle mr-2 text-red-600"></i>{{ session('error') }}</span>
            <button onclick="document.getElementById('flash-error').remove()" class="text-red-600 hover:text-red-800">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    @endif

    {{-- MAIN CONTENT --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="wave-bg text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-3xl">🎣</span>
                        <div>
                            <h3 class="font-bold text-xl">Mancingin</h3>
                            <p class="text-ocean-200 text-xs">Toko Alat Pancing Online</p>
                        </div>
                    </div>
                    <p class="text-ocean-200 text-sm leading-relaxed">
                        Temukan semua perlengkapan memancing terbaik. Kualitas premium, harga terjangkau, pengiriman cepat ke seluruh Indonesia.
                    </p>
                </div>
                <div>
                    <h4 class="font-semibold text-lg mb-4">Kategori</h4>
                    <ul class="space-y-2 text-ocean-200 text-sm">
                        @foreach(['Joran','Reel','Senar','Kail','Umpan','Aksesoris'] as $cat)
                        <li><a href="{{ route('products.index', ['category' => \Illuminate\Support\Str::slug($cat)]) }}" class="hover:text-white transition">{{ $cat }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-lg mb-4">Informasi</h4>
                    <ul class="space-y-2 text-ocean-200 text-sm">
                        <li><a href="{{ route('articles.index') }}" class="hover:text-white transition">Tips Mancing</a></li>
                        <li><a href="{{ route('orders.history') }}" class="hover:text-white transition">Riwayat Pesanan</a></li>
                    </ul>
                    <div class="mt-6">
                        <p class="text-ocean-200 text-sm mb-2">Ikuti kami:</p>
                        <div class="flex gap-3">
                            <a href="#" class="w-9 h-9 bg-ocean-700 hover:bg-ocean-500 rounded-full flex items-center justify-center transition">
                                <i class="fab fa-instagram text-sm"></i>
                            </a>
                            <a href="#" class="w-9 h-9 bg-ocean-700 hover:bg-ocean-500 rounded-full flex items-center justify-center transition">
                                <i class="fab fa-whatsapp text-sm"></i>
                            </a>
                            <a href="#" class="w-9 h-9 bg-ocean-700 hover:bg-ocean-500 rounded-full flex items-center justify-center transition">
                                <i class="fab fa-facebook text-sm"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="border-t border-ocean-700 mt-8 pt-6 text-center text-ocean-300 text-sm">
                &copy; {{ date('Y') }} Mancingin. All rights reserved. Made with ❤️ untuk para pemancing Indonesia.
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenu').addEventListener('click', function () {
            const nav = document.getElementById('mobileNav');
            nav.classList.toggle('hidden');
        });

        // Auto hide flash after 4s
        setTimeout(() => {
            ['flash-success','flash-error'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.style.transition = 'opacity 0.5s', el.style.opacity = '0',
                    setTimeout(() => el.remove(), 500);
            });
        }, 4000);
    </script>
    @stack('scripts')
</body>
</html>