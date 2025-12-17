<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'LPPM STP Bogor'))</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #fef2f2 0%, #ffffff 50%, #fef2f2 100%);
            min-height: 100vh;
        }

        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: white;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .logo-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 10px 30px rgba(139, 0, 0, 0.3);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 15px 40px rgba(139, 0, 0, 0.5);
            }
        }

        .btn-gradient {
            background: linear-gradient(135deg, #8B0000 0%, #6d0000 100%);
            transition: all 0.3s ease;
        }

        .btn-gradient:hover {
            background: linear-gradient(135deg, #a30000 0%, #8B0000 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(139, 0, 0, 0.4);
        }

        .dropdown-menu {
            transition: all 0.3s ease;
        }
    </style>
    
    @stack('styles')
</head>
<body class="antialiased">
    {{-- Header/Navbar --}}
    {{-- Header/Navbar --}}
<nav class="bg-gradient-to-r from-red-900 via-red-800 to-red-900 shadow-2xl sticky top-0 z-50">
    <div class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center space-x-4">
                <div class="logo-pulse h-14 w-14 bg-white rounded-full flex items-center justify-center text-red-900 text-2xl font-bold shadow-lg">
                    <img src="{{ asset('images/logo/STPlogoRbg.png') }}">
                </div>
                <div>
                    <h1 class="text-white text-2xl font-bold">LPPM STP Bogor</h1>
                    <p class="text-red-200 text-xs">Portal Riset & Pengabdian Masyarakat</p>
                </div>
            </a>

            {{-- Mobile Toggle --}}
            <button id="mobileMenuBtn" class="md:hidden text-white text-3xl focus:outline-none">
                ☰
            </button>

            {{-- Desktop Menu --}}
            <div class="hidden md:flex items-center space-x-6">

                <a href="{{ route('home') }}" class="nav-link text-white hover:text-red-200 transition font-medium pb-1">
                    Beranda
                </a>

                {{-- Dropdown Tentang --}}
                <div class="relative group">
                    <button class="nav-link text-white hover:text-red-200 transition font-medium pb-1 flex items-center">
                        Tentang
                        <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                        </svg>
                    </button>
                    <div class="dropdown-menu absolute left-0 mt-2 w-56 bg-white rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transform group-hover:translate-y-0 translate-y-2">
                        <a href="{{ route('sejarah') }}" class="block px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-900">Sejarah LPPM</a>
                        <a href="{{ route('visi-misi') }}" class="block px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-900">Visi & Misi</a>
                        <a href="{{ route('program-kerja') }}" class="block px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-900">Program Kerja</a>
                        <a href="{{ route('roadmap') }}" class="block px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-900">Roadmap</a>
                        <a href="{{ route('kebijakan') }}" class="block px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-900">Kebijakan</a>
                    </div>
                </div>

                {{-- Dropdown Organisasi --}}
                <div class="relative group">
                    <button class="nav-link text-white hover:text-red-200 transition font-medium pb-1 flex items-center">
                        Organisasi
                        <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                        </svg>
                    </button>
                    <div class="dropdown-menu absolute left-0 mt-2 w-56 bg-white rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible">
                        <a href="{{ route('pimpinan') }}" class="block px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-900">Pimpinan LPPM</a>
                        <a href="{{ route('profile-organisasi') }}" class="block px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-900">Profil Organisasi</a>
                    </div>
                </div>

                {{-- Luaran --}}
                <div class="relative group">
                    <button class="nav-link text-white hover:text-red-200 pb-1 flex items-center">
                        Luaran
                        <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4z"/>
                        </svg>
                    </button>
                    <div class="dropdown-menu absolute left-0 mt-2 w-56 bg-white rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible">
                        <a href="{{ route('luaran.produk') }}" class="block px-4 py-3 hover:bg-red-50 hover:text-red-900">Produk</a>
                        <a href="{{ route('luaran.hak-cipta') }}" class="block px-4 py-3 hover:bg-red-50 hover:text-red-900">Hak Cipta</a>
                        <a href="{{ route('luaran.buku') }}" class="block px-4 py-3 hover:bg-red-50 hover:text-red-900">Buku</a>
                    </div>
                </div>

                <a href="{{ route('dokumentasi.index') }}" class="nav-link text-white hover:text-red-200">Dokumentasi</a>
                <a href="{{ route('jurnal-prosiding') }}" class="nav-link text-white hover:text-red-200">Jurnal & Prosiding</a>
                <a href="{{ route('sop') }}" class="nav-link text-white hover:text-red-200">SOP</a>

            </div>

            {{-- Login / Auth --}}
            <div class="hidden md:flex items-center space-x-3">

                @auth
                <span class="text-white text-sm">Halo, <b>{{ auth()->user()->name }}</b></span>

                @if(auth()->user()->role === 'admin')
                    <span class="px-2 py-0.5 bg-red-200 text-red-900 text-xs rounded-full font-bold">ADMIN</span>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn-gradient text-white px-5 py-2 rounded-lg">Logout</button>
                </form>

                @else
                <a href="{{ route('welcome') }}" class="bg-white text-red-900 hover:bg-red-100 px-6 py-2 rounded-lg font-semibold shadow-lg">
                    Login
                </a>
                @endauth

            </div>

        </div>

        {{-- MOBILE MENU --}}
        <div id="mobileMenu" class="hidden md:hidden mt-4 bg-red-900 bg-opacity-90 rounded-lg p-4 space-y-3">

            <a href="{{ route('home') }}" class="block text-white">Beranda</a>

            {{-- Section Tentang --}}
            <details class="text-white">
                <summary class="cursor-pointer">Tentang</summary>
                <div class="pl-4 space-y-2 mt-2 text-red-200">
                    <a href="{{ route('sejarah') }}" class="block">Sejarah LPPM</a>
                    <a href="{{ route('visi-misi') }}" class="block">Visi & Misi</a>
                    <a href="{{ route('program-kerja') }}" class="block">Program Kerja</a>
                    <a href="{{ route('roadmap') }}" class="block">Roadmap</a>
                    <a href="{{ route('kebijakan') }}" class="block">Kebijakan</a>
                </div>
            </details>

            {{-- Organisasi --}}
            <details class="text-white">
                <summary class="cursor-pointer">Organisasi</summary>
                <div class="pl-4 space-y-2 mt-2 text-red-200">
                    <a href="{{ route('pimpinan') }}">Pimpinan LPPM</a>
                    <a href="{{ route('profile-organisasi') }}">Profil Organisasi</a>
                </div>
            </details>

            {{-- Luaran --}}
            <details class="text-white">
                <summary class="cursor-pointer">Luaran</summary>
                <div class="pl-4 space-y-2 mt-2 text-red-200">
                    <a href="{{ route('luaran.produk') }}">Produk</a>
                    <a href="{{ route('luaran.hak-cipta') }}">Hak Cipta</a>
                    <a href="{{ route('luaran.buku') }}">Buku</a>
                </div>
            </details>

            <a href="{{ route('dokumentasi.index') }}" class="block text-white">Dokumentasi</a>
            <a href="{{ route('jurnal-prosiding') }}" class="block text-white">Jurnal & Prosiding</a>
            <a href="{{ route('sop') }}" class="block text-white">SOP</a>

            {{-- Mobile Login / Logout --}}
            <div class="pt-4 border-t border-red-700">

                @auth
                <p class="text-white mb-3">Halo, <b>{{ auth()->user()->name }}</b></p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full bg-white text-red-900 py-2 rounded-lg">Logout</button>
                </form>

                @else
                <a href="{{ route('welcome') }}" class="block w-full text-center bg-white text-red-900 py-2 rounded-lg">
                    Login
                </a>
                @endauth
            </div>

        </div>
    </div>
</nav>

<script>
document.getElementById("mobileMenuBtn").addEventListener("click", function () {
    document.getElementById("mobileMenu").classList.toggle("hidden");
});
</script>


    {{-- Page Header (Optional) --}}
    @isset($header)
        <header class="bg-white shadow-md border-b-4 border-red-800">
            <div class="container mx-auto py-6 px-6">
                {{ $header }}
            </div>
        </header>
    @endisset

    {{-- Main Content --}}
    <main class="container mx-auto px-6 py-12">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gradient-to-r from-red-900 via-red-800 to-red-900 text-white mt-20">
        <div class="container mx-auto px-6 py-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                {{-- Kolom 1: About --}}
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="h-12 w-12 bg-white rounded-full flex items-center justify-center text-red-900 text-xl font-bold">
                            <img src="{{ asset('images/logo/STPlogoRbg.png') }}">
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">LPPM STP Bogor</h3>
                        </div>
                    </div>
                    <p class="text-red-200 text-sm leading-relaxed">
                        Lembaga Penelitian dan Pengabdian kepada Masyarakat Sekolah Tinggi Pariwisata Bogor
                    </p>
                </div>

                {{-- Kolom 2: Quick Links --}}
                <div>
                    <h4 class="text-lg font-bold mb-4">Media Sosial STP Bogor</h4>
<ul class="space-y-2 text-red-200 text-sm">
    <li>
        <a href="https://www.facebook.com/STPBogor" target="_blank" class="hover:text-white transition flex items-center">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                <path d="M22 12a10 10 0 10-11.5 9.87v-7h-2v-3h2v-2c0-2 1.2-3 3-3 .87 0 1.8.15 1.8.15v2h-1c-1 0-1.3.63-1.3 1.27v1.58h2.2l-.35 3H14v7A10 10 0 0022 12z"/>
            </svg>
            Facebook
        </a>
    </li>
    <li>
        <a href="https://www.instagram.com/stp_bogor" target="_blank" class="hover:text-white transition flex items-center">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                <path d="M7 2C4.243 2 2 4.243 2 7v10c0 2.757 2.243 5 5 5h10c2.757 0 5-2.243 5-5V7c0-2.757-2.243-5-5-5H7zm10 2a3 3 0 013 3v10a3 3 0 01-3 3H7a3 3 0 01-3-3V7a3 3 0 013-3h10zm-5 3a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6zm4.5-2a1 1 0 11-2 0 1 1 0 012 0z"/>
            </svg>
            Instagram
        </a>
    </li>
    <li>
        <a href="https://twitter.com/stp_bogor" target="_blank" class="hover:text-white transition flex items-center">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                <path d="M22.46 6c-.77.35-1.6.59-2.46.69a4.3 4.3 0 001.88-2.37 8.59 8.59 0 01-2.72 1.04 4.28 4.28 0 00-7.3 3.9A12.13 12.13 0 013 5.16a4.28 4.28 0 001.32 5.72 4.26 4.26 0 01-1.94-.53v.05a4.28 4.28 0 003.43 4.2 4.28 4.28 0 01-1.93.07 4.28 4.28 0 003.99 2.97 8.59 8.59 0 01-5.31 1.83A8.71 8.71 0 012 19.54 12.1 12.1 0 008.29 21c7.55 0 11.68-6.26 11.68-11.68 0-.18-.01-.36-.02-.54A8.36 8.36 0 0022.46 6z"/>
            </svg>
            Twitter
        </a>
    </li>
    <li>
        <a href="https://www.youtube.com/@stp-bogor" target="_blank" class="hover:text-white transition flex items-center">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                <path d="M19.615 3.184A3.003 3.003 0 0017.5 3H6.5a3 3 0 00-2.115.184C3.046 3.704 3 4.262 3 5.5v13c0 1.238.046 1.796 1.385 2.316A3.003 3.003 0 006.5 21h11a3 3 0 002.115-.184C20.954 20.296 21 19.738 21 18.5v-13c0-1.238-.046-1.796-1.385-2.316zM10 16V8l6 4-6 4z"/>
            </svg>
            YouTube
        </a>
    </li>
</ul>

                </div>

                {{-- Kolom 3: Contact --}}
                <div>
                    <h4 class="text-lg font-bold mb-4">Kontak</h4>
                    <ul class="space-y-3 text-red-200 text-sm">
                        <li class="flex items-start">
                            <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                            </svg>
                            <span>Jl. Raya Pajajaran, Bogor, Indonesia</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                            </svg>
                            <span>(0251) 123-4567</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                            </svg>
                            <span>lppm@stp-bogor.ac.id</span>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Copyright --}}
            <div class="border-t border-red-700 pt-6 text-center">
                <p class="text-red-200 text-sm">
                    &copy; {{ date('Y') }} LPPM STP Bogor. All Rights Reserved.
                </p>
                <p class="text-red-300 text-xs mt-1">
                    Developed with ❤️ for Education
                </p>
            </div>
        </div>
    </footer>
    
    @stack('scripts')
</body>
</html>