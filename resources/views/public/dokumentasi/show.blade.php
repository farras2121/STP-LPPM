@extends('layouts.app')

@section('title', 'Detail Dokumentasi')

@section('content')
@vite('resources/css/app.css')

<div class="py-12 bg-gray-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('dokumentasi.index') }}"
                class="inline-flex items-center space-x-2 text-maroon hover:text-red-800 font-medium transition group">
                <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke Dokumentasi</span>
            </a>
        </div>

        <!-- Main Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Image -->
            @if($dok->gambar)
            <div class="relative h-96 md:h-[500px] overflow-hidden bg-gray-900">
                <img src="{{ asset('storage/' . $dok->gambar) }}" alt="{{ $dok->judul }}"
                    class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
            </div>
            @else
            <div class="relative h-96 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            @endif

            <!-- Content -->
            <div class="p-8 md:p-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-3">{{ $dok->judul }}</h2>

                @if($dok->tanggal)
                <div class="text-sm text-gray-500 mb-4">Tanggal: {{ $dok->tanggal->translatedFormat('d F Y') }}</div>
                @endif

                @if($dok->deskripsi)
                <div class="prose prose-lg max-w-none text-gray-700">{!! nl2br(e($dok->deskripsi)) !!}</div>
                @else
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 text-center text-gray-500">
                    Tidak ada deskripsi tersedia
                </div>
                @endif

                @if($dok->kategori)
                <span
                    class="inline-flex items-center px-3 py-1 mt-4 rounded-full text-sm font-medium bg-maroon text-white">
                    {{ $dok->kategori }}
                </span>
                @endif

                <div class="mt-6 flex flex-wrap gap-2">
                    @if($dok->gambar)
                    <a href="{{ asset('storage/' . $dok->gambar) }}" download
                        class="inline-flex items-center px-4 py-2 bg-maroon text-white rounded hover:bg-red-800 transition">
                        Download Gambar
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
