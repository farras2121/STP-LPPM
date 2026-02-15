<!-- resources/views/luaran/produk.blade.php -->
@extends('layouts.app')

@section('title', 'Produk Inovasi LPPM STP Bogor')

@section('content')
@vite('resources/css/app.css')

    <div class="max-w-6xl mx-auto py-8">
        <h1 class="text-4xl font-serif font-bold text-red-800 mb-10 text-center border-b-4 border-red-800 pb-2">
            Produk Inovasi Hasil Penelitian dan Pengabdian
        </h1>

        <p class="text-center text-gray-600 mb-12 text-lg">
            Kumpulan produk, purwarupa, dan teknologi terapan yang dihasilkan oleh dosen dan tim peneliti LPPM.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            
            {{-- Kartu Produk 1: Aplikasi Digital Pariwisata --}}
            <div class="bg-white rounded-xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-300 group">
                
                <img class="w-full h-48 object-cover transition duration-300 group-hover:scale-105" 
                     src="https://placehold.co/600x400/10b981/ffffff?text=APP+WISATA" alt="Aplikasi Pariwisata"
                     onerror="this.onerror=null; this.src='https://placehold.co/600x400/10b981/ffffff?text=APP+WISATA';">
                <div class="p-5">
                    <span class="text-sm font-semibold text-green-700 uppercase">Teknologi Terapan</span>
                    <h3 class="text-xl font-bold text-gray-800 mt-1 mb-2">Aplikasi Panduan Desa Wisata Digital</h3>
                    <p class="text-sm text-gray-600">
                        Aplikasi berbasis mobile untuk mempromosikan destinasi wisata lokal di wilayah Bogor dan sekitarnya.
                    </p>
                    <a href="#" class="text-red-700 hover:text-red-900 text-sm mt-4 inline-block font-medium">Lihat Detail →</a>
                </div>
            </div>

            {{-- Kartu Produk 2: Makanan dan Minuman Inovasi --}}
            <div class="bg-white rounded-xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-300 group">
                
                <img class="w-full h-48 object-cover transition duration-300 group-hover:scale-105" 
                     src="https://placehold.co/600x400/ef4444/ffffff?text=PRODUK+KULINER" alt="Produk Kuliner"
                     onerror="this.onerror=null; this.src='https://placehold.co/600x400/ef4444/ffffff?text=PRODUK+KULINER';">
                <div class="p-5">
                    <span class="text-sm font-semibold text-red-700 uppercase">Kuliner Inovasi</span>
                    <h3 class="text-xl font-bold text-gray-800 mt-1 mb-2">Food Processing Susu Sapi Varian Lokal</h3>
                    <p class="text-sm text-gray-600">
                        Pengembangan varian produk olahan susu dengan cita rasa khas nusantara hasil riset tata boga.
                    </p>
                    <a href="#" class="text-red-700 hover:text-red-900 text-sm mt-4 inline-block font-medium">Lihat Detail →</a>
                </div>
            </div>

            {{-- Kartu Produk 3: Modul Pelatihan SDM --}}
            <div class="bg-white rounded-xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-300 group">
                
                <img class="w-full h-48 object-cover transition duration-300 group-hover:scale-105" 
                     src="https://placehold.co/600x400/3b82f6/ffffff?text=MODUL+SDM" alt="Modul SDM"
                     onerror="this.onerror=null; this.src='https://placehold.co/600x400/3b82f6/ffffff?text=MODUL+SDM';">
                <div class="p-5">
                    <span class="text-sm font-semibold text-blue-700 uppercase">SDM & Pelatihan</span>
                    <h3 class="text-xl font-bold text-gray-800 mt-1 mb-2">Modul Pelatihan Hospitality Dasar</h3>
                    <p class="text-sm text-gray-600">
                        Kurikulum standar untuk pelatihan pelayanan dasar bagi pengelola hotel kecil dan homestay.
                    </p>
                    <a href="#" class="text-red-700 hover:text-red-900 text-sm mt-4 inline-block font-medium">Lihat Detail →</a>
                </div>
            </div>

        </div>

        <div class="mt-12 text-center border-t border-gray-200 pt-6">
            <a href="{{ route('home') }}" class="text-red-700 hover:text-red-900 text-sm font-medium">
                ← Kembali ke Halaman Utama
            </a>
        </div>
    </div>
@endsection