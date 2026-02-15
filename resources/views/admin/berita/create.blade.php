@extends('admin.layout')

@section('title', 'Tambah Berita Baru')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-berita-create.css') }}">
@vite('resources/css/app.css')
@endpush

@section('content')

<div class="max-w-5xl mx-auto p-8 bg-white rounded-2xl shadow-xl form-card">
    <h2 class="text-3xl font-bold mb-6 text-maroon">Tambah Berita Baru</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Messages --}}
    @if($errors->any())
        <div class="bg-red-200 text-red-800 p-4 rounded-lg mb-6">
            <ul class="list-disc pl-5 font-medium">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.berita.upload') }}" 
          method="POST" 
          enctype="multipart/form-data" 
          class="space-y-6">
        @csrf

        {{-- Judul --}}
        <div>
            <label class="block font-bold mb-2 text-gray-700">
                Judul Berita
            </label>
            <input type="text" 
                   name="judul" 
                   required 
                   value="{{ old('judul') }}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon focus:outline-none">
        </div>

        {{-- Kategori --}}
        <div>
            <label class="block font-bold mb-2 text-gray-700">
                Kategori
            </label>
            <select name="kategori" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon focus:outline-none bg-white">
                <option value="" disabled {{ old('kategori') ? '' : 'selected' }}>
                    Pilih Kategori
                </option>
                @foreach(['Prestasi', 'Kegiatan', 'Pengumuman', 'Akademik', 'Ekstrakurikuler', 'PPDB', 'Umum'] as $cat)
                    <option value="{{ $cat }}" {{ old('kategori') == $cat ? 'selected' : '' }}>
                        {{ $cat }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- TANGGAL (FIXED) --}}
        <div>
            <label class="block font-bold mb-2 text-gray-700">
                Tanggal Publikasi
            </label>
            <input type="date"
                   name="tanggal"
                   id="tanggal"
                   required
                   value="{{ old('tanggal') }}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon focus:outline-none">
        </div>

        {{-- Gambar --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block font-bold mb-2 text-gray-700">
                    Gambar Thumbnail
                </label>
                <input type="file" 
                       name="gambar" 
                       accept="image/*" 
                       required
                       class="w-full border border-gray-300 p-2.5 rounded-lg"
                       onchange="previewImage(event, 'thumbnail-preview')">
                <img id="thumbnail-preview" 
                     class="mt-3 hidden w-full h-56 object-cover rounded-lg shadow-md">
            </div>

            <div>
                <label class="block font-bold mb-2 text-gray-700">
                    Gambar Detail
                </label>
                <input type="file" 
                       name="gambar_detail" 
                       accept="image/*" 
                       required
                       class="w-full border border-gray-300 p-2.5 rounded-lg"
                       onchange="previewImage(event, 'detail-preview')">
                <img id="detail-preview" 
                     class="mt-3 hidden w-full h-56 object-cover rounded-lg shadow-md">
            </div>
        </div>

        {{-- Deskripsi --}}
        <div>
            <label class="block font-bold mb-2 text-gray-700">
                Deskripsi Singkat
            </label>
            <textarea name="deskripsi_singkat"
                      rows="3"
                      required
                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon focus:outline-none">{{ old('deskripsi_singkat') }}</textarea>
        </div>

        {{-- Konten --}}
        <div>
            <label class="block font-bold mb-2 text-gray-700">
                Konten Berita
            </label>
            <textarea name="konten"
                      rows="10"
                      required
                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon focus:outline-none">{{ old('konten') }}</textarea>
        </div>

        {{-- Button --}}
        <div class="flex gap-4 mt-8 pt-6 border-t border-gray-100">
              <button type="submit"
                    class="bg-maroon text-white px-8 py-3 rounded-xl hover:bg-maroon-dark transition font-bold shadow-lg">
                Publikasikan
            </button>

            <button type="reset"
                    onclick="resetPreviews()"
                    class="border-2 border-gray-200 px-8 py-3 rounded-xl hover:bg-gray-50 transition font-bold text-gray-600">
                Reset Form
            </button>
        </div>
    </form>
</div>

@endsection

@push('scripts')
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
    }
}

function resetPreviews(){
    ['thumbnail-preview', 'detail-preview'].forEach(id => {
        const img = document.getElementById(id);
        if(img){
            img.src = '';
            img.classList.add('hidden');
        }
    });
}
</script>
@endpush
