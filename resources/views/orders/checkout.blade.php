@extends('layouts.app')
@section('title', 'Checkout — Mancingin')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-ocean-800">📦 Checkout</h1>
        <p class="text-gray-500 mt-1">Lengkapi data pengiriman untuk melanjutkan pesanan</p>
    </div>

    {{-- Step Indicator --}}
    <div class="flex items-center gap-0 mb-10 max-w-md">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 wave-bg text-white rounded-full flex items-center justify-center text-sm font-bold">✓</div>
            <span class="text-sm font-semibold text-ocean-700">Keranjang</span>
        </div>
        <div class="flex-1 h-1 bg-ocean-600 mx-2"></div>
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 wave-bg text-white rounded-full flex items-center justify-center text-sm font-bold">2</div>
            <span class="text-sm font-semibold text-ocean-700">Checkout</span>
        </div>
        <div class="flex-1 h-1 bg-gray-200 mx-2"></div>
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-gray-200 text-gray-400 rounded-full flex items-center justify-center text-sm font-bold">3</div>
            <span class="text-sm text-gray-400">Bayar</span>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">

        {{-- FORM CHECKOUT --}}
        <div class="flex-1">
            <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
                @csrf

                {{-- Error --}}
                @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                    <div class="flex items-start gap-2">
                        <i class="fas fa-exclamation-circle text-red-500 mt-0.5"></i>
                        <div>
                            @foreach($errors->all() as $error)
                            <p class="text-red-700 text-sm">{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                {{-- Data Penerima --}}
                <div class="bg-white rounded-2xl border border-ocean-100 shadow-sm p-6 mb-5">
                    <h2 class="font-bold text-ocean-800 text-lg mb-5 flex items-center gap-2">
                        <i class="fas fa-map-marker-alt text-ocean-500"></i> Data Pengiriman
                    </h2>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Nama Penerima <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="shipping_name"
                                   value="{{ old('shipping_name', auth()->user()->name) }}"
                                   placeholder="Nama lengkap penerima paket"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400 @error('shipping_name') border-red-400 @enderror">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                No. Telepon Penerima <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="shipping_phone"
                                   value="{{ old('shipping_phone', auth()->user()->phone) }}"
                                   placeholder="08xxxxxxxxxx"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400 @error('shipping_phone') border-red-400 @enderror">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Alamat Pengiriman Lengkap <span class="text-red-500">*</span>
                            </label>
                            <textarea name="shipping_address" rows="4"
                                      placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota, Provinsi, Kode Pos"
                                      class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400 @error('shipping_address') border-red-400 @enderror resize-none">{{ old('shipping_address', auth()->user()->address) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Catatan Pesanan (Opsional)
                            </label>
                            <textarea name="notes" rows="2"
                                      placeholder="Contoh: Tolong dibungkus dengan baik"
                                      class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400 resize-none">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Metode Pembayaran --}}
                <div class="bg-white rounded-2xl border border-ocean-100 shadow-sm p-6 mb-5">
                    <h2 class="font-bold text-ocean-800 text-lg mb-5 flex items-center gap-2">
                        <i class="fas fa-credit-card text-ocean-500"></i> Metode Pembayaran
                    </h2>
                    <div class="border-2 border-ocean-500 rounded-xl p-4 flex items-center gap-4 bg-ocean-50">
                        <div class="w-14 h-14 bg-white rounded-xl flex items-center justify-center shadow-sm text-2xl font-bold text-ocean-700">
                            QR
                        </div>
                        <div>
                            <p class="font-bold text-ocean-800">QRIS</p>
                            <p class="text-sm text-gray-500">Scan QR Code — Semua e-wallet & m-banking</p>
                        </div>
                        <div class="ml-auto">
                            <i class="fas fa-check-circle text-ocean-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <button type="submit"
                    class="w-full wave-bg text-white py-4 rounded-xl font-bold text-lg hover:opacity-90 transition flex items-center justify-center gap-2">
                    <i class="fas fa-lock"></i> Buat Pesanan & Lanjut Bayar
                </button>
            </form>
        </div>

        {{-- RINGKASAN ORDER --}}
        <div class="lg:w-80 flex-shrink-0">
            <div class="bg-white rounded-2xl border border-ocean-100 shadow-sm p-6 sticky top-24">
                <h2 class="font-bold text-ocean-800 text-lg mb-5">🧾 Ringkasan Pesanan</h2>

                <div class="space-y-3 mb-4 max-h-64 overflow-y-auto">
                    @foreach($carts as $cart)
                    <div class="flex gap-3 items-center">
                        @if($cart->product->image)
                        <img src="{{ Storage::url($cart->product->image) }}" alt="{{ $cart->product->name }}"
                             class="w-12 h-12 object-cover rounded-lg border border-ocean-100 flex-shrink-0">
                        @else
                        <div class="w-12 h-12 bg-ocean-100 rounded-lg flex items-center justify-center text-xl flex-shrink-0">🎣</div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700 line-clamp-1">{{ $cart->product->name }}</p>
                            <p class="text-xs text-gray-400">x{{ $cart->quantity }}</p>
                        </div>
                        <p class="text-sm font-semibold text-ocean-700 flex-shrink-0">
                            Rp {{ number_format($cart->quantity * $cart->product->price, 0, ',', '.') }}
                        </p>
                    </div>
                    @endforeach
                </div>

                <div class="border-t border-dashed border-ocean-200 pt-4">
                    <div class="flex justify-between items-center mb-2 text-sm text-gray-600">
                        <span>Subtotal ({{ $carts->sum('quantity') }} item)</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center mb-2 text-sm text-gray-600">
                        <span>Ongkos Kirim</span>
                        <span class="text-green-600 font-medium">Ditentukan Admin</span>
                    </div>
                    <div class="flex justify-between items-center font-bold text-ocean-800 text-lg mt-3 pt-3 border-t border-ocean-100">
                        <span>Total</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection