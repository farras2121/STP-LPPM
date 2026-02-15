<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - LPPM STP Bogor</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
    @vite('resources/css/app.css')

</head>
<body class="flex items-center justify-center min-h-screen p-4 md:p-8">
    <div class="content-wrapper w-full max-w-7xl">
        
        <div class="grid md:grid-cols-2 gap-6 md:gap-10 items-stretch">
            
            {{-- Left Section: Logo & Title --}}
            <div class="left-section p-8 md:p-12 lg:p-14 rounded-3xl flex flex-col justify-center items-center text-center fade-in-left delay-1">
                
                <div class="logo-glow fade-in-scale delay-2">
                    <div class="logo-circle w-32 h-32 md:w-36 md:h-36 lg:w-40 lg:h-40 rounded-full flex items-center justify-center mb-8 border-4 md:border-[5px] border-white bg-white">
                        <img src="{{ asset('images/logo/STPlogo.png') }}" alt="Logo STP" class="h-full w-full object-cover rounded-full">
                    </div>
                </div>

                <div class="fade-in-up delay-3">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold title-text mb-4 tracking-tight">
                        LPPM STP Bogor
                    </h1>
                    
                    <div class="subtitle-badge inline-block px-6 py-2 rounded-full mb-8">
                        <p class="text-gray-700 text-sm md:text-base font-semibold">
                            Portal Riset & Pengabdian Masyarakat
                        </p>
                    </div>
                </div>

                <div class="decorative-line w-24 mb-8 fade-in-up delay-4"></div>
                
                <div class="quote-box p-5 md:p-6 rounded-xl w-full fade-in-up delay-5">
                    <svg class="w-8 h-8 text-red-900/30 mb-3 mx-auto" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 17h3l2-4V7H5v6h3zm8 0h3l2-4V7h-6v6h3z"/>
                    </svg>
                    <p class="text-gray-700 text-sm md:text-base italic leading-relaxed font-medium">
                        Membangun riset berkualitas untuk kemajuan pendidikan dan masyarakat
                    </p>
                </div>
            </div>

            {{-- Right Section: Welcome & Buttons --}}
            <div class="right-section p-8 md:p-12 lg:p-14 rounded-3xl flex flex-col justify-center fade-in-right delay-2">
                
                <div class="mb-10 fade-in-up delay-3">
                    <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-5 welcome-title">
                        Selamat Datang!
                    </h2>
                    <p class="text-white/95 text-base md:text-lg leading-relaxed welcome-desc font-medium">
                        Sistem Informasi Penelitian dan Pengabdian Masyarakat untuk mengelola dan mengakses berbagai program riset serta kegiatan pengabdian kepada masyarakat di lingkungan STP Bogor.
                    </p>
                </div>

                <div class="space-y-5">
                    <a href="{{ route('login') }}" 
                       class="btn-admin block w-full py-5 md:py-6 px-8 font-bold rounded-2xl transition-all duration-300 fade-in-up delay-4">
                        <span class="btn-icon text-lg md:text-xl">
                            <svg class="w-6 h-6 md:w-7 md:h-7" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                            Login Administrator
                        </span>
                    </a>
                    
                    <div class="relative flex justify-center items-center py-3 fade-in-up delay-5">
                        <div class="divider-line flex-grow"></div>
                        <span class="px-5 text-white/80 text-sm md:text-base font-semibold">atau</span>
                        <div class="divider-line flex-grow"></div>
                    </div>

                    <a href="{{ route('home') }}" 
                       class="btn-user block w-full py-5 md:py-6 px-8 text-white font-bold rounded-2xl transition-all duration-300 fade-in-up delay-6">
                        <span class="btn-icon text-lg md:text-xl">
                            <svg class="w-6 h-6 md:w-7 md:h-7" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                            </svg>
                            Akses Beranda Publik
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>