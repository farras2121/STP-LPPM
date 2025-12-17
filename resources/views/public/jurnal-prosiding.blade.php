@extends('layouts.app')

@section('title', 'Jurnal & Prosiding')

@section('content')

    @push('styles')
    <style>
        /* Define Maroon Color */
        .bg-maroon {
            background-color: #800000;
        }
        .text-maroon {
            color: #800000;
        }
        
        /* Sembunyikan semua elemen dengan animasi di awal */
        .fade-element {
            opacity: 0 !important;
            transform: translateY(30px) !important;
        }
        
        .fade-element.show {
            opacity: 1 !important;
            transform: translateY(0) !important;
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        /* Main Title Style with Enhanced Underline */
        .main-title {
            position: relative;
            display: inline-block;
        }
        .main-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            background: linear-gradient(90deg, #800000 0%, #dc2626 100%); 
            width: 60px;
            height: 4px;
            border-radius: 2px;
        }
        
        /* Enhanced Hover Effects */
        .card-hover {
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px -10px rgba(128, 0, 0, 0.25);
        }
        
        /* Gradient Background */
        .gradient-bg {
            background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
        }
        
        /* Shimmer Effect on Hover */
        .shimmer-effect {
            position: relative;
            overflow: hidden;
        }
        
        .shimmer-effect::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s;
        }
        
        .shimmer-effect:hover::before {
            left: 100%;
        }
    </style>
    @endpush
    
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tunggu sebentar untuk memastikan halaman sudah di-render
            setTimeout(() => {
                // Main card
                const mainCard = document.querySelector('.animate-fade-in-smooth');
                if (mainCard) {
                    mainCard.classList.add('show');
                }
                
                // Logo
                setTimeout(() => {
                    const logo = document.querySelector('.logo-container');
                    if (logo) {
                        logo.classList.add('show');
                    }
                }, 200);
                
                // Text content
                setTimeout(() => {
                    const textContent = document.querySelector('.text-content');
                    if (textContent) {
                        textContent.classList.add('show');
                    }
                }, 300);
                
                // Info cards
                const infoCards = document.querySelectorAll('.info-card');
                infoCards.forEach((card, index) => {
                    setTimeout(() => {
                        card.classList.add('show');
                    }, 400 + (index * 100));
                });
                
                // Download section
                setTimeout(() => {
                    const downloadSection = document.querySelector('.animate-fade-in-delayed');
                    if (downloadSection) {
                        downloadSection.classList.add('show');
                    }
                }, 300);
                
                // Journal cards dengan stagger
                const journalCards = document.querySelectorAll('.journal-card');
                journalCards.forEach((card, index) => {
                    setTimeout(() => {
                        card.classList.add('show');
                    }, 500 + (index * 80));
                });
            }, 100);
        });
    </script>
    @endpush

    <div class="py-10 gradient-bg min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Main Content Card -->
            <div class="bg-white rounded-2xl shadow-2xl p-6 md:p-10 mb-10 card-hover animate-fade-in-smooth fade-element">
                <div class="flex flex-col md:flex-row items-start md:items-center mb-6 border-b border-gray-100 pb-6">
                    <!-- Logo STP Bogor with Animation -->
                    <div class="bg-maroon p-2 rounded-xl mr-6 shadow-lg shadow-maroon/40 flex-shrink-0 logo-container shimmer-effect fade-element">
                        <img src="{{ asset('images/logo/STPlogoRbg.png') }}" 
                             alt="Logo STP Bogor" 
                             class="w-12 h-12 object-contain p-0.5 bg-white rounded-lg">
                    </div>
                    <div class="text-content fade-element">
                        <!-- Title with Custom Style -->
                        <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-1">
                            Tentang Jurnal 
                        </h2>
                        <span class="text-3xl md:text-4xl font-extrabold text-maroon main-title">BOGOR HOSPITALITY JOURNAL</span>
                        <p class="text-md text-gray-500 mt-3">ISSN: <span class="font-mono font-semibold text-gray-700">2442-8876</span></p>
                    </div>
                </div>

                <div class="text-gray-700 leading-relaxed space-y-6">
                    <p class="text-lg">
                        <strong>BOGOR HOSPITALITY JOURNAL</strong> adalah publikasi ilmiah yang memuat artikel-artikel di bidang <strong>manajemen pariwisata dan perhotelan</strong>.
                    </p>

                    <p class="pl-5 border-l-4 border-maroon/50 italic text-gray-600 bg-red-50/30 py-3 rounded-r-lg">
                        Ruang lingkup jurnal ini meliputi manajemen pemasaran, manajemen keuangan, manajemen sumber daya manusia, dan manajemen operasional dalam industri pariwisata dan perhotelan.
                    </p>
                    
                    <p class="text-base">
                        Jurnal ini didedikasikan untuk membina penciptaan dan pertukaran ide antara <strong>akademisi</strong>, <strong>praktisi industri</strong>, dan <strong>institusi pemerintah</strong>. Jurnal ini diterbitkan <strong>dua kali setahun</strong>, yaitu pada bulan <strong>Juni</strong> dan <strong>Desember</strong>, oleh Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) – Sekolah Tinggi Pariwisata Bogor.
                    </p>
                </div>

                <!-- Info Cards with Staggered Animation -->
                <div class="grid md:grid-cols-3 gap-6 mt-10 pt-8 border-t border-gray-200">
                    <div class="info-card bg-gradient-to-br from-red-50 to-red-100/50 rounded-xl p-6 text-center transition duration-500 hover:bg-maroon hover:text-white group shadow-md hover:shadow-xl card-hover fade-element">
                        <svg class="w-10 h-10 mx-auto text-maroon mb-4 transition duration-300 group-hover:text-white group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-lg font-bold text-gray-900 group-hover:text-white mb-1">Terbit</p>
                        <p class="text-sm text-gray-600 group-hover:text-red-100">2x per Tahun</p>
                        <p class="text-xs text-gray-500 group-hover:text-red-200 mt-1">(Juni & Desember)</p>
                    </div>
                    <div class="info-card bg-gradient-to-br from-red-50 to-red-100/50 rounded-xl p-6 text-center transition duration-500 hover:bg-maroon hover:text-white group shadow-md hover:shadow-xl card-hover fade-element">
                        <svg class="w-10 h-10 mx-auto text-maroon mb-4 transition duration-300 group-hover:text-white group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <p class="text-lg font-bold text-gray-900 group-hover:text-white mb-1">Bahasa</p>
                        <p class="text-sm text-gray-600 group-hover:text-red-100">Indonesia</p>
                        <p class="text-xs text-gray-500 group-hover:text-red-200 mt-1">& English</p>
                    </div>
                    <div class="info-card bg-gradient-to-br from-red-50 to-red-100/50 rounded-xl p-6 text-center transition duration-500 hover:bg-maroon hover:text-white group shadow-md hover:shadow-xl card-hover fade-element">
                        <svg class="w-10 h-10 mx-auto text-maroon mb-4 transition duration-300 group-hover:text-white group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p class="text-lg font-bold text-gray-900 group-hover:text-white mb-1">Penerbit</p>
                        <p class="text-sm text-gray-600 group-hover:text-red-100">LPPM</p>
                        <p class="text-xs text-gray-500 group-hover:text-red-200 mt-1">STP Bogor</p>
                    </div>
                </div>
            </div>

            <!-- Download Section -->
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden animate-fade-in-delayed card-hover fade-element">
                <div class="border-b border-gray-200 px-6 py-5 bg-gradient-to-r from-gray-50 to-gray-100">
                    <div class="flex items-center">
                        <div class="bg-maroon p-2 rounded-lg mr-3 shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-800">Unduh Jurnal</h2>
                    </div>
                </div>

                <div class="p-6 md:p-8">
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        
                        @php
                            $journals = [
                                ['vol' => 4, 'no' => 1, 'url' => 'https://lppm.stpbogor.ac.id/wp-content/uploads/2024/12/bhj-vol-4-no-1.pdf'],
                                ['vol' => 4, 'no' => 2, 'url' => 'https://lppm.stpbogor.ac.id/wp-content/uploads/2024/12/bhj-vol-4-no-2.pdf'],
                                ['vol' => 5, 'no' => 1, 'url' => 'https://lppm.stpbogor.ac.id/wp-content/uploads/2024/12/bhj-vol-5-no-1.pdf'],
                                ['vol' => 5, 'no' => 2, 'url' => 'https://lppm.stpbogor.ac.id/wp-content/uploads/2024/12/bhj-vol-5-no-2.pdf'],
                                ['vol' => 6, 'no' => 1, 'url' => 'https://lppm.stpbogor.ac.id/wp-content/uploads/2024/12/bhj-vol-6-no-1.pdf'],
                                ['vol' => 6, 'no' => 2, 'url' => 'https://stpbogor.ac.id/download/journal-vol-6-no-2.pdf'],
                                ['vol' => 7, 'no' => 1, 'url' => 'https://stpbogor.ac.id/download/journal-vol-7-no-1.pdf'],
                                ['vol' => 7, 'no' => 2, 'url' => 'https://stpbogor.ac.id/download/journal-vol-7-no-2.pdf'],
                                ['vol' => 8, 'no' => 2, 'url' => 'https://lppm.stpbogor.ac.id/wp-content/uploads/2025/11/journal-vol-8-no-2.pdf.pdf'],
                                ['vol' => 9, 'no' => 1, 'url' => 'https://lppm.stpbogor.ac.id/wp-content/uploads/2025/11/journal-vol-9-no-1.pdf.pdf'],
                            ];
                        @endphp

                        @foreach ($journals as $journal)
                            <a href="{{ $journal['url'] }}" 
                               target="_blank"
                               class="journal-card fade-element flex items-center justify-between p-5 border-2 border-gray-200 rounded-xl hover:border-maroon hover:bg-gradient-to-br hover:from-red-50 hover:to-red-100/50 transition-all duration-300 group hover:shadow-lg card-hover">
                                <div class="flex items-center">
                                    <div class="bg-maroon p-2.5 rounded-full mr-3 text-white shadow-md shadow-maroon/30 group-hover:shadow-maroon/50 transition-all duration-300 group-hover:scale-110">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900 group-hover:text-maroon transition-colors duration-300">Vol. {{ $journal['vol'] }} No. {{ $journal['no'] }}</p>
                                        <p class="text-xs text-gray-500 mt-0.5">PDF Document</p>
                                    </div>
                                </div>
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-maroon transition-all duration-300 group-hover:scale-125 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
            
        </div>
    </div>
@endsection