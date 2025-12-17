@extends('admin.layout')

@section('content')

<div class="max-w-5xl mx-auto p-8 bg-white rounded-2xl shadow-xl">
    <h2 class="text-3xl font-bold mb-6 text-maroon">Tambah Berita Baru</h2>

    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-4 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-200 text-red-800 p-4 rounded mb-6">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.berita.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Judul -->
        <div>
            <label for="judul" class="block font-bold mb-2">Judul Berita</label>
            <input type="text" name="judul" id="judul" required
                   class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-maroon focus:outline-none"
                   placeholder="Masukkan judul berita">
        </div>

        <!-- Kategori -->
        <div>
            <label for="kategori" class="block font-bold mb-2">Kategori</label>
            <select name="kategori" id="kategori" required
                    class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-maroon focus:outline-none">
                <option value="" disabled selected>Pilih Kategori</option>
                <option value="Prestasi">Prestasi</option>
                <option value="Kegiatan">Kegiatan</option>
                <option value="Pengumuman">Pengumuman</option>
                <option value="Akademik">Akademik</option>
                <option value="Ekstrakurikuler">Ekstrakurikuler</option>
                <option value="PPDB">PPDB</option>
                <option value="Umum">Umum</option>
            </select>
        </div>

        <!-- Thumbnail -->
        <div>
            <label for="gambar" class="block font-bold mb-2">Gambar Thumbnail</label>
            <input type="file" name="gambar" id="gambar" accept="image/*" required
                   class="w-full border p-3 rounded-lg"
                   onchange="previewImage(event, 'thumbnail-preview')">
            <img id="thumbnail-preview" src="" class="mt-2 hidden w-48 h-48 object-cover rounded-lg shadow" alt="Preview Thumbnail">
        </div>

        <!-- Gambar Detail -->
        <div>
            <label for="gambar_detail" class="block font-bold mb-2">Gambar Detail</label>
            <input type="file" name="gambar_detail" id="gambar_detail" accept="image/*" required
                   class="w-full border p-3 rounded-lg"
                   onchange="previewImage(event, 'detail-preview')">
            <img id="detail-preview" src="" class="mt-2 hidden w-48 h-48 object-cover rounded-lg shadow" alt="Preview Detail">
        </div>

        <!-- Deskripsi Singkat -->
        <div>
            <label for="deskripsi_singkat" class="block font-bold mb-2">Deskripsi Singkat</label>
            <textarea name="deskripsi_singkat" id="deskripsi_singkat" rows="3" required
                      class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-maroon focus:outline-none"
                      placeholder="Ringkasan berita (maks. 200 karakter)"></textarea>
        </div>

        <!-- Konten Berita -->
        <div>
            <label for="konten" class="block font-bold mb-2">Konten Berita</label>
            <textarea name="konten" id="konten" rows="10" required
                      class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-maroon focus:outline-none"
                      placeholder="Tulis konten lengkap berita..."></textarea>
        </div>

        <div class="flex gap-4 mt-4">
            <button type="submit"
                    class="bg-maroon text-white px-6 py-3 rounded-lg hover:bg-maroon-dark transition">Publikasikan</button>
            <button type="reset"
                    class="border px-6 py-3 rounded-lg hover:bg-gray-100 transition"
                    onclick="resetPreviews()">Reset Form</button>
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

<style>
.bg-maroon { background-color: #8B0000; }
.bg-maroon-dark { background-color: #6a0000; }
.text-maroon { color: #8B0000; }
</style>

@endsection
