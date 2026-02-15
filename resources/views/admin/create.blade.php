@extends('layouts.app')

@section('title', 'Tambah Berita - Admin LPPM STP Bogor')

@section('content')
@vite('resources/css/app.css')

<div class="container mx-auto py-10">
    <h1 class="text-3xl font-bold mb-6">Tambah Berita Baru</h1>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg shadow-lg">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.berita.upload') }}" method="POST" enctype="multipart/form-data" class="bg-white shadow-lg rounded-xl p-6 space-y-6">
        @csrf
        <div>
            <label class="block font-semibold mb-2">Judul Berita *</label>
            <input type="text" name="judul" value="{{ old('judul') }}" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:border-red-700 focus:ring focus:ring-red-100">
            @error('judul') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-2">Kategori *</label>
            <select name="kategori" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:border-red-700 focus:ring focus:ring-red-100">
                <option value="">Pilih Kategori</option>
                <option value="Penelitian" {{ old('kategori')=='Penelitian'?'selected':'' }}>Penelitian</option>
                <option value="Pengabdian" {{ old('kategori')=='Pengabdian'?'selected':'' }}>Pengabdian</option>
                <option value="Kegiatan" {{ old('kategori')=='Kegiatan'?'selected':'' }}>Kegiatan</option>
                <option value="Publikasi" {{ old('kategori')=='Publikasi'?'selected':'' }}>Publikasi</option>
                <option value="Pelatihan" {{ old('kategori')=='Pelatihan'?'selected':'' }}>Pelatihan</option>
            </select>
            @error('kategori') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-2">Gambar Berita *</label>
            <input type="file" name="gambar" accept="image/*" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2" id="gambar-input">
            @error('gambar') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div id="preview-container" style="display:none;">
            <label class="block font-semibold mb-2">Preview Gambar</label>
            <img id="preview-image" class="max-h-64 rounded-lg shadow-md" alt="Preview">
        </div>

        <div>
            <label class="block font-semibold mb-2">Deskripsi Singkat *</label>
            <textarea name="deskripsi_singkat" rows="3" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:border-red-700 focus:ring focus:ring-red-100">{{ old('deskripsi_singkat') }}</textarea>
            @error('deskripsi_singkat') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-semibold mb-2">Konten Lengkap *</label>
            <textarea name="konten" rows="6" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:border-red-700 focus:ring focus:ring-red-100">{{ old('konten') }}</textarea>
            @error('konten') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end space-x-3">
            <button type="reset" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold">Reset</button>
            <button type="submit" class="bg-red-800 hover:bg-red-900 text-white px-6 py-3 rounded-lg font-semibold">Tambah Berita</button>
        </div>
    </form>
</div>

<script>
const input = document.getElementById('gambar-input');
const previewContainer = document.getElementById('preview-container');
const previewImage = document.getElementById('preview-image');

input.addEventListener('change', function() {
    const file = this.files[0];
    if(file){
        const reader = new FileReader();
        reader.onload = function(e){
            previewImage.src = e.target.result;
            previewContainer.style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        previewContainer.style.display = 'none';
        previewImage.src = '';
    }
});
</script>
@endsection
