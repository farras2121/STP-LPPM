@extends('layouts.app')

@section('title', 'Kebijakan LPPM STP Bogor')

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
        .delay-1 {
            animation-delay: 0.1s;
        }
        .delay-2 {
            animation-delay: 0.3s;
        }
        .delay-3 {
            animation-delay: 0.5s;
        }
        .delay-4 {
            animation-delay: 0.7s;
        }
    </style>
    @endpush

    <div class="max-w-4xl mx-auto py-8">
        {{-- Judul Halaman --}}
        <h1 class="text-4xl font-serif font-bold text-red-800 mb-10 text-center border-b-4 border-red-800 pb-2 animate-fade-in-item delay-1">
            Kebijakan Utama Lembaga Penelitian dan Pengabdian Masyarakat
        </h1>

        {{-- Deskripsi --}}
        <p class="text-center text-gray-600 mb-8 animate-fade-in-item delay-2">
            Kebijakan ini menjadi panduan pelaksanaan Tridharma khususnya di bidang penelitian dan pengabdian masyarakat di lingkungan Sekolah Tinggi Pariwisata Bogor.
        </p>

        <div class="space-y-12">
            
            {{-- Bagian 1: Kebijakan Penelitian (Warna diubah dari biru ke red-800) --}}
            <section class="p-6 bg-white rounded-xl shadow-lg border-l-4 border-red-800 animate-fade-in-item delay-3">
                <h2 class="text-2xl font-bold text-red-800 mb-4 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-red-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 15l-2 5L9 9l11-4-5 11z" />
                    </svg>
                    Kebijakan Bidang Penelitian
                </h2>
                <ol class="list-decimal list-inside space-y-3 text-gray-700 leading-relaxed text-base ml-4">
                    <li>**Fokus Riset:** Penelitian wajib berfokus pada tema-tema Pariwisata terapan (sesuai roadmap) yang mendukung pengembangan industri dan masyarakat lokal.</li>
                    <li>**Etika Penelitian:** Setiap penelitian harus melalui proses *ethical clearance* dan menjunjung tinggi integritas akademik.</li>
                    <li>**Kewajiban Publikasi:** Hasil penelitian wajib dipublikasikan di jurnal yang terindeks (SINTA atau Scopus) sebagai prasyarat pembiayaan dan kenaikan jabatan akademik.</li>
                    <li>**Pendaftaran HKI:** Dosen didorong untuk mendaftarkan Paten atau Hak Cipta atas luaran penelitian inovatif.</li>
                </ol>
            </section>

            {{-- Bagian 2: Kebijakan Pengabdian Masyarakat (PkM) (Warna diubah dari hijau ke red-800) --}}
            <section class="p-6 bg-white rounded-xl shadow-lg border-l-4 border-red-800 animate-fade-in-item delay-4">
                <h2 class="text-2xl font-bold text-red-800 mb-4 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-red-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 9a3 3 0 00-3-3h-2a3 3 0 00-3 3v4a3 3 0 003 3h2a3 3 0 003-3V9z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l3-3m0 0l3 3m-3-3v14" />
                    </svg>
                    Kebijakan Bidang Pengabdian Masyarakat
                </h2>
                <ol class="list-decimal list-inside space-y-3 text-gray-700 leading-relaxed text-base ml-4">
                    <li>**Keterlibatan Mitra:** Pelaksanaan PkM wajib melibatkan mitra (masyarakat, UMKM, atau pemerintah daerah) untuk menjamin keberlanjutan dampak.</li>
                    <li>**Orientasi Kewirausahaan:** Program PkM diarahkan untuk menciptakan atau mendukung produk/layanan yang berpotensi meningkatkan perekonomian mitra.</li>
                    <li>**Dokumentasi dan Pelaporan:** Setiap kegiatan PkM wajib didokumentasikan secara lengkap, termasuk bukti fisik, dan dilaporkan sesuai format standar LPPM.</li>
                    <li>**Integrasi Mahasiswa:** Mendorong keterlibatan aktif mahasiswa dalam proyek PkM sebagai bagian dari proses pembelajaran.</li>
                </ol>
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