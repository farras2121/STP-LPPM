<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | @yield('title', 'Admin')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="{{ asset('css/admin-layout.css') }}">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @stack('styles')
</head>
<body class="bg-slate-50 font-sans antialiased">

{{-- SweetAlert --}}
@if(session('success'))
<script>
document.addEventListener("DOMContentLoaded", () => {
    Swal.fire({
        title: "Berhasil!",
        text: "{{ session('success') }}",
        icon: "success",
        confirmButtonColor: "#8B0000"
    });
});
</script>
@endif

@if(session('error'))
<script>
document.addEventListener("DOMContentLoaded", () => {
    Swal.fire({
        title: "Error!",
        text: "{{ session('error') }}",
        icon: "error",
        confirmButtonColor: "#8B0000"
    });
});
</script>
@endif

<div class="flex h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    <aside class="sidebar elegant-gradient text-white w-80 flex-shrink-0 overflow-y-auto
        absolute inset-y-0 left-0 transform -translate-x-full
        md:relative md:translate-x-0 transition-transform duration-500 z-30 shadow-elegant-lg">

        <div class="px-8 py-10 border-b border-white/10">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-5">
                <div class="logo-elegant h-20 w-20 bg-white rounded-2xl flex items-center justify-center shadow-elegant-lg">
                    <img src="{{ asset('images/logo/STPlogoRbg.png') }}" class="h-16 w-16">
                </div>
                <div>
                    <h2 class="text-2xl font-bold">Admin Panel</h2>
                    <p class="text-sm text-gold font-medium">STP Bogor Excellence</p>
                </div>
            </a>
        </div>

        <nav class="px-6 py-8 space-y-3">

            <p class="text-xs text-gold font-bold uppercase tracking-widest px-4">Menu Utama</p>

            <a href="{{ route('admin.berita.index') }}"
               class="nav-link flex items-center space-x-4 py-4 px-5 rounded-2xl
               {{ request()->routeIs('admin.berita.*') ? 'nav-link-active' : '' }}">

                <div class="p-3 bg-white/10 rounded-xl">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7"/>
                    </svg>
                </div>
                <div>
                    <span class="font-semibold block">Berita Management</span>
                    <span class="text-xs opacity-60">Kelola artikel & berita</span>
                </div>
            </a>

            <a href="{{ route('admin.dokumentasi.index') }}"
               class="nav-link flex items-center space-x-4 py-4 px-5 rounded-2xl
               {{ request()->routeIs('admin.dokumentasi.*') ? 'nav-link-active' : '' }}">

                <div class="p-3 bg-white/10 rounded-xl">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16"/>
                    </svg>
                </div>
                <div>
                    <span class="font-semibold block">Dokumentasi</span>
                    <span class="text-xs opacity-60">Galeri & foto kegiatan</span>
                </div>
            </a>

        </nav>

        <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-white/10">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn-elegant w-full py-4 rounded-2xl bg-white/10 border border-gold/30">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- MOBILE BUTTON --}}
    <button id="mobile-menu-btn"
        class="md:hidden fixed top-5 left-5 z-40 p-3 bg-red-900 text-white rounded-xl">
        ☰
    </button>

    {{-- MAIN CONTENT --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        {{-- HEADER --}}
        <header class="bg-white shadow-elegant border-b">
            <div class="flex justify-between items-center px-8 py-6">
                <div>
                    <h1 class="text-3xl font-bold">@yield('title')</h1>
                    <p class="text-sm text-slate-600">
                        Kelola konten website STP Bogor dengan mudah
                    </p>
                </div>
                <div class="font-semibold">
                    {{ Auth::user()->name ?? 'Admin' }}
                </div>
            </div>
        </header>

        {{-- ❗ FIX UTAMA ADA DI SINI --}}
        <main class="flex-1 overflow-y-auto p-8 bg-gradient-to-br from-slate-50 to-slate-100">
            @yield('content')
        </main>

        {{-- FOOTER --}}
        <footer class="bg-white border-t px-8 py-4 text-center text-sm">
            © {{ date('Y') }} STP Bogor • <span class="text-gold font-semibold">Excellence in Education</span>
        </footer>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('mobile-menu-btn');
    const sidebar = document.querySelector('.sidebar');

    btn.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
    });
});
</script>

@stack('scripts')
</body>
</html>
