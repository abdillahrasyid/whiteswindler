@extends('layouts.public')

@section('title', $article->title . ' - Whiteswindler')

@section('content')
    <article class="pt-32 pb-20 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="mb-10 text-center">
            <div class="flex items-center justify-center gap-4 text-sm text-gray-400 mb-6">
                <span class="text-red-500 font-bold uppercase tracking-wider">{{ $article->category ?? 'News' }}</span>
                <span>•</span>
                <time datetime="{{ $article->created_at }}">{{ $article->created_at->format('d F Y') }}</time>
            </div>
            <h1 class="text-3xl md:text-5xl font-bold text-white mb-8 leading-tight">{{ $article->title }}</h1>
            @if($article->thumbnail)
                <div class="rounded-2xl overflow-hidden shadow-2xl border border-gray-800">
                    <img src="{{ $article->thumbnail }}" alt="{{ $article->title }}" class="w-full h-auto">
                </div>
            @endif
        </header>

        <div class="prose prose-invert prose-lg max-w-none text-gray-300">
            {!! nl2br(e($article->content)) !!}
        </div>

        <div class="mt-16 pt-8 border-t border-gray-800 text-center">
            <a href="{{ route('landing') }}#news" class="text-red-500 hover:text-red-400 font-medium">← Kembali ke Berita</a>
        </div>
    </article>
@endsection
