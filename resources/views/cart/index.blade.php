@extends('layouts.app')
@section('title', 'Keranjang Belanja — Mancingin')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-ocean-800">🛒 Keranjang Belanja</h1>
        <p class="text-gray-500 mt-1">Review produk sebelum checkout</p>
    </div>

    @if($carts->count())
    <div class="flex flex-col lg:flex-row gap-8">

        {{-- DAFTAR PRODUK --}}
        <div class="flex-1 space-y-4">
            @foreach($carts as $cart)
            <div class="bg-white rounded-2xl border border-ocean-100 shadow-sm p-5 flex gap-4 items-start">

                {{-- Gambar --}}
                <a href="{{ route('products.show', $cart->product->slug) }}" class="flex-shrink-0">
                    @if($cart->product->image)
                    <img src="{{ Storage::url($cart->product->image) }}" alt="{{ $cart->product->name }}"
                         class="w-24 h-24 object-cover rounded-xl border border-ocean-100">
                    @else
                    <div class="w-24 h-24 bg-ocean-100 rounded-xl flex items-center justify-center text-3xl">🎣</div>
                    @endif
                </a>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <span class="text-xs text-ocean-500 font-medium">{{ $cart->product->category->name }}</span>
                    <h3 class="font-semibold text-gray-800 mt-0.5 line-clamp-2">
                        <a href="{{ route('products.show', $cart->product->slug) }}" class="hover:text-ocean-700">
                            {{ $cart->product->name }}
                        </a>
                    </h3>
                    <p class="text-ocean-700 font-bold mt-1">{{ $cart->product->formatted_price }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">Stok tersedia: {{ $cart->product->stock }}</p>
                </div>

                {{-- Qty & Hapus --}}
                <div class="flex flex-col items-end gap-3 flex-shrink-0">
                    {{-- Update qty --}}
                    <form action="{{ route('cart.update', $cart->id) }}" method="POST" class="flex items-center gap-1">
                        @csrf @method('PATCH')
                        <div class="flex items-center border border-ocean-200 rounded-xl overflow-hidden">
                            <button type="button" onclick="changeCartQty(this, -1)"
                                class="px-3 py-2 bg-ocean-50 hover:bg-ocean-100 text-ocean-700 font-bold text-sm transition">−</button>
                            <input type="number" name="quantity" value="{{ $cart->quantity }}"
                                   min="1" max="{{ $cart->product->stock }}"
                                   class="w-12 text-center py-2 border-0 focus:outline-none text-sm font-semibold">
                            <button type="button" onclick="changeCartQty(this, 1)"
                                class="px-3 py-2 bg-ocean-50 hover:bg-ocean-100 text-ocean-700 font-bold text-sm transition">+</button>
                        </div>
                        <button type="submit" class="bg-ocean-600 text-white text-xs px-3 py-2 rounded-xl hover:bg-ocean-700 transition">
                            Update
                        </button>
                    </form>

                    {{-- Subtotal --}}
                    <p class="font-bold text-ocean-800 text-sm">
                        Subtotal: Rp {{ number_format($cart->quantity * $cart->product->price, 0, ',', '.') }}
                    </p>

                    {{-- Hapus --}}
                    <form action="{{ route('cart.destroy', $cart->id) }}" method="POST"
                          onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-600 text-xs flex items-center gap-1 transition">
                            <i class="fas fa-trash-alt"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        {{-- RINGKASAN BELANJA --}}
        <div class="lg:w-80 flex-shrink-0">
            <div class="bg-white rounded-2xl border border-ocean-100 shadow-sm p-6 sticky top-24">
                <h2 class="font-bold text-ocean-800 text-lg mb-5">📋 Ringkasan Belanja</h2>

                <div class="space-y-3 mb-5">
                    @foreach($carts as $cart)
                    <div class="flex justify-between text-sm text-gray-600">
                        <span class="line-clamp-1 flex-1 mr-2">{{ $cart->product->name }} x{{ $cart->quantity }}</span>
                        <span class="font-medium flex-shrink-0">Rp {{ number_format($cart->quantity * $cart->product->price, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>

                <div class="border-t border-dashed border-ocean-200 pt-4 mb-5">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-gray-700">Total</span>
                        <span class="font-bold text-ocean-700 text-xl">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <a href="{{ route('checkout') }}"
                   class="block w-full wave-bg text-white py-3 rounded-xl font-bold text-center hover:opacity-90 transition">
                    Lanjut Checkout →
                </a>
                <a href="{{ route('products.index') }}"
                   class="block text-center text-ocean-600 text-sm mt-3 hover:underline">
                    ← Lanjut Belanja
                </a>
            </div>
        </div>
    </div>

    @else
    {{-- Keranjang Kosong --}}
    <div class="bg-white rounded-2xl border border-ocean-100 shadow-sm py-20 text-center">
        <div class="text-8xl mb-4">🛒</div>
        <h2 class="text-2xl font-bold text-gray-600">Keranjang Kamu Kosong</h2>
        <p class="text-gray-400 mt-2 mb-8">Yuk temukan alat pancing favoritmu!</p>
        <a href="{{ route('products.index') }}"
           class="wave-bg text-white px-8 py-3 rounded-xl font-bold hover:opacity-90 transition inline-block">
            🛒 Mulai Belanja
        </a>
    </div>
    @endif
</div>

@push('scripts')
<script>
    function changeCartQty(btn, delta) {
        const container = btn.closest('form');
        const input = container.querySelector('input[name="quantity"]');
        const max = parseInt(input.max);
        const newVal = parseInt(input.value) + delta;
        if (newVal >= 1 && newVal <= max) input.value = newVal;
    }
</script>
@endpush
@endsection