<div class="admin-form-card bg-cream/30 p-10 rounded-3xl shadow-2xl mb-10 border-2 border-cream backdrop-blur-sm">
    <div class="bg-white/80 rounded-2xl p-8 mb-8 shadow-lg border border-cream/50">
        <div class="flex items-center gap-4">
            <div class="w-2 h-16 bg-gradient-to-b from-maroon via-maroon to-maroon/70 rounded-full shadow-lg"></div>
            <div>
                <h2 class="text-4xl text-maroon font-bold mb-2">
                    Tambah Berita Baru
                </h2>
                <p class="text-maroon/60 text-sm font-medium">Publikasikan berita terbaru untuk komunitas sekolah</p>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.berita.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Judul -->
        <div class="bg-white/90 p-6 rounded-2xl shadow-md border border-cream hover:shadow-xl transition-all duration-300">
            <label for="judul" class="block font-bold text-maroon mb-3 text-sm uppercase tracking-wider">
                Judul Berita
            </label>
            <input type="text" name="judul" id="judul" required
                class="w-full px-5 py-4 border-2 border-cream/50 rounded-xl focus:ring-2 focus:ring-maroon/30 focus:border-maroon focus:outline-none transition-all duration-300 bg-cream/20 hover:bg-cream/30 placeholder-maroon/40 text-maroon"
                placeholder="Masukkan judul berita yang menarik">
        </div>

        <!-- Kategori -->
        <div class="bg-white/90 p-6 rounded-2xl shadow-md border border-cream hover:shadow-xl transition-all duration-300">
            <label for="kategori" class="block font-bold text-maroon mb-3 text-sm uppercase tracking-wider">
                Kategori
            </label>
            <select name="kategori" id="kategori" required
                class="w-full px-5 py-4 border-2 border-cream/50 rounded-xl focus:ring-2 focus:ring-maroon/30 focus:border-maroon focus:outline-none transition-all duration-300 bg-cream/20 hover:bg-cream/30 cursor-pointer appearance-none pr-12 font-semibold text-maroon"
                style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 24 24%22 stroke=%22%238B0000%22%3E%3Cpath stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%222.5%22 d=%22M19 9l-7 7-7-7%22/%3E%3C/svg%3E'); background-size: 1.5rem; background-position: right 1rem center; background-repeat: no-repeat;">
                <option value="" disabled selected class="text-maroon/50">Pilih Kategori Berita</option>
                <option value="Prestasi" class="text-maroon">Prestasi</option>
                <option value="Kegiatan" class="text-maroon">Kegiatan</option>
                <option value="Pengumuman" class="text-maroon">Pengumuman</option>
                <option value="Akademik" class="text-maroon">Akademik</option>
                <option value="Ekstrakurikuler" class="text-maroon">Ekstrakurikuler</option>
                <option value="PPDB" class="text-maroon">PPDB</option>
                <option value="Umum" class="text-maroon">Umum</option>
            </select>
        </div>

        <!-- Upload Gambar -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Thumbnail -->
            <div class="bg-white/90 p-6 rounded-2xl shadow-md border border-cream hover:shadow-xl transition-all duration-300">
                <label class="block font-bold text-maroon mb-4 text-sm uppercase tracking-wider">
                    Gambar Thumbnail
                </label>
                <div class="relative border-3 border-dashed border-maroon/30 rounded-xl p-8 hover:border-maroon hover:bg-cream/30 transition-all duration-300 bg-cream/10 group" id="thumbnail-dropzone">
                    <input type="file" name="gambar" id="gambar" accept="image/*" required
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                        onchange="previewImage(event, 'thumbnail-preview', 'thumbnail-placeholder')">
                    
                    <!-- Placeholder -->
                    <div class="text-center pointer-events-none" id="thumbnail-placeholder">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-br from-maroon to-maroon/70 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8 text-cream" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <p class="text-sm font-bold text-maroon mb-1">Pilih atau Drop Gambar</p>
                        <p class="text-xs text-maroon/60">PNG, JPG (Max. 2MB)</p>
                    </div>
                    
                    <!-- Preview -->
                    <div class="hidden pointer-events-none" id="thumbnail-preview">
                        <img src="" alt="Preview" class="w-full h-48 object-cover rounded-lg shadow-lg">
                        <p class="text-sm font-bold text-maroon mt-3 text-center">✓ Gambar berhasil dipilih</p>
                        <p class="text-xs text-maroon/60 text-center">Klik untuk mengganti</p>
                    </div>
                </div>
            </div>

            <!-- Detail -->
            <div class="bg-white/90 p-6 rounded-2xl shadow-md border border-cream hover:shadow-xl transition-all duration-300">
                <label class="block font-bold text-maroon mb-4 text-sm uppercase tracking-wider">
                    Gambar Detail
                </label>
                <div class="relative border-3 border-dashed border-maroon/30 rounded-xl p-8 hover:border-maroon hover:bg-cream/30 transition-all duration-300 bg-cream/10 group" id="detail-dropzone">
                    <input type="file" name="gambar_detail" id="gambar_detail" accept="image/*" required
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                        onchange="previewImage(event, 'detail-preview', 'detail-placeholder')">
                    
                    <!-- Placeholder -->
                    <div class="text-center pointer-events-none" id="detail-placeholder">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-br from-maroon to-maroon/70 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8 text-cream" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <p class="text-sm font-bold text-maroon mb-1">Pilih atau Drop Gambar</p>
                        <p class="text-xs text-maroon/60">PNG, JPG (Max. 2MB)</p>
                    </div>
                    
                    <!-- Preview -->
                    <div class="hidden pointer-events-none" id="detail-preview">
                        <img src="" alt="Preview" class="w-full h-48 object-cover rounded-lg shadow-lg">
                        <p class="text-sm font-bold text-maroon mt-3 text-center">✓ Gambar berhasil dipilih</p>
                        <p class="text-xs text-maroon/60 text-center">Klik untuk mengganti</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Deskripsi Singkat -->
        <div class="bg-white/90 p-6 rounded-2xl shadow-md border border-cream hover:shadow-xl transition-all duration-300">
            <label for="deskripsi_singkat" class="block font-bold text-maroon mb-3 text-sm uppercase tracking-wider">
                Deskripsi Singkat
            </label>
            <textarea name="deskripsi_singkat" id="deskripsi_singkat" rows="3" required
                class="w-full px-5 py-4 border-2 border-cream/50 rounded-xl focus:ring-2 focus:ring-maroon/30 focus:border-maroon focus:outline-none transition-all duration-300 resize-none bg-cream/20 hover:bg-cream/30 placeholder-maroon/40 text-maroon"
                placeholder="Ringkasan singkat berita untuk ditampilkan di halaman utama (maks. 200 karakter)"></textarea>
            <p class="text-xs text-maroon/50 mt-2 italic">Preview berita akan menggunakan deskripsi ini</p>
        </div>

        <!-- Konten -->
        <div class="bg-white/90 p-6 rounded-2xl shadow-md border border-cream hover:shadow-xl transition-all duration-300">
            <label for="konten" class="block font-bold text-maroon mb-3 text-sm uppercase tracking-wider">
                Konten Berita
            </label>
            <textarea name="konten" id="konten" rows="10" required
                class="w-full px-5 py-4 border-2 border-cream/50 rounded-xl focus:ring-2 focus:ring-maroon/30 focus:border-maroon focus:outline-none transition-all duration-300 bg-cream/20 hover:bg-cream/30 placeholder-maroon/40 text-maroon"
                placeholder="Tulis konten lengkap berita dengan detail dan informasi yang komprehensif..."></textarea>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-4 pt-6">
            <button type="submit"
                class="flex-1 bg-gradient-to-r from-maroon via-maroon to-maroon/90 text-cream font-bold py-5 px-8 rounded-xl shadow-xl hover:shadow-2xl hover:scale-[1.02] transform transition-all duration-300 flex items-center justify-center gap-3 border-2 border-maroon/50">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                </svg>
                <span class="text-lg">Publikasikan Berita</span>
            </button>
            <button type="reset"
                class="px-8 py-5 bg-white border-2 border-maroon/30 text-maroon font-bold rounded-xl hover:bg-cream/50 hover:border-maroon transition-all duration-300 shadow-md hover:shadow-lg"
                onclick="resetPreviews()">
                Reset Form
            </button>
        </div>
    </form>
</div>

<style>
    .bg-cream {
        background-color: #8B0000;
    }
    .text-maroon {
        color: #8B0000;
    }
    .border-maroon {
        border-color: #8B0000;
    }
    .bg-maroon {
        background-color: #8B0000;
    }
    .text-maroon {
        color: #8B0000;
    }
    .border-maroon {
        border-color: #8B0000;
    }
    .placeholder-maroon\/40::placeholder {
        color: rgba(139, 0, 0, 0.4);
    }
</style>

<script>
function previewImage(event, previewId, placeholderId) {
    const file = event.target.files[0];
    
    if (file) {
        // Validasi ukuran file (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file terlalu besar! Maksimal 2MB');
            event.target.value = '';
            return;
        }
        
        // Validasi tipe file
        if (!file.type.match('image.*')) {
            alert('File harus berupa gambar!');
            event.target.value = '';
            return;
        }
        
        const reader = new FileReader();
        
        reader.onload = function(e) {
            // Sembunyikan placeholder
            document.getElementById(placeholderId).classList.add('hidden');
            
            // Tampilkan preview
            const previewDiv = document.getElementById(previewId);
            const img = previewDiv.querySelector('img');
            img.src = e.target.result;
            previewDiv.classList.remove('hidden');
        }
        
        reader.readAsDataURL(file);
    }
}

function resetPreviews() {
    // Reset thumbnail
    document.getElementById('thumbnail-placeholder').classList.remove('hidden');
    document.getElementById('thumbnail-preview').classList.add('hidden');
    
    // Reset detail
    document.getElementById('detail-placeholder').classList.remove('hidden');
    document.getElementById('detail-preview').classList.add('hidden');
}

// Drag and drop functionality
document.addEventListener('DOMContentLoaded', function() {
    ['thumbnail-dropzone', 'detail-dropzone'].forEach(function(dropzoneId) {
        const dropzone = document.getElementById(dropzoneId);
        
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, function() {
                dropzone.classList.add('border-maroon', 'bg-cream/50');
            }, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, function() {
                dropzone.classList.remove('border-maroon', 'bg-cream/50');
            }, false);
        });
        
        dropzone.addEventListener('drop', function(e) {
            const input = dropzone.querySelector('input[type="file"]');
            const dt = e.dataTransfer;
            const files = dt.files;
            
            input.files = files;
            
            const event = new Event('change', { bubbles: true });
            input.dispatchEvent(event);
        }, false);
    });
});
</script>