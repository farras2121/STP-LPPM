<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Dokumentasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // ============================
    // DASHBOARD
    // ============================
    public function index()
    {
        return view('admin.dashboard');
    }

    // ============================
    // BERITA CRUD
    // ============================

    // LIST
    public function listBerita()
    {
        // kirim $beritas supaya sesuai dengan blade yang pakai $beritas
        $beritas = Berita::orderBy('created_at', 'desc')->get();
        return view('admin.berita.index', compact('beritas'));
    }

    // FORM CREATE
    public function createBerita()
    {
        return view('admin.berita.create');
    }

    // STORE (uploadBerita)
    public function uploadBerita(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'tanggal' => 'required|date', // TAMBAHKAN INI
            'gambar' => 'required|image|mimes:jpeg,jpg,png|max:10240', // 10MB
            'gambar_detail' => 'required|image|mimes:jpeg,jpg,png|max:20480', // 20MB
            'deskripsi_singkat' => 'required|string|max:500',
            'konten' => 'required|string',
        ]);

        // store files in public disk (accessible via /storage/...)
        $gambarPath = $request->file('gambar')->store('berita/thumbnails', 'public');
        $gambarDetailPath = $request->file('gambar_detail')->store('berita/details', 'public');

        Berita::create([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'tanggal' => $request->tanggal, // TAMBAHKAN INI
            'gambar' => $gambarPath,
            'gambar_detail' => $gambarDetailPath,
            'deskripsi_singkat' => $request->deskripsi_singkat,
            'konten' => $request->konten,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan!');
    }

    // FORM EDIT
    public function editBerita($id)
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita.edit', compact('berita'));
    }

    // UPDATE
    public function updateBerita(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'tanggal' => 'required|date', // TAMBAHKAN INI
            'deskripsi_singkat' => 'required|string|max:500',
            'konten' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,jpg,png|max:10240',
            'gambar_detail' => 'nullable|image|mimes:jpeg,jpg,png|max:20480',
        ]);

        // jika upload file baru, hapus file lama dan simpan yang baru
        if ($request->hasFile('gambar')) {
            if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $berita->gambar = $request->file('gambar')->store('berita/thumbnails', 'public');
        }

        if ($request->hasFile('gambar_detail')) {
            if ($berita->gambar_detail && Storage::disk('public')->exists($berita->gambar_detail)) {
                Storage::disk('public')->delete($berita->gambar_detail);
            }
            $berita->gambar_detail = $request->file('gambar_detail')->store('berita/details', 'public');
        }

        $berita->judul = $request->judul;
        $berita->kategori = $request->kategori;
        $berita->tanggal = $request->tanggal; // TAMBAHKAN INI
        $berita->deskripsi_singkat = $request->deskripsi_singkat;
        $berita->konten = $request->konten;

        $berita->save();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui!');
    }

    // DELETE
    public function hapusBerita($id)
    {
        $berita = Berita::findOrFail($id);

        if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
            Storage::disk('public')->delete($berita->gambar);
        }

        if ($berita->gambar_detail && Storage::disk('public')->exists($berita->gambar_detail)) {
            Storage::disk('public')->delete($berita->gambar_detail);
        }

        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus!');
    }


    // ============================
    // DOKUMENTASI CRUD (tidak diubah)
    // ============================
    public function dokumentasiIndex()
    {
        $data = Dokumentasi::latest()->get();
        return view('admin.dokumentasi.index', compact('data'));
    }

    public function dokumentasiCreate()
    {
        return view('admin.dokumentasi.create');
    }

    public function dokumentasiStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('image')->store('dokumentasi', 'public');

        Dokumentasi::create([
            'judul' => $request->judul,
            'image' => $path,
        ]);

        return redirect()->route('admin.dokumentasi.index')->with('success', 'Dokumentasi berhasil ditambahkan.');
    }

    public function dokumentasiDelete($id)
    {
        $doc = Dokumentasi::findOrFail($id);

        if ($doc->image && Storage::disk('public')->exists($doc->image)) {
            Storage::disk('public')->delete($doc->image);
        }

        $doc->delete();

        return redirect()->route('admin.dokumentasi.index')->with('success', 'Dokumentasi berhasil dihapus.');
    }
}