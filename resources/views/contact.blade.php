@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
  <h2 class="text-2xl font-bold mb-4">Kontak Perpustakaan</h2>
  <p class="mb-4">Jika ada saran atau permintaan koleksi, isi form berikut:</p>

  <form action="#" method="POST" class="bg-white p-6 rounded shadow-md space-y-4">
    <!-- Untuk praktikum awal kita pakai method POST dummy -->
    <input type="text" name="name" placeholder="Nama Lengkap" 
    class="w-full border p-2 rounded" />
    <input type="email" name="email" placeholder="Email" 
    class="w-full border p-2 rounded" />
    <textarea name="message" rows="4" placeholder="Pesan" 
    class="w-full border p-2 rounded"></textarea>
    <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded">
        Kirim</button>
  </form>
@endsection
