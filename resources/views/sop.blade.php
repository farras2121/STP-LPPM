@extends('layouts.app')

@section('title', 'Standar Operasional Prosedur (SOP) LPPM')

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

        /* Animation Delays untuk urutan muncul yang rapi (0.1s interval per item) */
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.3s; }
        /* Card delays start here (0.5s + 0.1s increment) */
        .delay-3 { animation-delay: 0.5s; }
        .delay-4 { animation-delay: 0.6s; }
        .delay-5 { animation-delay: 0.7s; }
        .delay-6 { animation-delay: 0.8s; }
        .delay-7 { animation-delay: 0.9s; }
        .delay-8 { animation-delay: 1.0s; }
        .delay-9 { animation-delay: 1.1s; }
        .delay-10 { animation-delay: 1.2s; }
        .delay-11 { animation-delay: 1.3s; }
        .delay-12 { animation-delay: 1.4s; }
        .delay-13 { animation-delay: 1.5s; }
        .delay-14 { animation-delay: 1.6s; }
        .delay-15 { animation-delay: 1.7s; }
        .delay-16 { animation-delay: 1.8s; }
        .delay-17 { animation-delay: 1.9s; }
        .delay-18 { animation-delay: 2.0s; } /* Last Card (No. 16) */
        .delay-19 { animation-delay: 2.2s; } /* Footer */
        
        /* Custom Styles for Card Numbering (Bulatan Merah di Sudut) */
        .sop-card-number {
            position: absolute;
            top: -15px;
            left: -15px;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: bold;
            font-size: 1.1rem;
            color: white;
            background-color: #800000; /* Maroon color */
            box-shadow: 0 4px 10px rgba(128, 0, 0, 0.4);
            z-index: 10;
        }
    </style>
    @endpush

    @php
        // Daftar 16 SOP berdasarkan visual yang dikirimkan user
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
        {{-- Judul Halaman --}}
        <h1 class="text-4xl font-serif font-bold text-red-800 mb-6 text-center border-b-4 border-red-800 pb-2 animate-fade-in-item delay-1">
            Standar Operasional Prosedur
        </h1>

        {{-- Deskripsi --}}
        <p class="text-center text-gray-600 mb-10 text-lg animate-fade-in-item delay-2">
            Dokumen panduan resmi pelaksanaan kegiatan penelitian dan pengabdian masyarakat di LPPM STP Bogor.
        </p>

        {{-- Grid Kartu SOP (2 Kolom) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach ($sops as $key => $sop)
                @php
                    // Hitung delay class: delay-3 untuk item pertama, dst.
                    $delayIndex = $key + 3;
                    $delayClass = 'delay-' . $delayIndex;
                    $sopNumber = $key + 1;
                @endphp

                <div class="p-6 bg-white rounded-xl shadow-xl border-b-4 border-red-800 relative hover:shadow-2xl transition duration-300 animate-fade-in-item {{ $delayClass }}">
                    {{-- Nomor SOP dalam bulatan merah --}}
                    <div class="sop-card-number">
                        {{ $sopNumber }}
                    </div>
                    
                    <div class="ml-4 pt-2">
                        <h3 class="text-xl font-bold text-red-800 mb-2">
                            {{ $sop }}
                        </h3>
                        {{-- Contoh Deskripsi Singkat --}}
                        <p class="text-sm text-gray-600">
                            Dokumen ini memuat prosedur langkah demi langkah untuk memastikan **{{ strtolower($sop) }}** dilaksanakan secara terstruktur dan transparan.
                        </p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Footer Link --}}
        <div class="mt-12 text-center border-t border-gray-200 pt-6 animate-fade-in-item delay-19">
            <a href="{{ route('home') }}" class="text-red-700 hover:text-red-900 text-sm font-medium">
                ← Kembali ke Halaman Utama
            </a>
        </div>
    </div>
@endsection