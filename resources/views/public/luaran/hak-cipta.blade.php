<!-- resources/views/luaran/hak-cipta.blade.php -->
@extends('layouts.app')

@section('title', 'Hak Cipta & HKI LPPM STP Bogor')

@section('content')
@vite('resources/css/app.css')

    <div class="max-w-4xl mx-auto py-8">
        <h1 class="text-4xl font-serif font-bold text-red-800 mb-10 text-center border-b-4 border-red-800 pb-2">
            Daftar Hak Kekayaan Intelektual (HKI)
        </h1>

        <p class="text-center text-gray-600 mb-12 text-lg">
            Dokumentasi HKI, Paten, dan Hak Cipta yang telah didaftarkan oleh civitas akademika LPPM STP Bogor.
        </p>

        <div class="bg-white shadow-xl rounded-xl overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul HKI / Paten</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tahun</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    
                    {{-- Data HKI Contoh 1 --}}
                    <tr class="hover:bg-red-50 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">1</td>
                        <td class="px-6 py-4 text-sm font-medium text-red-700">Modul Pelatihan Pemandu Ekowisata Berbasis Komunitas</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Hak Cipta</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Tersertifikasi</span>
                        </td>
                    </tr>

                    {{-- Data HKI Contoh 2 --}}
                    <tr class="hover:bg-red-50 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">2</td>
                        <td class="px-6 py-4 text-sm font-medium text-red-700">Formula Minuman Kesehatan Lokal dari Buah Tropis</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Paten Sederhana</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2023</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Proses Pendaftaran</span>
                        </td>
                    </tr>
                    
                    {{-- Data HKI Contoh 3 --}}
                    <tr class="hover:bg-red-50 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">3</td>
                        <td class="px-6 py-4 text-sm font-medium text-red-700">Kurikulum Digital Marketing Pariwisata untuk UMKM</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Hak Cipta</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2022</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Tersertifikasi</span>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <div class="mt-12 text-center border-t border-gray-200 pt-6">
            <a href="{{ route('home') }}" class="text-red-700 hover:text-red-900 text-sm font-medium">
                ← Kembali ke Halaman Utama
            </a>
        </div>
    </div>
@endsection