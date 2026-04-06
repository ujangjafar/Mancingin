@extends('layouts.admin')
@section('title', 'Dashboard Admin — Mancingin')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat datang, ' . auth()->user()->name . '!')

@section('content')

{{-- STAT CARDS --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    @php
    $cards = [
        ['label'=>'Total Pesanan',    'value'=>$stats['total_orders'],                      'icon'=>'fas fa-shopping-bag', 'color'=>'blue',   'sub'=>$stats['pending_orders'].' pending'],
        ['label'=>'Pendapatan',       'value'=>'Rp '.number_format($stats['total_revenue'],0,',','.'), 'icon'=>'fas fa-wallet','color'=>'green','sub'=>'dari pesanan aktif'],
        ['label'=>'Total Produk',     'value'=>$stats['total_products'],                    'icon'=>'fas fa-fish',         'color'=>'indigo', 'sub'=>$stats['out_of_stock'].' habis stok'],
        ['label'=>'Total Customer',   'value'=>$stats['total_users'],                       'icon'=>'fas fa-users',        'color'=>'purple', 'sub'=>'pengguna terdaftar'],
    ];
    $colorMap = ['blue'=>['bg-blue-50','text-blue-600','bg-blue-100'],'green'=>['bg-green-50','text-green-600','bg-green-100'],
                 'indigo'=>['bg-indigo-50','text-indigo-600','bg-indigo-100'],'purple'=>['bg-purple-50','text-purple-600','bg-purple-100']];
    @endphp

    @foreach($cards as $card)
    @php [$bg,$text,$iconBg] = $colorMap[$card['color']]; @endphp
    <div class="{{ $bg }} rounded-2xl p-5 border border-white shadow-sm">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-gray-500 text-xs font-medium mb-1">{{ $card['label'] }}</p>
                <p class="{{ $text }} font-bold text-xl leading-tight">{{ $card['value'] }}</p>
                <p class="text-gray-400 text-xs mt-1">{{ $card['sub'] }}</p>
            </div>
            <div class="{{ $iconBg }} p-3 rounded-xl">
                <i class="{{ $card['icon'] }} {{ $text }} text-lg"></i>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

    {{-- GRAFIK PENDAPATAN --}}
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-chart-line text-ocean-600"></i> Pendapatan 7 Hari Terakhir
        </h2>
        <canvas id="revenueChart" height="120"></canvas>
    </div>

    {{-- STOK RENDAH --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-exclamation-triangle text-yellow-500"></i> Stok Hampir Habis
        </h2>
        @if($lowStockProducts->count())
        <div class="space-y-3">
            @foreach($lowStockProducts as $product)
            <div class="flex items-center gap-3">
                @if($product->image)
                <img src="{{ Storage::url($product->image) }}" class="w-10 h-10 rounded-lg object-cover border border-gray-100">
                @else
                <div class="w-10 h-10 bg-ocean-100 rounded-lg flex items-center justify-center text-lg">🎣</div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-700 truncate">{{ $product->name }}</p>
                    <p class="text-xs text-gray-400">{{ $product->category->name }}</p>
                </div>
                <span class="{{ $product->stock == 0 ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700' }} text-xs font-bold px-2 py-1 rounded-full">
                    {{ $product->stock }} sisa
                </span>
            </div>
            @endforeach
        </div>
        <a href="{{ route('admin.products.index') }}" class="block text-center text-ocean-600 text-xs mt-4 hover:underline">
            Lihat semua produk →
        </a>
        @else
        <div class="text-center py-8 text-gray-400">
            <i class="fas fa-check-circle text-green-400 text-3xl mb-2"></i>
            <p class="text-sm">Semua stok aman</p>
        </div>
        @endif
    </div>
</div>

{{-- PESANAN TERBARU --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <div class="flex items-center justify-between mb-5">
        <h2 class="font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-clock text-ocean-600"></i> Pesanan Terbaru
        </h2>
        <a href="{{ route('admin.orders.index') }}" class="text-ocean-600 text-sm hover:underline">Lihat semua →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-400 border-b border-gray-100">
                    <th class="pb-3 font-semibold">Invoice</th>
                    <th class="pb-3 font-semibold">Customer</th>
                    <th class="pb-3 font-semibold">Total</th>
                    <th class="pb-3 font-semibold">Status</th>
                    <th class="pb-3 font-semibold">Tanggal</th>
                    <th class="pb-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($recentOrders as $order)
                @php
                $sc = ['pending'=>'bg-yellow-100 text-yellow-700','diproses'=>'bg-blue-100 text-blue-700',
                       'dikirim'=>'bg-indigo-100 text-indigo-700','selesai'=>'bg-green-100 text-green-700',
                       'dibatalkan'=>'bg-red-100 text-red-700'];
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="py-3 font-mono font-semibold text-ocean-700 text-xs">{{ $order->invoice_number }}</td>
                    <td class="py-3 text-gray-700">{{ $order->user->name }}</td>
                    <td class="py-3 font-semibold text-gray-800">Rp {{ number_format($order->total_amount,0,',','.') }}</td>
                    <td class="py-3">
                        <span class="{{ $sc[$order->status] ?? 'bg-gray-100 text-gray-700' }} text-xs font-bold px-2 py-1 rounded-full">
                            {{ $order->status_label }}
                        </span>
                    </td>
                    <td class="py-3 text-gray-400 text-xs">{{ $order->created_at->format('d M Y') }}</td>
                    <td class="py-3">
                        <a href="{{ route('admin.orders.show', $order->id) }}"
                           class="text-ocean-600 hover:text-ocean-800 text-xs font-semibold">Detail →</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: @json($chartLabels),
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: @json($chartData),
            borderColor: '#0b4f9e',
            backgroundColor: 'rgba(11,79,158,0.08)',
            borderWidth: 2.5,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#0b4f9e',
            pointRadius: 4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: val => 'Rp ' + new Intl.NumberFormat('id-ID').format(val),
                    font: { size: 10 }
                },
                grid: { color: 'rgba(0,0,0,0.04)' }
            },
            x: { grid: { display: false }, ticks: { font: { size: 10 } } }
        }
    }
});
</script>
@endpush