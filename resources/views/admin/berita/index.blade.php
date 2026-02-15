@extends('admin.layout')

@section('title', 'Manajemen Berita')

@section('content')

<div class="fade-in-up w-full px-6 lg:px-8 space-y-8">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
        <div>
            <h1 class="text-3xl font-bold text-maroon mb-2">Manajemen Berita</h1>
            <p class="text-slate-600 font-medium flex items-center space-x-2">
                <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
                <span>Kelola artikel & berita sekolah</span>
            </p>
        </div>
        <button type="button" onclick="toggleForm()" id="toggleFormBtn" 
                class="btn-elegant inline-flex items-center justify-center px-6 py-3.5 bg-maroon text-white rounded-xl hover:bg-maroon-dark transition-all duration-300 font-semibold shadow-lg hover:shadow-xl">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Berita
        </button>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="elegant-card bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200 text-green-800 px-6 py-4 rounded-xl flex items-start shadow-md animate-slide-down">
            <div class="p-2 bg-green-100 rounded-lg mr-4">
                <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div>
                <p class="font-bold text-lg">Berhasil!</p>
                <p class="text-sm font-medium mt-0.5">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- Form Container (Hidden by default) -->
    <div id="form-container" class="elegant-card bg-white rounded-2xl shadow-elegant overflow-hidden" style="display: none;">
        <div class="border-b-2 border-gold border-opacity-20 px-8 py-6 bg-gradient-to-r from-maroon to-maroon-dark">
            <h3 class="text-xl font-bold text-white">Form Tambah Berita</h3>
        </div>
        
        <div class="p-6">
            {{-- Menampilkan Validation Errors dari Controller --}}
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 p-4 rounded-lg mb-6 animate-shake">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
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

            <form action="{{ route('admin.berita.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- Judul -->
                <div>
                    <label for="judul" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Judul Berita <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="judul" id="judul" required value="{{ old('judul') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none transition-all duration-300"
                        placeholder="Masukkan judul berita">
                </div>

                <div class="grid md:grid-cols-2 gap-5">
                    <!-- Kategori -->
                    <div>
    <label for="kategori" class="block text-sm font-medium text-gray-700 mb-1.5">
        Kategori <span class="text-red-500">*</span>
    </label>
    <input type="text" name="kategori" id="kategori" required
           value="{{ old('kategori') }}"
           placeholder="Pilih Kategori"
           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none bg-white transition-all duration-300">
</div>

                    <!-- Tanggal -->
                    <div>
                        <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Tanggal Pembuatan Berita <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tanggal" id="tanggal" required value="{{ old('tanggal', date('Y-m-d')) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none transition-all duration-300"
                            max="{{ date('Y-m-d') }}">
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-5">
                    <!-- Gambar Thumbnail -->
                    <div>
                        <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Gambar Thumbnail <span class="text-red-500">*</span>
                        </label>
                        <input type="file" name="gambar" id="gambar" accept="image/*" required
                            class="w-full border border-gray-300 p-2 rounded-md text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-sm file:bg-maroon file:text-white hover:file:bg-maroon-dark file:transition-all"
                            onchange="previewImage(event, 'thumbnail-preview')">
                        <p class="text-xs text-gray-500 mt-1">Maks. 20MB</p>
                        <div id="thumbnail-preview-container" class="mt-3" style="display: none;">
                            <img id="thumbnail-preview" src="" class="w-full h-40 object-cover rounded-md border-2 border-gray-200 shadow-sm" alt="Preview">
                        </div>
                    </div>

                    <!-- Gambar Detail -->
                    <div>
                        <label for="gambar_detail" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Gambar Detail <span class="text-red-500">*</span>
                        </label>
                        <input type="file" name="gambar_detail" id="gambar_detail" accept="image/*" required
                            class="w-full border border-gray-300 p-2 rounded-md text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-sm file:bg-maroon file:text-white hover:file:bg-maroon-dark file:transition-all"
                            onchange="previewImage(event, 'detail-preview')">
                        <p class="text-xs text-gray-500 mt-1">Maks. 20MB</p>
                        <div id="detail-preview-container" class="mt-3" style="display: none;">
                            <img id="detail-preview" src="" class="w-full h-40 object-cover rounded-md border-2 border-gray-200 shadow-sm" alt="Preview">
                        </div>
                    </div>
                </div>

                <!-- Deskripsi Singkat -->
                <div>
                    <label for="deskripsi_singkat" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Deskripsi Singkat <span class="text-red-500">*</span>
                    </label>
                    <textarea name="deskripsi_singkat" id="deskripsi_singkat" rows="3" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none transition-all"
                        placeholder="Ringkasan berita (maks. 200 karakter)">{{ old('deskripsi_singkat') }}</textarea>
                </div>

                <!-- Konten -->
                <div>
                    <label for="konten" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Konten Berita <span class="text-red-500">*</span>
                    </label>
                    <textarea name="konten" id="konten" rows="10" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none transition-all"
                        placeholder="Tulis konten lengkap berita...">{{ old('konten') }}</textarea>
                </div>

                <div class="flex gap-3 pt-4 border-t">
                    <button type="submit"
                        class="bg-maroon text-white px-5 py-2.5 rounded-md hover:bg-maroon-dark transition-all duration-300 font-medium shadow-sm">
                        Publikasikan Berita
                    </button>
                    <button type="reset"
                        class="border border-gray-300 text-gray-700 px-5 py-2.5 rounded-md hover:bg-gray-50 transition-all"
                        onclick="resetPreviews()">Reset Form</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="elegant-card bg-white rounded-2xl shadow-elegant overflow-hidden">
        <div class="border-b-2 border-gold border-opacity-20 px-8 py-6 bg-gradient-to-r from-maroon to-maroon-dark">
            <h3 class="text-xl font-bold text-maroon">Daftar Berita</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y-2 divide-slate-100">
                <thead class="bg-gradient-to-r from-slate-50 to-slate-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-maroon uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <svg class="h-4 w-4 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                                <span>Judul</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-maroon uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <svg class="h-4 w-4 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                                <span>Kategori</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-maroon uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <svg class="h-4 w-4 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Tanggal</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-maroon uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <svg class="h-4 w-4 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Gambar</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-maroon uppercase tracking-wider">
                            <div class="flex items-center justify-center space-x-2">
                                <svg class="h-4 w-4 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                                </svg>
                                <span>Aksi</span>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">
                    @forelse($beritas as $berita)
                        <tr class="hover:bg-gradient-to-r hover:from-maroon hover:from-opacity-5 hover:to-transparent transition-all duration-300 group">
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-slate-800 group-hover:text-maroon transition-colors">{{ $berita->judul }}</div>
                                @if($berita->deskripsi_singkat)
                                    <div class="text-xs text-slate-500 line-clamp-2 mt-1 font-medium">{{ $berita->deskripsi_singkat }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-bold bg-maroon text-white shadow-sm">
                                    <svg class="h-3 w-3 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                                    </svg>
                                    {{ $berita->kategori }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <svg class="h-4 w-4 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span class="text-sm font-semibold text-slate-700">
                                        {{ $berita->tanggal ? $berita->tanggal->translatedFormat('d M Y') : '-' }}

                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <img src="{{ asset('storage/' . $berita->gambar) }}" 
                                     alt="{{ $berita->judul }}"
                                     class="h-16 w-20 object-cover rounded-xl border-2 border-maroon border-opacity-20 shadow-md hover:shadow-lg hover:scale-105 transition-all duration-300 cursor-pointer"
                                     onclick="showImageModal('{{ asset('storage/' . $berita->gambar) }}', '{{ $berita->judul }}')">
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center items-center space-x-3">
                                    <a href="{{ route('admin.berita.edit', $berita->id) }}" 
                                       class="p-2.5 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-lg transition-all duration-300 shadow-sm hover:shadow-md" 
                                       title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.berita.hapus', $berita->id) }}" 
                                          method="POST" 
                                          class="inline-block delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" 
                                                class="btn-delete p-2.5 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white rounded-lg transition-all duration-300 shadow-sm hover:shadow-md" 
                                                title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="p-6 bg-maroon bg-opacity-10 rounded-2xl mb-4">
                                        <svg class="w-20 h-20 text-maroon" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                        </svg>
                                    </div>
                                    <p class="text-slate-700 font-bold text-lg mb-2">Belum ada berita</p>
                                    <p class="text-slate-500 text-sm mb-4">Klik tombol "Tambah Berita" untuk membuat berita pertama</p>
                                    <button onclick="toggleForm()" 
                                            class="btn-elegant inline-flex items-center px-6 py-3 bg-maroon text-white rounded-xl hover:bg-maroon-dark transition-all duration-300 font-semibold shadow-lg">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        Tambah Sekarang
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 hidden items-center justify-center z-50 backdrop-blur-sm" onclick="closeImageModal()">
    <div class="relative max-w-4xl max-h-screen p-4" onclick="event.stopPropagation()">
        <button onclick="closeImageModal()" class="absolute top-8 right-8 p-3 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl transition-all duration-300 backdrop-blur-sm">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <img id="modalImage" src="" alt="" class="max-w-full max-h-screen rounded-2xl shadow-2xl">
        <p id="modalTitle" class="text-white text-center mt-4 font-semibold text-lg"></p>
    </div>
</div>

<script>
    function toggleForm() {
        const formContainer = document.getElementById('form-container');
        const btn = document.getElementById('toggleFormBtn');
        
        if (formContainer.style.display === 'none') {
            formContainer.style.display = 'block';
            btn.innerHTML = `
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Tutup Form
            `;
        } else {
            formContainer.style.display = 'none';
            btn.innerHTML = `
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Berita
            `;
        }
    }

    function previewImage(event, previewId) {
        const input = event.target;
        const preview = document.getElementById(previewId);
        const container = document.getElementById(previewId + '-container');
        
        if(input.files && input.files[0]){
            const reader = new FileReader();
            reader.onload = function(e){
                preview.src = e.target.result;
                container.style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.src = '';
            container.style.display = 'none';
        }
    }

    function resetPreviews(){
        ['thumbnail-preview', 'detail-preview'].forEach(id=>{
            const img = document.getElementById(id);
            const container = document.getElementById(id + '-container');
            img.src = '';
            container.style.display = 'none';
        });
    }

    function showImageModal(src, title) {
        document.getElementById('modalImage').src = src;
        document.getElementById('modalTitle').textContent = title;
        document.getElementById('imageModal').classList.remove('hidden');
        document.getElementById('imageModal').classList.add('flex');
    }

    function closeImageModal() {
        document.getElementById('imageModal').classList.add('hidden');
        document.getElementById('imageModal').classList.remove('flex');
    }

    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function (e) {
            const form = this.closest('form');
            Swal.fire({
                title: "Yakin Menghapus?",
                text: "Berita yang dihapus tidak bisa dikembalikan.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#8B0000",
                cancelButtonColor: "#6B7280",
                confirmButtonText: "Ya, Hapus!",
                cancelButtonText: "Batal",
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-2xl shadow-elegant-lg',
                    confirmButton: 'rounded-xl font-semibold',
                    cancelButton: 'rounded-xl font-semibold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    @if($errors->any())
        document.getElementById('form-container').style.display = 'block';
        document.getElementById('toggleFormBtn').innerHTML = `
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            Tutup Form
        `;
    @endif

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeImageModal();
        }
    });
</script>

<style>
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

@keyframes slide-down {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-slide-down {
    animation: slide-down 0.4s ease-out;
}

.elegant-card {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 1) 100%);
    backdrop-filter: blur(10px);
}

.shadow-elegant {
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08), 0 2px 8px rgba(0, 0, 0, 0.06);
}

.shadow-elegant-lg {
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12), 0 4px 12px rgba(0, 0, 0, 0.08);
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

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection