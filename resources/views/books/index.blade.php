@extends('layouts.app')
@section('title', 'Daftar Buku')
@section('content')

<div class="flex flex-col md:flex-row justify-between items-center mb-6">
    <div>
        <h2 class="text-3xl font-bold text-gray-800">📚 Daftar Buku</h2>
        <p class="text-gray-600 mt-1">Kelola koleksi buku perpustakaan.</p>
    </div>
    <a href="{{ route('books.create') }}" class="mt-4 md:mt-0 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow transition duration-300 flex items-center">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Tambah Buku
    </a>
</div>

@if(session('success'))
<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 shadow-sm rounded-r" role="alert">
    <p class="font-bold">Sukses</p>
    <p>{{ session('success') }}</p>
</div>
@endif

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="min-w-full leading-normal">
        <thead>
            <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                <th class="py-3 px-6 text-left font-bold">Judul Buku</th>
                <th class="py-3 px-6 text-left font-bold">Penulis</th>
                <th class="py-3 px-6 text-left font-bold">Penerbit</th>
                <th class="py-3 px-6 text-center font-bold">Tahun</th>
                <th class="py-3 px-6 text-center font-bold">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-gray-600 text-sm font-light">
            @foreach ($books as $book)
            <tr class="border-b border-gray-200 hover:bg-gray-50 transition duration-150">
                <td class="py-3 px-6 text-left whitespace-nowrap">
                    <div class="flex items-center">
                        <span class="font-medium text-gray-800">{{ $book->title }}</span>
                    </div>
                </td>
                <td class="py-3 px-6 text-left">
                    <span>{{ $book->author }}</span>
                </td>
                <td class="py-3 px-6 text-left">
                    <span class="bg-indigo-100 text-indigo-700 py-1 px-3 rounded-full text-xs">{{ $book->publisher ?? '-' }}</span>
                </td>
                <td class="py-3 px-6 text-center">
                    <span class="font-semibold">{{ $book->year ?? '-' }}</span>
                </td>
                <td class="py-3 px-6 text-center">
                    <div class="flex item-center justify-center space-x-2">
                        <a href="{{ route('books.edit', $book->id) }}" class="w-8 h-8 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center hover:bg-yellow-200 transition" title="Edit">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </a>
                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-200 transition" title="Hapus">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
            
            @if($books->isEmpty())
            <tr>
                <td colspan="5" class="py-6 px-6 text-center text-gray-500">
                    Belum ada data buku. Silakan tambahkan buku baru.
                </td>
            </tr>
            @endif
        </tbody>
    </table>
</div>
@endsection
