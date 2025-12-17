<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | @yield('title', 'Berita Management')</title>
<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com"></script>
@vite('resources/css/app.css')
<!-- SweetAlert2 untuk notifikasi dan konfirmasi hapus -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
/* Elegant Maroon Color Palette */
:root {
--maroon: #8B0000;
--maroon-dark: #5a0000;
--maroon-light: #a31010;
--maroon-accent: #c41e1e;
--gold: #d4af37;
--gold-light: #f0d878;
}

.bg-maroon { background-color: var(--maroon); }
.bg-maroon-dark { background-color: var(--maroon-dark); }
.bg-maroon-light { background-color: var(--maroon-light); }
.hover\:bg-maroon-dark:hover { background-color: var(--maroon-dark); }
.hover\:bg-maroon-light:hover { background-color: var(--maroon-light); }
.text-maroon { color: var(--maroon); }
.text-gold { color: var(--gold); }
.border-maroon { border-color: var(--maroon); }

/* Elegant gradient */
.elegant-gradient {
    background: linear-gradient(135deg, #5a0000 0%, #8B0000 50%, #a31010 100%);
}

/* Sidebar active state with elegant glow */
.nav-link-active {
    background: linear-gradient(135deg, rgba(212, 175, 55, 0.15), rgba(212, 175, 55, 0.05));
    color: var(--gold);
    border-left: 4px solid var(--gold);
    box-shadow: 0 4px 20px rgba(212, 175, 55, 0.2);
}

.nav-link {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border-left: 4px solid transparent;
}

.nav-link:hover {
    background: rgba(255, 255, 255, 0.05);
    border-left: 4px solid rgba(212, 175, 55, 0.5);
    transform: translateX(2px);
}

/* Elegant scrollbar */
.sidebar::-webkit-scrollbar {
    width: 6px;
}
.sidebar::-webkit-scrollbar-track {
    background: var(--navy-dark);
}
.sidebar::-webkit-scrollbar-thumb {
    background: var(--gold);
    border-radius: 3px;
}
.sidebar::-webkit-scrollbar-thumb:hover {
    background: var(--gold-light);
}

/* Subtle animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.fade-in-up {
    animation: fadeInUp 0.6s ease-out;
}

/* Logo elegant glow */
@keyframes elegant-glow {
    0%, 100% {
        box-shadow: 0 0 30px rgba(212, 175, 55, 0.3), 0 0 60px rgba(212, 175, 55, 0.1);
    }
    50% {
        box-shadow: 0 0 40px rgba(212, 175, 55, 0.5), 0 0 80px rgba(212, 175, 55, 0.2);
    }
}

.logo-elegant {
    animation: elegant-glow 3s ease-in-out infinite;
}

/* Elegant card effect */
.elegant-card {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
}

.elegant-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    border-color: rgba(212, 175, 55, 0.3);
}

/* Elegant button */
.btn-elegant {
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

.btn-elegant::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.btn-elegant:hover::before {
    width: 300px;
    height: 300px;
}

/* Divider line */
.elegant-divider {
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
}

/* Premium shadow */
.shadow-elegant {
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2), 0 2px 8px rgba(0, 0, 0, 0.1);
}

.shadow-elegant-lg {
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3), 0 4px 12px rgba(0, 0, 0, 0.2);
}
</style>
</head>
<body class="bg-slate-50 font-sans antialiased">

{{-- Alert Messages (SweetAlert) --}}
@if(session('success'))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                title: "Berhasil!",
                text: "{{ session('success') }}",
                icon: "success",
                confirmButtonColor: "#1e3a5f",
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-2xl shadow-elegant-lg',
                    confirmButton: 'rounded-xl'
                }
            });
        });
    </script>
@endif

@if(session('error'))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                title: "Error!",
                text: "{{ session('error') }}",
                icon: "error",
                confirmButtonColor: "#1e3a5f",
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-2xl shadow-elegant-lg',
                    confirmButton: 'rounded-xl'
                }
            });
        });
    </script>
@endif

<div class="flex h-screen overflow-hidden">
    
    <!-- Elegant Sidebar -->
    <aside class="sidebar elegant-gradient text-white w-80 flex-shrink-0 overflow-y-auto absolute inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition-transform duration-500 ease-in-out z-30 shadow-elegant-lg">
        <!-- Logo/Brand -->
        <div class="px-8 py-10 border-b border-white border-opacity-10">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-5 group fade-in-up">
                <div class="logo-elegant h-20 w-20 bg-white rounded-2xl flex items-center justify-center shadow-elegant-lg transform group-hover:scale-105 transition-all duration-500">
                    <img src="{{ asset('images/logo/STPlogoRbg.png') }}" alt="STP Logo" class="h-16 w-16 object-contain">
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-white tracking-tight">Admin Panel</h2>
                    <p class="text-sm text-gold font-medium mt-1">STP Bogor Excellence</p>
                </div>
            </a>
        </div>

        <!-- Navigation -->
        <nav class="px-6 py-8 space-y-2">
            <div class="mb-8">
                <div class="flex items-center mb-4">
                    <div class="elegant-divider flex-1"></div>
                    <p class="text-xs font-bold text-gold uppercase tracking-widest px-4">Menu Utama</p>
                    <div class="elegant-divider flex-1"></div>
                </div>
                
                <a href="{{ route('admin.berita.index') }}" 
                   class="nav-link flex items-center space-x-4 py-4 px-5 rounded-2xl @if(request()->routeIs('admin.berita.*')) nav-link-active @endif group">
                    <div class="p-3 bg-white bg-opacity-10 rounded-xl group-hover:bg-opacity-20 transition-all duration-300">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <span class="font-semibold text-white text-base block">Berita Management</span>
                        <span class="text-xs text-white text-opacity-60 font-medium">Kelola artikel & berita</span>
                    </div>
                </a>
            </div>

            <div class="mb-8">
                <a href="{{ route('admin.dokumentasi.index') }}" 
                   class="nav-link flex items-center space-x-4 py-4 px-5 rounded-2xl @if(request()->routeIs('admin.dokumentasi.*')) nav-link-active @endif group">
                    <div class="p-3 bg-white bg-opacity-10 rounded-xl group-hover:bg-opacity-20 transition-all duration-300">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <span class="font-semibold text-white text-base block">Dokumentasi</span>
                        <span class="text-xs text-white text-opacity-60 font-medium">Galeri & foto kegiatan</span>
                    </div>
                </a>
            </div>
        </nav>

        <!-- Logout Button -->
        <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-white border-opacity-10 bg-navy-dark bg-opacity-50 backdrop-blur-sm">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-elegant w-full flex items-center justify-center space-x-3 py-4 px-6 rounded-2xl transition-all duration-300 bg-white bg-opacity-10 hover:bg-opacity-15 text-white font-semibold border border-gold border-opacity-30 hover:border-opacity-60 shadow-lg hover:shadow-elegant">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile Menu Button -->
    <button id="mobile-menu-btn" class="md:hidden fixed top-5 left-5 z-40 p-3.5 bg-navy text-white rounded-2xl shadow-elegant-lg hover:bg-navy-dark transition-all duration-300">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    <!-- Content Area -->
    <div class="flex-1 flex flex-col overflow-hidden bg-slate-50">
        <!-- Elegant Header -->
        <header class="bg-white shadow-elegant border-b border-gray-100">
            <div class="flex justify-between items-center px-8 py-6">
                <div>
                    <h1 class="text-3xl font-bold text-navy tracking-tight">
                        @yield('title', 'Admin Berita')
                    </h1>
                    <p class="text-sm text-slate-600 mt-1.5 font-medium">
                        Kelola konten website STP Bogor dengan mudah dan elegan
                    </p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="hidden sm:flex items-center space-x-3 elegant-card px-6 py-3 rounded-2xl">
                        <div class="p-2.5 bg-navy bg-opacity-10 rounded-xl">
                            <svg class="h-5 w-5 text-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <span class="font-semibold text-navy">{{ Auth::user()->name ?? 'Admin' }}</span>
                    </div>
                </div>
            </div>
        </header>
        
        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto p-8 bg-gradient-to-br from-slate-50 to-slate-100">
            <div class="max-w-7xl mx-auto">
                @yield('content')
            </div>
        </main>

        <!-- Elegant Footer -->
        <footer class="bg-white border-t border-gray-100 px-8 py-5 shadow-lg">
            <div class="flex items-center justify-center space-x-2">
                <p class="text-sm text-slate-600 font-medium">
                    &copy; {{ date('Y') }} STP Bogor
                </p>
                <span class="text-gold">•</span>
                <p class="text-sm text-gold font-semibold">
                    Excellence in Education
                </p>
            </div>
        </footer>
    </div>
</div>

<!-- Mobile Menu Script -->
<script>
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const sidebar = document.querySelector('.sidebar');
    
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            sidebar.classList.toggle('-translate-x-full');
        });
        
        // Close sidebar when clicking outside
        document.addEventListener('click', function(event) {
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isClickOnButton = mobileMenuBtn.contains(event.target);
            
            if (!isClickInsideSidebar && !isClickOnButton && !sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.add('-translate-x-full');
            }
        });
    }
</script>

</body>
</html>