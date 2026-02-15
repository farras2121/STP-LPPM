@extends('admin.layout')

@section('title', 'Edit Berita: ' . $berita->judul)

@section('content')
@vite('resources/css/app.css')


<div class="max-w-5xl mx-auto p-8 bg-white rounded-2xl shadow-xl">
    <h2 class="text-3xl font-bold mb-8 text-maroon border-b pb-3">Edit Berita: <span class="text-gray-700">{{ $berita->judul }}</span></h2>

    {{-- Menampilkan Validation Errors --}}
    @if($errors->any())
        <div class="bg-red-100 text-red-700 border border-red-400 p-4 rounded-lg mb-6">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Action diarahkan ke rute UPDATE dengan method PUT --}}
    <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Judul -->
        <div>
            <label for="judul" class="block font-semibold text-gray-700 mb-2">Judul Berita</label>
            <input type="text" name="judul" id="judul" required
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none"
                placeholder="Masukkan judul berita"
                value="{{ old('judul', $berita->judul) }}">
        </div>

        <!-- Kategori -->
        <div>
            <label for="kategori" class="block font-semibold text-gray-700 mb-2">Kategori</label>
            <input type="text" name="kategori" id="kategori" required
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none"
                placeholder="Pilih Kategori"
                value="{{ old('kategori', $berita->kategori) }}">
        </div>

        <!-- Tanggal -->
<div>
    <label for="tanggal" class="block font-semibold text-gray-700 mb-2">Tanggal Berita</label>
    <input type="date" name="tanggal" id="tanggal" required
        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none"
        value="{{ old('tanggal', $berita->tanggal ? \Carbon\Carbon::parse($berita->tanggal)->format('Y-m-d') : '') }}">
</div>

        <!-- Gambar Thumbnail -->
        <div>
            <label for="gambar" class="block font-semibold text-gray-700 mb-2">Gambar Thumbnail (Kosongkan jika tidak diubah)</label>
            <input type="file" name="gambar" id="gambar" accept="image/*"
                class="w-full border p-3 rounded-lg border-gray-300"
                onchange="previewImage(event, 'thumbnail-preview')">
            
            <p class="text-sm text-gray-500 mt-2">Gambar saat ini:</p>
            <img id="thumbnail-preview" 
                 src="{{ asset('storage/' . $berita->gambar) }}" 
                 class="mt-2 w-48 h-48 object-cover rounded-lg shadow-lg border" 
                 alt="Preview Thumbnail">
        </div>

        <!-- Gambar Detail -->
        <div>
            <label for="gambar_detail" class="block font-semibold text-gray-700 mb-2">Gambar Detail (Kosongkan jika tidak diubah)</label>
            <input type="file" name="gambar_detail" id="gambar_detail" accept="image/*"
                class="w-full border p-3 rounded-lg border-gray-300"
                onchange="previewImage(event, 'detail-preview')">
            
            <p class="text-sm text-gray-500 mt-2">Gambar saat ini:</p>
            <img id="detail-preview" 
                 src="{{ asset('storage/' . $berita->gambar_detail) }}" 
                 class="mt-2 w-48 h-48 object-cover rounded-lg shadow-lg border" 
                 alt="Preview Detail">
        </div>

        <!-- Deskripsi Singkat -->
        <div>
            <label for="deskripsi_singkat" class="block font-semibold text-gray-700 mb-2">Deskripsi Singkat</label>
            <textarea name="deskripsi_singkat" id="deskripsi_singkat" rows="3" required
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none"
                placeholder="Ringkasan berita (maks. 200 karakter)">{{ old('deskripsi_singkat', $berita->deskripsi_singkat) }}</textarea>
        </div>

        <!-- Konten Berita -->
        <div>
            <label for="konten" class="block font-semibold text-gray-700 mb-2">Konten Berita</label>
            <textarea name="konten" id="konten" rows="10" required
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon focus:border-maroon focus:outline-none"
                placeholder="Tulis konten lengkap berita...">{{ old('konten', $berita->konten) }}</textarea>
        </div>

        <div class="flex gap-4 pt-4 border-t border-gray-200">
            <button type="submit"
                class="bg-maroon text-white px-6 py-3 rounded-lg hover:bg-maroon-dark transition font-bold shadow-md">
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Simpan Perubahan
                </span>
            </button>
            <a href="{{ route('admin.berita.index') }}" 
                class="border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-100 transition shadow-md flex items-center">
                Batal
            </a>
        </div>
    </form>

</div>

<script>
    function previewImage(event, previewId) {
        const input = event.target;
        const preview = document.getElementById(previewId);
        if(input.files && input.files[0]){
            const reader = new FileReader();
            reader.onload = function(e){
                preview.src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

@endsection