@extends('admin.layout')

@section('title', 'Edit Dokumentasi')

@section('content')
@vite('resources/css/app.css')

<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Dokumentasi</h1>
            <p class="text-sm text-gray-600 mt-1">Perbarui informasi dokumentasi</p>
        </div>
        <a href="{{ route('admin.dokumentasi.index') }}" 
           class="inline-flex items-center px-4 py-2 border-2 border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
            <h3 class="text-lg font-semibold text-gray-800">Form Edit Dokumentasi</h3>
        </div>

        <div class="p-6">
            <!-- Validation Errors -->
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <p class="font-semibold mb-1">Terdapat kesalahan:</p>
                            <ul class="list-disc pl-5 text-sm space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form action="{{ route('admin.dokumentasi.update', $dok->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Judul -->
                <div>
                    <label for="judul" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Judul <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="judul" 
                           id="judul"
                           value="{{ old('judul', $dok->judul) }}" 
                           required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none @error('judul') border-red-500 @enderror"
                           placeholder="Masukkan judul dokumentasi">
                    @error('judul')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori -->
                <div>
                    <label for="kategori" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Kategori
                    </label>
                    <input type="text" 
                           name="kategori" 
                           id="kategori"
                           value="{{ old('kategori', $dok->kategori) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none @error('kategori') border-red-500 @enderror"
                           placeholder="Contoh: Akademik, Ekstrakurikuler">
                    @error('kategori')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal -->
                <div>
                    <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Tanggal Kegiatan
                    </label>
                    <input type="date" 
                           name="tanggal" 
                           id="tanggal"
                           value="{{ old('tanggal', $dok->tanggal ? $dok->tanggal->format('Y-m-d') : '') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none @error('tanggal') border-red-500 @enderror">
                    @error('tanggal')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Isi Berita (Deskripsi) -->
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Isi Berita
                    </label>
                    <textarea name="deskripsi" 
                              id="deskripsi"
                              rows="10" 
                              class="w-full px-3 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none leading-relaxed @error('deskripsi') border-red-500 @enderror"
                              style="line-height: 1.8;"
                              placeholder="Tuliskan isi berita atau deskripsi lengkap tentang dokumentasi ini">{{ old('deskripsi', $dok->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Gambar -->
                <div>
                    <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Gambar
                    </label>
                    
                    <!-- Current Image Preview -->
                    @if($dok->gambar)
                        <div class="mb-3">
                            <p class="text-sm text-gray-600 mb-2">Gambar saat ini:</p>
                            <div class="relative inline-block">
                                <img src="{{ asset('storage/' . $dok->gambar) }}" 
                                     alt="Current image"
                                     class="w-48 h-36 object-cover rounded-lg border-2 border-gray-200 shadow-sm">
                                <div class="absolute top-2 right-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full">
                                    Tersimpan
                                </div>
                            </div>
                        </div>
                    @endif

                    <input type="file" 
                           name="gambar" 
                           id="gambar"
                           accept="image/*"
                           class="w-full border border-gray-300 p-2 rounded-md text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-sm file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 @error('gambar') border-red-500 @enderror"
                           onchange="previewImage(event)">
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, JPEG. Maksimal 10MB. Kosongkan jika tidak ingin mengubah gambar.</p>
                    
                    <!-- New Image Preview -->
                    <img id="image-preview" src="" class="mt-3 hidden w-48 h-36 object-cover rounded-lg border-2 border-gray-200" alt="Preview">
                    
                    @error('gambar')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex gap-3 pt-6 border-t border-gray-200">
                    <button type="submit"
                            class="flex-1 bg-maroon text-white px-6 py-2.5 rounded-lg hover:bg-maroon-dark transition font-medium shadow-sm">
                        <span class="flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Update Dokumentasi
                        </span>
                    </button>
                    <a href="{{ route('admin.dokumentasi.index') }}"
                       class="px-6 py-2.5 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('image-preview');
        
        if(input.files && input.files[0]){
            const reader = new FileReader();
            reader.onload = function(e){
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.src = '';
            preview.classList.add('hidden');
        }
    }
</script>
@endsection