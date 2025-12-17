<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - LPPM STP Bogor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #5c0f0f 0%, #3a0808 50%, #1a0404 100%);
            position: relative;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Animated background particles */
        body::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(139, 0, 0, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(178, 34, 34, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(165, 42, 42, 0.12) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }

        .content-wrapper {
            position: relative;
            z-index: 10;
        }

        .left-section {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(245, 240, 240, 0.95) 100%);
            backdrop-filter: blur(20px);
            box-shadow: 
                0 25px 70px rgba(0, 0, 0, 0.5),
                0 0 120px rgba(139, 0, 0, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(139, 0, 0, 0.1);
        }

        .logo-glow {
            position: relative;
            display: inline-block;
        }

        .logo-glow::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, rgba(139, 0, 0, 0.3) 0%, transparent 70%);
            border-radius: 50%;
            animation: glowPulse 3s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes glowPulse {
            0%, 100% { 
                transform: translate(-50%, -50%) scale(1);
                opacity: 0.5;
            }
            50% { 
                transform: translate(-50%, -50%) scale(1.2);
                opacity: 0.8;
            }
        }

        .logo-circle {
            background: linear-gradient(135deg, #8B0000 0%, #5c0f0f 100%);
            box-shadow: 
                0 15px 40px rgba(139, 0, 0, 0.6),
                0 0 80px rgba(139, 0, 0, 0.4),
                inset 0 -3px 15px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
            animation: logoFloat 4s ease-in-out infinite;
        }

        @keyframes logoFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(2deg); }
        }

        .logo-circle::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.4) 0%, transparent 70%);
            animation: rotate 8s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .title-text {
            background: linear-gradient(135deg, #8B0000 0%, #5c0f0f 50%, #3a0808 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            display: inline-block;
        }

        .subtitle-badge {
            background: linear-gradient(135deg, rgba(139, 0, 0, 0.1) 0%, rgba(139, 0, 0, 0.05) 100%);
            border: 1px solid rgba(139, 0, 0, 0.2);
            backdrop-filter: blur(10px);
        }

        .quote-box {
            background: linear-gradient(135deg, rgba(139, 0, 0, 0.08) 0%, rgba(139, 0, 0, 0.05) 100%);
            border-left: 4px solid #8B0000;
            backdrop-filter: blur(10px);
        }

        .decorative-line {
            height: 3px;
            background: linear-gradient(90deg, transparent 0%, #8B0000 50%, transparent 100%);
            border-radius: 10px;
        }

        .right-section {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0.08) 100%);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 
                0 15px 50px rgba(0, 0, 0, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }

        .welcome-title {
            text-shadow: 
                0 0 50px rgba(255, 255, 255, 0.9),
                0 0 100px rgba(255, 255, 255, 0.5),
                0 5px 25px rgba(0, 0, 0, 0.4);
            background: linear-gradient(135deg, #ffffff 0%, #f0f0f0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .welcome-desc {
            text-shadow: 
                0 2px 15px rgba(0, 0, 0, 0.4),
                0 0 40px rgba(255, 255, 255, 0.3);
        }

        .btn-admin {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(255, 255, 255, 0.95) 100%);
            color: #8B0000;
            box-shadow: 
                0 12px 35px rgba(0, 0, 0, 0.5),
                0 0 50px rgba(255, 255, 255, 0.3),
                inset 0 2px 0 rgba(255, 255, 255, 1),
                inset 0 -2px 8px rgba(139, 0, 0, 0.1);
            border: 2px solid rgba(139, 0, 0, 0.4);
            position: relative;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-admin::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: linear-gradient(135deg, #8B0000 0%, #6d0000 100%);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.7s, height 0.7s;
            z-index: 0;
        }

        .btn-admin:hover::before {
            width: 500px;
            height: 500px;
        }

        .btn-admin:hover {
            color: white;
            transform: translateY(-6px) scale(1.04);
            box-shadow: 
                0 18px 50px rgba(0, 0, 0, 0.6),
                0 0 80px rgba(255, 255, 255, 0.4),
                inset 0 2px 0 rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.6);
        }

        .btn-user {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.18) 0%, rgba(255, 255, 255, 0.12) 100%);
            backdrop-filter: blur(15px);
            border: 2px solid rgba(255, 255, 255, 0.35);
            box-shadow: 
                0 10px 30px rgba(0, 0, 0, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-user::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.25);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.7s, height 0.7s;
        }

        .btn-user:hover::before {
            width: 500px;
            height: 500px;
        }

        .btn-user:hover {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.28) 0%, rgba(255, 255, 255, 0.22) 100%);
            border-color: rgba(255, 255, 255, 0.6);
            transform: translateY(-6px) scale(1.04);
            box-shadow: 
                0 15px 45px rgba(0, 0, 0, 0.5),
                0 0 70px rgba(255, 255, 255, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.4);
        }

        .divider-line {
            height: 2px;
            background: linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.6) 50%, transparent 100%);
        }

        .btn-icon {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-60px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(60px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .fade-in-left {
            animation: fadeInLeft 1s ease-out forwards;
        }

        .fade-in-right {
            animation: fadeInRight 1s ease-out forwards;
        }

        .fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .fade-in-scale {
            animation: fadeInScale 0.8s ease-out forwards;
        }

        .delay-1 { animation-delay: 0.1s; opacity: 0; }
        .delay-2 { animation-delay: 0.3s; opacity: 0; }
        .delay-3 { animation-delay: 0.5s; opacity: 0; }
        .delay-4 { animation-delay: 0.7s; opacity: 0; }
        .delay-5 { animation-delay: 0.9s; opacity: 0; }
        .delay-6 { animation-delay: 1.1s; opacity: 0; }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .logo-circle {
                width: 100px !important;
                height: 100px !important;
            }
            .logo-glow::before {
                width: 150px;
                height: 150px;
            }
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4 md:p-8">
    <div class="content-wrapper w-full max-w-7xl">
        
        {{-- Landscape Layout for Desktop, Stacked for Mobile --}}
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
                
                {{-- Welcome Text --}}
                <div class="mb-10 fade-in-up delay-3">
                    <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-5 welcome-title">
                        Selamat Datang!
                    </h2>
                    <p class="text-white/95 text-base md:text-lg leading-relaxed welcome-desc font-medium">
                        Sistem Informasi Penelitian dan Pengabdian Masyarakat untuk mengelola dan mengakses berbagai program riset serta kegiatan pengabdian kepada masyarakat di lingkungan STP Bogor.
                    </p>
                </div>

                {{-- Buttons --}}
                <div class="space-y-5">
                    {{-- Tombol Login Administrator --}}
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

                    {{-- Tombol Akses User/Dosen --}}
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