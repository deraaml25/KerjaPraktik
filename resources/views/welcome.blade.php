<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SiPerangkat - Sistem Informasi Pelayanan Rekomendasi</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-navy { background-color: #111827; } /* Matches the login page left side */
        .text-navy { color: #111827; }
        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        .animate-delay-100 { animation-delay: 100ms; }
        .animate-delay-200 { animation-delay: 200ms; }
        .animate-delay-300 { animation-delay: 300ms; }
        .animate-delay-400 { animation-delay: 400ms; }
        
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .floating-shape {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(2deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        
        .blob {
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            animation: morph 8s ease-in-out infinite;
        }
        
        @keyframes morph {
            0%, 100% { border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%; }
            34% { border-radius: 70% 30% 50% 50% / 30% 30% 70% 70%; }
            67% { border-radius: 100% 60% 60% 100% / 100% 100% 60% 60%; }
        }
    </style>
</head>
<body class="bg-gray-50 antialiased selection:bg-blue-500 selection:text-white" x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)">

    <!-- Navbar -->
    <nav :class="{'bg-navy/90 backdrop-blur-md border-b border-white/10 py-3 shadow-xl': scrolled, 'bg-transparent py-5': !scrolled}" class="fixed w-full z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <!-- Logo Image -->
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="h-12 w-auto object-contain drop-shadow-md">
                    <div>
                        <span class="font-bold text-xl tracking-tight text-white">SiPerangkat</span>
                    </div>
                </div>
                <div>
                    <!-- Button removed as requested -->
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative bg-navy text-white min-h-screen flex items-center pt-20 overflow-hidden">
        <!-- Background Decorations -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0 pointer-events-none">
            <div class="absolute -top-[10%] -right-[5%] w-[500px] h-[500px] bg-blue-500/20 blob blur-3xl mix-blend-screen"></div>
            <div class="absolute top-[40%] -left-[10%] w-[600px] h-[600px] bg-indigo-500/20 blob blur-3xl mix-blend-screen" style="animation-delay: 2s;"></div>
            
            <!-- Grid pattern -->
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff0a_1px,transparent_1px),linear-gradient(to_bottom,#ffffff0a_1px,transparent_1px)] bg-[size:24px_24px]"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Text Content -->
                <div class="text-center lg:text-left pt-10 lg:pt-0">

                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight mb-6 animate-fade-in-up animate-delay-100 uppercase">
                        Sistem Informasi <br/>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-300">Perangkat Desa</span>
                    </h1>
                    

                    
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start animate-fade-in-up animate-delay-300">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-8 py-3.5 text-base font-semibold text-white bg-blue-600 rounded-full hover:bg-blue-700 transition-all shadow-lg shadow-blue-500/30 hover:-translate-y-1">
                                Ke Dashboard Saya
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-3.5 text-base font-semibold text-navy bg-white rounded-full hover:bg-gray-100 transition-all shadow-lg hover:-translate-y-1">
                                Mulai Sekarang
                                <span class="material-symbols-outlined ml-2 text-[20px]">login</span>
                            </a>
                        @endauth

                    </div>
                </div>

                <!-- Hero Graphic (Abstract representation of the login page graphic) -->
                <div class="hidden lg:flex justify-center relative animate-fade-in-up animate-delay-400 h-[500px] items-center perspective-1000">
                    <div class="relative w-full max-w-md floating-shape">
                        <!-- Main Card -->
                        <div class="absolute inset-0 bg-gradient-to-tr from-blue-600/20 to-indigo-600/20 rounded-[2.5rem] transform rotate-6 scale-105 blur-md"></div>
                        <div class="relative bg-white/10 backdrop-blur-md border border-white/10 p-8 rounded-[2rem] shadow-2xl overflow-hidden group hover:border-white/20 transition-all duration-500">
                            
                            <div class="w-20 h-20 bg-white/10 rounded-2xl flex items-center justify-center mb-6 shadow-inner border border-white/20 p-1">
                                <img src="{{ asset('logo.png') }}" alt="Logo" class="w-full h-full object-contain drop-shadow-md rounded-xl">
                            </div>
                            
                            <div class="space-y-4 mb-8">
                                <div class="h-4 bg-white/20 rounded-full w-3/4"></div>
                                <div class="h-4 bg-white/20 rounded-full w-1/2"></div>
                            </div>
                            
                            <div class="space-y-3">
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/5 transition-all group-hover:bg-white/10 group-hover:translate-x-2 duration-300">
                                    <div class="w-8 h-8 rounded-lg bg-green-500/20 text-green-400 flex items-center justify-center"><span class="material-symbols-outlined text-sm">check_circle</span></div>
                                    <div class="h-3 bg-white/20 rounded-full w-1/2"></div>
                                </div>
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/5 transition-all group-hover:bg-white/10 group-hover:translate-x-2 duration-300 delay-75">
                                    <div class="w-8 h-8 rounded-lg bg-blue-500/20 text-blue-400 flex items-center justify-center"><span class="material-symbols-outlined text-sm">schedule</span></div>
                                    <div class="h-3 bg-white/20 rounded-full w-2/3"></div>
                                </div>
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/5 transition-all group-hover:bg-white/10 group-hover:translate-x-2 duration-300 delay-150">
                                    <div class="w-8 h-8 rounded-lg bg-amber-500/20 text-amber-300 flex items-center justify-center"><span class="material-symbols-outlined text-sm">folder</span></div>
                                    <div class="h-3 bg-white/20 rounded-full w-1/3"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Gradient overlay to fade out the grid/blobs and blend seamlessly into the next section -->
        <div class="absolute bottom-0 left-0 w-full h-40 bg-gradient-to-t from-[#0A1A3A] to-transparent z-10 pointer-events-none"></div>
    </section>

    <!-- Features Section -->
    <section id="fitur" class="py-20 bg-gradient-to-b from-[#0A1A3A] to-slate-900 relative z-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Fitur Unggulan SiPerangkat</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-slate-800/50 backdrop-blur-md rounded-2xl p-8 shadow-sm border border-slate-700 hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                    <div class="w-14 h-14 bg-blue-500/10 text-blue-400 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300 border border-blue-500/20">
                        <span class="material-symbols-outlined text-2xl">description</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">e-Rekomendasi</h3>
                    <p class="text-slate-300 leading-relaxed">
                        Proses pengajuan, verifikasi, dan penerbitan surat rekomendasi perangkat desa secara digital terintegrasi.
                    </p>
                </div>
                
                <!-- Feature 2 -->
                <div class="bg-slate-800/50 backdrop-blur-md rounded-2xl p-8 shadow-sm border border-slate-700 hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                    <div class="w-14 h-14 bg-amber-500/10 text-amber-400 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-white transition-all duration-300 border border-amber-500/20">
                        <span class="material-symbols-outlined text-2xl">badge</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">SK Kades</h3>
                    <p class="text-slate-300 leading-relaxed">
                        Layanan penerbitan Surat Keputusan (SK) Kepala Desa dengan alur verifikasi yang cepat, transparan, dan dapat dilacak.
                    </p>
                </div>
                
                <!-- Feature 3 -->
                <div class="bg-slate-800/50 backdrop-blur-md rounded-2xl p-8 shadow-sm border border-slate-700 hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                    <div class="w-14 h-14 bg-indigo-500/10 text-indigo-400 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300 border border-indigo-500/20">
                        <span class="material-symbols-outlined text-2xl">groups</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Ajuan BPD</h3>
                    <p class="text-slate-300 leading-relaxed">
                        Fasilitas pengajuan usulan dan dokumen dari Badan Permusyawaratan Desa (BPD) yang terintegrasi dalam satu sistem.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <img src="{{ asset('logo.png') }}" alt="Logo" class="h-8 w-auto object-contain drop-shadow-md">
                <span class="font-bold text-lg text-white">SiPerangkat</span>
            </div>
            
            <div class="text-sm text-slate-400 text-center md:text-right">
                <p>&copy; {{ date('Y') }} Dinas Pemberdayaan Masyarakat dan Desa.</p>
                <p>Bidang Penetapan Desa & Pemerintahan Desa.</p>
            </div>
        </div>
    </footer>

</body>
</html>
