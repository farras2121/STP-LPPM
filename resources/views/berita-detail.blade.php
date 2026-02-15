<!-- resources/views/berita-detail.blade.php -->
@extends('layouts.app')

{{-- Pastikan ada variabel $berita yang dikirim dari PublicController --}}
@section('title', $berita->judul)

@section('content')
@vite('resources/css/app.css')

<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    {{-- Tombol Kembali --}}
    <a href="{{ route('home') }}" class="inline-flex items-center text-red-700 hover:text-red-900 text-sm font-medium mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke Beranda
    </a>

    <div class="bg-white p-8 rounded-xl shadow-2xl">

        {{-- Judul Berita --}}
        <h1 class="text-4xl font-serif font-extrabold text-gray-900 mb-4 main-title">
            {{ $berita->judul }}
        </h1>

        {{-- Meta Info --}}
        <p class="text-sm text-gray-600 mb-6 border-b pb-3">
            <span class="font-medium text-red-700">{{ $berita->kategori }}</span> | 
            Diunggah oleh: {{ $berita->user->name ?? 'Admin LPPM' }} | 
            Tanggal: {{ \Carbon\Carbon::parse($berita->created_at)->translatedFormat('d F Y') }}
        </p>

        {{-- Gambar Detail --}}
        @if($berita->gambar_detail)
            <div class="mb-6 rounded-lg overflow-hidden border border-gray-200 shadow">
                <img class="w-full h-auto object-cover" 
                     src="{{ asset('storage/' . $berita->gambar_detail) }}" 
                     alt="{{ $berita->judul }}">
            </div>
        @endif

        {{-- Deskripsi Singkat --}}
        @if($berita->deskripsi_singkat)
            <p class="font-semibold text-lg text-gray-800 mb-4">{{ $berita->deskripsi_singkat }}</p>
        @endif

        {{-- Konten Berita --}}
        <div class="text-gray-800 leading-relaxed space-y-6 prose max-w-none">
            {{-- Jika konten berasal dari textarea/CKEditor --}}
            {!! nl2br(e($berita->konten)) !!}
        </div>

    </div>
</div>
@endsection
