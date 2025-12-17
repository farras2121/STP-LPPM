<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function index()
    {
        // Ambil semua file gambar dari folder public
        $files = Storage::files('public'); 
        // Filter hanya gambar
        $images = array_filter($files, function($file){
            return preg_match('/\.(jpg|jpeg|png|gif)$/i', $file);
        });

        return view('files.index', compact('images'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|image|max:5120', // max 5MB
        ]);

        $path = $request->file('file')->store('public');
        return back()->with('success', 'File berhasil diupload!');
    }
}
