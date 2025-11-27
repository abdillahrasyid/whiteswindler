@extends('layouts.public')

@section('title', $webinar->title . ' - Whiteswindler')

@section('content')
    <div class="pt-32 pb-20 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gray-900 rounded-3xl overflow-hidden border border-gray-800 shadow-2xl">
            <div class="aspect-video bg-gray-800 relative">
                @if($webinar->banner_image)
                    <img src="{{ $webinar->banner_image }}" alt="{{ $webinar->title }}" class="w-full h-full object-cover">
                @else
                    <div class="absolute inset-0 flex items-center justify-center text-gray-500">
                        <span class="text-xl">Banner Webinar</span>
                    </div>
                @endif
            </div>
            <div class="p-8 md:p-12">
                <div class="flex items-center gap-3 mb-6">
                    @if($webinar->is_live)
                        <span class="bg-red-500/10 text-red-500 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">Live Now</span>
                    @endif
                    <span class="text-gray-400 font-medium">{{ $webinar->scheduled_at->format('l, d F Y • H:i') }} WIB</span>
                </div>
                
                <h1 class="text-3xl md:text-5xl font-bold text-white mb-6">{{ $webinar->title }}</h1>
                
                <div class="prose prose-invert prose-lg max-w-none text-gray-300 mb-10">
                    {{ $webinar->description }}
                </div>

                @if($webinar->registration_link)
                    <a href="{{ $webinar->registration_link }}" target="_blank" class="inline-block bg-red-600 hover:bg-red-700 text-white font-bold py-4 px-10 rounded-full transition-all transform hover:scale-105 shadow-lg shadow-red-500/30">
                        Daftar Sekarang
                    </a>
                @else
                    <button disabled class="bg-gray-700 text-gray-400 font-bold py-4 px-10 rounded-full cursor-not-allowed">
                        Pendaftaran Ditutup
                    </button>
                @endif
            </div>
        </div>

        <div class="mt-12 text-center">
            <a href="{{ route('landing') }}#webinars" class="text-red-500 hover:text-red-400 font-medium">← Kembali ke Daftar Webinar</a>
        </div>
    </div>
@endsection
