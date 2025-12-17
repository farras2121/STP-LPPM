@extends('layouts.app')

@section('title', 'Roadmap LPPM STP Bogor')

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
        .delay-5 {
            animation-delay: 0.9s;
        }
    </style>
    @endpush

    <h1 class="text-3xl font-serif font-bold text-gray-800 mb-8 border-b-4 border-red-800 pb-2 animate-fade-in-item delay-1">
        Roadmap Penelitian dan Pengabdian LPPM STP Bogor
    </h1>

    <div class="space-y-12">
        
        {{-- =============================================== --}}
        {{-- 1. Roadmap Penelitian --}}
        {{-- =============================================== --}}
        <section class="animate-fade-in-item delay-2">
            <h2 class="text-2xl font-bold text-red-800 mb-6 border-l-4 border-red-800 pl-2">
                1. Roadmap Penelitian
            </h2>
            
            {{-- Deskripsi Ringkas --}}
            <p class="text-sm text-gray-600 mb-6">
                Roadmap Penelitian LPPM STP Bogor (2016 - 2025)
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                {{-- Visi (Warna diubah dari biru ke red-800) --}}
                <div class="bg-white p-6 rounded-lg shadow-md border-t-4 border-red-800 animate-fade-in-item delay-3">
                    <h3 class="text-xl font-semibold text-red-800 mb-3">Visi</h3>
                    <p class="text-gray-700 text-sm">
                        Lembaga Penelitian dan Pengabdian kepada Masyarakat Sekolah Tinggi Pariwisata Bogor berkarakter sebagai pusat pengembangan penelitian dan pengabdian pada masyarakat yang unggul dan berkarakter serta dapat mengimplementasikan hasil-hasil kajian di Bidang Pariwisata.
                    </p>
                </div>

                {{-- Prioritas Program (Warna diubah dari hijau ke red-800) --}}
                <div class="bg-white p-6 rounded-lg shadow-md border-t-4 border-red-800 animate-fade-in-item delay-3">
                    <h3 class="text-xl font-semibold text-red-800 mb-3">Prioritas Program</h3>
                    <ol class="list-decimal list-inside text-gray-700 text-sm space-y-1">
                        <li>Tata Boga, 2. Tata Hidang, 3. Akomodasi/Hotel, Resort, Apartemen, home stay, 4. Travel, Transportasi, 5. Ekowisata, 6. Organization Development, 7. Desa Wisata, 8. MICE, 9. Pengembangan Produk, 10. Sumber Daya Manusia, 11. Pelayanan Prima.</li>
                    </ol>
                </div>
                
                {{-- Fokus Rumpun & Indikator Kinerja --}}
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    {{-- Fokus Rumpun --}}
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-700 animate-fade-in-item delay-4">
                        <h3 class="text-lg font-semibold mb-2 text-red-800">Fokus Rumpun</h3>
                        <p class="text-sm text-gray-700">
                            Pendidikan (Tata Boga, Tata Hidang), Penelitian terakreditasi, Jurnal terindeks Scopus, HKI, Buku ajar.
                        </p>
                    </div>

                    {{-- Indikator Kinerja --}}
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-700 animate-fade-in-item delay-4">
                        <h3 class="text-lg font-semibold mb-2 text-red-800">Indikator Kinerja</h3>
                        <ol class="list-decimal list-inside text-gray-700 text-sm space-y-1">
                            <li>Dosen memiliki HKI; 2. Jurnal terakreditasi SINTA; 3. Jumlah buku ajar; 4. Jurnal terindeks Scopus; 5. Produk komersil; 6. Perolehan dana hibah; 7. Publikasi ilmiah; 8. Peningkatan daya saing.</li>
                        </ol>
                    </div>
                </div>
                
                {{-- Faktor Pendukung --}}
                <div class="md:col-span-2 bg-red-100 p-4 rounded-lg mt-4 animate-fade-in-item delay-5">
                    <h3 class="text-lg font-semibold text-red-800">Faktor Pendukung</h3>
                    <p class="text-sm text-red-700">Peningkatan daya dukung pendanaan, jejaring kerjasama, dan produktivitas penyelenggaraan.</p>
                </div>

            </div>
        </section>

        <hr class="my-8 animate-fade-in-item delay-5">

        {{-- =============================================== --}}
        {{-- 2. Roadmap Pengabdian kepada Masyarakat --}}
        {{-- =============================================== --}}
        <section class="animate-fade-in-item delay-5">
            <h2 class="text-2xl font-bold text-red-800 mb-6 border-l-4 border-red-800 pl-2">
                2. Roadmap Pengabdian kepada Masyarakat
            </h2>

            <div class="overflow-x-auto animate-fade-in-item delay-5">
                {{-- Menggunakan tabel untuk struktur tiga kolom waktu --}}
                <table class="min-w-full divide-y divide-gray-200 border border-red-300">
                    <thead class="bg-red-800 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">TAHAPAN</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">2020-2022</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">2022-2023</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">2023-2025</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        
                        {{-- Tema --}}
                        <tr class="hover:bg-red-50 animate-fade-in-item delay-6">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 bg-red-100">Tema</td>
                            <td class="px-6 py-4 text-sm text-gray-700">Pengabdian kepada masyarakat berbasis pengembangan Desa Wisata</td>
                            <td class="px-6 py-4 text-sm text-gray-700">Pengabdian kepada masyarakat berbasis pengembangan kewirausahaan</td>
                            <td class="px-6 py-4 text-sm text-gray-700">Pengabdian pada masyarakat yang berbasis pada teknologi terapan dari didukung dengan ciri khas STP Bogor</td>
                        </tr>

                        {{-- Luaran --}}
                        <tr class="hover:bg-red-50 animate-fade-in-item delay-7">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 bg-red-100">Luaran</td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Publikasi di Jurnal Nasional</li>
                                    <li>Paten</li>
                                    <li>Produk</li>
                                    <li>Publikasi di Forum Ilmiah</li>
                                </ul>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Publikasi di Jurnal Internasional</li>
                                    <li>Paten</li>
                                    <li>Produk</li>
                                    <li>Promosi di Forum Internasional</li>
                                </ul>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Publikasi di Jurnal Internasional</li>
                                    <li>Paten</li>
                                    <li>Karya Berbadan Hukum</li>
                                    <li>Buku</li>
                                </ul>
                            </td>
                        </tr>

                        {{-- Strategi --}}
                        <tr class="hover:bg-red-50 animate-fade-in-item delay-8">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 bg-red-100">Strategi</td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Penguatan Civitas/SDM</li>
                                    <li>Keterlibatan LPPM</li>
                                    <li>Pemberdayaan Mitra/Desa Wisata</li>
                                </ul>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Penguatan Civitas/SDM</li>
                                    <li>Keterlibatan LPPM</li>
                                    <li>Pemberdayaan Mitra/Desa Wisata</li>
                                </ul>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Penguatan Civitas/SDM</li>
                                    <li>Keterlibatan LPPM</li>
                                    <li>Pemberdayaan Mitra/Desa Wisata</li>
                                </ul>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-12 text-center border-t border-gray-200 pt-6 animate-fade-in-item delay-9">
            <a href="{{ route('home') }}" class="text-red-700 hover:text-red-900 text-sm font-medium">
                ← Kembali ke Halaman Utama
            </a>
        </div>
        </section>

    </div>
@endsection