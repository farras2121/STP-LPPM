@extends('layouts.app')

@section('title', 'Dokumentasi')

@push('styles')
    {{-- Memanggil CSS khusus tabel dokumentasi --}}
    <link rel="stylesheet" href="{{ asset('css/dokumentasi-table.css') }}">
    @vite('resources/css/app.css')

@endpush

@section('content')
    <div class="max-w-7xl mx-auto">
        {{-- Header Section --}}
        <div class="header-section mb-8">
            <h1 class="text-4xl font-bold text-gray-900 main-title mb-3">Dokumentasi</h1>
            <p class="text-gray-600 text-sm mt-4">Daftar lengkap dokumentasi kegiatan penelitian dan pengabdian masyarakat</p>
        </div>

        {{-- Table Container --}}
        <div class="table-container">
            <div class="modern-table">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Gambar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dokumentasi as $dok)
                        <tr>
                            <td>
                                <span class="font-semibold text-gray-900">{{ $dok->judul }}</span>
                            </td>
                            <td>
                                @if($dok->kategori)
                                    <span class="category-badge">{{ $dok->kategori }}</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $dok->tanggal ? \Illuminate\Support\Carbon::parse($dok->tanggal)->format('d M Y') : '-' }}
                                </div>
                            </td>
                            <td>
                                @if($dok->gambar)
                                    <img src="{{ asset('storage/' . $dok->gambar) }}" 
                                         class="doc-thumbnail" 
                                         alt="{{ $dok->judul }}"
                                         loading="lazy">
                                @else
                                    <div class="doc-thumbnail bg-gradient-to-br from-red-800 to-red-900 flex items-center justify-center">
                                        <span class="text-white font-bold text-xl">{{ substr($dok->judul, 0, 1) }}</span>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('dokumentasi.show', $dok->id) }}" class="btn-view">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    Lihat
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <svg class="w-20 h-20 mx-auto text-red-800 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Dokumentasi</h3>
                                    <p class="text-gray-600">Saat ini belum ada dokumentasi yang tersedia.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if($dokumentasi->hasPages())
            <div class="pagination-container mt-8">
                <div class="flex items-center justify-between bg-white p-6 rounded-2xl shadow-lg border border-red-100">
                    <p class="text-sm text-gray-600">
                        Menampilkan <span class="font-bold text-red-900">{{ $dokumentasi->firstItem() }}</span> 
                        sampai <span class="font-bold text-red-900">{{ $dokumentasi->lastItem() }}</span> 
                        dari <span class="font-bold text-red-900">{{ $dokumentasi->total() }}</span> dokumentasi
                    </p>
                    <div class="flex gap-2">
                        {{ $dokumentasi->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection