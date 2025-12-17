<?php

namespace App\Http\Controllers;

use App\Models\Dokumentasi;
use Illuminate\Http\Request;

class DokumentasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Dokumentasi::query();

        if($request->search) {
            $query->where('judul', 'like', "%{$request->search}%");
        }
        if($request->kategori) {
            $query->where('kategori', $request->kategori);
        }
        if($request->tahun) {
            $query->whereYear('tanggal', $request->tahun);
        }

        $dokumentasi = $query->orderBy('tanggal', 'desc')->paginate(6);

        return view('dokumentasi.index', compact('dokumentasi'));
    }

    public function show($id)
    {
        $item = Dokumentasi::findOrFail($id);
        return view('dokumentasi.show', compact('item'));
    }
}
