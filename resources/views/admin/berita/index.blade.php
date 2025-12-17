@extends('admin.layout')

@section('title', 'Manajemen Berita')

@section('content')

<div class="space-y-6">
    {{-- ========================================================== --}}
    {{-- A. FORMULIR TAMBAH BERITA --}}
    {{-- ========================================================== --}}
    <div class="bg-white rounded-lg shadow-md">
        <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
            <h3 class="text-lg font-semibold text-gray-800">Tambah Berita Baru</h3>
        </div>

        <div class="p-6">
            {{-- Menampilkan Validation Errors dari Controller --}}
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 p-4 rounded-lg mb-6">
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
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none"
                        placeholder="Masukkan judul berita">
                </div>

                <!-- Kategori -->
                <div>
                    <label for="kategori" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select name="kategori" id="kategori" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none bg-white">
                        <option value="" disabled selected>Pilih Kategori</option>
                        @foreach(['Prestasi', 'Kegiatan', 'Pengumuman', 'Akademik', 'Ekstrakurikuler', 'PPDB', 'Umum'] as $cat)
                            <option value="{{ $cat }}" {{ old('kategori') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Tanggal Pembuatan Berita -->
                <div>
                    <label for="tanggal_posting" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Tanggal Pembuatan Berita <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal_posting" id="tanggal_posting" required value="{{ old('tanggal_posting', date('Y-m-d')) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none"
                        max="{{ date('Y-m-d') }}">
                    <p class="text-xs text-gray-500 mt-1">Pilih tanggal sesuai kapan berita ini seharusnya dipublikasikan</p>
                </div>

                <div class="grid md:grid-cols-2 gap-5">
                    <!-- Gambar Thumbnail -->
                    <div>
                        <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Gambar Thumbnail <span class="text-red-500">*</span>
                        </label>
                        <input type="file" name="gambar" id="gambar" accept="image/*" required
                            class="w-full border border-gray-300 p-2 rounded-md text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-sm file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200"
                            onchange="previewImage(event, 'thumbnail-preview')">
                        <p class="text-xs text-gray-500 mt-1">Maks. 20MB</p>
                        <img id="thumbnail-preview" src="" class="mt-2 hidden w-full h-40 object-cover rounded-md border" alt="Preview Thumbnail">
                    </div>

                    <!-- Gambar Detail -->
                    <div>
                        <label for="gambar_detail" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Gambar Detail <span class="text-red-500">*</span>
                        </label>
                        <input type="file" name="gambar_detail" id="gambar_detail" accept="image/*" required
                            class="w-full border border-gray-300 p-2 rounded-md text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-sm file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200"
                            onchange="previewImage(event, 'detail-preview')">
                        <p class="text-xs text-gray-500 mt-1">Maks. 20MB</p>
                        <img id="detail-preview" src="" class="mt-2 hidden w-full h-40 object-cover rounded-md border" alt="Preview Detail">
                    </div>
                </div>

                <!-- Deskripsi Singkat -->
                <div>
                    <label for="deskripsi_singkat" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Deskripsi Singkat <span class="text-red-500">*</span>
                    </label>
                    <textarea name="deskripsi_singkat" id="deskripsi_singkat" rows="3" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none"
                        placeholder="Ringkasan berita (maks. 200 karakter)">{{ old('deskripsi_singkat') }}</textarea>
                </div>

                <!-- Konten Berita -->
                <div>
                    <label for="konten" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Konten Berita <span class="text-red-500">*</span>
                    </label>
                    <textarea name="konten" id="konten" rows="10" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none"
                        placeholder="Tulis konten lengkap berita...">{{ old('konten') }}</textarea>
                </div>

                <div class="flex gap-3 pt-4 border-t">
                    <button type="submit"
                        class="bg-maroon text-white px-5 py-2.5 rounded-md hover:bg-maroon-dark transition font-medium shadow-sm">
                        Publikasikan Berita
                    </button>
                    <button type="reset"
                        class="border border-gray-300 text-gray-700 px-5 py-2.5 rounded-md hover:bg-gray-50 transition"
                        onclick="resetPreviews()">Reset Form</button>
                </div>
            </form>

            <script>
                function previewImage(event, previewId) {
                    const input = event.target;
                    const preview = document.getElementById(previewId);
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

                function resetPreviews(){
                    ['thumbnail-preview', 'detail-preview'].forEach(id=>{
                        const img = document.getElementById(id);
                        img.src = '';
                        img.classList.add('hidden');
                    });
                }
            </script>
        </div>
    </div>

    {{-- ========================================================== --}}
    {{-- B. DAFTAR BERITA --}}
    {{-- ========================================================== --}}
    <div class="bg-white rounded-lg shadow-md">
        <div class="border-b border-gray-200 px-6 py-4 bg-gray-50 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800">Daftar Berita</h3>
            <span class="text-sm text-gray-600 bg-gray-200 px-3 py-1 rounded-full font-medium">
                Total: {{ count($beritas) }}
            </span>
        </div>
        
        <div class="p-6">
            @if($beritas->isEmpty())
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-8 text-center">
                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <p class="text-gray-600 font-medium">Belum ada berita yang diunggah</p>
                    <p class="text-gray-500 text-sm mt-1">Gunakan form di atas untuk menambahkan berita baru</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">ID</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Judul & Kategori</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Thumbnail</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Detail</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Tanggal</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase">Aksi</th>
                            </tr>
                        </thead>

<tbody class="bg-white divide-y divide-gray-200">
@foreach ($beritas as $berita)
    <tr class="hover:bg-gray-50">

        <!-- ID -->
        <td class="px-4 py-3 text-sm text-gray-900 font-medium">{{ $berita->id }}</td>

        <!-- Judul + Kategori -->
        <td class="px-4 py-3">
            <div class="text-sm font-medium text-gray-900 mb-1">{{ $berita->judul }}</div>
            <span class="inline-block text-xs font-medium py-1 px-2 rounded bg-red-100 text-maroon">
                {{ $berita->kategori }}
            </span>
        </td>

        <!-- Thumbnail -->
        <td class="px-4 py-3">
            <img src="{{ asset('storage/' . $berita->gambar) }}" 
                 alt="Thumbnail" 
                 class="h-12 w-12 object-cover rounded border">
        </td>

        <!-- Gambar Detail -->
        <td class="px-4 py-3">
            <img src="{{ asset('storage/' . $berita->gambar_detail) }}" 
                 alt="Detail" 
                 class="h-12 w-12 object-cover rounded border">
        </td>

        <!-- Tanggal -->
        <td class="px-4 py-3 text-sm text-gray-600">
            {{ $berita->created_at->translatedFormat('d M Y') }}
        </td>

        <!-- Aksi -->
        <td class="px-4 py-3 text-center">
            <div class="flex justify-center items-center space-x-2">

                <!-- Tombol Edit -->
                <a href="{{ route('admin.berita.edit', $berita->id) }}" 
                   class="text-blue-600 hover:text-blue-800 transition" 
                   title="Edit">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414
                                 a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </a>

                <!-- Tombol Hapus -->
                <form action="{{ route('admin.berita.hapus', $berita->id) }}" 
                      method="POST" class="delete-form inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            class="btn-delete text-red-600 hover:text-red-800 transition"
                            title="Hapus">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862
                                     a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6
                                     m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </form>

            </div>
        </td>

    </tr>
@endforeach
</tbody>

                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    // SweetAlert2 confirmation untuk tombol hapus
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
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>

@endsection     