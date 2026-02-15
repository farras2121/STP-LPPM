@extends('layouts.app')

@section('title', 'Upload dan Preview Gambar - LPPM')

@push('styles')
    {{-- Memanggil CSS Khusus Gallery --}}
    <link rel="stylesheet" href="{{ asset('css/gallery.css') }}">
    @vite('resources/css/app.css')
@endpush

@section('content')
<div class="max-w-4xl mx-auto bg-white p-8 rounded-2xl shadow-lg">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 border-b-2 border-red-800 pb-2">Upload Gambar</h1>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif
    
    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    {{-- Form Upload --}}
    <div class="upload-form">
        <form action="{{ route('files.upload') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-4 items-center">
            @csrf
            <input type="file" name="file" accept="image/*" required 
                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 transition">
            <button type="submit" class="btn-gradient text-white px-8 py-2 rounded-full font-bold shadow-md">
                Upload
            </button>
        </form>
    </div>

    <h2 class="text-2xl font-semibold text-gray-700 mt-10 mb-4">Gallery</h2>
    
    @if(count($images) > 0)
        <div class="gallery">
            @foreach($images as $image)
                <div class="relative group">
                    <img src="{{ asset(str_replace('public/', 'storage/', $image)) }}" alt="{{ basename($image) }}">
                    {{-- Tooltip nama file saat hover --}}
                    <div class="absolute bottom-0 left-0 right-0 bg-black bg-opacity-50 text-white text-xs p-1 opacity-0 group-hover:opacity-100 transition truncate rounded-b-lg">
                        {{ basename($image) }}
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-10 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200">
            <p class="text-gray-400 italic">Belum ada gambar di gallery.</p>
        </div>
    @endif
</div>
@endsection