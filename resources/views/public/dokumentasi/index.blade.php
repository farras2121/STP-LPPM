@extends('layouts.app')

@section('title', 'Dokumentasi')

@section('content')
    <style>
        /* --- Main Title Style (Same as Home) --- */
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
        
        /* --- Fade In Animations --- */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .header-section {
            animation: fadeIn 0.5s ease-out;
        }
        
        .table-container {
            animation: fadeInUp 0.6s ease-out;
            animation-delay: 0.2s;
            animation-fill-mode: both;
        }
        
        /* --- Modern Table Styles --- */
        .modern-table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(139, 0, 0, 0.08);
            border: 1px solid #fee2e2;
        }
        
        .modern-table thead {
            background: linear-gradient(135deg, #8B0000 0%, #6d0000 100%);
        }
        
        .modern-table thead th {
            padding: 16px;
            text-align: left;
            font-weight: 700;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: white;
        }
        
        .modern-table tbody tr {
            border-bottom: 1px solid #fee2e2;
            transition: all 0.3s ease;
        }
        
        .modern-table tbody tr:hover {
            background: linear-gradient(90deg, #fef2f2 0%, #ffffff 100%);
            transform: translateX(4px);
        }
        
        .modern-table tbody tr:last-child {
            border-bottom: none;
        }
        
        .modern-table tbody td {
            padding: 16px;
            color: #374151;
            font-size: 0.9375rem;
        }
        
        /* --- Image Styles --- */
        .doc-thumbnail {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .doc-thumbnail:hover {
            transform: scale(1.1);
        }
        
        /* --- Badge Styles --- */
        .category-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            background: linear-gradient(135deg, #8B0000 0%, #6d0000 100%);
            color: white;
            box-shadow: 0 2px 6px rgba(139, 0, 0, 0.2);
        }
        
        /* --- Button Styles --- */
        .btn-view {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
        }
        
        .btn-view:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }
        
        /* --- Empty State --- */
        .empty-state {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            padding: 48px 24px;
            border-radius: 12px;
            text-align: center;
            animation: fadeIn 0.5s ease-out;
        }
        
        /* --- Pagination Styles --- */
        .pagination-container {
            animation: fadeInUp 0.7s ease-out;
            animation-delay: 0.3s;
            animation-fill-mode: both;
        }
        
        /* --- Responsive --- */
        @media (max-width: 768px) {
            .modern-table {
                display: block;
                overflow-x: auto;
            }
            
            .modern-table thead th,
            .modern-table tbody td {
                padding: 12px 8px;
                font-size: 0.875rem;
            }
            
            .doc-thumbnail {
                width: 60px;
                height: 45px;
            }
        }
    </style>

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
                            <td colspan="6">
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
                        {{-- Previous --}}
                        @if($dokumentasi->onFirstPage())
                            <span class="px-4 py-2 border-2 border-gray-300 text-gray-400 rounded-lg cursor-not-allowed">
                                Previous
                            </span>
                        @else
                            <a href="{{ $dokumentasi->previousPageUrl() }}" 
                                class="px-4 py-2 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-red-900 hover:text-white hover:border-red-900 transition">
                                Previous
                            </a>
                        @endif

                        {{-- Page Numbers --}}
                        @foreach($dokumentasi->getUrlRange(1, $dokumentasi->lastPage()) as $page => $url)
                            @if($page == $dokumentasi->currentPage())
                                <span class="px-4 py-2 bg-red-900 text-white font-semibold rounded-lg">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" 
                                    class="px-4 py-2 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-red-900 hover:text-white hover:border-red-900 transition">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        {{-- Next --}}
                        @if($dokumentasi->hasMorePages())
                            <a href="{{ $dokumentasi->nextPageUrl() }}" 
                                class="px-4 py-2 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-red-900 hover:text-white hover:border-red-900 transition">
                                Next
                            </a>
                        @else
                            <span class="px-4 py-2 border-2 border-gray-300 text-gray-400 rounded-lg cursor-not-allowed">
                                Next
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>

@endsection