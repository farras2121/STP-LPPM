@extends('layouts.app')

@section('title', 'Edit Berita - Admin LPPM STP Bogor')

@section('content')
@vite('resources/css/app.css')

<div class="container mx-auto py-10">
    <h1 class="text-3xl font-bold mb-6">Edit Berita</h1>

    <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data" class="bg-white shadow-lg rounded-xl p-6 space-y-6">
        @csrf
        @method('PATCH')

        <div>
            <label class="block font-semibold mb-2">Judul Berita *</label>
            <input type="text" name="judul" value="{{ old('judul', $berita->judul) }}" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:border-red-700 focus:ring focus:ring-red-100">
        </div>

        <div>
            <label class="block font-semibold mb-2">Kategori *</label>
            <select name="kategori" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:border-red-700 focus:ring focus:ring-red-100">
                <option value="">Pilih Kategori</option>
                <option value="Penelitian" {{ (old('kategori', $berita->kategori)=='Penelitian')?'selected':'' }}>Penelitian</option>
                <option value="Pengabdian" {{ (old('kategori', $berita->kategori)=='Pengabdian')?'selected':'' }}>Pengabdian</option>
                <option value="Kegiatan" {{ (old('kategori', $berita->kategori)=='Kegiatan')?'selected':'' }}>Kegiatan</option>
                <option value="Publikasi" {{ (old('kategori', $berita->kategori)=='Publikasi')?'selected':'' }}>Publikasi</option>
                <option value="Pelatihan" {{ (old('kategori', $berita->kategori)=='Pelatihan')?'selected':'' }}>Pelatihan</option>
            </select>
        </div>

        <div>
            <label class="block font-semibold mb-2">Ganti Gambar Berita</label>
            <input type="file" name="gambar" accept="image/*" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2" id="gambar-input">
            @if($berita->gambar)
                <div class="mt-3">
                    <p class="font-medium mb-1">Gambar Saat Ini:</p>
                    <img src="{{ asset('storage/' . $berita->gambar) }}" alt="Gambar lama" class="max-h-48 rounded-lg shadow-md">
                </div>
            @endif
            <div id="preview-container" style="display:none;">
                <p class="font-medium mb-1">Preview Gambar Baru:</p>
                <img id="preview-image" class="max-h-48 rounded-lg shadow-md" alt="Preview">
            </div>
        </div>

        <div>
            <label class="block font-semibold mb-2">Deskripsi Singkat *</label>
            <textarea name="deskripsi_singkat" rows="3" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:border-red-700 focus:ring focus:ring-red-100">{{ old('deskripsi_singkat', $berita->deskripsi_singkat) }}</textarea>
        </div>

        <div>
            <label class="block font-semibold mb-2">Konten Lengkap *</label>
            <textarea name="konten" rows="6" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:border-red-700 focus:ring focus:ring-red-100">{{ old('konten', $berita->konten) }}</textarea>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold">Kembali</a>
            <button type="submit" class="bg-red-800 hover:bg-red-900 text-white px-6 py-3 rounded-lg font-semibold">Simpan Perubahan</button>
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
