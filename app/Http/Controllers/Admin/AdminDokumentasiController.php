<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokumentasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminDokumentasiController extends Controller
{
    public function index()
    {
        $dokumentasi = Dokumentasi::latest()->paginate(12);
        return view('admin.dokumentasi.index', compact('dokumentasi'));
    }

    public function create()
    {
        return view('admin.dokumentasi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048',
            'tanggal' => 'nullable|date',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('dokumentasi', 'public');
        }

        Dokumentasi::create($validated);

        return redirect()->route('admin.dokumentasi.index')->with('success', 'Dokumentasi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $dok = Dokumentasi::findOrFail($id);
        return view('admin.dokumentasi.edit', compact('dok'));
    }

    public function update(Request $request, $id)
    {
        $dok = Dokumentasi::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048',
            'tanggal' => 'nullable|date',
        ]);

        if ($request->hasFile('gambar')) {
            if ($dok->gambar) Storage::disk('public')->delete($dok->gambar);
            $validated['gambar'] = $request->file('gambar')->store('dokumentasi', 'public');
        }

        $dok->update($validated);

        return redirect()->route('admin.dokumentasi.index')->with('success', 'Dokumentasi berhasil diupdate!');
    }

    public function destroy($id)
    {
        $dok = Dokumentasi::findOrFail($id);
        if ($dok->gambar) Storage::disk('public')->delete($dok->gambar);
        $dok->delete();

        return redirect()->route('admin.dokumentasi.index')->with('success', 'Dokumentasi berhasil dihapus!');
    }
}
