<!-- resources/views/visi-misi.blade.php -->

@extends('layouts.app')

@section('title', 'Visi & Misi LPPM STP Bogor')

{{-- Push Styles ke head --}}
@push('styles')
<style>
    /* Fade In Up Animation */
    @keyframes fadeInUp {
        0% {
            opacity: 0;
            transform: translateY(30px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in-up {
        opacity: 0;
        animation: fadeInUp 0.8s ease-out forwards;
    }

    /* Delay helper classes */
    .delay-1 { animation-delay: 0.2s; }
    .delay-2 { animation-delay: 0.4s; }
    .delay-3 { animation-delay: 0.6s; }
    .delay-4 { animation-delay: 0.8s; }
</style>
@endpush

@section('content')
<div class="max-w-3xl mx-auto py-8">

    {{-- Page Title --}}
    <h1 class="fade-in-up delay-1 text-4xl font-serif font-bold text-red-800 mb-10 text-center border-b-4 border-red-800 pb-2">
        Visi dan Misi LPPM STP Bogor
    </h1>

    <div class="space-y-12">

        {{-- Visi Section --}}
        <section class="fade-in-up delay-2 bg-red-50 p-6 rounded-xl shadow-lg border-l-8 border-red-700">
            <h2 class="text-3xl font-bold text-red-700 mb-4 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944c2.812 0 5.485.811 7.854 2.215L17.7 7.7a9.954 9.954 0 00-11.4 0L4.5 5.159A11.955 11.955 0 0112 2.944c2.812 0 5.485.811 7.854 2.215" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14v5m-3-5a4 4 0 018 0z" />
                </svg>
                Visi
            </h2>
            <div class="text-gray-700 leading-relaxed text-lg">
                Menjadi lembaga unggulan dalam pengembangan penelitian terapan dan pengabdian masyarakat yang berfokus pada bidang Pariwisata dengan menjunjung tinggi nilai-nilai profesionalisme, integritas, dan kearifan lokal.
            </div>
        </section>

        {{-- Misi Section --}}
        <section class="fade-in-up delay-3 bg-white p-6 rounded-xl shadow-lg border-l-8 border-gray-400">
            <h2 class="text-3xl font-bold text-gray-700 mb-4 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                Misi
            </h2>
            <ul class="list-none space-y-4 text-gray-700 leading-relaxed text-base">
                <li class="flex items-start"><span class="text-red-700 font-bold mr-3">•</span>Melaksanakan penelitian terapan di bidang pariwisata yang inovatif dan memberikan solusi praktis bagi industri dan masyarakat.</li>
                <li class="flex items-start"><span class="text-red-700 font-bold mr-3">•</span>Melaksanakan pengabdian masyarakat yang berkelanjutan untuk meningkatkan kesejahteraan dan pemberdayaan masyarakat, khususnya di kawasan destinasi wisata.</li>
                <li class="flex items-start"><span class="text-red-700 font-bold mr-3">•</span>Meningkatkan publikasi ilmiah dosen dan mahasiswa pada jurnal nasional terakreditasi dan internasional bereputasi.</li>
                <li class="flex items-start"><span class="text-red-700 font-bold mr-3">•</span>Membangun jejaring kerjasama yang kuat dengan pemerintah, industri, dan lembaga lain di tingkat nasional maupun internasional.</li>
            </ul>
        </section>

    </div>

    {{-- Back Button --}}
    <div class="fade-in-up delay-4 mt-12 text-center border-t border-gray-200 pt-6">
        <a href="{{ route('home') }}" class="text-red-700 hover:text-red-900 text-sm font-medium">
            ← Kembali ke Halaman Utama
        </a>
    </div>
</div>
@endsection
