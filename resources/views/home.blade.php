@extends('layouts.app')
@section('title', 'Mancingin — Toko Alat Pancing Terlengkap')

@section('content')

{{-- HERO --}}
<section class="wave-bg text-white py-20 px-4 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute bottom-0 left-0 right-0 h-32 bg-repeat-x" style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 1200 120%22><path d=%22M0,60 C200,100 400,20 600,60 C800,100 1000,20 1200,60 L1200,120 L0,120 Z%22 fill=%22white%22 opacity=%220.3%22/></svg>'); background-size: 1200px 120px;"></div>
    </div>
    <div class="max-w-7xl mx-auto relative z-10">
        <div class="flex flex-col md:flex-row items-center gap-12">
            <div class="flex-1 text-center md:text-left">
                <span class="inline-block bg-ocean-500 text-ocean-100 text-xs font-semibold px-3 py-1 rounded-full mb-4">🎣 #1 Toko Pancing Online</span>
                <h1 class="text-4xl md:text-6xl font-bold leading-tight mb-6">
                    Lengkapi <span class="text-ocean-300">Gear Mancing</span><br>Kamu Sekarang!
                </h1>
                <p class="text-ocean-200 text-lg mb-8 max-w-lg">
                    Ribuan produk alat pancing berkualitas. Dari joran, reel, umpan, hingga aksesoris lengkap. Pengiriman ke seluruh Indonesia!
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                    <a href="{{ route('products.index') }}" class="bg-white text-ocean-700 px-8 py-3 rounded-xl font-bold hover:bg-ocean-100 transition shadow-lg text-center">
                        🛒 Belanja Sekarang
                    </a>
                    <a href="{{ route('articles.index') }}" class="border-2 border-white text-white px-8 py-3 rounded-xl font-semibold hover:bg-ocean-700 transition text-center">
                        📖 Tips Mancing
                    </a>
                </div>
            </div>
            <div class="flex-1 flex justify-center">
                <div class="text-center">
                    <div class="text-9xl mb-4 animate-bounce">🎣</div>
                    <div class="flex gap-6 justify-center text-center">
                        <div class="bg-ocean-700 bg-opacity-60 rounded-xl px-4 py-3">
                            <div class="text-2xl font-bold">50+</div>
                            <div class="text-ocean-300 text-xs">Produk</div>
                        </div>
                        <div class="bg-ocean-700 bg-opacity-60 rounded-xl px-4 py-3">
                            <div class="text-2xl font-bold">6</div>
                            <div class="text-ocean-300 text-xs">Kategori</div>
                        </div>
                        <div class="bg-ocean-700 bg-opacity-60 rounded-xl px-4 py-3">
                            <div class="text-2xl font-bold">⚡</div>
                            <div class="text-ocean-300 text-xs">QRIS Ready</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- KATEGORI --}}
<section class="py-16 px-4">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-ocean-800">Kategori Produk</h2>
            <p class="text-gray-500 mt-2">Pilih kategori alat pancing yang kamu butuhkan</p>
        </div>
        <div class="grid grid-cols-3 md:grid-cols-6 gap-4">
            @php
            $icons = ['Joran'=>'🎋','Reel'=>'⚙️','Senar'=>'〰️','Kail'=>'🪝','Umpan'=>'🐛','Aksesoris'=>'🎒'];
            @endphp
            @foreach($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}"
               class="card-hover bg-white rounded-2xl p-4 text-center shadow-sm border border-ocean-100 group">
                <div class="text-4xl mb-2 group-hover:scale-110 transition inline-block">
                    {{ $icons[$category->name] ?? '🎣' }}
                </div>
                <div class="text-sm font-semibold text-ocean-800">{{ $category->name }}</div>
                <div class="text-xs text-gray-400 mt-1">{{ $category->products_count }} produk</div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- PRODUK UNGGULAN --}}
@if($featuredProducts->count())
<section class="py-16 px-4 bg-white">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-3xl font-bold text-ocean-800">⭐ Produk Unggulan</h2>
                <p class="text-gray-500 mt-1">Pilihan terbaik untuk para pemancing</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-ocean-600 hover:text-ocean-800 font-semibold text-sm flex items-center gap-1">
                Lihat semua <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            @foreach($featuredProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- PRODUK TERBARU --}}
<section class="py-16 px-4">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-3xl font-bold text-ocean-800">🆕 Produk Terbaru</h2>
                <p class="text-gray-500 mt-1">Koleksi paling baru di Mancingin</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-ocean-600 hover:text-ocean-800 font-semibold text-sm flex items-center gap-1">
                Lihat semua <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            @foreach($latestProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>

{{-- KENAPA MANCINGIN --}}
<section class="py-16 px-4 bg-ocean-800 text-white">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold">Kenapa Belanja di Mancingin?</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['🚀','Pengiriman Cepat','Pesanan diproses cepat dan dikirim ke seluruh Indonesia.'],
                ['💳','Bayar via QRIS','Pembayaran mudah dan aman menggunakan QRIS.'],
                ['🎣','Produk Berkualitas','Semua produk dipilih khusus untuk memenuhi kebutuhan pemancing.'],
            ] as [$icon, $title, $desc])
            <div class="text-center bg-ocean-700 rounded-2xl p-8">
                <div class="text-5xl mb-4">{{ $icon }}</div>
                <h3 class="font-bold text-xl mb-2">{{ $title }}</h3>
                <p class="text-ocean-300 text-sm">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ARTIKEL TERBARU --}}
@if($articles->count())
<section class="py-16 px-4 bg-white">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-3xl font-bold text-ocean-800">📰 Tips & Artikel Mancing</h2>
                <p class="text-gray-500 mt-1">Tips dan trik dari para ahli mancing</p>
            </div>
            <a href="{{ route('articles.index') }}" class="text-ocean-600 hover:text-ocean-800 font-semibold text-sm flex items-center gap-1">
                Lihat semua <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($articles as $article)
            <a href="{{ route('articles.show', $article->slug) }}" class="card-hover bg-ocean-50 rounded-2xl overflow-hidden border border-ocean-100 group">
                @if($article->thumbnail)
                <img src="{{ Storage::url($article->thumbnail) }}" alt="{{ $article->title }}"
                     class="w-full h-44 object-cover group-hover:scale-105 transition duration-300">
                @else
                <div class="w-full h-44 wave-bg flex items-center justify-center text-5xl">🎣</div>
                @endif
                <div class="p-5">
                    <p class="text-xs text-ocean-500 mb-2">{{ $article->created_at->format('d M Y') }} • {{ $article->author->name }}</p>
                    <h3 class="font-bold text-ocean-800 group-hover:text-ocean-600 transition line-clamp-2">{{ $article->title }}</h3>
                    <p class="text-gray-500 text-sm mt-2 line-clamp-2">{{ strip_tags($article->content) }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection