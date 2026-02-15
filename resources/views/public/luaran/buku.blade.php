<!-- resources/views/luaran/buku.blade.php -->
@extends('layouts.app')

@section('title', 'Buku Ajar & Referensi LPPM STP Bogor')

@section('content')
@vite('resources/css/app.css')

    <?php
    // Data Buku yang diekstrak dari PDF (di dalam konteks Blade untuk demonstrasi)
    $books = [
        [
            'title' => 'Hotel Front Office Administration',
            'author' => 'Maidar Simanihuruk, SST.Par., M.Pd., M.Par.',
            'publisher' => 'CV. IRDH',
            'year' => '2018',
            'type' => 'Buku Ajar',
            // Nama file yang digunakan untuk tombol Unduh individual (dihapus di sini)
            'file_name' => 'hotel-front-office-administration.pdf' 
        ],
        [
            'title' => 'Dasar Dasar Perencanaan Pendidikan',
            'author' => 'Nisa Rahmaniyah Utami, S.Pd., M.Pd.',
            'publisher' => 'Yayasan Kita Menulis',
            'year' => '2021',
            'type' => 'Buku Ajar',
            'file_name' => 'dasar-perencanaan-pendidikan.pdf'
        ],
        [
            'title' => 'Pengantar Pariwisata dan Perhotelan',
            'author' => 'Nisa Rahmaniyah Utami, S.Pd., M.Pd.',
            'publisher' => 'Yayasan Kita Menulis',
            'year' => '2021',
            'type' => 'Pengantar',
            'file_name' => 'pengantar-pariwisata-perhotelan.pdf'
        ],
        [
            'title' => 'Pentingnya Sapta Pesona pada Desa Wisata dalam Menunjang Kepariwisataan di Era Kenormalan Baru',
            'author' => 'Maidar Simanihuruk, S.ST.Par., M.Pd., M.Par.',
            'publisher' => 'Mitra Mandiri Persada',
            'year' => '2021',
            'type' => 'Monograf',
            'file_name' => 'sapta-pesona-desa-wisata.pdf'
        ],
        [
            'title' => 'Basic English Handbook for University Student',
            'author' => 'Riani Prihatini Ishak, S.Pi., M.M.',
            'publisher' => 'CV. Eureka Media Aksara',
            'year' => '2021',
            'type' => 'Buku Ajar',
            'file_name' => 'basic-english-handbook.pdf'
        ],
        [
            'title' => 'Sinergi Menuju Pariwisata Kota Berkelanjutan: Menelusuri Sisi Lain Dunia Industri dan Pemerintah Daerah Kota Bogor...',
            'author' => 'Dina Mayasari, S.E., M.Par.',
            'publisher' => 'CV. Mitra Mandiri Persada',
            'year' => '2021',
            'type' => 'Referensi',
            'file_name' => 'sinergi-pariwisata-bogor.pdf'
        ],
        [
            'title' => 'Sosiologi Kepariwisataan: Konsep dan Perkembangan',
            'author' => 'Dhanik Puspita Sari, S.ST.Par., M.Pd., M.Par.',
            'publisher' => 'Widina Bhakti Persada Bandung',
            'year' => '2021',
            'type' => 'Referensi',
            'file_name' => 'sosiologi-kepariwisataan.pdf'
        ],
        [
            'title' => 'Perencanaan Pariwisata',
            'author' => 'Dhanik Puspita Sari, S.ST.Par., M.Pd., M.Par.',
            'publisher' => 'Widina Bhakti Persada Bandung',
            'year' => '2022',
            'type' => 'Buku Ajar',
            'file_name' => 'perencanaan-pariwisata.pdf'
        ],
        [
            'title' => 'Pengantar Praktis Manajemen Pemasaran untuk Hospitality dan Pariwisata',
            'author' => 'Dina Mayasari Soeswoyo, S.E., M.Par.',
            'publisher' => 'Eureka Media Aksara',
            'year' => '2023',
            'type' => 'Buku Ajar',
            'file_name' => 'manajemen-pemasaran-pariwisata.pdf'
        ],
        [
            'title' => 'Basic English Grammar: Teori, Contoh & Penerapan',
            'author' => 'Riani Prihatini Ishak, Julia Ratnawulan Skawanti, Samuel',
            'publisher' => 'Sonpedia Publishing Indonesia',
            'year' => '2024',
            'type' => 'Buku Ajar',
            'file_name' => 'basic-english-grammar.pdf'
        ],
    ];

    // Fungsi utilitas untuk menentukan warna badge
    function getBadgeClass($type) {
        switch ($type) {
            case 'Buku Ajar': return 'bg-red-100 text-red-800';
            case 'Referensi': return 'bg-green-100 text-green-800';
            case 'Monograf': return 'bg-purple-100 text-purple-800';
            case 'Pengantar': return 'bg-blue-100 text-blue-800';
            default: return 'bg-gray-100 text-gray-800';
        }
    }
    ?>

    <div class="max-w-6xl mx-auto py-8">
        <h1 class="text-4xl font-serif font-bold text-red-800 mb-10 text-center border-b-4 border-red-800 pb-2">
            Koleksi Buku Ajar & Referensi
        </h1>

        <p class="text-center text-gray-600 mb-12 text-lg">
            Karya tulis ilmiah dalam bentuk buku ajar, monograf, dan referensi karya dosen Sekolah Tinggi Pariwisata Bogor.
        </p>

        {{-- TOMBOL DOWNLOAD KOLEKTIF (Di luar Card) --}}
        <div class="mb-10 text-center">
            {{-- Asumsi file PDF arsip lengkap ada di public/files/daftar-buku-lppm-lengkap.pdf --}}
            <a href="{{ asset('files/List-Buku-Dosen-STP-Bogor.pdf') }}" download="Daftar Buku LPPM Lengkap.pdf" 
               class="inline-flex items-center justify-center py-3 px-8 bg-red-800 text-white font-semibold rounded-lg hover:bg-red-700 transition duration-300 shadow-lg text-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L10 11.586l1.293-1.293a1 1 0 111.414 1.414l-2 2a1 1 0 01-1.414 0l-2-2a1 1 0 010-1.414z" clip-rule="evenodd" />
                  <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v7a1 1 0 11-2 0V3a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Lihat Daftar Buku (Unduh PDF Arsip)
            </a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            
            @foreach ($books as $book)
                <div class="bg-white rounded-xl shadow-lg flex flex-col hover:-translate-y-2 transition duration-300 border-t-4 border-red-800 overflow-hidden">
                    
                    {{-- Area pengganti Cover (Minimalis) --}}
                    <div class="h-40 bg-gray-100 flex items-center justify-center p-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.201 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.8 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.8 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.2 18 16.5 18s-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    
                    <div class="p-5 flex-grow flex flex-col">
                        <h3 class="text-lg font-bold text-gray-800 mb-1 line-clamp-2">{{ $book['title'] }}</h3>
                        <p class="text-sm text-red-700 font-semibold mb-2 line-clamp-2">{{ $book['author'] }}</p>
                        <p class="text-xs text-gray-500 mb-4">{{ $book['publisher'] }} • {{ $book['year'] }}</p>
                        
                        <div class="flex items-end mt-auto pt-3 border-t border-gray-100">
                            {{-- Badge Kategori --}}
                            <span class="inline-block {{ getBadgeClass($book['type']) }} text-xs px-2 py-1 rounded-full font-medium">
                                {{ $book['type'] }}
                            </span>

                            {{-- Tombol Download Individual Dihapus --}}
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        <div class="mt-12 text-center border-t border-gray-200 pt-6">
            <a href="{{ route('home') }}" class="text-red-700 hover:text-red-900 text-sm font-medium">
                ← Kembali ke Halaman Utama
            </a>
        </div>
    </div>
@endsection