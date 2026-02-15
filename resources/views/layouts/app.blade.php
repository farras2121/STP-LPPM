<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LPPM STP Bogor')</title>
    
    {{-- Tailwind CSS & Font --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- Tailwind Config --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maroon: {
                            DEFAULT: '#8B0000',
                            dark: '#6d0000',
                            light: '#a30000'
                        },
                        gold: '#D4AF37'
                    }
                }
            }
        }
    </script>
    
    {{-- Memanggil CSS Global & App via Vite --}}
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    
    @stack('styles')
</head>
<body class="antialiased">

    {{-- Navbar Bubble Container --}}
    <div class="fixed top-5 left-1/2 -translate-x-1/2 z-50 w-[95%] max-w-7xl">
        <nav class="bg-white/70 backdrop-blur-xl rounded-[30px] px-6 py-3 shadow-lg border border-white/50" id="mainNavbar">
            <div class="flex items-center justify-between">
                
                {{-- Logo Bubble --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-2 rounded-[20px] bg-maroon/5 hover:bg-maroon/10 transition-all duration-300">
                    <div class="w-10 h-10 rounded-xl bg-white shadow-md flex items-center justify-center">
                        <img src="{{ asset('images/logo/STPlogoRbg.png') }}" alt="Logo STP Bogor" class="w-8 h-8">
                    </div>
                    <div class="hidden sm:block">
                        <span class="font-bold text-maroon text-sm leading-tight">LPPM STP Bogor</span>
                        <p class="text-xs text-gray-500 leading-tight">Excellence in Education</p>
                    </div>
                </a>
                
                {{-- Desktop Navigation Links --}}
                <div class="hidden lg:flex items-center gap-2">
                    <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-[18px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-300 {{ request()->routeIs('home') ? 'bg-maroon/10 text-maroon' : '' }}">
                        Beranda
                    </a>

                    {{-- Dropdown Tentang --}}
                    <div class="relative group">
                        <button class="px-5 py-2.5 rounded-[18px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-300 flex items-center gap-1.5">
                            Tentang
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="absolute top-full left-1/2 -translate-x-1/2 mt-2 w-56 bg-white/90 backdrop-blur-xl rounded-[20px] shadow-xl border border-white/50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 overflow-hidden">
                            <div class="p-2">
                                <a href="{{ route('sejarah') }}" class="flex items-center gap-3 px-4 py-3 rounded-[14px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                    Sejarah LPPM
                                </a>
                                <a href="{{ route('visi-misi') }}" class="flex items-center gap-3 px-4 py-3 rounded-[14px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Visi & Misi
                                </a>
                                <a href="{{ route('program-kerja') }}" class="flex items-center gap-3 px-4 py-3 rounded-[14px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    Program Kerja
                                </a>
                                <div class="h-px bg-gray-200 my-2"></div>
                                <a href="{{ route('roadmap') }}" class="flex items-center gap-3 px-4 py-3 rounded-[14px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                    </svg>
                                    Roadmap
                                </a>
                                <a href="{{ route('kebijakan') }}" class="flex items-center gap-3 px-4 py-3 rounded-[14px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                    Kebijakan
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Dropdown Organisasi --}}
                    <div class="relative group">
                        <button class="px-5 py-2.5 rounded-[18px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-300 flex items-center gap-1.5">
                            Organisasi
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="absolute top-full left-1/2 -translate-x-1/2 mt-2 w-56 bg-white/90 backdrop-blur-xl rounded-[20px] shadow-xl border border-white/50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 overflow-hidden">
                            <div class="p-2">
                                <a href="{{ route('pimpinan') }}" class="flex items-center gap-3 px-4 py-3 rounded-[14px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    Pimpinan LPPM
                                </a>
                                <a href="{{ route('profile-organisasi') }}" class="flex items-center gap-3 px-4 py-3 rounded-[14px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    Profil Organisasi
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('dokumentasi.index') }}" class="px-5 py-2.5 rounded-[18px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-300 {{ request()->routeIs('dokumentasi.*') ? 'bg-maroon/10 text-maroon' : '' }}">
                        Dokumentasi
                    </a>
                    
                    <a href="{{ route('jurnal-prosiding') }}" class="px-5 py-2.5 rounded-[18px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-300 {{ request()->routeIs('jurnal-prosiding') ? 'bg-maroon/10 text-maroon' : '' }}">
                        Jurnal
                    </a>
                    
                    <a href="{{ route('sop') }}" class="px-5 py-2.5 rounded-[18px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-300 {{ request()->routeIs('sop') ? 'bg-maroon/10 text-maroon' : '' }}">
                        SOP
                    </a>
                </div>
                
                {{-- Auth Button --}}
                <div class="hidden lg:flex items-center">
                    @auth
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-6 py-2.5 rounded-[18px] bg-gradient-to-r from-maroon to-maroon-dark text-white text-sm font-semibold shadow-lg hover:shadow-xl transition-all duration-300 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('welcome') }}" class="px-6 py-2.5 rounded-[18px] bg-gradient-to-r from-maroon to-maroon-dark text-white text-sm font-semibold shadow-lg hover:shadow-xl transition-all duration-300 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            Login
                        </a>
                    @endauth
                </div>
                
                {{-- Mobile Menu Toggle --}}
                <button id="mobileMenuBtn" class="lg:hidden p-2.5 rounded-[14px] bg-maroon/10 hover:bg-maroon/20 transition-all duration-300">
                    <svg class="w-6 h-6 text-maroon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            {{-- Mobile Menu --}}
            <div id="mobileMenu" class="hidden lg:hidden mt-4 p-4 bg-white/50 backdrop-blur-xl rounded-[20px] border border-white/50 space-y-2">
                <a href="{{ route('home') }}" class="block px-4 py-3 rounded-[14px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-200">Beranda</a>
                
                {{-- Mobile Tentang --}}
                <div>
                    <button onclick="toggleMobileDropdown('tentangMobile')" class="w-full flex items-center justify-between px-4 py-3 rounded-[14px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-200">
                        <span>Tentang</span>
                        <svg class="w-4 h-4 transition-transform duration-300" id="tentangIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div id="tentangMobile" class="hidden pl-4 mt-2 space-y-2">
                        <a href="{{ route('sejarah') }}" class="block px-4 py-2 rounded-[14px] text-sm text-gray-600 hover:bg-maroon/5 hover:text-maroon">Sejarah LPPM</a>
                        <a href="{{ route('visi-misi') }}" class="block px-4 py-2 rounded-[14px] text-sm text-gray-600 hover:bg-maroon/5 hover:text-maroon">Visi & Misi</a>
                        <a href="{{ route('program-kerja') }}" class="block px-4 py-2 rounded-[14px] text-sm text-gray-600 hover:bg-maroon/5 hover:text-maroon">Program Kerja</a>
                        <a href="{{ route('roadmap') }}" class="block px-4 py-2 rounded-[14px] text-sm text-gray-600 hover:bg-maroon/5 hover:text-maroon">Roadmap</a>
                        <a href="{{ route('kebijakan') }}" class="block px-4 py-2 rounded-[14px] text-sm text-gray-600 hover:bg-maroon/5 hover:text-maroon">Kebijakan</a>
                    </div>
                </div>
                
                {{-- Mobile Organisasi --}}
                <div>
                    <button onclick="toggleMobileDropdown('organisasiMobile')" class="w-full flex items-center justify-between px-4 py-3 rounded-[14px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-200">
                        <span>Organisasi</span>
                        <svg class="w-4 h-4 transition-transform duration-300" id="organisasiIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div id="organisasiMobile" class="hidden pl-4 mt-2 space-y-2">
                        <a href="{{ route('pimpinan') }}" class="block px-4 py-2 rounded-[14px] text-sm text-gray-600 hover:bg-maroon/5 hover:text-maroon">Pimpinan LPPM</a>
                        <a href="{{ route('profile-organisasi') }}" class="block px-4 py-2 rounded-[14px] text-sm text-gray-600 hover:bg-maroon/5 hover:text-maroon">Profil Organisasi</a>
                    </div>
                </div>
                
                <a href="{{ route('dokumentasi.index') }}" class="block px-4 py-3 rounded-[14px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-200">Dokumentasi</a>
                <a href="{{ route('jurnal-prosiding') }}" class="block px-4 py-3 rounded-[14px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-200">Jurnal & Prosiding</a>
                <a href="{{ route('sop') }}" class="block px-4 py-3 rounded-[14px] text-sm font-medium text-gray-700 hover:bg-maroon/10 hover:text-maroon transition-all duration-200">SOP</a>
                
                <div class="pt-2 border-t border-gray-200">
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full px-4 py-3 rounded-[14px] bg-maroon text-white text-sm font-semibold hover:bg-maroon-dark transition-all duration-200">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('welcome') }}" class="block px-4 py-3 rounded-[14px] bg-maroon text-white text-sm font-semibold text-center hover:bg-maroon-dark transition-all duration-200">Login</a>
                    @endauth
                </div>
            </div>
        </nav>
    </div>

    {{-- Spacing untuk konten --}}
    <div style="height: 100px;"></div>

    {{-- Page Header (Optional) --}}
    @isset($header)
        <header class="bg-white shadow-md border-b-4 border-maroon">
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
    <footer class="bg-gradient-to-br from-maroon via-red-900 to-maroon-dark text-white mt-20 relative overflow-hidden">
        {{-- Decorative Background Pattern --}}
        <div class="absolute inset-0 opacity-5">
            <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full blur-3xl translate-x-1/2 translate-y-1/2"></div>
        </div>

        <div class="container mx-auto px-6 py-12 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                
                {{-- Column 1: About LPPM --}}
                <div class="space-y-4">
                    <div class="flex items-center space-x-3 mb-5">
                        <div class="h-14 w-14 bg-white rounded-2xl flex items-center justify-center shadow-2xl transform hover:scale-110 transition-transform duration-300">
                            <img src="{{ asset('images/logo/STPlogoRbg.png') }}" class="w-10 h-10">
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white">LPPM STP Bogor</h3>
                            <p class="text-xs text-red-200 font-medium">Excellence in Education</p>
                        </div>
                    </div>
                    <p class="text-red-100 text-sm leading-relaxed">
                        Lembaga Penelitian dan Pengabdian kepada Masyarakat Sekolah Tinggi Pariwisata Bogor, berdedikasi untuk mengembangkan ilmu pengetahuan dan pengabdian masyarakat.
                    </p>
                </div>

                {{-- Column 2: Quick Links --}}
                <div class="space-y-4">
                    <h4 class="text-lg font-bold mb-5 flex items-center gap-2">
                        <div class="h-1 w-8 bg-gold rounded-full"></div>
                        Tautan Cepat
                    </h4>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('home') }}" class="flex items-center gap-3 text-red-100 hover:text-white hover:translate-x-2 transition-all duration-300 group">
                                <span class="w-6 h-6 bg-red-800 rounded-lg flex items-center justify-center group-hover:bg-gold transition-colors">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                                    </svg>
                                </span>
                                <span class="text-sm font-medium">Beranda</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('sejarah') }}" class="flex items-center gap-3 text-red-100 hover:text-white hover:translate-x-2 transition-all duration-300 group">
                                <span class="w-6 h-6 bg-red-800 rounded-lg flex items-center justify-center group-hover:bg-gold transition-colors">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                                    </svg>
                                </span>
                                <span class="text-sm font-medium">Sejarah</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('visi-misi') }}" class="flex items-center gap-3 text-red-100 hover:text-white hover:translate-x-2 transition-all duration-300 group">
                                <span class="w-6 h-6 bg-red-800 rounded-lg flex items-center justify-center group-hover:bg-gold transition-colors">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                                <span class="text-sm font-medium">Visi & Misi</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dokumentasi.index') }}" class="flex items-center gap-3 text-red-100 hover:text-white hover:translate-x-2 transition-all duration-300 group">
                                <span class="w-6 h-6 bg-red-800 rounded-lg flex items-center justify-center group-hover:bg-gold transition-colors">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                                <span class="text-sm font-medium">Dokumentasi</span>
                            </a>
                        </li>
                        <a href="{{ route('jurnal-prosiding') }}" class="flex items-center gap-3 text-red-100 hover:text-white hover:translate-x-2 transition-all duration-300 group">
                                <span class="w-6 h-6 bg-red-800 rounded-lg flex items-center justify-center group-hover:bg-gold transition-colors">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                                <span class="text-sm font-medium">Jurnal</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('sop') }}" class="flex items-center gap-3 text-red-100 hover:text-white hover:translate-x-2 transition-all duration-300 group">
                                <span class="w-6 h-6 bg-red-800 rounded-lg flex items-center justify-center group-hover:bg-gold transition-colors">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                                <span class="text-sm font-medium">SOP</span>
                            </a>
                    </ul>
                </div>

                {{-- Column 3: Contact Info --}}
                <div class="space-y-4">
                    <h4 class="text-lg font-bold mb-5 flex items-center gap-2">
                        <div class="h-1 w-8 bg-gold rounded-full"></div>
                        Hubungi Kami
                    </h4>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3 text-red-100">
                            <div class="w-10 h-10 bg-red-800 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-5 h-5 text-gold" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="text-sm">
                                <p class="font-semibold text-white mb-1">Alamat</p>
                                <p class="leading-relaxed">Jl. KH. R. Abdullah Bin Nuh Jl. Yasmin Raya No.16A, RT.01/RW.04, Curugmekar, Kec. Bogor Bar., Kota Bogor, Jawa Barat 16113, Indonesia</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3 text-red-100">
                            <div class="w-10 h-10 bg-red-800 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gold" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                            </div>
                            <div class="text-sm">
                                <p class="font-semibold text-white mb-1">Telepon</p>
                                <p>+62 811-1162-647</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3 text-red-100">
                            <div class="w-10 h-10 bg-red-800 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gold" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                            </div>
                            <div class="text-sm">
                                <p class="font-semibold text-white mb-1">Email</p>
                                <p>lppm@stpbogor.ac.id</p>
                            </div>
                        </li>
                    </ul>
                </div>

                {{-- Column 4: Social Media --}}
                <div class="space-y-4">
                    <h4 class="text-lg font-bold mb-5 flex items-center gap-2">
                        <div class="h-1 w-8 bg-gold rounded-full"></div>
                        Media Sosial
                    </h4>
                    <p class="text-red-100 text-sm mb-5">Ikuti kami di media sosial untuk update terbaru!</p>
                    <div class="grid grid-cols-2 gap-3">
                        {{-- Instagram --}}
                        <a href="https://www.instagram.com/stpbogor" target="_blank" class="flex items-center gap-3 p-3 bg-red-800/50 hover:bg-gradient-to-r hover:from-purple-600 hover:to-pink-600 rounded-xl transition-all duration-300 group">
                            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 text-pink-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-white">Instagram</span>
                        </a>

                        {{-- Facebook --}}
                        <a href="https://www.instagram.com/stpbogor_bhi?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" class="flex items-center gap-3 p-3 bg-red-800/50 hover:bg-blue-600 rounded-xl transition-all duration-300 group">
                            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-white">Facebook</span>
                        </a>

                        {{-- YouTube --}}
                        <a href="https://www.facebook.com/bhi.stpbogor" target="_blank" class="flex items-center gap-3 p-3 bg-red-800/50 hover:bg-red-600 rounded-xl transition-all duration-300 group">
                            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-white">YouTube</span>
                        </a>

                        {{-- Twitter/X --}}
                        <a href="https://youtu.be/KBfOSH3WlPc?si=8QBbsfWR9e6FyZaf" target="_blank" class="flex items-center gap-3 p-3 bg-red-800/50 hover:bg-black rounded-xl transition-all duration-300 group">
                            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5 text-black" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-white">X</span>
                        </a>

                        {{-- WhatsApp --}}
                        <a href="https://wa.me/628111162647" target="_blank" class="flex items-center gap-3 p-3 bg-red-800/50 hover:bg-green-600 rounded-xl transition-all duration-300 group">
                            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-white">WhatsApp</span>
                        </a>

                        {{-- TikTok --}}
                        <a href="https://www.tiktok.com/@stp_bogor?is_from_webapp=1&sender_device=pc" target="_blank" class="flex items-center gap-3 p-3 bg-red-800/50 hover:bg-black rounded-xl transition-all duration-300 group">
                            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 text-black" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-white">TikTok</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Bottom Bar --}}
            <div class="border-t border-red-700/50 mt-12 pt-8">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <p class="text-red-200 text-sm text-center md:text-left">
                        &copy; {{ date('Y') }} <span class="font-semibold text-white">LPPM STP Bogor</span>. All rights reserved.
                    </p>
                    <p class="text-red-200 text-sm text-center md:text-left">
                        Designed by <span class="font-semibold text-white">LPPM STP Bogor</span>
                </div>
            </div>
        </div>
    </footer>

    {{-- Scripts --}}
    <script>
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        
        mobileMenuBtn?.addEventListener('click', () => {
            mobileMenu?.classList.toggle('hidden');
        });

        function toggleMobileDropdown(id) {
            const dropdown = document.getElementById(id);
            dropdown?.classList.toggle('hidden');
            
            const icon = document.getElementById(id.replace('Mobile', 'Icon'));
            icon?.classList.toggle('rotate-180');
        }

        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('mainNavbar');
            if (window.scrollY > 50) {
                navbar?.classList.add('bg-white/90');
                navbar?.classList.add('shadow-xl');
            } else {
                navbar?.classList.remove('bg-white/90');
                navbar?.classList.remove('shadow-xl');
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>