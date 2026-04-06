@extends('layouts.admin')
@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')
@section('page-subtitle', $product->name)

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7">

        @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
            @foreach($errors->all() as $error)
            <p class="text-red-600 text-sm">• {{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                    <select name="category_id" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400">
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Harga (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Stok <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Foto Produk</label>
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-5 text-center cursor-pointer hover:border-ocean-400 transition"
                         onclick="document.getElementById('img').click()">
                        <div id="imgPreviewWrap" class="{{ $product->image ? '' : 'hidden' }} mb-3">
                            <img id="imgPreview"
                                 src="{{ $product->image ? Storage::url($product->image) : '' }}"
                                 class="max-h-40 mx-auto rounded-lg">
                        </div>
                        <div id="imgPlaceholder" class="{{ $product->image ? 'hidden' : '' }}">
                            <i class="fas fa-image text-3xl text-gray-300 mb-1"></i>
                            <p class="text-xs text-gray-400">Klik untuk ganti foto</p>
                        </div>
                        <p class="text-xs text-gray-300 mt-1">Biarkan kosong jika tidak ingin mengganti foto</p>
                        <input type="file" id="img" name="image" accept="image/*" class="hidden"
                               onchange="previewImg(this)">
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi Produk</label>
                    <textarea name="description" rows="4"
                              class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400 resize-none">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1"
                               {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                               class="w-5 h-5 text-ocean-600 rounded">
                        <div>
                            <p class="font-semibold text-sm text-gray-700">⭐ Produk Unggulan</p>
                            <p class="text-xs text-gray-400">Tampilkan di halaman utama</p>
                        </div>
                    </label>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="wave-bg text-white px-6 py-3 rounded-xl font-bold hover:opacity-90 transition flex items-center gap-2">
                    <i class="fas fa-save"></i> Update Produk
                </button>
                <a href="{{ route('admin.products.index') }}"
                   class="border border-gray-200 text-gray-500 px-6 py-3 rounded-xl font-semibold hover:bg-gray-50 transition">Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function previewImg(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('imgPreview').src = e.target.result;
            document.getElementById('imgPreviewWrap').classList.remove('hidden');
            document.getElementById('imgPlaceholder').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection