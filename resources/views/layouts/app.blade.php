<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpus Digital</title>

    @php
        $hotFile = public_path('hot');
        $buildManifest = public_path('build/manifest.json');
    @endphp

    @if(file_exists($hotFile))
        @php
            $viteUrl = rtrim(file_get_contents($hotFile));
        @endphp
        <script type="module" src="{{ $viteUrl }}/@vite/client"></script>
        <script type="module" src="{{ $viteUrl }}/resources/css/app.css"></script>
        <script type="module" src="{{ $viteUrl }}/resources/js/app.js"></script>
    @elseif(file_exists($buildManifest))
        @php
            $manifest = json_decode(file_get_contents($buildManifest), true);
        @endphp
        @if(isset($manifest['resources/css/app.css']['file']))
            <link rel="stylesheet" href="{{ asset('build/' . $manifest['resources/css/app.css']['file']) }}">
        @endif
        @if(isset($manifest['resources/js/app.js']['file']))
            <script type="module" src="{{ asset('build/' . $manifest['resources/js/app.js']['file']) }}"></script>
        @endif
    @endif
</head>
<body class="bg-gray-50 font-sans leading-normal tracking-normal flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-indigo-700 shadow-lg">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center text-white mr-6">
                    <a href="/" class="font-bold text-xl tracking-tight hover:text-indigo-200 transition duration-300">
                        📚 Perpus Digital
                    </a>
                </div>
                <div class="block lg:hidden">
                    <button class="flex items-center px-3 py-2 border rounded text-indigo-200 border-indigo-400 hover:text-white hover:border-white">
                        <svg class="fill-current h-3 w-3" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><title>Menu</title><path d="M0 3h20v2H0V3zm0 6h20v2H0V9zm0 6h20v2H0v-2z"/></svg>
                    </button>
                </div>
                <div class="w-full block flex-grow lg:flex lg:items-center lg:w-auto hidden">
                    <div class="text-sm lg:flex-grow">
                        <a href="{{ route('books.index') }}" 
                           class="block mt-4 lg:inline-block lg:mt-0 mr-4 transition duration-300 {{ request()->routeIs('books.*') ? 'text-white font-bold border-b-2 border-white pb-1' : 'text-indigo-200 hover:text-white' }}">
                            Koleksi Buku
                        </a>
                        <a href="/about" 
                           class="block mt-4 lg:inline-block lg:mt-0 mr-4 transition duration-300 {{ request()->is('about*') ? 'text-white font-bold border-b-2 border-white pb-1' : 'text-indigo-200 hover:text-white' }}">
                            Tentang
                        </a>
                        <a href="/contact" 
                           class="block mt-4 lg:inline-block lg:mt-0 transition duration-300 {{ request()->is('contact*') ? 'text-white font-bold border-b-2 border-white pb-1' : 'text-indigo-200 hover:text-white' }}">
                            Kontak
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container mx-auto p-6 flex-grow">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t mt-12">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <p class="text-gray-600 text-sm">© {{ date('Y') }} Perpus Digital. All rights reserved.</p>
                <div class="text-gray-500 text-sm">
                    Built with Laravel & Tailwind
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
