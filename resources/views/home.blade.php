@extends('layouts.app')

@section('title', 'Beranda - LPPM STP Bogor')

@section('content')
    <style>
        /* --- Fade-in Base Styles --- */
        .fade-element {
            opacity: 0 !important;
            transform: translateY(30px) !important;
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        .fade-element.show {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }

        /* --- Enhanced News Card Styles --- */
        .news-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-left: 4px solid transparent;
            background: white;
            border-radius: 12px;
            overflow: hidden;
        }
        .news-card:hover {
            border-left-color: #8B0000;
            transform: translateX(8px);
            background: linear-gradient(90deg, #fef2f2 0%, #ffffff 100%);
            box-shadow: 0 15px 40px rgba(139, 0, 0, 0.15);
        }
        
        .news-image-container {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
        }
        
        .news-image-container img {
            transition: transform 0.4s ease;
        }
        
        .news-card:hover .news-image-container img {
            transform: scale(1.05);
        }
        
        .category-badge {
            background: linear-gradient(135deg, #8B0000 0%, #6d0000 100%);
            box-shadow: 0 2px 8px rgba(139, 0, 0, 0.3);
        }
        
        .main-title {
            position: relative;
            display: inline-block;
        }
        .main-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #8B0000 0%, #dc2626 100%);
            border-radius: 2px;
        }
        
        .empty-state { 
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%); 
            animation: fadeIn 0.5s ease-out; 
        }
        
        @keyframes fadeIn { 
            from { opacity: 0; transform: translateY(10px); } 
            to { opacity: 1; transform: translateY(0); } 
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #8B0000 0%, #6d0000 100%);
            box-shadow: 0 4px 15px rgba(139, 0, 0, 0.3);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #a30000 0%, #8B0000 100%);
            box-shadow: 0 6px 20px rgba(139, 0, 0, 0.4);
            transform: translateY(-2px);
        }

        /* --- Certificate Section Styles --- */
        .certificate-section {
            background: linear-gradient(135deg, #fef2f2 0%, #ffffff 100%);
            border-radius: 16px;
            padding: 32px;
            margin-top: 48px;
            border: 2px solid #fee2e2;
        }
        
        .certificate-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-top: 24px;
        }
        
        .certificate-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(139, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .certificate-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(139, 0, 0, 0.2);
            border-color: #8B0000;
        }
        
        .certificate-card img {
            border-radius: 8px;
            transition: transform 0.3s ease;
        }
        
        .certificate-card:hover img {
            transform: scale(1.02);
        }

        @media (max-width: 768px) {
            .certificate-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    {{-- Alert Messages --}}
    @if(session('success'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    title: "Berhasil!",
                    text: "{{ session('success') }}",
                    icon: "success",
                    confirmButtonColor: "#8B0000"
                });
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    title: "Gagal!",
                    text: "{{ session('error') }}",
                    icon: "error",
                    confirmButtonColor: "#8B0000"
                });
            });
        </script>
    @endif

    {{-- Berita Terbaru --}}
    <div class="max-w-6xl mx-auto">
        <div class="mb-8 fade-element">
            <h2 class="text-4xl font-bold text-gray-900 main-title mb-3">Berita Terbaru & Kegiatan</h2>
            <p class="text-gray-600 text-sm mt-4">Informasi terkini seputar penelitian dan pengabdian masyarakat</p>
        </div>

        @forelse ($beritaTerbaru as $index => $berita)
            <article class="news-card fade-element flex flex-col sm:flex-row border-b border-gray-200 py-6 px-4 mb-6">

                {{-- Gambar --}}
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

                {{-- Isi --}}
                <div class="flex-1">
                    <span class="category-badge text-xs font-bold text-white uppercase tracking-wider px-3 py-1 rounded-full inline-block">{{ $berita->kategori }}</span>

                    <h3 class="text-2xl font-bold text-gray-900 mt-3 mb-2 hover:text-red-900 transition duration-300">
                        <a href="{{ route('berita.detail', $berita->id) }}">{{ $berita->judul }}</a>
                    </h3>

                    <div class="flex items-center text-sm text-gray-500 mb-3 space-x-4">
                        <span>{{ $berita->user->name ?? 'Admin LPPM' }}</span>
                        <span>{{ \Carbon\Carbon::parse($berita->created_at)->translatedFormat('d F Y') }}</span>
                    </div>

                    @if($berita->deskripsi_singkat)
                        <p class="text-gray-700 text-base leading-relaxed mb-4">{{ Str::limit($berita->deskripsi_singkat, 180) }}</p>
                    @endif

                    <a href="{{ route('berita.detail', $berita->id) }}" class="inline-flex items-center text-red-800 hover:text-red-900 font-semibold text-sm transition duration-300">
                        Baca Selengkapnya
                    </a>
                </div>

                {{-- Tombol Hapus (SweetAlert) --}}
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
                <p class="text-gray-600 mb-4">Saat ini belum ada berita yang dipublikasikan.</p>
            </div>
        @endforelse
    </div>

    {{-- Certificate Section --}}
    <div class="max-w-6xl mx-auto">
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

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Fade-in Animation on Page Load
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                // Header title
                const header = document.querySelector('.mb-8.fade-element');
                if (header) {
                    header.classList.add('show');
                }
                
                // News cards dengan stagger
                const newsCards = document.querySelectorAll('.news-card.fade-element');
                newsCards.forEach((card, index) => {
                    setTimeout(() => {
                        card.classList.add('show');
                    }, 100 + (index * 100));
                });
                
                // Empty state jika ada
                const emptyState = document.querySelector('.empty-state.fade-element');
                if (emptyState) {
                    setTimeout(() => {
                        emptyState.classList.add('show');
                    }, 200);
                }
                
                // Certificate section
                const certSection = document.querySelector('.certificate-section.fade-element');
                if (certSection) {
                    setTimeout(() => {
                        certSection.classList.add('show');
                    }, 300);
                }
                
                // Certificate cards
                const certCards = document.querySelectorAll('.certificate-card.fade-element');
                certCards.forEach((card, index) => {
                    setTimeout(() => {
                        card.classList.add('show');
                    }, 500 + (index * 150));
                });
            }, 100);
        });

        // Delete button functionality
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
    </script>

@endsection