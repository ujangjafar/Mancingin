@extends('layouts.app')
@section('title', $article->title . ' — Mancingin')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">

    {{-- Breadcrumb --}}
    <nav class="text-sm text-gray-500 mb-6 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-ocean-600">Beranda</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <a href="{{ route('articles.index') }}" class="hover:text-ocean-600">Artikel</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-700 font-medium line-clamp-1">{{ $article->title }}</span>
    </nav>

    <article class="bg-white rounded-2xl shadow-sm border border-ocean-100 overflow-hidden">
        @if($article->thumbnail)
        <img src="{{ Storage::url($article->thumbnail) }}" alt="{{ $article->title }}"
             class="w-full h-72 object-cover">
        @else
        <div class="w-full h-72 wave-bg flex items-center justify-center text-8xl">🎣</div>
        @endif

        <div class="p-8">
            <div class="flex items-center gap-3 text-sm text-gray-400 mb-4">
                <span><i class="fas fa-user mr-1 text-ocean-400"></i> {{ $article->author->name }}</span>
                <span>•</span>
                <span><i class="fas fa-calendar mr-1 text-ocean-400"></i> {{ $article->created_at->format('d M Y') }}</span>
            </div>

            <h1 class="text-3xl font-bold text-ocean-900 leading-tight mb-6">{{ $article->title }}</h1>
            <div class="prose max-w-none text-gray-700 leading-relaxed text-base">
                {!! nl2br(e($article->content)) !!}
            </div>
        </div>
    </article>

    {{-- Artikel Terkait --}}
    @if($related->count())
    <div class="mt-12">
        <h2 class="text-xl font-bold text-ocean-800 mb-6">Artikel Lainnya</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach($related as $rel)
            <a href="{{ route('articles.show', $rel->slug) }}"
               class="card-hover bg-white rounded-2xl overflow-hidden border border-ocean-100 shadow-sm group block">
                @if($rel->thumbnail)
                <img src="{{ Storage::url($rel->thumbnail) }}" alt="{{ $rel->title }}"
                     class="w-full h-36 object-cover group-hover:scale-105 transition">
                @else
                <div class="w-full h-36 wave-bg flex items-center justify-center text-4xl">🎣</div>
                @endif
                <div class="p-4">
                    <h3 class="font-semibold text-ocean-900 group-hover:text-ocean-600 transition line-clamp-2 text-sm">
                        {{ $rel->title }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">{{ $rel->created_at->format('d M Y') }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection