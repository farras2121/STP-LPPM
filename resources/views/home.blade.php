@extends('layouts.app')

@section('title', 'Beranda - LPPM STP Bogor')

@push('styles')
    {{-- Memanggil CSS Khusus Home yang sudah dipisah --}}
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    @vite('resources/css/app.css')

    {{-- CDN untuk Swiper Slider --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
@endpush

@section('content')
    {{-- Enhanced Hero Slider --}}
    <div class="max-w-7xl mx-auto mb-12 fade-element show">
        <div class="swiper heroSwiper">
            <div class="swiper-wrapper">
                {{-- Slide 1 --}}
                <div class="swiper-slide">
                    <div class="hero-slide">
                        <img src="{{ asset('images/slider/slide1.jpg') }}" alt="Penelitian">
                        <div class="hero-overlay">
                            <div class="hero-content">
                                <h2 class="hero-title">Penelitian & Inovasi</h2>
                                <p class="hero-subtitle">Mendukung riset berkualitas tinggi dan berkelanjutan.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Slide 2 --}}
                <div class="swiper-slide">
                    <div class="hero-slide">
                        <img src="{{ asset('images/slider/slide2.jpg') }}" alt="Pengabdian">
                        <div class="hero-overlay">
                            <div class="hero-content">
                                <h2 class="hero-title">Pengabdian Masyarakat</h2>
                                <p class="hero-subtitle">Memberikan dampak nyata dan kontribusi positif.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Slide 3 --}}
                <div class="swiper-slide">
                    <div class="hero-slide">
                        <img src="{{ asset('images/slider/slide3.jpg') }}" alt="LPPM">
                        <div class="hero-overlay">
                            <div class="hero-content">
                                <h2 class="hero-title">LPPM STP Bogor</h2>
                                <p class="hero-subtitle">Pusat kolaborasi, publikasi ilmiah, dan sertifikasi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Navigasi Slider --}}
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
        </div>
    </div>

    {{-- Berita Terbaru Section --}}
    <div class="max-w-6xl mx-auto">
        <div class="mb-8 fade-element">
            <h2 class="text-4xl font-bold text-gray-900 main-title mb-3">Berita Terbaru & Kegiatan</h2>
            <p class="text-gray-600 text-sm mt-4">Informasi terkini seputar penelitian dan pengabdian masyarakat</p>
        </div>

        @forelse ($beritaTerbaru as $index => $berita)
            <article class="news-card fade-element flex flex-col sm:flex-row border-b border-gray-200 py-6 px-4 mb-6">
                <div class="news-image flex-shrink-0 mb-4 sm:mb-0 sm:mr-6">
                    <div class="news-image-container">
                        @if($berita->gambar)
                            <img class="h-32 w-full sm:w-32 object-cover rounded-xl shadow-lg"
                                 src="{{ asset('storage/' . $berita->gambar) }}" 
                                 alt="{{ $berita->judul }}" loading="lazy">
                        @else
                            <div class="h-32 w-full sm:w-32 bg-gradient-to-br from-red-800 to-red-900 rounded-xl shadow-lg flex items-center justify-center">
                                <span class="text-white text-4xl font-bold">{{ substr($berita->judul, 0, 1) }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="flex-1">
                    <span class="category-badge text-xs font-bold text-white uppercase tracking-wider px-3 py-1 rounded-full inline-block">
                        {{ $berita->kategori }}
                    </span>
                    
                    <h3 class="text-2xl font-bold text-gray-900 mt-3 mb-2 hover:text-red-900 transition duration-300">
                        <a href="{{ route('berita.detail', $berita->id) }}">{{ $berita->judul }}</a>
                    </h3>
                    
                    <div class="flex items-center text-sm text-gray-500 mb-3 space-x-4">
                        <span>{{ $berita->user->name ?? 'Admin LPPM' }}</span>
<span>
    {{ $berita->tanggal 
        ? $berita->tanggal->translatedFormat('d F Y') 
        : $berita->created_at->translatedFormat('d F Y') }}
</span>
                    </div>
                    
                    @if($berita->deskripsi_singkat)
                        <p class="text-gray-700 text-base leading-relaxed mb-4">
                            {{ Str::limit($berita->deskripsi_singkat, 180) }}
                        </p>
                    @endif
                    
                    <a href="{{ route('berita.detail', $berita->id) }}" class="inline-flex items-center text-red-800 hover:text-red-900 font-semibold text-sm transition duration-300">
                        Baca Selengkapnya
                    </a>
                </div>

                @auth
                    @if(auth()->user()->role === 'admin')
                        <form action="{{ route('admin.berita.hapus', $berita->id) }}" method="POST" class="delete-form ml-4 mt-3">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn-delete text-red-700 hover:text-red-900 font-semibold text-sm">
                                Hapus Berita
                            </button>
                        </form>
                    @endif
                @endauth
            </article>
        @empty
            <div class="empty-state fade-element p-12 rounded-2xl text-center shadow-lg">
                <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Berita</h3>
                <p class="text-gray-600">Saat ini belum ada berita yang dipublikasikan.</p>
            </div>
        @endforelse
    </div>

    {{-- Certificate Section --}}
    <div class="max-w-6xl mx-auto pb-20">
        <div class="certificate-section fade-element">
            <h2 class="text-3xl font-bold text-gray-900 main-title mb-3">Sertifikasi LPPM</h2>
            <p class="text-gray-600 text-sm mt-4">Sertifikasi dan akreditasi lembaga penelitian dan pengabdian masyarakat</p>
            
            <div class="certificate-grid">
                <div class="certificate-card fade-element">
                    <img class="w-full h-auto rounded-lg" 
                         src="{{ asset('images/sertifikat/sertifikat1.png') }}" 
                         alt="Sertifikasi LPPM 1">
                </div>
                
                <div class="certificate-card fade-element">
                    <img class="w-full h-auto rounded-lg" 
                         src="{{ asset('images/sertifikat/sertifikat2.png') }}" 
                         alt="Sertifikasi LPPM 2">
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- JS Libraries --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Trigger Animasi Muncul Bertahap (Stagger)
            const faders = document.querySelectorAll('.fade-element');
            faders.forEach((el, index) => {
                setTimeout(() => { 
                    el.classList.add('show'); 
                }, index * 100);
            });

            // Inisialisasi Swiper Slider
            const heroSwiper = new Swiper(".heroSwiper", {
                loop: true,
                autoplay: { 
                    delay: 5000, 
                    disableOnInteraction: false 
                },
                effect: "fade",
                fadeEffect: { crossFade: true },
                speed: 1500,
                pagination: { 
                    el: ".swiper-pagination", 
                    clickable: true 
                },
                navigation: { 
                    nextEl: ".swiper-button-next", 
                    prevEl: ".swiper-button-prev" 
                },
            });

            // Konfirmasi Hapus Berita dengan SweetAlert
            document.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    const form = this.closest('form');
                    Swal.fire({
                        title: "Yakin Menghapus?",
                        text: "Berita yang dihapus tidak bisa dikembalikan.",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#8B0000",
                        cancelButtonColor: "#555",
                        confirmButtonText: "Ya, hapus",
                        cancelButtonText: "Batal"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endpush