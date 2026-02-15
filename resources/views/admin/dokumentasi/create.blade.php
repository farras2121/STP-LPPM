@extends('admin.layout')

@section('title', 'Tambah Dokumentasi')

@push('styles')
    {{-- Memanggil CSS admin-create bray --}}
    <link rel="stylesheet" href="{{ asset('css/admin-create.css') }}">
    @vite('resources/css/app.css')

@endpush

@section('content')
<div class="fade-in-up">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-maroon mb-2">Tambah Dokumentasi</h1>
                <p class="text-slate-600 font-medium">Tambahkan dokumentasi kegiatan dan galeri foto</p>
            </div>
            <a href="{{ route('admin.dokumentasi.index') }}" class="inline-flex items-center space-x-2 px-5 py-3 bg-white border-2 border-slate-200 text-slate-700 rounded-xl hover:border-maroon hover:text-maroon transition-all duration-300 shadow-sm hover:shadow-md font-semibold">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali</span>
            </a>
        </div>
        <div class="elegant-divider mt-6"></div>
    </div>

    <div class="elegant-card rounded-2xl p-8 shadow-elegant">
        <form action="{{ route('admin.dokumentasi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div class="form-group">
                <label class="block text-sm font-bold text-maroon mb-3 uppercase tracking-wide flex items-center space-x-2">
                    <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span>Judul Dokumentasi</span>
                </label>
                <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Masukkan judul..." class="w-full px-5 py-3.5 border-2 border-slate-200 rounded-xl focus:border-maroon focus:ring-4 focus:ring-maroon focus:ring-opacity-10 transition-all duration-300 text-slate-700 font-medium shadow-sm">
                @error('judul') <p class="mt-2 text-red-600 text-sm font-semibold">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label class="block text-sm font-bold text-maroon mb-3 uppercase tracking-wide flex items-center space-x-2">
                    <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>Kategori</span>
                </label>
                <input type="text" name="kategori" value="{{ old('kategori') }}" placeholder="Contoh: Seminar, Workshop..." class="w-full px-5 py-3.5 border-2 border-slate-200 rounded-xl focus:border-maroon focus:ring-4 focus:ring-maroon focus:ring-opacity-10 transition-all duration-300 text-slate-700 font-medium shadow-sm">
                @error('kategori') <p class="mt-2 text-red-600 text-sm font-semibold">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label class="block text-sm font-bold text-maroon mb-3 uppercase tracking-wide flex items-center space-x-2">
                    <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7" />
                    </svg>
                    <span>Deskripsi</span>
                </label>
                <textarea name="deskripsi" rows="5" class="w-full px-5 py-4 border-2 border-slate-200 rounded-xl focus:border-maroon focus:ring-4 focus:ring-maroon focus:ring-opacity-10 transition-all duration-300 text-slate-700 font-medium shadow-sm resize-none">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <p class="mt-2 text-red-600 text-sm font-semibold">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label class="block text-sm font-bold text-maroon mb-3 uppercase tracking-wide flex items-center space-x-2">
                    <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>Tanggal Kegiatan</span>
                </label>
                <input type="date" name="tanggal" value="{{ old('tanggal') }}" class="w-full px-5 py-3.5 border-2 border-slate-200 rounded-xl focus:border-maroon focus:ring-4 focus:ring-maroon focus:ring-opacity-10 transition-all duration-300 text-slate-700 font-medium shadow-sm">
            </div>

            <div class="form-group">
                <label class="block text-sm font-bold text-maroon mb-3 uppercase tracking-wide flex items-center space-x-2">
                    <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>Gambar Dokumentasi</span>
                </label>
                <div class="relative">
                    <input type="file" name="gambar" id="gambar" accept="image/*" class="hidden" onchange="previewImage(event)">
                    <label for="gambar" class="block cursor-pointer">
                        <div class="border-3 border-dashed border-slate-300 rounded-xl p-8 text-center hover:border-maroon hover:bg-maroon hover:bg-opacity-5 transition-all duration-300 group">
                            <div id="preview-container" class="hidden mb-4">
                                <img id="image-preview" class="mx-auto rounded-xl shadow-lg max-h-64 object-cover">
                            </div>
                            <svg class="mx-auto h-16 w-16 text-slate-400 group-hover:text-maroon transition-colors duration-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <p class="text-slate-600 font-semibold mb-1 group-hover:text-maroon">Klik untuk upload gambar</p>
                            <p id="file-name" class="text-sm text-maroon font-semibold mt-2 hidden"></p>
                        </div>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-4 pt-6 border-t-2 border-slate-100">
                <a href="{{ route('admin.dokumentasi.index') }}" class="btn-elegant px-8 py-3.5 bg-white border-2 border-slate-300 text-slate-700 rounded-xl hover:bg-slate-50 transition font-semibold">Batal</a>
                <button type="submit" class="btn-elegant px-8 py-3.5 bg-maroon text-white rounded-xl hover:bg-maroon-dark transition font-semibold shadow-lg flex items-center space-x-2">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                    <span>Simpan Dokumentasi</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('image-preview');
    const previewContainer = document.getElementById('preview-container');
    const fileName = document.getElementById('file-name');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.classList.remove('hidden');
            fileName.textContent = file.name;
            fileName.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endpush