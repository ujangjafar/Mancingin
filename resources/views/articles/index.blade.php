@extends('layouts.app')
@section('title', 'Artikel Tips Mancing — Mancingin')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="text-center mb-10">
        <h1 class="text-3xl font-bold text-ocean-800">📰 Tips & Artikel Mancing</h1>
        <p class="text-gray-500 mt-2">Tingkatkan skill mancing kamu dengan tips dari para ahli</p>
    </div>

    @if($articles->count())
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($articles as $article)
        <a href="{{ route('articles.show', $article->slug) }}"
           class="card-hover bg-white rounded-2xl overflow-hidden border border-ocean-100 shadow-sm group block">
            @if($article->thumbnail)
            <img src="{{ Storage::url($article->thumbnail) }}" alt="{{ $article->title }}"
                 class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
            @else
            <div class="w-full h-48 wave-bg flex items-center justify-center text-6xl">🎣</div>
            @endif
            <div class="p-5">
                <p class="text-xs text-ocean-500 mb-2">
                    <i class="fas fa-calendar mr-1"></i> {{ $article->created_at->format('d M Y') }}
                    &nbsp;•&nbsp;
                    <i class="fas fa-user mr-1"></i> {{ $article->author->name }}
                </p>
                <h2 class="font-bold text-ocean-900 group-hover:text-ocean-600 transition line-clamp-2 text-lg">
                    {{ $article->title }}
                </h2>
                <p class="text-gray-500 text-sm mt-2 line-clamp-3">{{ strip_tags($article->content) }}</p>
                <div class="mt-4 text-ocean-600 text-sm font-semibold flex items-center gap-1 group-hover:gap-2 transition-all">
                    Baca Selengkapnya <i class="fas fa-arrow-right text-xs"></i>
                </div>
            </div>
        </a>
        @endforeach
    </div>
    <div class="mt-8">{{ $articles->links() }}</div>
    @else
    <div class="text-center py-20">
        <div class="text-6xl mb-4">📰</div>
        <h3 class="text-xl font-bold text-gray-600">Belum ada artikel</h3>
        <p class="text-gray-400 mt-2">Admin sedang menyiapkan konten menarik untuk kamu</p>
    </div>
    @endif
</div>
@endsection