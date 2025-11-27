@extends('layouts.public')

@section('content')
    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight text-white mb-6">
                Kenali Modus, <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-orange-500">
                    Hindari Penipuan
                </span>
            </h1>
            <p class="mt-4 text-xl text-gray-400 max-w-2xl mx-auto mb-10">
                Platform edukasi anti-fraud dengan pendekatan visual yang menyenangkan. Belajar cara melindungi diri Anda dari kejahatan siber.
            </p>
            <div class="flex justify-center gap-4">
                <a href="#comics" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-full transition-all transform hover:scale-105 shadow-lg shadow-red-500/30">
                    Baca Komik
                </a>
                <a href="#webinars" class="bg-gray-800 hover:bg-gray-700 text-white font-bold py-3 px-8 rounded-full transition-all border border-gray-700">
                    Ikuti Webinar
                </a>
            </div>
        </div>
        <!-- Background Elements -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10">
            <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-red-900/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-orange-900/20 rounded-full blur-3xl"></div>
        </div>
    </section>

    <!-- Comics Section -->
    <section id="comics" class="py-20 bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Komik Edukasi</h2>
                <p class="text-gray-400">Belajar modus penipuan lewat cerita bergambar.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($comics as $comic)
                <div class="group relative bg-gray-800 rounded-2xl overflow-hidden border border-gray-700 hover:border-red-500/50 transition-all duration-300 hover:-translate-y-1">
                    <div class="aspect-[3/4] bg-gray-700 relative overflow-hidden">
                        @if($comic->cover_image)
                            <img src="{{ $comic->cover_image }}" alt="{{ $comic->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center text-gray-500">
                                <span class="text-lg">{{ $comic->title }}</span>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent opacity-60"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-white mb-2 group-hover:text-red-400 transition-colors">{{ $comic->title }}</h3>
                        <p class="text-gray-400 text-sm mb-4 line-clamp-2">{{ $comic->description }}</p>
                        <a href="{{ route('comics.show', $comic) }}" class="inline-flex items-center text-red-500 hover:text-red-400 font-medium">
                            Baca Sekarang <span class="ml-2">→</span>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Webinar Section -->
    <section id="webinars" class="py-20 bg-gray-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Webinar Mendatang</h2>
                    <p class="text-gray-400">Diskusi langsung dengan pakar keamanan siber.</p>
                </div>
                <a href="#" class="text-red-500 hover:text-red-400 font-medium mt-4 md:mt-0">Lihat Semua Jadwal →</a>
            </div>

            @if($webinars->count() > 0)
                @foreach($webinars as $webinar)
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800 flex flex-col md:flex-row gap-8 items-center">
                    <div class="w-full md:w-1/3 aspect-video bg-gray-800 rounded-xl flex items-center justify-center text-gray-500 overflow-hidden">
                        @if($webinar->banner_image)
                            <img src="{{ $webinar->banner_image }}" alt="{{ $webinar->title }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-lg">Banner Webinar</span>
                        @endif
                    </div>
                    <div class="w-full md:w-2/3">
                        <div class="flex items-center gap-3 mb-4">
                            @if($webinar->is_live)
                                <span class="bg-red-500/10 text-red-500 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">Live</span>
                            @endif
                            <span class="text-gray-400 text-sm">{{ $webinar->scheduled_at->format('d M Y • H:i') }} WIB</span>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-3">{{ $webinar->title }}</h3>
                        <p class="text-gray-400 mb-6">{{ $webinar->description }}</p>
                        <div class="flex items-center gap-4">
                            <a href="{{ route('webinars.show', $webinar) }}" class="bg-white text-gray-900 hover:bg-gray-200 font-bold py-2 px-6 rounded-lg transition-colors">
                                Detail Webinar
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <p class="text-center text-gray-400">Belum ada webinar mendatang.</p>
            @endif
        </div>
    </section>

    <!-- News Section -->
    <section id="news" class="py-20 bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Berita Terkini</h2>
                <p class="text-gray-400">Update terbaru seputar kasus dan tren penipuan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($articles as $article)
                <article class="bg-gray-950 rounded-xl overflow-hidden border border-gray-800 hover:border-gray-700 transition-colors">
                    <div class="h-40 bg-gray-800 overflow-hidden">
                        @if($article->thumbnail)
                            <img src="{{ $article->thumbnail }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="p-5">
                        <span class="text-xs text-red-500 font-bold mb-2 block">{{ $article->category ?? 'News' }}</span>
                        <h4 class="text-lg font-bold text-white mb-2 line-clamp-2">{{ $article->title }}</h4>
                        <p class="text-gray-500 text-sm line-clamp-3 mb-4">{{ Str::limit(strip_tags($article->content), 100) }}</p>
                        <a href="{{ route('articles.show', $article) }}" class="text-sm text-gray-300 hover:text-white">Baca Selengkapnya</a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-gray-950 border-t border-gray-900">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Butuh Bantuan?</h2>
            <p class="text-gray-400 mb-10">Jika Anda menemukan indikasi penipuan atau menjadi korban, segera laporkan kepada kami atau pihak berwajib.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
                <div class="bg-gray-900 p-6 rounded-xl border border-gray-800">
                    <div class="w-12 h-12 bg-red-500/10 rounded-full flex items-center justify-center text-red-500 mx-auto mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                        </svg>
                    </div>
                    <h3 class="text-white font-bold mb-1">Hotline</h3>
                    <p class="text-gray-400">0800-1234-5678</p>
                </div>
                <div class="bg-gray-900 p-6 rounded-xl border border-gray-800">
                    <div class="w-12 h-12 bg-red-500/10 rounded-full flex items-center justify-center text-red-500 mx-auto mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                        </svg>
                    </div>
                    <h3 class="text-white font-bold mb-1">Email</h3>
                    <p class="text-gray-400">lapor@whiteswindler.id</p>
                </div>
            </div>

            <form class="bg-gray-900 p-8 rounded-2xl border border-gray-800 text-left">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Nama Lengkap</label>
                        <input type="text" class="w-full bg-gray-950 border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors" placeholder="John Doe">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Email</label>
                        <input type="email" class="w-full bg-gray-950 border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors" placeholder="john@example.com">
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-400 mb-2">Pesan / Laporan</label>
                    <textarea class="w-full bg-gray-950 border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors h-32" placeholder="Ceritakan kronologi kejadian..."></textarea>
                </div>
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-lg transition-colors">
                    Kirim Laporan
                </button>
            </form>
        </div>
    </section>
@endsection
