@extends('layouts.app')
@section('title', 'Produk — Mancingin')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-ocean-800">🛒 Semua Produk</h1>
        <p class="text-gray-500 mt-1">Temukan perlengkapan mancing terbaik untuk kamu</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">

        {{-- SIDEBAR FILTER --}}
        <aside class="lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-2xl shadow-sm border border-ocean-100 p-6 sticky top-24">
                <h3 class="font-bold text-ocean-800 mb-4 text-lg">🔽 Filter Produk</h3>

                <form method="GET" action="{{ route('products.index') }}">
                    {{-- Search --}}
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Cari Produk</label>
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Nama produk..."
                                   class="w-full border border-gray-200 rounded-xl px-4 py-2 pl-9 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400 text-xs"></i>
                        </div>
                    </div>

                    {{-- Kategori --}}
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                        <div class="space-y-2">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }} class="text-ocean-600">
                                <span class="text-sm text-gray-700">Semua Kategori</span>
                            </label>
                            @foreach($categories as $category)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="category" value="{{ $category->slug }}"
                                       {{ request('category') === $category->slug ? 'checked' : '' }}
                                       class="text-ocean-600">
                                <span class="text-sm text-gray-700">{{ $category->name }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Sort --}}
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Urutkan</label>
                        <select name="sort" class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400">
                            <option value="newest" {{ request('sort','newest')==='newest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price_asc" {{ request('sort')==='price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="price_desc" {{ request('sort')==='price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full wave-bg text-white py-2 rounded-xl font-semibold text-sm hover:opacity-90 transition">
                        Terapkan Filter
                    </button>
                    @if(request()->hasAny(['search','category','sort']))
                    <a href="{{ route('products.index') }}" class="block text-center text-ocean-600 text-sm mt-2 hover:underline">
                        Reset Filter
                    </a>
                    @endif
                </form>
            </div>
        </aside>

        {{-- PRODUK GRID --}}
        <div class="flex-1">
            <div class="flex items-center justify-between mb-5">
                <p class="text-gray-500 text-sm">
                    Menampilkan <span class="font-semibold text-ocean-700">{{ $products->total() }}</span> produk
                    @if(request('search')) untuk "<span class="font-semibold">{{ request('search') }}</span>" @endif
                </p>
            </div>

            @if($products->count())
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-5">
                @foreach($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>

            @else
            <div class="text-center py-20">
                <div class="text-6xl mb-4">🎣</div>
                <h3 class="text-xl font-bold text-gray-600">Produk tidak ditemukan</h3>
                <p class="text-gray-400 mt-2">Coba ubah filter atau kata kunci pencarian</p>
                <a href="{{ route('products.index') }}" class="mt-4 inline-block wave-bg text-white px-6 py-2 rounded-xl font-semibold">
                    Reset Pencarian
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection