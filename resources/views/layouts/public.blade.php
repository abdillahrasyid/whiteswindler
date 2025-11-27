<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Whiteswindler - Fraud Awareness')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-950 text-gray-100 font-sans antialiased selection:bg-red-500 selection:text-white">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 bg-gray-950/80 backdrop-blur-md border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('landing') }}" class="text-2xl font-bold text-white tracking-tighter">
                        White<span class="text-red-500">swindler</span>
                    </a>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        <a href="{{ route('landing') }}#comics" class="hover:text-red-400 transition-colors px-3 py-2 rounded-md text-sm font-medium">Komik</a>
                        <a href="{{ route('landing') }}#webinars" class="hover:text-red-400 transition-colors px-3 py-2 rounded-md text-sm font-medium">Webinar</a>
                        <a href="{{ route('landing') }}#news" class="hover:text-red-400 transition-colors px-3 py-2 rounded-md text-sm font-medium">Berita</a>
                        <a href="{{ route('landing') }}#contact" class="hover:text-red-400 transition-colors px-3 py-2 rounded-md text-sm font-medium">Kontak</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-950 border-t border-gray-900 py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="text-center md:text-left">
                <span class="text-xl font-bold text-white tracking-tighter">White<span class="text-red-500">swindler</span></span>
                <p class="text-gray-500 text-sm mt-2">© 2025 Whiteswindler. All rights reserved.</p>
            </div>
            <div class="flex gap-6">
                <a href="#" class="text-gray-500 hover:text-white transition-colors">Privacy Policy</a>
                <a href="#" class="text-gray-500 hover:text-white transition-colors">Terms of Service</a>
            </div>
        </div>
    </footer>

</body>
</html>
