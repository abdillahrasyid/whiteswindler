@extends('layouts.public')

@section('title', $comic->title . ' - Whiteswindler')

@section('content')
    <div class="pt-32 pb-20 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-white mb-4">{{ $comic->title }}</h1>
            <p class="text-gray-400">{{ $comic->description }}</p>
        </div>

        <div class="space-y-8">
            @if($comic->pdf_path)
                <div class="bg-gray-900 rounded-xl overflow-hidden shadow-2xl border border-gray-800 h-[80vh]">
                    <iframe src="{{ $comic->pdf_path }}" class="w-full h-full" type="application/pdf">
                        <p class="text-white text-center p-10">Browser Anda tidak mendukung PDF plugin. 
                            <a href="{{ $comic->pdf_path }}" class="text-red-500 underline">Download file PDF</a> untuk melihatnya.
                        </p>
                    </iframe>
                </div>
            @else
                @forelse($comic->pages as $page)
                    <div class="bg-gray-900 rounded-xl overflow-hidden shadow-2xl border border-gray-800">
                        <img src="{{ $page->image_path }}" alt="Page {{ $page->page_number }}" class="w-full h-auto">
                    </div>
                @empty
                    <div class="text-center py-20 bg-gray-900 rounded-xl border border-gray-800">
                        <p class="text-gray-500">Halaman komik belum tersedia.</p>
                    </div>
                @endforelse
            @endif
        </div>

        <div class="mt-12 text-center">
            <a href="{{ route('landing') }}#comics" class="text-red-500 hover:text-red-400 font-medium">← Kembali ke Daftar Komik</a>
        </div>
    </div>
@endsection
