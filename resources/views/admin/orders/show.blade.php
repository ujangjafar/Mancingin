@extends('layouts.admin')
@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan')
@section('page-subtitle', $order->invoice_number)

@section('content')
<div class="max-w-4xl">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- DETAIL ITEMS --}}
        <div class="lg:col-span-2 space-y-5">

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="wave-bg px-6 py-4 flex items-center justify-between">
                    <h2 class="text-white font-bold">🛒 Item Pesanan</h2>
                    <span class="text-ocean-200 text-sm font-mono">{{ $order->invoice_number }}</span>
                </div>
                <div class="p-6 space-y-4">
                    @foreach($order->items as $item)
                    <div class="flex gap-4 items-center pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                        @if($item->product?->image)
                        <img src="{{ Storage::url($item->product->image) }}" class="w-14 h-14 rounded-xl object-cover border border-gray-100">
                        @else
                        <div class="w-14 h-14 bg-ocean-100 rounded-xl flex items-center justify-center text-2xl">🎣</div>
                        @endif
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800">{{ $item->product->name ?? 'Produk dihapus' }}</p>
                            <p class="text-xs text-gray-400">{{ $item->quantity }} x Rp {{ number_format($item->price,0,',','.') }}</p>
                        </div>
                        <p class="font-bold text-ocean-700">Rp {{ number_format($item->subtotal,0,',','.') }}</p>
                    </div>
                    @endforeach

                    <div class="pt-4 border-t-2 border-dashed border-ocean-100 flex justify-between items-center font-bold text-ocean-800 text-lg">
                        <span>Total</span>
                        <span>Rp {{ number_format($order->total_amount,0,',','.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Bukti Bayar --}}
            @if($order->payment_proof)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-receipt text-ocean-500"></i> Bukti Pembayaran
                </h2>
                <img src="{{ Storage::url($order->payment_proof) }}" alt="Bukti Bayar"
                     class="max-h-72 rounded-xl border border-gray-200 shadow-sm">
            </div>
            @endif
        </div>

        {{-- SIDEBAR INFO --}}
        <div class="space-y-5">

            {{-- Update Status --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-tasks text-ocean-500"></i> Update Status
                </h3>
                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400 mb-3">
                        @foreach(['pending'=>'⏳ Pending','diproses'=>'🔄 Diproses','dikirim'=>'🚚 Dikirim','selesai'=>'✅ Selesai','dibatalkan'=>'❌ Dibatalkan'] as $val => $lbl)
                        <option value="{{ $val }}" {{ $order->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                    <button type="submit"
                        class="w-full wave-bg text-white py-2.5 rounded-xl font-semibold text-sm hover:opacity-90 transition">
                        Update Status
                    </button>
                </form>
            </div>

            {{-- Info Customer --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-user text-ocean-500"></i> Info Customer
                </h3>
                <div class="space-y-2 text-sm">
                    <div>
                        <p class="text-gray-400 text-xs">Nama</p>
                        <p class="font-semibold text-gray-700">{{ $order->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs">Email</p>
                        <p class="font-semibold text-gray-700">{{ $order->user->email }}</p>
                    </div>
                </div>
            </div>

            {{-- Pengiriman --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-map-marker-alt text-ocean-500"></i> Pengiriman
                </h3>
                <div class="space-y-2 text-sm">
                    <div>
                        <p class="text-gray-400 text-xs">Penerima</p>
                        <p class="font-semibold text-gray-700">{{ $order->shipping_name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs">Telepon</p>
                        <p class="font-semibold text-gray-700">{{ $order->shipping_phone }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs">Alamat</p>
                        <p class="font-semibold text-gray-700">{{ $order->shipping_address }}</p>
                    </div>
                    @if($order->notes)
                    <div>
                        <p class="text-gray-400 text-xs">Catatan</p>
                        <p class="italic text-gray-600">{{ $order->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <a href="{{ route('admin.orders.index') }}"
           class="border border-gray-200 text-gray-600 px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-gray-50 transition inline-flex items-center gap-2">
            ← Kembali ke Daftar Pesanan
        </a>
    </div>
</div>
@endsection