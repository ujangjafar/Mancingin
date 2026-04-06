@extends('layouts.admin')
@section('title', 'Manajemen Produk')
@section('page-title', 'Manajemen Produk')
@section('page-subtitle', 'Kelola semua produk toko Mancingin')

@section('content')

{{-- TOOLBAR --}}
<div class="flex flex-col sm:flex-row gap-3 mb-6">
    <form method="GET" class="flex gap-2 flex-1">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..."
               class="flex-1 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400">
        <select name="category" class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="wave-bg text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 transition">
            <i class="fas fa-search"></i>
        </button>
        @if(request()->hasAny(['search','category']))
        <a href="{{ route('admin.products.index') }}" class="border border-gray-200 text-gray-500 px-4 py-2.5 rounded-xl text-sm hover:bg-gray-50">Reset</a>
        @endif
    </form>
    <a href="{{ route('admin.products.create') }}"
       class="wave-bg text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:opacity-90 transition flex items-center gap-2 whitespace-nowrap">
        <i class="fas fa-plus"></i> Tambah Produk
    </a>
</div>

{{-- TABEL --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr class="text-left text-xs text-gray-500">
                    <th class="px-5 py-4 font-semibold">Produk</th>
                    <th class="px-5 py-4 font-semibold">Kategori</th>
                    <th class="px-5 py-4 font-semibold">Harga</th>
                    <th class="px-5 py-4 font-semibold">Stok</th>
                    <th class="px-5 py-4 font-semibold">Unggulan</th>
                    <th class="px-5 py-4 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($products as $product)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" class="w-12 h-12 rounded-xl object-cover border border-gray-100">
                            @else
                            <div class="w-12 h-12 bg-ocean-100 rounded-xl flex items-center justify-center text-xl">🎣</div>
                            @endif
                            <div>
                                <p class="font-semibold text-gray-800">{{ $product->name }}</p>
                                <p class="text-xs text-gray-400 truncate max-w-xs">{{ Str::limit($product->description, 40) }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4">
                        <span class="bg-ocean-100 text-ocean-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                            {{ $product->category->name }}
                        </span>
                    </td>
                    <td class="px-5 py-4 font-semibold text-gray-700">{{ $product->formatted_price }}</td>
                    <td class="px-5 py-4">
                        <span class="{{ $product->stock == 0 ? 'bg-red-100 text-red-700' : ($product->stock <= 5 ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700') }} text-xs font-bold px-2.5 py-1 rounded-full">
                            {{ $product->stock }} pcs
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        @if($product->is_featured)
                        <span class="text-yellow-500"><i class="fas fa-star"></i></span>
                        @else
                        <span class="text-gray-300"><i class="far fa-star"></i></span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.products.edit', $product->id) }}"
                               class="bg-ocean-50 text-ocean-600 hover:bg-ocean-100 px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                <i class="fas fa-edit mr-1"></i>Edit
                            </a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus produk {{ $product->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="bg-red-50 text-red-600 hover:bg-red-100 px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                    <i class="fas fa-trash mr-1"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-16 text-gray-400">
                        <div class="text-4xl mb-2">🎣</div>
                        <p>Belum ada produk</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $products->links() }}
    </div>
</div>
@endsection