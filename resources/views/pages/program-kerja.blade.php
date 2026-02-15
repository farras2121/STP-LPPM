@extends('layouts.app')

@section('title', 'Program Kerja LPPM STP Bogor')

@push('styles')
    {{-- Memanggil CSS Khusus Program Kerja menggunakan Vite --}}
    <link rel="stylesheet" href="{{ asset('css/program-kerja.css') }}">
    @vite('resources/css/app.css')

@endpush

@section('content')
    <div class="max-w-4xl mx-auto py-8">
        {{-- Judul Halaman --}}
        <h1 class="text-4xl font-serif font-bold text-red-800 mb-10 text-center border-b-4 border-red-800 pb-2 animate-fade-in-item delay-1">
            Program Kerja Utama LPPM
        </h1>

        <div class="space-y-10">
            
            {{-- Bagian 1: Pilar Penelitian --}}
            <section class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-red-800 animate-fade-in-item delay-2">
                <h2 class="text-2xl font-bold text-red-800 mb-4 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-red-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1v-3" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21V3" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3a7 7 0 00-7 7v4a5 5 0 0010 0v-4a7 7 0 00-7-7z" />
                    </svg>
                    1. Bidang Penelitian
                </h2>
                <ul class="list-disc list-inside space-y-3 text-gray-700 leading-relaxed text-base ml-4">
                    <li><strong>Pengajuan Hibah Penelitian:</strong> Memfasilitasi dan mendorong dosen untuk mendapatkan dana hibah penelitian dari sumber internal maupun eksternal (Kemenristekdikti, LPDP, dll.).</li>
                    <li><strong>Peningkatan Kualitas Publikasi:</strong> Mendorong penulisan dan publikasi artikel ilmiah di jurnal nasional terakreditasi (SINTA) dan jurnal internasional bereputasi (Scopus).</li>
                    <li><strong>Pendaftaran Hak Kekayaan Intelektual (HKI):</strong> Membantu dosen dan peneliti dalam mendaftarkan Paten, Hak Cipta, dan merek atas produk penelitian.</li>
                    <li><strong>Seminar dan Workshop Metodologi:</strong> Menyelenggarakan pelatihan rutin untuk meningkatkan kemampuan metodologi penelitian dosen dan mahasiswa.</li>
                </ul>
            </section>

            {{-- Bagian 2: Pilar Pengabdian Masyarakat --}}
            <section class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-red-800 animate-fade-in-item delay-3">
                <h2 class="text-2xl font-bold text-red-800 mb-4 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-red-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h-4M7 20h4M12 10a1 1 0 00-1-1H4a1 1 0 00-1 1v4a1 1 0 001 1h7a1 1 0 001-1v-4zM18 3h4v4h-4V3z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 10h-4M18 14h-4" />
                    </svg>
                    2. Bidang Pengabdian kepada Masyarakat (PkM)
                </h2>
                <ul class="list-disc list-inside space-y-3 text-gray-700 leading-relaxed text-base ml-4">
                    <li><strong>Program Desa Wisata Binaan:</strong> Melaksanakan kegiatan PkM yang terfokus pada pengembangan destinasi dan sumber daya manusia di desa wisata sekitar Bogor.</li>
                    <li><strong>Pelatihan Kewirausahaan:</strong> Memberikan pelatihan teknis (misalnya di bidang kuliner, layanan tamu, digital marketing) kepada UMKM lokal.</li>
                    <li><strong>Publikasi Luaran PkM:</strong> Mendokumentasikan dan mempublikasikan hasil kegiatan PkM dalam jurnal pengabdian dan media massa.</li>
                    <li><strong>Keterlibatan Mahasiswa:</strong> Memasukkan kegiatan PkM ke dalam kurikulum dan proyek mahasiswa (KKN Tematik, Magang, dll.).</li>
                </ul>
            </section>

            {{-- Bagian 3: Bidang Administrasi dan Kelembagaan --}}
            <section class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-red-800 animate-fade-in-item delay-4">
                <h2 class="text-2xl font-bold text-red-800 mb-4 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-red-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18m-9-4v8m-9-4h18" />
                    </svg>
                    3. Bidang Administrasi dan Kelembagaan
                </h2>
                <ul class="list-disc list-inside space-y-3 text-gray-700 leading-relaxed text-base ml-4">
                    <li><strong>Review dan Pemutakhiran SOP:</strong> Memastikan semua Standar Operasional Prosedur (SOP) penelitian dan PkM mutakhir dan mudah diakses.</li>
                    <li><strong>Manajemen Data dan Pelaporan:</strong> Mengelola database penelitian, PkM, HKI, dan publikasi secara terpusat untuk pelaporan ke DIKTI (SINTA, BIMA).</li>
                    <li><strong>Peningkatan Jejaring:</strong> Aktif menjalin kerjasama dengan lembaga riset, industri, dan pemerintah.</li>
                </ul>
            </section>
        </div>

        {{-- Footer Link --}}
        <div class="mt-12 text-center border-t border-gray-200 pt-6 animate-fade-in-item delay-5">
            <a href="{{ route('home') }}" class="text-red-700 hover:text-red-900 text-sm font-medium">
                ← Kembali ke Halaman Utama
            </a>
        </div>
    </div>
@endsection