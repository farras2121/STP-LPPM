<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminDokumentasiController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// =======================
// Public Routes
// =======================
Route::get('/', fn() => view('welcome'))->name('welcome');
Route::get('/home', [PublicController::class, 'home'])->name('home');

// Berita
Route::prefix('berita')->group(function () {
    Route::get('{id}', [PublicController::class, 'detailBerita'])->name('berita.detail');
});

// Halaman statis
Route::get('/sejarah', [PublicController::class, 'sejarah'])->name('sejarah');
Route::get('/visi-misi', [PublicController::class, 'visiMisi'])->name('visi-misi');
Route::get('/program-kerja', [PublicController::class, 'programKerja'])->name('program-kerja');
Route::get('/roadmap', [PublicController::class, 'roadmap'])->name('roadmap');
Route::get('/kebijakan', [PublicController::class, 'kebijakan'])->name('kebijakan');
Route::get('/pimpinan', [PublicController::class, 'pimpinan'])->name('pimpinan');
Route::get('/profile-organisasi', [PublicController::class, 'profileOrganisasi'])->name('profile-organisasi');

// Luaran
Route::prefix('luaran')->group(function () {
    Route::get('produk', [PublicController::class, 'luaranProduk'])->name('luaran.produk');
    Route::get('hak-cipta', [PublicController::class, 'luaranHakCipta'])->name('luaran.hak-cipta');
    Route::get('buku', [PublicController::class, 'luaranBuku'])->name('luaran.buku');
});

// Dokumentasi
Route::prefix('dokumentasi')->group(function () {
    Route::get('/', [PublicController::class, 'dokumentasi'])->name('dokumentasi.index');
    Route::get('detail/{id}', [PublicController::class, 'detailDokumentasi'])->name('dokumentasi.show');
});

//jurnal dan prosiding
Route::get('/jurnal-prosiding', function () {
    return view('public.jurnal-prosiding');
})->name('jurnal-prosiding');

Route::get('/sop', function () {
    return view('sop');
})->name('sop');


// =======================
// Admin Routes
// =======================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    // Berita CRUD
    Route::get('/berita', [AdminController::class, 'listBerita'])->name('berita.index');
    Route::get('/berita/create', [AdminController::class, 'createBerita'])->name('berita.create');
    Route::post('/berita/upload', [AdminController::class, 'uploadBerita'])->name('berita.upload');
    Route::get('/berita/{id}/edit', [AdminController::class, 'editBerita'])->name('berita.edit');
    Route::put('/berita/{id}', [AdminController::class, 'updateBerita'])->name('berita.update');
    Route::delete('/berita/{id}', [AdminController::class, 'hapusBerita'])->name('berita.hapus');

    // Dokumentasi CRUD (AdminDokumentasiController)
    Route::resource('dokumentasi', AdminDokumentasiController::class);
});

// =======================
// Auth Routes
// =======================
require __DIR__.'/auth.php';
