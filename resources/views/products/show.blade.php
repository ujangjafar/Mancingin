@extends('layouts.app')
@section('title', $product->name . ' — Mancingin')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">

    {{-- Breadcrumb --}}
    <nav class="text-sm text-gray-500 mb-6 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-ocean-600">Beranda</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <a href="{{ route('products.index') }}" class="hover:text-ocean-600">Produk</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-ocean-600">{{ $product->category->name }}</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-700 font-medium">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 bg-white rounded-2xl shadow-sm border border-ocean-100 p-8">

        {{-- Gambar Produk --}}
        <div>
            @if($product->image)
            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}"
                 class="w-full rounded-2xl object-cover max-h-96 border border-ocean-100">
            @else
            <div class="w-full h-96 bg-ocean-100 rounded-2xl flex items-center justify-center text-8xl">🎣</div>
            @endif
        </div>

        {{-- Info Produk --}}
        <div class="flex flex-col justify-between">
            <div>
                <span class="inline-block bg-ocean-100 text-ocean-700 text-xs font-semibold px-3 py-1 rounded-full mb-3">
                    {{ $product->category->name }}
                </span>
                @if($product->is_featured)
                <span class="inline-block bg-yellow-100 text-yellow-700 text-xs font-semibold px-3 py-1 rounded-full mb-3 ml-1">
                    ⭐ Produk Unggulan
                </span>
                @endif

                <h1 class="text-2xl md:text-3xl font-bold text-ocean-900 mt-2">{{ $product->name }}</h1>
                <p class="text-3xl font-bold text-ocean-600 mt-4">{{ $product->formatted_price }}</p>

                <div class="flex items-center gap-3 mt-4">
                    @if($product->stock > 0)
                        <span class="flex items-center gap-1 text-green-600 text-sm font-semibold">
                            <i class="fas fa-check-circle"></i> Stok Tersedia ({{ $product->stock }})
                        </span>
                    @else
                        <span class="flex items-center gap-1 text-red-500 text-sm font-semibold">
                            <i class="fas fa-times-circle"></i> Stok Habis
                        </span>
                    @endif
                </div>

                <div class="mt-6">
                    <h3 class="font-semibold text-gray-700 mb-2">Deskripsi Produk</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">{{ $product->description ?? 'Tidak ada deskripsi.' }}</p>
                </div>
            </div>

            {{-- Tombol Tambah ke Keranjang --}}
            <div class="mt-8">
                @auth
                    @if(!auth()->user()->isAdmin())
                        @if($product->stock > 0)
                        <form action="{{ route('cart.add') }}" method="POST" class="flex gap-3 items-center">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="flex items-center border border-ocean-200 rounded-xl overflow-hidden">
                                <button type="button" onclick="changeQty(-1)"
                                    class="px-4 py-3 bg-ocean-50 hover:bg-ocean-100 text-ocean-700 font-bold transition">−</button>
                                <input type="number" name="quantity" id="qty" value="1" min="1" max="{{ $product->stock }}"
                                    class="w-16 text-center py-3 border-0 focus:outline-none font-semibold">
                                <button type="button" onclick="changeQty(1)"
                                    class="px-4 py-3 bg-ocean-50 hover:bg-ocean-100 text-ocean-700 font-bold transition">+</button>
                            </div>
                            <button type="submit" class="flex-1 wave-bg text-white py-3 rounded-xl font-bold hover:opacity-90 transition flex items-center justify-center gap-2">
                                <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                            </button>
                        </form>
                        @else
                        <button disabled class="w-full bg-gray-200 text-gray-500 py-3 rounded-xl font-bold cursor-not-allowed">
                            Stok Habis
                        </button>
                        @endif
                    @endif
                @else
                <a href="{{ route('login') }}" class="block w-full wave-bg text-white py-3 rounded-xl font-bold text-center hover:opacity-90 transition">
                    <i class="fas fa-sign-in-alt mr-2"></i> Login untuk Membeli
                </a>
                @endauth
            </div>
        </div>
    </div>

    {{-- PRODUK TERKAIT --}}
    @if($related->count())
    <div class="mt-16">
        <h2 class="text-2xl font-bold text-ocean-800 mb-6">Produk Serupa</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            @foreach($related as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
    function changeQty(delta) {
        const input = document.getElementById('qty');
        const max = parseInt(input.max);
        const newVal = parseInt(input.value) + delta;
        if (newVal >= 1 && newVal <= max) input.value = newVal;
    }
</script>
@endpush
@endsection