@extends('layouts.admin')
@section('title', 'Manajemen Pesanan')
@section('page-title', 'Manajemen Pesanan')
@section('page-subtitle', 'Kelola semua pesanan masuk')

@section('content')

{{-- Filter --}}
<div class="flex flex-col sm:flex-row gap-3 mb-6">
    <form method="GET" class="flex gap-2 flex-1">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Invoice / nama customer..."
               class="flex-1 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400">
        <select name="status" class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400">
            <option value="">Semua Status</option>
            @foreach(['pending'=>'Pending','diproses'=>'Diproses','dikirim'=>'Dikirim','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'] as $val => $lbl)
            <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
            @endforeach
        </select>
        <button type="submit" class="wave-bg text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 transition">
            <i class="fas fa-search"></i>
        </button>
        @if(request()->hasAny(['search','status']))
        <a href="{{ route('admin.orders.index') }}" class="border border-gray-200 text-gray-500 px-4 py-2.5 rounded-xl text-sm hover:bg-gray-50">Reset</a>
        @endif
    </form>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr class="text-left text-xs text-gray-500">
                    <th class="px-5 py-4 font-semibold">Invoice</th>
                    <th class="px-5 py-4 font-semibold">Customer</th>
                    <th class="px-5 py-4 font-semibold">Total</th>
                    <th class="px-5 py-4 font-semibold">Pembayaran</th>
                    <th class="px-5 py-4 font-semibold">Status</th>
                    <th class="px-5 py-4 font-semibold">Tanggal</th>
                    <th class="px-5 py-4 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($orders as $order)
                @php
                $sc = ['pending'=>'bg-yellow-100 text-yellow-700','diproses'=>'bg-blue-100 text-blue-700',
                       'dikirim'=>'bg-indigo-100 text-indigo-700','selesai'=>'bg-green-100 text-green-700',
                       'dibatalkan'=>'bg-red-100 text-red-700'];
                @endphp
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-4 font-mono text-xs font-bold text-ocean-700">{{ $order->invoice_number }}</td>
                    <td class="px-5 py-4">
                        <p class="font-medium text-gray-700">{{ $order->user->name }}</p>
                        <p class="text-xs text-gray-400">{{ $order->user->email }}</p>
                    </td>
                    <td class="px-5 py-4 font-semibold">Rp {{ number_format($order->total_amount,0,',','.') }}</td>
                    <td class="px-5 py-4">
                        @if($order->payment_proof)
                        <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded-full">
                            <i class="fas fa-check mr-1"></i>Ada
                        </span>
                        @else
                        <span class="bg-gray-100 text-gray-500 text-xs font-bold px-2 py-1 rounded-full">Belum</span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        <span class="{{ $sc[$order->status] ?? 'bg-gray-100 text-gray-700' }} text-xs font-bold px-2.5 py-1 rounded-full">
                            {{ $order->status_label }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-gray-400 text-xs">{{ $order->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-4">
                        <a href="{{ route('admin.orders.show', $order->id) }}"
                           class="bg-ocean-50 text-ocean-600 hover:bg-ocean-100 px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                            Detail →
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-16 text-gray-400"><div class="text-4xl mb-2">📦</div><p>Belum ada pesanan</p></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-gray-100">{{ $orders->links() }}</div>
</div>
@endsection