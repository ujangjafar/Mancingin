<a href="{{ route('products.show', $product->slug) }}"
   class="card-hover bg-white rounded-2xl overflow-hidden border border-ocean-100 shadow-sm group block">
    <div class="relative">
        @if($product->image)
        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}"
             class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
        @else
        <div class="w-full h-48 bg-ocean-100 flex items-center justify-center text-5xl">🎣</div>
        @endif

        @if($product->is_featured)
        <span class="absolute top-2 left-2 bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-1 rounded-full">⭐ Unggulan</span>
        @endif

        @if($product->stock <= 5 && $product->stock > 0)
        <span class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">Sisa {{ $product->stock }}</span>
        @endif
    </div>

    <div class="p-4">
        <span class="text-xs text-ocean-500 font-medium bg-ocean-50 px-2 py-1 rounded-full">
            {{ $product->category->name }}
        </span>
        <h3 class="font-semibold text-gray-800 mt-2 line-clamp-2 text-sm group-hover:text-ocean-700 transition">
            {{ $product->name }}
        </h3>
        <div class="flex items-center justify-between mt-3">
            <span class="font-bold text-ocean-700 text-base">{{ $product->formatted_price }}</span>
            <span class="text-xs text-gray-400">Stok: {{ $product->stock }}</span>
        </div>
        <div class="mt-3 bg-ocean-600 text-white text-center py-2 rounded-xl text-sm font-semibold group-hover:bg-ocean-700 transition">
            Lihat Detail
        </div>
    </div>
</a>