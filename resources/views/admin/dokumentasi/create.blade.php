@extends('admin.layout')

@section('title', 'Tambah Dokumentasi')

@section('content')
<div class="fade-in-up">
    <!-- Header Section -->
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

    <!-- Form Section -->
    <div class="elegant-card rounded-2xl p-8 shadow-elegant">
        <form action="{{ route('admin.dokumentasi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <!-- Judul -->
            <div class="form-group">
                <label class="block text-sm font-bold text-maroon mb-3 uppercase tracking-wide">
                    <span class="flex items-center space-x-2">
                        <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <span>Judul Dokumentasi</span>
                    </span>
                </label>
                <input 
                    type="text" 
                    name="judul" 
                    value="{{ old('judul') }}" 
                    placeholder="Masukkan judul dokumentasi..."
                    class="w-full px-5 py-3.5 border-2 border-slate-200 rounded-xl focus:border-maroon focus:ring-4 focus:ring-maroon focus:ring-opacity-10 transition-all duration-300 text-slate-700 font-medium placeholder-slate-400 shadow-sm"
                >
                @error('judul') 
                    <div class="mt-2 flex items-center space-x-2 text-red-600 text-sm font-semibold">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <!-- Kategori -->
            <div class="form-group">
                <label class="block text-sm font-bold text-maroon mb-3 uppercase tracking-wide">
                    <span class="flex items-center space-x-2">
                        <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <span>Kategori</span>
                    </span>
                </label>
                <input 
                    type="text" 
                    name="kategori" 
                    value="{{ old('kategori') }}" 
                    placeholder="Contoh: Kegiatan Mahasiswa, Seminar, Workshop..."
                    class="w-full px-5 py-3.5 border-2 border-slate-200 rounded-xl focus:border-maroon focus:ring-4 focus:ring-maroon focus:ring-opacity-10 transition-all duration-300 text-slate-700 font-medium placeholder-slate-400 shadow-sm"
                >
                @error('kategori') 
                    <div class="mt-2 flex items-center space-x-2 text-red-600 text-sm font-semibold">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div class="form-group">
                <label class="block text-sm font-bold text-maroon mb-3 uppercase tracking-wide">
                    <span class="flex items-center space-x-2">
                        <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7" />
                        </svg>
                        <span>Deskripsi</span>
                    </span>
                </label>
                <textarea 
                    name="deskripsi" 
                    rows="8" 
                    placeholder="Tuliskan deskripsi lengkap tentang dokumentasi ini..."
                    class="w-full px-5 py-4 border-2 border-slate-200 rounded-xl focus:border-maroon focus:ring-4 focus:ring-maroon focus:ring-opacity-10 transition-all duration-300 text-slate-700 font-medium placeholder-slate-400 leading-relaxed shadow-sm resize-none"
                    style="line-height: 1.8;">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') 
                    <div class="mt-2 flex items-center space-x-2 text-red-600 text-sm font-semibold">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <!-- Tanggal -->
            <div class="form-group">
                <label class="block text-sm font-bold text-maroon mb-3 uppercase tracking-wide">
                    <span class="flex items-center space-x-2">
                        <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Tanggal Kegiatan</span>
                    </span>
                </label>
                <input 
                    type="date" 
                    name="tanggal" 
                    value="{{ old('tanggal') }}" 
                    class="w-full px-5 py-3.5 border-2 border-slate-200 rounded-xl focus:border-maroon focus:ring-4 focus:ring-maroon focus:ring-opacity-10 transition-all duration-300 text-slate-700 font-medium shadow-sm"
                >
                @error('tanggal') 
                    <div class="mt-2 flex items-center space-x-2 text-red-600 text-sm font-semibold">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <!-- Upload Gambar -->
            <div class="form-group">
                <label class="block text-sm font-bold text-maroon mb-3 uppercase tracking-wide">
                    <span class="flex items-center space-x-2">
                        <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Gambar Dokumentasi</span>
                    </span>
                </label>
                <div class="relative">
                    <input 
                        type="file" 
                        name="gambar" 
                        id="gambar"
                        accept="image/*"
                        class="hidden"
                        onchange="previewImage(event)"
                    >
                    <label for="gambar" class="block cursor-pointer">
                        <div class="border-3 border-dashed border-slate-300 rounded-xl p-8 text-center hover:border-maroon hover:bg-maroon hover:bg-opacity-5 transition-all duration-300 group">
                            <div id="preview-container" class="hidden mb-4">
                                <img id="image-preview" class="mx-auto rounded-xl shadow-lg max-h-64 object-cover">
                            </div>
                            <svg class="mx-auto h-16 w-16 text-slate-400 group-hover:text-maroon transition-colors duration-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <p class="text-slate-600 font-semibold mb-1 group-hover:text-maroon transition-colors duration-300">Klik untuk upload gambar</p>
                            <p class="text-sm text-slate-500">PNG, JPG, JPEG hingga 5MB</p>
                            <p id="file-name" class="text-sm text-maroon font-semibold mt-2 hidden"></p>
                        </div>
                    </label>
                </div>
                @error('gambar') 
                    <div class="mt-2 flex items-center space-x-2 text-red-600 text-sm font-semibold">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t-2 border-slate-100">
                <a href="{{ route('admin.dokumentasi.index') }}" class="btn-elegant px-8 py-3.5 bg-white border-2 border-slate-300 text-slate-700 rounded-xl hover:border-slate-400 hover:bg-slate-50 transition-all duration-300 font-semibold shadow-sm">
                    Batal
                </a>
                <button type="submit" class="btn-elegant px-8 py-3.5 bg-maroon text-white rounded-xl hover:bg-maroon-dark transition-all duration-300 font-semibold shadow-lg hover:shadow-xl flex items-center space-x-2">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Simpan Dokumentasi</span>
                </button>
            </div>
        </form>
    </div>
</div>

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

<style>
.elegant-divider {
    height: 2px;
    background: linear-gradient(90deg, transparent, #d4af37, transparent);
}

.fade-in-up {
    animation: fadeInUp 0.6s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.elegant-card {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 1) 100%);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(139, 0, 0, 0.1);
}

.btn-elegant {
    position: relative;
    overflow: hidden;
}

.btn-elegant::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.btn-elegant:hover::before {
    width: 300px;
    height: 300px;
}

.shadow-elegant {
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08), 0 2px 8px rgba(0, 0, 0, 0.06);
}

input:focus, textarea:focus {
    outline: none;
}

/* Custom date input style */
input[type="date"]::-webkit-calendar-picker-indicator {
    cursor: pointer;
    filter: invert(15%) sepia(85%) saturate(5000%) hue-rotate(355deg);
}
</style>
@endsection