@extends('layouts.app')

@section('title', 'Dokumentasi Kegiatan - LPPM STP Bogor')

@push('styles')
    {{-- Panggil CSS khusus Dokumentasi --}}
    <link rel="stylesheet" href="{{ asset('css/dokumentasi.css') }}">
    

@endpush

@section('content')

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

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 main-title mb-3">Dokumentasi Kegiatan</h1>
        <p class="text-gray-600 text-sm mt-4">Galeri foto dan dokumentasi kegiatan sekolah</p>
    </div>

    {{-- Filter Section --}}
    <div class="filter-card p-6 rounded-2xl shadow-lg border border-red-100 mb-8">
        <form method="GET" action="{{ route('dokumentasi.index') }}">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Cari Dokumentasi</label>
                    <input type="text" 
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari judul dokumentasi..."
                        class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-red-900 transition">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                    <select name="kategori" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-red-900 transition">
                        <option value="">Semua Kategori</option>
                        <option value="Kegiatan" {{ request('kategori') == 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                        <option value="Prestasi" {{ request('kategori') == 'Prestasi' ? 'selected' : '' }}>Prestasi</option>
                        <option value="Ekstrakurikuler" {{ request('kategori') == 'Ekstrakurikuler' ? 'selected' : '' }}>Ekstrakurikuler</option>
                        <option value="Akademik" {{ request('kategori') == 'Akademik' ? 'selected' : '' }}>Akademik</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tahun</label>
                    <select name="tahun" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-red-900 transition">
                        <option value="">Semua Tahun</option>
                        <option value="2024" {{ request('tahun') == '2024' ? 'selected' : '' }}>2024</option>
                        <option value="2023" {{ request('tahun') == '2023' ? 'selected' : '' }}>2023</option>
                        <option value="2022" {{ request('tahun') == '2022' ? 'selected' : '' }}>2022</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="btn-primary w-full text-white font-semibold px-6 py-2 rounded-lg">
                        Filter
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Dokumentasi List --}}
    <div class="space-y-1">
        @forelse ($dokumentasi as $item)
            <article class="doc-card border-b border-gray-200 py-6 px-4 rounded-lg flex justify-between items-start">
                
                <a href="{{ route('dokumentasi.show', $item->id) }}" class="doc-content-link">
                    {{-- Gambar (Kiri) --}}
                    <div class="doc-image flex-shrink-0" style="width: 150px; height: 100px;"> 
                        @if($item->gambar)
                            <img class="h-full w-full object-cover rounded-lg shadow-md"
                                src="{{ asset('storage/' . $item->gambar) }}"
                                alt="{{ $item->judul }}" 
                                loading="lazy">
                        @else
                            <div class="h-full w-full bg-gradient-to-br from-red-800 to-red-900 rounded-lg shadow-md flex items-center justify-center">
                                <span class="text-white text-3xl font-bold">{{ substr($item->judul, 0, 1) }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- Konten Teks (Kanan) --}}
                    <div class="doc-content-text">
                        <h3 class="text-xl font-bold text-gray-900 mb-2 hover:text-red-900 transition duration-300">
                            {{ $item->judul }}
                        </h3>
                        
                        @if($item->deskripsi)
                            <p class="text-gray-600 text-sm leading-relaxed">
                                {{ Str::limit($item->deskripsi, 180) }}
                            </p>
                        @endif
                        
                        <div class="mt-2 flex items-center gap-3">
                            <span class="category-badge text-xs font-bold text-white uppercase tracking-wider px-3 py-1 rounded-full">
                                {{ $item->kategori }}
                            </span>
                            <span class="text-sm text-gray-600 whitespace-nowrap">
                                <i class="far fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
                            </span>
                        </div>
                    </div>
                </a>

                {{-- Kolom Aksi --}}
                <div class="flex items-center gap-2 ml-6 flex-shrink-0"> 
                    @if($item->gambar)
                        <a href="{{ asset('storage/' . $item->gambar) }}" 
                            download
                            class="text-gray-600 hover:text-red-900 transition p-2 hover:bg-red-50 rounded-lg"
                            title="Download Gambar">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                        </a>
                    @endif

                    @auth
                        @if(auth()->user()->role === 'admin')
                            <form action="{{ route('admin.dokumentasi.hapus', $item->id) }}" method="POST" class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn-delete text-red-700 hover:text-red-900 transition p-2 hover:bg-red-50 rounded-lg" title="Hapus Dokumentasi">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        @endif
                    @endauth
                </div>

            </article>
        @empty
            <div class="empty-state p-12 rounded-2xl text-center shadow-lg">
                <svg class="w-20 h-20 mx-auto text-red-800 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Dokumentasi</h3>
                <p class="text-gray-600 mb-4">Saat ini belum ada dokumentasi yang dipublikasikan.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($dokumentasi->hasPages())
        <div class="mt-8 flex items-center justify-between bg-white p-6 rounded-2xl shadow-lg border border-red-100">
            <p class="text-sm text-gray-600">
                Menampilkan <span class="font-bold text-red-900">{{ $dokumentasi->firstItem() }}</span> 
                sampai <span class="font-bold text-red-900">{{ $dokumentasi->lastItem() }}</span> 
                dari <span class="font-bold text-red-900">{{ $dokumentasi->total() }}</span> dokumentasi
            </p>
            <div class="flex gap-2">
                {{ $dokumentasi->links() }} {{-- Menggunakan default links Laravel --}}
            </div>
        </div>
    @endif

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function (e) {
                const form = this.closest('form');
                Swal.fire({
                    title: "Yakin Menghapus?",
                    text: "Dokumentasi yang dihapus tidak bisa dikembalikan.",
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
@endpush