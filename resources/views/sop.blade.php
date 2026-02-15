@extends('layouts.app')

@section('title', 'Standar Operasional Prosedur (SOP) LPPM')

{{-- Panggil CSS Spesifik SOP --}}
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/sop.css') }}">
    @vite('resources/css/app.css')

@endpush

@section('content')
    @php
        $sops = [
            "SOP Penyusunan Rencana Induk Penelitian",
            "SOP Penyusunan Roadmap Penelitian",
            "SOP Menghadiri Undangan",
            "SOP Mengecek Website LPPM",
            "SOP Mengecek E-mail Masuk",
            "SOP Mengecek Web Similitabmas",
            "SOP Memberikan Informasi BUDI",
            "SOP Memberikan Informasi LPDP",
            "SOP Membuat SK Pengangkatan Anggota LPPM",
            "SOP Publish BHJ",
            "SOP Penyusunan Laporan",
            "SOP Pengajuan SK Dosen",
            "SOP Melakukan Kegiatan PkM",
            "SOP Membuat HKI",
            "SOP Reimburse Dana",
            "SOP Pencairan Dana Penelitian dan PkM",
        ];
    @endphp

    <div class="max-w-5xl mx-auto py-8">
        <h1 class="text-4xl font-serif font-bold text-red-800 mb-6 text-center border-b-4 border-red-800 pb-2 animate-fade-in-item delay-1">
            Standar Operasional Prosedur
        </h1>

        <p class="text-center text-gray-600 mb-10 text-lg animate-fade-in-item delay-2">
            Dokumen panduan resmi pelaksanaan kegiatan penelitian dan pengabdian masyarakat di LPPM STP Bogor.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach ($sops as $key => $sop)
                @php
                    $delayIndex = $key + 3;
                    $delayClass = 'delay-' . $delayIndex;
                    $sopNumber = $key + 1;
                @endphp

                <div class="p-6 bg-white rounded-xl shadow-xl border-b-4 border-red-800 relative hover:shadow-2xl transition duration-300 animate-fade-in-item {{ $delayClass }}">
                    <div class="sop-card-number">
                        {{ $sopNumber }}
                    </div>
                    
                    <div class="ml-4 pt-2">
                        <h3 class="text-xl font-bold text-red-800 mb-2">
                            {{ $sop }}
                        </h3>
                        <p class="text-sm text-gray-600">
                            Dokumen ini memuat prosedur langkah demi langkah untuk memastikan **{{ strtolower($sop) }}** dilaksanakan secara terstruktur dan transparan.
                        </p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-12 text-center border-t border-gray-200 pt-6 animate-fade-in-item delay-19">
            <a href="{{ route('home') }}" class="text-red-700 hover:text-red-900 text-sm font-medium">
                ← Kembali ke Halaman Utama
            </a>
        </div>
    </div>
@endsection