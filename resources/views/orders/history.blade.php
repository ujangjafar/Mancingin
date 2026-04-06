@extends('layouts.app')
@section('title', 'Riwayat Pesanan — Mancingin')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-ocean-800">📦 Riwayat Pesanan</h1>
        <p class="text-gray-500 mt-1">Semua pesanan yang pernah kamu buat</p>
    </div>

    @if($orders->count())
    <div class="space-y-4">
        @foreach($orders as $order)
        @php
        $colors = [
            'pending'    => ['bg-yellow-100','text-yellow-700'],
            'diproses'   => ['bg-blue-100','text-blue-700'],
            'dikirim'    => ['bg-indigo-100','text-indigo-700'],
            'selesai'    => ['bg-green-100','text-green-700'],
            'dibatalkan' => ['bg-red-100','text-red-700'],
        ];
        [$badgeBg, $badgeText] = $colors[$order->status] ?? ['bg-gray-100','text-gray-700'];
        @endphp
        <div class="bg-white rounded-2xl border border-ocean-100 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div>
                    <p class="font-bold text-ocean-800">{{ $order->invoice_number }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                </div>
                <div class="text-right">
                    <span class="{{ $badgeBg }} {{ $badgeText }} text-xs font-bold px-3 py-1.5 rounded-full">
                        {{ $order->status_label }}
                    </span>
                </div>
            </div>

            <div class="px-6 py-4">
                <div class="flex gap-3 overflow-x-auto pb-2">
                    @foreach($order->items->take(4) as $item)
                    <div class="flex-shrink-0 text-center">
                        @if($item->product && $item->product->image)
                        <img src="{{ Storage::url($item->product->image) }}" alt="{{ $item->product->name }}"
                             class="w-14 h-14 object-cover rounded-xl border border-ocean-100">
                        @else
                        <div class="w-14 h-14 bg-ocean-100 rounded-xl flex items-center justify-center text-xl">🎣</div>
                        @endif
                        <p class="text-xs text-gray-400 mt-1">x{{ $item->quantity }}</p>
                    </div>
                    @endforeach
                    @if($order->items->count() > 4)
                    <div class="flex-shrink-0 w-14 h-14 bg-ocean-50 rounded-xl flex items-center justify-center text-sm font-bold text-ocean-600">
                        +{{ $order->items->count() - 4 }}
                    </div>
                    @endif
                </div>
            </div>

            <div class="flex items-center justify-between px-6 py-4 bg-ocean-50 border-t border-ocean-100">
                <div>
                    <span class="text-xs text-gray-500">{{ $order->items->sum('quantity') }} item • Total</span>
                    <span class="font-bold text-ocean-700 ml-1">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('orders.show', $order->invoice_number) }}"
                   class="wave-bg text-white text-sm px-4 py-2 rounded-xl font-semibold hover:opacity-90 transition">
                    Lihat Detail →
                </a>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>

    @else
    <div class="bg-white rounded-2xl border border-ocean-100 shadow-sm py-20 text-center">
        <div class="text-7xl mb-4">📦</div>
        <h2 class="text-2xl font-bold text-gray-600">Belum Ada Pesanan</h2>
        <p class="text-gray-400 mt-2 mb-8">Yuk mulai belanja alat pancing favoritmu!</p>
        <a href="{{ route('products.index') }}"
           class="wave-bg text-white px-8 py-3 rounded-xl font-bold hover:opacity-90 transition inline-block">
            🛒 Belanja Sekarang
        </a>
    </div>
    @endif
</div>
@endsection