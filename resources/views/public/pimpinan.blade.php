@extends('layouts.app')

@section('title', 'Pimpinan LPPM STP Bogor')

@push('styles')
    {{-- Panggil CSS khusus Pimpinan --}}
    <link rel="stylesheet" href="{{ asset('css/pimpinan.css') }}">
    @vite('resources/css/app.css')

@endpush

@section('content')
    <div class="max-w-5xl mx-auto py-8">
        {{-- Judul Halaman --}}
        <h1 class="text-4xl font-serif font-bold text-red-800 mb-12 text-center border-b-4 border-red-800 pb-2 animate-fade-in-item delay-1">
            Struktur dan Pimpinan Lembaga Penelitian dan Pengabdian Masyarakat
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 text-center">
            
            {{-- KARTU 1: HEAD OF LPPM (Sekti Rahardjo) --}}
            <div class="lg:col-span-3 mb-8 animate-fade-in-item delay-2">
                <div class="pimpinan-card p-8 inline-block">
                    <img class="w-36 h-36 object-cover rounded-full mx-auto mb-4 border-4 border-red-200"
                        src="{{ asset('images/pimpinan/sekti.png') }}" alt="Foto Sekti Rahardjo"
                        onerror="this.onerror=null; this.src='https://placehold.co/144x144/991b1b/ffffff?text=HEAD';">
                    
                    <h3 class="text-2xl font-bold text-gray-800">Sekti Rahardjo</h3>
                    <p class="text-sm font-medium text-gray-600 mb-2">S.TP., MM.</p>
                    <p class="text-red-700 font-extrabold text-lg">HEAD OF LPPM</p>
                    <p class="text-sm text-gray-600 mt-2">
                        Memimpin dan mengarahkan seluruh program Tridharma Perguruan Tinggi.
                    </p>
                </div>
            </div>

            {{-- GARIS PEMISAH --}}
            <div class="lg:col-span-3 mb-4 mt-[-40px] hidden lg:block">
                <hr class="border-t border-gray-300 animate-fade-in-item delay-3">
            </div>

            {{-- KARTU 2: RESEARCH --}}
            <div class="animate-fade-in-item delay-4">
                <div class="pimpinan-card p-6">
                    <img class="w-32 h-32 object-cover rounded-full mx-auto mb-4 border-4 border-red-200"
                        src="{{ asset('images/pimpinan/pipin.png') }}" alt="Foto Dr. Pipin Noviati Sadikin"
                        onerror="this.onerror=null; this.src='https://placehold.co/128x128/fecaca/991b1b?text=RESEARCH';">
                    
                    <h3 class="text-xl font-bold text-gray-800">Dr. Pipin Noviati Sadikin</h3>
                    <p class="text-sm font-medium text-gray-600 mb-2">SS., S.PWK., M.M.</p>
                    <p class="text-red-700 font-semibold mb-3">HEAD OF LPPM RESEARCH</p>
                    <p class="text-sm text-gray-600">
                        Bertanggung jawab mengkoordinir dan mengembangkan program riset.
                    </p>
                </div>
            </div>

            {{-- KARTU 3: COMMUNITY SERVICE --}}
            <div class="animate-fade-in-item delay-5">
                <div class="pimpinan-card p-6">
                    <img class="w-32 h-32 object-cover rounded-full mx-auto mb-4 border-4 border-red-200"
                        src="{{ asset('images/pimpinan/maidar.png') }}" alt="Foto Dr. Maidar Simanihuruk"
                        onerror="this.onerror=null; this.src='https://placehold.co/128x128/fecaca/991b1b?text=COMMUNITY';">
                    
                    <h3 class="text-xl font-bold text-gray-800">Dr. Maidar Simanihuruk</h3>
                    <p class="text-sm font-medium text-gray-600 mb-2">S.ST.Par., M.Pd., M.Par.</p>
                    <p class="text-red-700 font-semibold mb-3">HEAD OF LPPM COMMUNITY SERVICE</p>
                    <p class="text-sm text-gray-600">
                        Mengelola program pengabdian masyarakat dan pemberdayaan komunitas.
                    </p>
                </div>
            </div>

            {{-- KARTU 4: JOURNAL --}}
            <div class="animate-fade-in-item delay-6">
                <div class="pimpinan-card p-6">
                    <img class="w-32 h-32 object-cover rounded-full mx-auto mb-4 border-4 border-red-200"
                        src="{{ asset('images/pimpinan/julia.png') }}" alt="Foto Julia Ratnawulan Skawanti"
                        onerror="this.onerror=null; this.src='https://placehold.co/128x128/fecaca/991b1b?text=JOURNAL';">
                    
                    <h3 class="text-xl font-bold text-gray-800">Julia Ratnawulan Skawanti</h3>
                    <p class="text-sm font-medium text-gray-600 mb-2">S.Kom., M.Kom.</p>
                    <p class="text-red-700 font-semibold mb-3">HEAD OF LPPM JOURNAL</p>
                    <p class="text-sm text-gray-600">
                        Bertanggung jawab atas publikasi ilmiah dan pengelolaan jurnal.
                    </p>
                </div>
            </div>

        </div>

        <div class="mt-12 text-center border-t border-gray-200 pt-6 animate-fade-in-item delay-6">
            <a href="{{ route('home') }}" class="text-red-700 hover:text-red-900 text-sm font-medium">
                ← Kembali ke Halaman Utama
            </a>
        </div>
    </div>
@endsection