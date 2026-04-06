@extends('layouts.admin')
@section('title', 'Tulis Artikel')
@section('page-title', 'Tulis Artikel Baru')
@section('page-subtitle', 'Buat konten tips dan trik mancing')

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

        <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Judul Artikel <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       placeholder="Contoh: Tips Mancing di Laut Dalam untuk Pemula"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Thumbnail</label>
                <div class="border-2 border-dashed border-gray-200 rounded-xl p-5 text-center cursor-pointer hover:border-ocean-400 transition"
                     onclick="document.getElementById('thumb').click()">
                    <div id="thumbPreviewWrap" class="hidden mb-3">
                        <img id="thumbPreview" class="max-h-40 mx-auto rounded-lg">
                    </div>
                    <div id="thumbPlaceholder">
                        <i class="fas fa-image text-3xl text-gray-300 mb-1"></i>
                        <p class="text-xs text-gray-400">Klik untuk upload thumbnail</p>
                    </div>
                    <input type="file" id="thumb" name="thumbnail" accept="image/*" class="hidden"
                           onchange="previewThumb(this)">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Isi Artikel <span class="text-red-500">*</span></label>
                <textarea name="content" rows="14" required
                          placeholder="Tulis isi artikel di sini... (minimal 50 karakter)"
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400 resize-y">{{ old('content') }}</textarea>
            </div>

            <div>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1"
                           {{ old('is_published') ? 'checked' : '' }}
                           class="w-5 h-5 text-ocean-600 rounded">
                    <div>
                        <p class="font-semibold text-sm text-gray-700">✅ Publikasikan Sekarang</p>
                        <p class="text-xs text-gray-400">Jika tidak dicentang, artikel disimpan sebagai draft</p>
                    </div>
                </label>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="wave-bg text-white px-6 py-3 rounded-xl font-bold hover:opacity-90 transition flex items-center gap-2">
                    <i class="fas fa-save"></i> Simpan Artikel
                </button>
                <a href="{{ route('admin.articles.index') }}"
                   class="border border-gray-200 text-gray-500 px-6 py-3 rounded-xl font-semibold hover:bg-gray-50 transition">Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function previewThumb(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('thumbPreview').src = e.target.result;
            document.getElementById('thumbPreviewWrap').classList.remove('hidden');
            document.getElementById('thumbPlaceholder').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection