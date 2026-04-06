@extends('layouts.app')
@section('title', 'Detail Pesanan ' . $order->invoice_number . ' — Mancingin')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">

    {{-- Header Status --}}
    @php
    $statusConfig = [
        'pending'    => ['bg-yellow-50','border-yellow-200','text-yellow-800','⏳','Menunggu Pembayaran'],
        'diproses'   => ['bg-blue-50','border-blue-200','text-blue-800','🔄','Sedang Diverifikasi'],
        'dikirim'    => ['bg-indigo-50','border-indigo-200','text-indigo-800','🚚','Sedang Dikirim'],
        'selesai'    => ['bg-green-50','border-green-200','text-green-800','✅','Pesanan Selesai'],
        'dibatalkan' => ['bg-red-50','border-red-200','text-red-800','❌','Pesanan Dibatalkan'],
    ];
    [$bgColor, $borderColor, $textColor, $icon, $label] = $statusConfig[$order->status];
    @endphp

    <div class="{{ $bgColor }} border {{ $borderColor }} {{ $textColor }} rounded-2xl p-6 mb-6 text-center">
        <div class="text-5xl mb-2">{{ $icon }}</div>
        <h1 class="text-2xl font-bold">{{ $label }}</h1>
        <p class="text-sm mt-1 opacity-80">Invoice: <span class="font-bold">{{ $order->invoice_number }}</span></p>
        <p class="text-xs mt-1 opacity-60">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
    </div>

    {{-- Detail Pesanan --}}
    <div class="bg-white rounded-2xl border border-ocean-100 shadow-sm mb-5 overflow-hidden">
        <div class="wave-bg px-6 py-4">
            <h2 class="text-white font-bold flex items-center gap-2">
                <i class="fas fa-box"></i> Detail Pesanan
            </h2>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($order->items as $item)
                <div class="flex gap-4 items-center pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                    @if($item->product && $item->product->image)
                    <img src="{{ Storage::url($item->product->image) }}" alt="{{ $item->product->name }}"
                         class="w-16 h-16 object-cover rounded-xl border border-ocean-100 flex-shrink-0">
                    @else
                    <div class="w-16 h-16 bg-ocean-100 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">🎣</div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-800">{{ $item->product->name ?? 'Produk dihapus' }}</p>
                        <p class="text-sm text-gray-400">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                    </div>
                    <p class="font-bold text-ocean-700 flex-shrink-0">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                </div>
                @endforeach
            </div>

            <div class="mt-5 pt-4 border-t-2 border-dashed border-ocean-100">
                <div class="flex justify-between items-center font-bold text-ocean-800 text-lg">
                    <span>Total Pembayaran</span>
                    <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Info Pengiriman --}}
    <div class="bg-white rounded-2xl border border-ocean-100 shadow-sm mb-5 p-6">
        <h2 class="font-bold text-ocean-800 mb-4 flex items-center gap-2">
            <i class="fas fa-map-marker-alt text-ocean-500"></i> Info Pengiriman
        </h2>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-400 text-xs mb-1">Penerima</p>
                <p class="font-semibold text-gray-700">{{ $order->shipping_name }}</p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">No. Telepon</p>
                <p class="font-semibold text-gray-700">{{ $order->shipping_phone }}</p>
            </div>
            <div class="col-span-2">
                <p class="text-gray-400 text-xs mb-1">Alamat</p>
                <p class="font-semibold text-gray-700">{{ $order->shipping_address }}</p>
            </div>
            @if($order->notes)
            <div class="col-span-2">
                <p class="text-gray-400 text-xs mb-1">Catatan</p>
                <p class="text-gray-600 italic">{{ $order->notes }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Bukti Bayar --}}
    @if($order->payment_proof)
    <div class="bg-white rounded-2xl border border-ocean-100 shadow-sm mb-5 p-6">
        <h2 class="font-bold text-ocean-800 mb-4 flex items-center gap-2">
            <i class="fas fa-receipt text-ocean-500"></i> Bukti Pembayaran
        </h2>
        <img src="{{ Storage::url($order->payment_proof) }}" alt="Bukti Bayar"
             class="max-h-64 rounded-xl border border-gray-200 shadow-sm">
    </div>
    @elseif($order->status === 'pending')
    <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-5 mb-5 flex items-center justify-between">
        <div>
            <p class="font-semibold text-yellow-800">⏳ Belum ada bukti pembayaran</p>
            <p class="text-sm text-yellow-600 mt-1">Silakan lanjutkan pembayaran QRIS</p>
        </div>
        <a href="{{ route('payment', $order->id) }}"
           class="wave-bg text-white px-5 py-2 rounded-xl font-semibold text-sm hover:opacity-90 transition flex-shrink-0 ml-4">
            Bayar Sekarang
        </a>
    </div>
    @endif

    {{-- Tombol --}}
    <div class="flex gap-3">
        <a href="{{ route('orders.history') }}"
           class="flex-1 border-2 border-ocean-600 text-ocean-700 py-3 rounded-xl font-semibold text-center hover:bg-ocean-50 transition">
            ← Riwayat Pesanan
        </a>
        <a href="{{ route('products.index') }}"
           class="flex-1 wave-bg text-white py-3 rounded-xl font-semibold text-center hover:opacity-90 transition">
            🛒 Belanja Lagi
        </a>
    </div>
</div>
@endsection