<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SiPerangkat') }} - @yield('title', 'Dashboard')</title>

        <!-- Fonts & Icons -->
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&display=block" rel="stylesheet">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .scrollbar-none::-webkit-scrollbar { display: none; }
            .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }
            body { font-family: 'Inter', sans-serif; }
            h1, h2, h3, h4, h5, h6, .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
            
            /* Active Nav Curve CSS */
            .active-nav-curve {
                background-color: #f8fafc !important;
                border-radius: 40px 0 0 40px !important;
            }
            .active-nav-curve::before,
            .active-nav-curve::after {
                content: '';
                position: absolute;
                right: 0;
                width: 20px;
                height: 20px;
                background-color: transparent;
                pointer-events: none;
            }
            .active-nav-curve::before {
                top: -20px;
                border-radius: 0 0 20px 0;
                box-shadow: 10px 10px 0 10px #f8fafc;
            }
            .active-nav-curve::after {
                bottom: -20px;
                border-radius: 0 20px 0 0;
                box-shadow: 10px -10px 0 10px #f8fafc;
            }
        </style>

        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </head>
    <body x-data="{ sidebarOpen: false }" class="font-sans antialiased bg-[#f8fafc] text-slate-900 flex h-screen overflow-hidden text-sm">
        
        <!-- MOBILE BACKDROP -->
        <div x-show="sidebarOpen" style="display: none;"
            x-transition:enter="transition-opacity ease-linear duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="sidebarOpen = false"
            class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 lg:hidden"></div>

        <!-- SIDEBAR -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 lg:static flex-shrink-0 flex flex-col z-50 lg:z-30 w-[260px] bg-[#0A1A3A] h-screen rounded-tr-[32px] rounded-br-[32px] shadow-xl overflow-hidden transition-transform duration-300 ease-in-out">
            <!-- Background Kiri (Icon Rail) -->
            <div class="absolute left-0 top-0 w-[60px] h-full bg-[#738FB9] z-0 shadow-md"></div>

            <div class="relative z-10 flex flex-col h-full">
                <!-- Logo Header -->
                <div class="flex items-center h-[72px] border-b border-white/10 bg-black/10 relative">
                    <div class="w-[60px] flex-shrink-0 flex justify-center items-center">
                        <img src="{{ asset('logo.png') }}" onerror="this.src='https://lh3.googleusercontent.com/aida-public/AB6AXuDKBYY88kZ13swAXZCwTS6ub06DYmk7LgIvWrsJg4M5Mf764XFIciikJ_cuC39VrLn_VfTYs_HVED5VotHHKbdrPkVC9ZxMCk27gHWU2YHiYe1RguIfp1OfWuNAnoKAFkHh9p2cYiVxg-LNb09DpG2Pndv5ZtWWTy7W5rcPBE5qYyBjBfMS8eLV8wYS0VZ9sXduv8_vi7bSuXA4QGHHnSYxzVjt3Th6UicoO9-auMC89VtIMDJ4YkYG-qvLrLDMaAo85-DohAodwHVQ'" alt="Logo" class="w-8 h-8 object-contain">
                    </div>
                    <div class="flex-grow px-4">
                        <h1 class="text-white font-bold text-lg leading-none font-display">SiPerangkat</h1>
                        <p class="text-slate-400 text-[9px] tracking-[0.1em] mt-1 uppercase font-semibold">Kabupaten Banyumas</p>
                    </div>
                </div>

                <!-- Navigation Links -->
                <nav class="flex-1 overflow-y-auto scrollbar-none pt-2 flex flex-col w-full">
                    @if(auth()->user()->role === 'super_admin')
                        @include('layouts.partials.admin-nav')
                    @else
                        @include('layouts.partials.desa-nav')
                    @endif
                </nav>

                <!-- User Profile Footer -->
                <div class="mt-auto flex w-full py-4 border-t border-white/10 bg-black/10 relative">
                    <div class="w-[60px] flex-shrink-0 flex justify-center">
                        <div class="relative h-8 w-8">
                            <div class="w-8 h-8 rounded-full border-2 border-white/30 overflow-hidden shadow-lg bg-slate-200 flex items-center justify-center text-slate-800 font-bold text-[10px]">
                                {{ substr(auth()->user()->name, 0, 2) }}
                            </div>
                            <div class="absolute -right-0.5 -bottom-0.5 w-3 h-3 bg-green-500 border-2 border-[#738FB9] rounded-full"></div>
                        </div>
                    </div>
                    <div class="flex-grow px-4 flex flex-col justify-center overflow-hidden">
                        <h3 class="text-white font-bold text-xs truncate">{{ auth()->user()->name }}</h3>
                        <p class="text-slate-400 text-[9px] uppercase font-semibold tracking-wide truncate mt-0.5">
                            {{ auth()->user()->role == 'super_admin' ? 'Administrator' : 'Operator Desa' }}
                        </p>

                        <div class="flex flex-col gap-2 mt-2.5">
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 text-slate-400 hover:text-white transition-colors text-[11px] font-semibold w-full">
                                <span class="material-symbols-outlined text-[14px]">manage_accounts</span>
                                Profil Saya
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="w-full" data-turbo="false">
                                @csrf
                                <button type="submit" class="flex items-center gap-2 text-slate-400 hover:text-white transition-colors text-[11px] font-semibold w-full">
                                    <span class="material-symbols-outlined text-[14px]">logout</span>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="flex-1 flex flex-col relative z-10 overflow-hidden bg-[#f8fafc]">
            <!-- Top App Bar -->
            <div class="sticky top-0 z-30 px-4 sm:px-6 pt-4 sm:pt-5 pb-2 bg-[#f8fafc]">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = !sidebarOpen" class="lg:hidden w-10 h-10 rounded-xl bg-white border border-slate-200/80 shadow-xs flex items-center justify-center text-slate-700 hover:bg-slate-50 transition-colors flex-shrink-0" aria-label="Buka menu">
                        <span class="material-symbols-outlined text-[22px]">menu</span>
                    </button>
                    @hasSection('back-button')
                        @yield('back-button')
                    @endif
                    <header class="flex-1 flex items-center justify-between px-4 sm:px-5 py-3 bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.02)] border border-slate-200/60 transition-all duration-200 min-w-0">
                        <div class="flex items-center gap-3">
                            <div class="w-1 h-6 bg-[#738FB9] rounded-full"></div>
                            <div class="flex flex-col">
                                @hasSection('page-kicker')
                                <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">
                                    @yield('page-kicker')
                                </span>
                                @endif
                                <h2 class="text-lg text-[#111827] font-bold font-display tracking-tight leading-none">
                                    @yield('title', 'Dashboard')
                                </h2>
                                @hasSection('page-subtitle')
                                <p class="text-[13px] text-slate-500 mt-1 font-medium">@yield('page-subtitle')</p>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            @yield('page-actions')
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" @click.outside="open = false" class="w-8 h-8 rounded-full bg-slate-50 shadow-sm border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-100 transition-colors relative">
                                    <span class="material-symbols-outlined text-[18px]">notifications</span>
                                    <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border border-white animate-pulse"></span>
                                </button>
                                
                                <div x-show="open" style="display: none;"
                                    x-transition:enter="transition ease-out duration-100"
                                    x-transition:enter-start="transform opacity-0 scale-95"
                                    x-transition:enter-end="transform opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-75"
                                    x-transition:leave-start="transform opacity-100 scale-100"
                                    x-transition:leave-end="transform opacity-0 scale-95"
                                    class="absolute right-0 mt-2 w-64 rounded-xl shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50 overflow-hidden">
                                    <div class="px-4 py-3 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                                        <p class="text-xs font-bold text-gray-900">Notifikasi</p>
                                        <span class="text-[9px] bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full font-bold">Baru</span>
                                    </div>
                                    <div class="py-1">
                                        @if(auth()->user()->role === 'super_admin')
                                            <a href="{{ route('admin.ajuan.index') }}" class="group flex items-center px-4 py-3 hover:bg-gray-50 transition-colors border-b border-gray-50">
                                                <div class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 mr-3 group-hover:scale-110 transition-transform">
                                                    <span class="material-symbols-outlined text-[16px]">approval</span>
                                                </div>
                                                <div>
                                                    <p class="text-xs font-bold text-gray-900 group-hover:text-emerald-600 transition-colors">Usulan e-Rekomendasi</p>
                                                    <p class="text-[10px] text-gray-500 mt-0.5">Tinjau ajuan dari desa</p>
                                                </div>
                                            </a>
                                            <a href="{{ route('admin.pjkades.index') }}" class="group flex items-center px-4 py-3 hover:bg-gray-50 transition-colors border-b border-gray-50">
                                                <div class="w-8 h-8 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0 mr-3 group-hover:scale-110 transition-transform">
                                                    <span class="material-symbols-outlined text-[16px]">person_check</span>
                                                </div>
                                                <div>
                                                    <p class="text-xs font-bold text-gray-900 group-hover:text-purple-600 transition-colors">Usulan SK Kades</p>
                                                    <p class="text-[10px] text-gray-500 mt-0.5">Tinjau usulan SK Kades baru</p>
                                                </div>
                                            </a>
                                            <a href="{{ route('admin.perangkat.index', ['pending_page' => true]) }}" class="group flex items-center px-4 py-3 hover:bg-gray-50 transition-colors border-b border-gray-50">
                                                <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mr-3 group-hover:scale-110 transition-transform">
                                                    <span class="material-symbols-outlined text-[16px]">group</span>
                                                </div>
                                                <div>
                                                    <p class="text-xs font-bold text-gray-900 group-hover:text-blue-600 transition-colors">Verifikasi Perangkat Desa</p>
                                                    <p class="text-[10px] text-gray-500 mt-0.5">Tinjau usulan perangkat baru</p>
                                                </div>
                                            </a>
                                            <a href="{{ route('admin.bpd.index', ['pending_page' => true]) }}" class="group flex items-center px-4 py-3 hover:bg-gray-50 transition-colors">
                                                <div class="w-8 h-8 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0 mr-3 group-hover:scale-110 transition-transform">
                                                    <span class="material-symbols-outlined text-[16px]">account_balance</span>
                                                </div>
                                                <div>
                                                    <p class="text-xs font-bold text-gray-900 group-hover:text-amber-600 transition-colors">Verifikasi Data BPD</p>
                                                    <p class="text-[10px] text-gray-500 mt-0.5">Tinjau usulan data BPD baru</p>
                                                </div>
                                            </a>
                                        @else
                                            <a href="{{ route('desa.ajuan.index') }}" class="group flex items-center px-4 py-3 hover:bg-gray-50 transition-colors border-b border-gray-50">
                                                <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mr-3 group-hover:scale-110 transition-transform">
                                                    <span class="material-symbols-outlined text-[16px]">description</span>
                                                </div>
                                                <div>
                                                    <p class="text-xs font-bold text-gray-900 group-hover:text-blue-600 transition-colors">Pantau e-Rekomendasi</p>
                                                    <p class="text-[10px] text-gray-500 mt-0.5">Cek status ajuan perangkat desa</p>
                                                </div>
                                            </a>
                                            <a href="{{ route('desa.pjkades.index') }}" class="group flex items-center px-4 py-3 hover:bg-gray-50 transition-colors border-b border-gray-50">
                                                <div class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 mr-3 group-hover:scale-110 transition-transform">
                                                    <span class="material-symbols-outlined text-[16px]">badge</span>
                                                </div>
                                                <div>
                                                    <p class="text-xs font-bold text-gray-900 group-hover:text-emerald-600 transition-colors">Pantau SK Kades</p>
                                                    <p class="text-[10px] text-gray-500 mt-0.5">Cek status usulan SK Pj Kades</p>
                                                </div>
                                            </a>
                                            <a href="{{ route('desa.ajuan-bpd.index') }}" class="group flex items-center px-4 py-3 hover:bg-gray-50 transition-colors">
                                                <div class="w-8 h-8 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0 mr-3 group-hover:scale-110 transition-transform">
                                                    <span class="material-symbols-outlined text-[16px]">groups</span>
                                                </div>
                                                <div>
                                                    <p class="text-xs font-bold text-gray-900 group-hover:text-purple-600 transition-colors">Pantau Ajuan BPD</p>
                                                    <p class="text-[10px] text-gray-500 mt-0.5">Cek status data BPD baru</p>
                                                </div>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>
                    </header>
                </div>
            </div>

            <main class="flex-1 overflow-y-auto px-6 pb-8 scrollbar-none mt-2">
                <div class="mx-auto max-w-[1100px]">
                    {{ $slot }}
                </div>
            </main>
        </div>
        @stack('scripts')
    </body>
</html>
