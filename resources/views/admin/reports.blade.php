@extends('layouts.admin')
@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')
@section('page-subtitle', 'Analisis pendapatan dan performa toko')

@section('content')

{{-- Filter --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Tahun</label>
            <select name="year" class="border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400">
                @for($y = now()->year; $y >= now()->year - 3; $y--)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Bulan</label>
            <select name="month" class="border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400">
                @php $months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']; @endphp
                @foreach($months as $i => $mn)
                <option value="{{ $i+1 }}" {{ $month == ($i+1) ? 'selected' : '' }}>{{ $mn }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="wave-bg text-white px-5 py-2 rounded-xl text-sm font-semibold hover:opacity-90 transition">
            <i class="fas fa-filter mr-1"></i> Terapkan
        </button>
    </form>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
    @php
    $summaryCards = [
        ['label'=>'Total Pendapatan', 'value'=>'Rp '.number_format($summary['total_revenue'],0,',','.'), 'color'=>'green', 'icon'=>'fas fa-wallet'],
        ['label'=>'Pendapatan Bulan Ini', 'value'=>'Rp '.number_format($summary['monthly_revenue'],0,',','.'), 'color'=>'blue', 'icon'=>'fas fa-calendar'],
        ['label'=>'Total Pesanan', 'value'=>$summary['total_orders'], 'color'=>'indigo', 'icon'=>'fas fa-shopping-bag'],
        ['label'=>'Pesanan Selesai', 'value'=>$summary['completed_orders'], 'color'=>'emerald', 'icon'=>'fas fa-check-circle'],
        ['label'=>'Pesanan Pending', 'value'=>$summary['pending_orders'], 'color'=>'yellow', 'icon'=>'fas fa-clock'],
        ['label'=>'Dibatalkan', 'value'=>$summary['cancelled_orders'], 'color'=>'red', 'icon'=>'fas fa-times-circle'],
    ];
    $cm = ['green'=>['bg-green-50','text-green-600'],'blue'=>['bg-blue-50','text-blue-600'],
           'indigo'=>['bg-indigo-50','text-indigo-600'],'emerald'=>['bg-emerald-50','text-emerald-600'],
           'yellow'=>['bg-yellow-50','text-yellow-600'],'red'=>['bg-red-50','text-red-600']];
    @endphp

    @foreach($summaryCards as $card)
    @php [$bg,$text] = $cm[$card['color']]; @endphp
    <div class="{{ $bg }} rounded-2xl p-4 border border-white shadow-sm">
        <div class="flex items-center gap-2 mb-1">
            <i class="{{ $card['icon'] }} {{ $text }} text-sm"></i>
            <p class="text-xs text-gray-500">{{ $card['label'] }}</p>
        </div>
        <p class="{{ $text }} font-bold text-xl">{{ $card['value'] }}</p>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    {{-- Grafik Bulanan --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-chart-bar text-ocean-600"></i> Pendapatan Bulanan {{ $year }}
        </h2>
        <canvas id="monthlyChart" height="200"></canvas>
    </div>

    {{-- Produk Terlaris --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-trophy text-yellow-500"></i> Produk Terlaris
        </h2>
        @if($topProducts->count())
        <div class="space-y-3">
            @foreach($topProducts->take(7) as $i => $item)
            <div class="flex items-center gap-3">
                <span class="w-6 h-6 {{ $i < 3 ? 'bg-yellow-400 text-yellow-900' : 'bg-gray-100 text-gray-500' }} rounded-full text-xs font-bold flex items-center justify-center">
                    {{ $i + 1 }}
                </span>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-700 truncate">{{ $item->product->name ?? 'Produk dihapus' }}</p>
                    <div class="flex gap-3 text-xs text-gray-400">
                        <span>{{ $item->total_qty }} terjual</span>
                        <span>Rp {{ number_format($item->total_revenue,0,',','.') }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-10 text-gray-400">
            <i class="fas fa-chart-bar text-3xl mb-2"></i>
            <p class="text-sm">Belum ada data penjualan</p>
        </div>
        @endif
    </div>
</div>

{{-- Tabel Harian --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="wave-bg px-6 py-4">
        <h2 class="text-white font-bold flex items-center gap-2">
            <i class="fas fa-calendar-day"></i>
            Penjualan Harian — {{ ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'][$month-1] }} {{ $year }}
        </h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr class="text-left text-xs text-gray-500">
                    <th class="px-5 py-3 font-semibold">Tanggal</th>
                    <th class="px-5 py-3 font-semibold">Jumlah Pesanan</th>
                    <th class="px-5 py-3 font-semibold">Total Pendapatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($dailyRevenue as $day)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium">{{ str_pad($day->day, 2, '0', STR_PAD_LEFT) }} {{ ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'][$month-1] }} {{ $year }}</td>
                    <td class="px-5 py-3">
                        <span class="bg-ocean-100 text-ocean-700 text-xs font-bold px-2 py-1 rounded-full">{{ $day->count }} pesanan</span>
                    </td>
                    <td class="px-5 py-3 font-bold text-green-700">Rp {{ number_format($day->total,0,',','.') }}</td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-center py-10 text-gray-400">Tidak ada transaksi bulan ini</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('monthlyChart'), {
    type: 'bar',
    data: {
        labels: @json($monthlyLabels),
        datasets: [{
            label: 'Pendapatan',
            data: @json($monthlyData),
            backgroundColor: 'rgba(11,79,158,0.15)',
            borderColor: '#0b4f9e',
            borderWidth: 2,
            borderRadius: 8,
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
            x: { grid: { display: false }, ticks: { font: { size: 11 } } }
        }
    }
});
</script>
@endpush