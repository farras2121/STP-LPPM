@extends('admin.layout')

@section('title', 'Tambah Berita Baru')

@push('styles')
    {{-- Memanggil CSS admin-upload --}}
    <link rel="stylesheet" href="{{ asset('css/admin-upload.css') }}">
    @vite('resources/css/app.css')
@endpush

@section('content')
<div class="max-w-5xl mx-auto p-8 bg-white rounded-2xl shadow-xl form-container">
    <h2 class="text-3xl font-bold mb-6 text-maroon">Tambah Berita Baru</h2>

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 shadow-sm" role="alert">
            <p class="font-bold">Berhasil!</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    {{-- Notifikasi Error --}}
    @if($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 shadow-sm" role="alert">
            <p class="font-bold">Terjadi Kesalahan:</p>
            <ul class="list-disc pl-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.berita.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div>
            <label for="judul" class="block font-bold mb-2 text-gray-700">Judul Berita</label>
            <input type="text" name="judul" id="judul" required value="{{ old('judul') }}"
                class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-maroon focus:outline-none transition-all"
                placeholder="Masukkan judul berita">
        </div>

        <div>
    <label for="kategori" class="block font-bold mb-2 text-gray-700">Kategori</label>
    <input type="text" name="kategori" id="kategori" required
           placeholder="Pilih Kategori"
           class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-maroon focus:outline-none bg-white transition-all">
</div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="gambar" class="block font-bold mb-2 text-gray-700">Thumbnail (Daftar Berita)</label>
                <input type="file" name="gambar" id="gambar" accept="image/*" required
                    class="w-full border p-2.5 rounded-lg text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-red-50 file:text-red-700 hover:file:bg-red-100"
                    onchange="previewImage(event, 'thumbnail-preview')">
                <img id="thumbnail-preview" src="" class="mt-4 hidden w-full h-48 object-cover rounded-lg shadow-md image-preview-box" alt="Preview Thumbnail">
            </div>

            <div>
                <label for="gambar_detail" class="block font-bold mb-2 text-gray-700">Gambar Utama (Detail Berita)</label>
                <input type="file" name="gambar_detail" id="gambar_detail" accept="image/*" required
                    class="w-full border p-2.5 rounded-lg text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-red-50 file:text-red-700 hover:file:bg-red-100"
                    onchange="previewImage(event, 'detail-preview')">
                <img id="detail-preview" src="" class="mt-4 hidden w-full h-48 object-cover rounded-lg shadow-md image-preview-box" alt="Preview Detail">
            </div>
        </div>

        <div>
            <label for="deskripsi_singkat" class="block font-bold mb-2 text-gray-700">Deskripsi Singkat</label>
            <textarea name="deskripsi_singkat" id="deskripsi_singkat" rows="3" required
                class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-maroon focus:outline-none"
                placeholder="Ringkasan singkat untuk tampilan kartu berita">{{ old('deskripsi_singkat') }}</textarea>
        </div>

        <div>
            <label for="konten" class="block font-bold mb-2 text-gray-700">Isi Berita Lengkap</label>
            <textarea name="konten" id="konten" rows="10" required
                class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-maroon focus:outline-none"
                placeholder="Tuliskan berita secara mendalam di sini...">{{ old('konten') }}</textarea>
        </div>

        <div class="flex gap-4 mt-8 pt-6 border-t border-gray-100">
            <button type="submit"
                class="bg-maroon text-white px-10 py-3.5 rounded-xl hover:bg-maroon-dark transition font-bold shadow-lg transform hover:-translate-y-1">
                Publikasikan Sekarang
            </button>
            <button type="reset"
                class="border-2 border-gray-200 px-8 py-3.5 rounded-xl hover:bg-gray-50 transition font-bold text-gray-600"
                onclick="resetPreviews()">
                Bersihkan Form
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
    ['thumbnail-preview', 'detail-preview'].forEach(id=>{
        const img = document.getElementById(id);
        img.src = '';
        img.classList.add('hidden');
    });
}
</script>
@endpush