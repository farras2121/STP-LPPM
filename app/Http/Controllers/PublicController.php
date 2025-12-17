<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Dokumentasi;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $beritaTerbaru = Berita::orderBy('created_at', 'desc')->take(5)->get();
        return view('home', compact('beritaTerbaru'));
    }

    public function detailBerita($id)
    {
        $berita = Berita::findOrFail($id);
        return view('berita-detail', compact('berita'));
    }

    public function sejarah() { return view('pages.sejarah'); }
    public function visiMisi() { return view('pages.visi-misi'); }
    public function programKerja() { return view('pages.program-kerja'); }
    public function roadmap() { return view('pages.roadmap'); }
    public function kebijakan() { return view('pages.kebijakan'); }
    public function pimpinan() { return view('public.pimpinan'); }
    public function profileOrganisasi() { return view('public.profile-organisasi'); }

    public function luaranProduk() { return view('public.luaran.produk'); }
    public function luaranHakCipta() { return view('public.luaran.hak-cipta'); }
    public function luaranBuku() { return view('public.luaran.buku'); }

    public function dokumentasi()
    {
        $dokumentasi = Dokumentasi::latest()->paginate(12);
        return view('public.dokumentasi.index', compact('dokumentasi'));
    }

    // 🔴 Tambahkan ini
    public function detailDokumentasi($id)
    {
        $dok = Dokumentasi::findOrFail($id);
        return view('public.dokumentasi.show', compact('dok'));
    }
}
