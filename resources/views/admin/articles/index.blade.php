@extends('layouts.admin')
@section('title', 'Manajemen Artikel')
@section('page-title', 'Manajemen Artikel')
@section('page-subtitle', 'Kelola artikel tips mancing')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-sm text-gray-500">Total: <span class="font-bold text-ocean-700">{{ $articles->total() }}</span> artikel</p>
    <a href="{{ route('admin.articles.create') }}"
       class="wave-bg text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:opacity-90 transition flex items-center gap-2">
        <i class="fas fa-plus"></i> Tulis Artikel
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($articles as $article)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if($article->thumbnail)
        <img src="{{ Storage::url($article->thumbnail) }}" class="w-full h-40 object-cover">
        @else
        <div class="w-full h-40 wave-bg flex items-center justify-center text-5xl">🎣</div>
        @endif

        <div class="p-5">
            <div class="flex items-center justify-between mb-2">
                <span class="{{ $article->is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }} text-xs font-bold px-2 py-1 rounded-full">
                    {{ $article->is_published ? '✅ Dipublikasi' : '📝 Draft' }}
                </span>
                <span class="text-xs text-gray-400">{{ $article->created_at->format('d M Y') }}</span>
            </div>
            <h3 class="font-bold text-gray-800 line-clamp-2 mb-1">{{ $article->title }}</h3>
            <p class="text-xs text-gray-400 line-clamp-2">{{ strip_tags($article->content) }}</p>

            <div class="flex gap-2 mt-4">
                <a href="{{ route('admin.articles.edit', $article->id) }}"
                   class="flex-1 bg-ocean-50 text-ocean-600 hover:bg-ocean-100 px-3 py-2 rounded-xl text-xs font-semibold text-center transition">
                    <i class="fas fa-edit mr-1"></i>Edit
                </a>
                <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST"
                      onsubmit="return confirm('Hapus artikel ini?')" class="flex-1">
                    @csrf @method('DELETE')
                    <button type="submit"
                        class="w-full bg-red-50 text-red-600 hover:bg-red-100 px-3 py-2 rounded-xl text-xs font-semibold transition">
                        <i class="fas fa-trash mr-1"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-20 text-gray-400">
        <div class="text-5xl mb-3">📰</div>
        <p>Belum ada artikel. Tulis artikel pertama!</p>
    </div>
    @endforelse
</div>

<div class="mt-6">{{ $articles->links() }}</div>
@endsection