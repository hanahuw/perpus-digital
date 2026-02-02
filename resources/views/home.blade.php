@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="bg-indigo-600 rounded-xl shadow-xl overflow-hidden text-white relative">
    <div class="absolute inset-0 opacity-20 bg-pattern"></div> <!-- Placeholder for pattern -->
    <div class="container mx-auto px-6 py-16 relative z-10 text-center">
        <h1 class="text-4xl md:text-6xl font-extrabold mb-4 leading-tight">
            Perpustakaan Digital Masa Depan
        </h1>
        <p class="text-lg md:text-xl mb-8 text-indigo-100 max-w-2xl mx-auto">
            Jelajahi ribuan koleksi buku, jurnal, dan referensi ilmiah dengan mudah. 
            Kelola data perpustakaan Anda dengan sistem modern yang cepat dan efisien.
        </p>
        <div class="flex justify-center gap-4">
            <a href="{{ route('books.index') }}" class="bg-white text-indigo-700 font-bold py-3 px-8 rounded-full shadow-lg hover:bg-gray-100 transition duration-300 transform hover:scale-105">
                Jelajahi Koleksi
            </a>
            <a href="/about" class="bg-indigo-800 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:bg-indigo-900 transition duration-300 border border-indigo-500">
                Pelajari Lebih Lanjut
            </a>
        </div>
    </div>
</div>

<div class="grid md:grid-cols-3 gap-6 mt-12">
    <!-- Card 1: Ke Daftar Buku -->
    <a href="{{ route('books.index') }}" class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition duration-300 transform hover:-translate-y-2 block border-t-4 border-indigo-500">
        <div class="text-indigo-600 mb-4">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
        </div>
        <h3 class="text-xl font-bold mb-2 text-gray-800">Koleksi Lengkap</h3>
        <p class="text-gray-600">Akses berbagai genre buku mulai dari fiksi, teknologi, hingga sejarah.</p>
        <div class="mt-4 text-indigo-600 font-semibold flex items-center">
            Lihat Koleksi <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </div>
    </a>

    <!-- Card 2: Ke Tambah Buku -->
    <a href="{{ route('books.create') }}" class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition duration-300 transform hover:-translate-y-2 block border-t-4 border-green-500">
        <div class="text-green-600 mb-4">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </div>
        <h3 class="text-xl font-bold mb-2 text-gray-800">Manajemen Mudah</h3>
        <p class="text-gray-600">Sistem pengelolaan data buku yang intuitif dan cepat (CRUD).</p>
        <div class="mt-4 text-green-600 font-semibold flex items-center">
            Tambah Buku <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </div>
    </a>

    <!-- Card 3: Ke Tentang -->
    <a href="/about" class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition duration-300 transform hover:-translate-y-2 block border-t-4 border-yellow-500">
        <div class="text-yellow-600 mb-4">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <h3 class="text-xl font-bold mb-2 text-gray-800">Info Layanan</h3>
        <p class="text-gray-600">Cari tahu lebih lanjut mengenai sistem perpustakaan digital kami.</p>
        <div class="mt-4 text-yellow-600 font-semibold flex items-center">
            Selengkapnya <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </div>
    </a>
</div>
@endsection
