@extends('layouts.app')

@section('content')
@vite('resources/css/app.css')

<div class="p-8">
    <h1 class="text-3xl font-bold">Dashboard Admin</h1>

    <p class="mt-4">Halo Admin! Kelola Berita di sini.</p>

    <a href="{{ route('berita.index') }}" class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded">
        Kelola Berita
    </a>
</div>
@endsection
