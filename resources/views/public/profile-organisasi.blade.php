@extends('layouts.app')

@section('title', 'Profile LPPM STP Bogor')

@section('content')

    @push('styles')
    <style>
        /* --- Fade In Animations (Consistent Style) --- */
        @keyframes fadeInMove {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Kelas untuk Fade In yang Halus */
        .animate-fade-in-item {
            /* Durasi dan fungsi kecepatan untuk kehalusan */
            animation: fadeInMove 1.0s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
            opacity: 0; /* Pastikan elemen tersembunyi sebelum animasi dimulai */
            transform: translateY(20px);
        }

        /* Animation Delays untuk urutan muncul yang rapi */
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.3s; }
        .delay-3 { animation-delay: 0.5s; }
        .delay-4 { animation-delay: 0.7s; }
        .delay-5 { animation-delay: 0.9s; }
        .delay-6 { animation-delay: 1.1s; }
        .delay-7 { animation-delay: 1.3s; }
        .delay-8 { animation-delay: 1.5s; }
        .delay-9 { animation-delay: 1.7s; }
    </style>
    @endpush

    <div class="max-w-4xl mx-auto py-8">
        {{-- Judul Halaman --}}
        <h1 class="text-4xl font-serif font-bold text-red-800 mb-10 text-center border-b-4 border-red-800 pb-2 animate-fade-in-item delay-1">
            Profile Lembaga Penelitian dan Pengabdian Masyarakat
        </h1>

        <div class="space-y-6 text-gray-700 leading-relaxed text-lg">
            
            <p class="animate-fade-in-item delay-2">
                Lembaga Penelitian dan Pengabdian Masyarakat (LPPM) adalah unit pelaksana teknis di bawah naungan Sekolah Tinggi Pariwisata Bogor yang bertugas melaksanakan dan mengkoordinasikan kegiatan penelitian, pengabdian kepada masyarakat (PkM), dan pengembangan keilmuan yang berbasis pada **Tridharma Perguruan Tinggi**.
            </p>
            
            <p class="animate-fade-in-item delay-3">
                Didirikan untuk menjamin terlaksananya standar mutu riset dan PkM, LPPM berperan strategis dalam memajukan ilmu pengetahuan, khususnya di bidang Pariwisata, serta memberikan kontribusi nyata bagi pembangunan daerah dan peningkatan kesejahteraan masyarakat.
            </p>

            {{-- Fungsi Utama LPPM --}}
            <div class="pt-4 animate-fade-in-item delay-4">
                <h2 class="text-2xl font-bold text-red-700 mb-4 border-b pb-2">Fungsi Utama LPPM</h2>
                <ul class="list-disc list-inside space-y-3 ml-4">
                    <li class="animate-fade-in-item delay-5">**Perumusan Kebijakan:** Menyusun kebijakan strategis dan operasional di bidang penelitian dan PkM.</li>
                    <li class="animate-fade-in-item delay-6">**Pelaksanaan Program:** Melaksanakan, mengelola, dan memonitoring seluruh program riset dan PkM yang didanai internal maupun eksternal.</li>
                    <li class="animate-fade-in-item delay-7">**Fasilitasi:** Memberikan fasilitasi pendanaan, administrasi, dan bimbingan teknis kepada dosen dan peneliti.</li>
                    <li class="animate-fade-in-item delay-8">**Publikasi dan HKI:** Mendorong dan memfasilitasi publikasi ilmiah serta pendaftaran Hak Kekayaan Intelektual (HKI).</li>
                    <li class="animate-fade-in-item delay-9">**Kemitraan:** Membangun dan menjaga kemitraan dengan instansi pemerintah, industri, dan komunitas.</li>
                </ul>
            </div>
            
            {{-- Nilai Dasar --}}
            <div class="pt-4 animate-fade-in-item delay-7">
                <h2 class="text-2xl font-bold text-red-700 mb-4 border-b pb-2">Nilai Dasar</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                    {{-- Nilai 1 --}}
                    <div class="p-4 bg-red-50 rounded-lg shadow-inner animate-fade-in-item delay-8">
                        <p class="font-semibold text-lg text-red-800">Integritas</p>
                        <p class="text-sm text-gray-600">Menjunjung tinggi etika dan kejujuran ilmiah.</p>
                    </div>
                    {{-- Nilai 2 --}}
                    <div class="p-4 bg-red-50 rounded-lg shadow-inner animate-fade-in-item delay-9">
                        <p class="font-semibold text-lg text-red-800">Inovasi</p>
                        <p class="text-sm text-gray-600">Menciptakan solusi baru berbasis riset terapan.</p>
                    </div>
                    {{-- Nilai 3 --}}
                    <div class="p-4 bg-red-50 rounded-lg shadow-inner animate-fade-in-item delay-10">
                        <p class="font-semibold text-lg text-red-800">Relevansi</p>
                        <p class="text-sm text-gray-600">Hasil riset dan PkM bermanfaat langsung bagi masyarakat.</p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Footer Link --}}
        <div class="mt-12 text-center border-t border-gray-200 pt-6 animate-fade-in-item delay-11">
            <a href="{{ route('home') }}" class="text-red-700 hover:text-red-900 text-sm font-medium">
                ← Kembali ke Halaman Utama
            </a>
        </div>
    </div>
@endsection