<x-app-layout>
    @section('title', 'Dashboard Desa')

    <!-- Premium Welcome Section -->
    <div class="relative overflow-hidden bg-[#0A1A3A] rounded-2xl p-6 md:p-8 mb-6 shadow-sm border border-[#0A1A3A]">
        <div class="absolute right-0 top-0 w-1/2 h-full bg-gradient-to-l from-blue-500/50 to-transparent pointer-events-none"></div>
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-blue-400/30 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="max-w-xl">
                <h2 class="text-2xl md:text-3xl font-display font-extrabold text-white mb-3 tracking-tight">
                    Selamat Datang, {{ auth()->user()->name }}!
                </h2>
                <p class="text-blue-100 text-sm leading-relaxed font-medium max-w-lg">
                    Kelola administrasi desa, pantau status pengajuan secara real-time, dan akses informasi terbaru dengan mudah.
                </p>
            </div>
            
            <div class="flex-shrink-0">
                <a href="{{ route('desa.ajuan.create') }}"
                    class="group inline-flex items-center justify-center gap-2 px-6 py-3 bg-white hover:bg-blue-50 text-blue-700 font-bold rounded-xl shadow-sm hover:shadow transition-all duration-300">
                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span class="text-sm">Buat Ajuan Baru</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Feature Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Feature Card 1: e-Rekomendasi -->
        <a href="{{ route('desa.ajuan.index') }}" class="block bg-white rounded-2xl border border-slate-200 p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] hover:shadow-lg hover:border-blue-300 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <span class="material-symbols-outlined">description</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors">e-Rekomendasi</h3>
                        <p class="text-[11px] font-medium text-slate-500">Perangkat Desa</p>
                    </div>
                </div>
                <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </div>
            </div>
            
            <div class="grid grid-cols-3 gap-2 bg-slate-50 rounded-xl p-3">
                <div class="text-center">
                    <p class="text-[10px] uppercase font-bold text-slate-400 mb-0.5">Total</p>
                    <div class="flex items-center justify-center gap-1">
                        <p class="text-lg font-bold text-slate-900 leading-none">{{ $totalAjuan }}</p>
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" title="Aktif"></span>
                    </div>
                </div>
                <div class="text-center border-l border-slate-200">
                    <p class="text-[10px] uppercase font-bold text-amber-500 mb-0.5">Diproses</p>
                    <p class="text-lg font-bold text-amber-600 leading-none">{{ $sedangDiproses }}</p>
                </div>
                <div class="text-center border-l border-slate-200">
                    <p class="text-[10px] uppercase font-bold text-rose-500 mb-0.5">Tindakan</p>
                    <p class="text-lg font-bold text-rose-600 leading-none">{{ $perluTindakan }}</p>
                </div>
            </div>
        </a>

        <!-- Feature Card 2: SK Kades -->
        <a href="{{ route('desa.pjkades.index') }}" class="block bg-white rounded-2xl border border-slate-200 p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] hover:shadow-lg hover:border-emerald-300 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <span class="material-symbols-outlined">badge</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 group-hover:text-emerald-600 transition-colors">SK Kades</h3>
                        <p class="text-[11px] font-medium text-slate-500">Kepala Desa</p>
                    </div>
                </div>
                <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-emerald-50 group-hover:text-emerald-600 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </div>
            </div>
            
            <div class="grid grid-cols-3 gap-2 bg-slate-50 rounded-xl p-3">
                <div class="text-center">
                    <p class="text-[10px] uppercase font-bold text-slate-400 mb-0.5">Total</p>
                    <div class="flex items-center justify-center gap-1">
                        <p class="text-lg font-bold text-slate-900 leading-none">{{ $totalPjKades }}</p>
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" title="Aktif"></span>
                    </div>
                </div>
                <div class="text-center border-l border-slate-200">
                    <p class="text-[10px] uppercase font-bold text-amber-500 mb-0.5">Diproses</p>
                    <p class="text-lg font-bold text-amber-600 leading-none">{{ $sedangDiprosesPjKades }}</p>
                </div>
                <div class="text-center border-l border-slate-200">
                    <p class="text-[10px] uppercase font-bold text-rose-500 mb-0.5">Tindakan</p>
                    <p class="text-lg font-bold text-rose-600 leading-none">{{ $perluTindakanPjKades }}</p>
                </div>
            </div>
        </a>

        <!-- Feature Card 3: Ajuan BPD -->
        <a href="{{ route('desa.ajuan-bpd.index') }}" class="block bg-white rounded-2xl border border-slate-200 p-5 shadow-[0_2px_10px_rgba(0,0,0,0.02)] hover:shadow-lg hover:border-purple-300 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <span class="material-symbols-outlined">groups</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 group-hover:text-purple-600 transition-colors">Ajuan BPD</h3>
                        <p class="text-[11px] font-medium text-slate-500">Badan Permusyawaratan Desa</p>
                    </div>
                </div>
                <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-purple-50 group-hover:text-purple-600 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </div>
            </div>
            
            <div class="grid grid-cols-3 gap-2 bg-slate-50 rounded-xl p-3">
                <div class="text-center">
                    <p class="text-[10px] uppercase font-bold text-slate-400 mb-0.5">Total</p>
                    <div class="flex items-center justify-center gap-1">
                        <p class="text-lg font-bold text-slate-900 leading-none">{{ $totalAjuanBpd }}</p>
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" title="Aktif"></span>
                    </div>
                </div>
                <div class="text-center border-l border-slate-200">
                    <p class="text-[10px] uppercase font-bold text-amber-500 mb-0.5">Diproses</p>
                    <p class="text-lg font-bold text-amber-600 leading-none">{{ $sedangDiprosesBpd }}</p>
                </div>
                <div class="text-center border-l border-slate-200">
                    <p class="text-[10px] uppercase font-bold text-rose-500 mb-0.5">Tindakan</p>
                    <p class="text-lg font-bold text-rose-600 leading-none">{{ $perluTindakanBpd }}</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Main Content Area -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Ajuan Aktif Anda -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden lg:col-span-2 flex flex-col">
            <div class="px-6 py-4 border-b border-gray-100/80 flex justify-between items-center bg-white/50 backdrop-blur-sm">
                <div class="flex items-center gap-2.5">
                    <div class="w-1.5 h-6 bg-blue-500 rounded-full"></div>
                    <h3 class="text-lg font-display font-extrabold text-gray-900">Ajuan Aktif Anda</h3>
                </div>
                <a href="{{ route('desa.ajuan.index') }}" class="group text-xs font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1.5 transition-colors bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg">
                    Lihat Semua
                    <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            <div class="overflow-x-auto p-3">
                <table class="min-w-full border-separate border-spacing-y-1.5">
                    <thead>
                        <tr>
                            <th scope="col" class="px-5 py-4 text-left text-xs font-bold text-ink">No. Registrasi</th>
                            <th scope="col" class="px-5 py-4 text-center text-xs font-bold text-ink">Jenis Layanan</th>
                            <th scope="col" class="px-5 py-4 text-left text-xs font-bold text-ink">Perangkat Desa</th>
                            <th scope="col" class="px-5 py-4 text-center text-xs font-bold text-ink">Status</th>
                            <th scope="col" class="px-5 py-4 text-center text-xs font-bold text-ink">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ajuans as $ajuan)
                            <tr class="bg-gray-50/50 hover:bg-blue-50/30 transition-all duration-200 group rounded-xl">
                                <td class="px-5 py-4 whitespace-nowrap text-xs font-bold text-gray-700 rounded-l-xl">
                                    <span class="font-mono">{{ $ajuan->no_registrasi }}</span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-center">
                                    @php
                                        $badgeColor = match(optional($ajuan->jenisLayanan)->nama) {
                                            'Pengangkatan' => 'bg-green-100 text-green-800',
                                            'Pemberhentian' => 'bg-red-100 text-red-800',
                                            'Rotasi' => 'bg-yellow-100 text-yellow-800',
                                            default => 'bg-gray-100 text-muted'
                                        };
                                    @endphp
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider {{ $badgeColor }}" style="width: 140px;">
                                        {{ optional($ajuan->jenisLayanan)->nama ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-ink mb-0.5">
                                        {{ $ajuan->pesertas->first() ? $ajuan->pesertas->first()->perangkatDesa->nama : '-' }}
                                        @if($ajuan->pesertas->count() > 1) 
                                            <span class="text-primary font-bold ml-1">(+{{ $ajuan->pesertas->count() - 1 }})</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-blue-700 font-medium">{{ $ajuan->pesertas->first() ? $ajuan->pesertas->first()->perangkatDesa->jabatan : '-' }}</div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-center">
                                    @php
                                        $statusLabel = ['submitted' => 'MENUNGGU VERIFIKASI', 'direvisi' => 'REVISI', 'diproses' => 'SEDANG DIPROSES', 'selesai' => 'SELESAI', 'draft' => 'DRAFT'];
                                        $statusWarna = ['submitted' => 'bg-yellow-100 text-yellow-800', 'direvisi' => 'bg-red-100 text-red-800', 'ditolak' => 'bg-red-100 text-red-800', 'diproses' => 'bg-green-100 text-green-800', 'selesai' => 'bg-blue-100 text-blue-800', 'draft' => 'bg-gray-100 text-gray-800'];
                                    @endphp
                                    <span class="inline-flex justify-center items-center px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider uppercase {{ $statusWarna[$ajuan->status] ?? 'bg-gray-100 text-gray-800' }}" style="width: 160px;">
                                        {{ $statusLabel[$ajuan->status] ?? $ajuan->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-center rounded-r-xl">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('desa.ajuan.show', $ajuan) }}"
                                            class="inline-flex items-center px-2 py-1.5 bg-white text-blue-600 hover:bg-blue-50 hover:text-blue-700 text-xs font-medium rounded-lg border border-gray-200 hover:border-blue-200 transition-all shadow-sm hover:shadow" title="Tinjau">
                                            <span class="material-symbols-outlined text-[16px]">visibility</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center rounded-xl">
                                    <x-empty-state 
                                        icon="<path stroke-linecap='round' stroke-linejoin='round' d='M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2' />"
                                        title="Belum Ada Ajuan Aktif"
                                        message="Anda belum memiliki pengajuan rekomendasi yang sedang berproses."
                                    />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Right Column Widgets -->
        <div class="flex flex-col gap-6 lg:col-span-1">
            <!-- Widget 1: Informasi Wilayah (GIS) -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col relative group">
                <div class="px-5 py-4 flex justify-between items-center bg-white border-b border-gray-50">
                    <h3 class="font-display font-extrabold text-gray-900 text-sm">Peta Wilayah</h3>
                    <a href="https://www.google.com/maps/search/?api=1&query=Desa+{{ urlencode(auth()->user()->desa->nama_desa ?? '') }},+Kecamatan+{{ urlencode(auth()->user()->desa->kecamatan->nama_kecamatan ?? '') }}" target="_blank" class="w-7 h-7 flex items-center justify-center bg-gray-50 hover:bg-blue-50 text-gray-400 hover:text-blue-600 rounded-lg transition-colors" title="Buka di Google Maps">
                        <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                    </a>
                </div>
                <div class="w-full h-40 bg-gray-100 relative overflow-hidden">
                    <div class="absolute inset-0 bg-blue-600/10 mix-blend-overlay z-10 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <iframe 
                        width="100%" 
                        height="100%" 
                        frameborder="0" 
                        scrolling="no" 
                        marginheight="0" 
                        marginwidth="0" 
                        src="https://maps.google.com/maps?q=Desa+{{ urlencode(auth()->user()->desa->nama_desa ?? '') }},+Kecamatan+{{ urlencode(auth()->user()->desa->kecamatan->nama_kecamatan ?? '') }}&t=k&z=15&ie=UTF8&iwloc=&output=embed"
                        class="absolute inset-0 grayscale hover:grayscale-0 transition-all duration-700"
                    ></iframe>
                </div>
                <div class="p-4 bg-white relative z-20 shadow-[0_-5px_10px_rgba(0,0,0,0.02)]">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-teal-50 to-teal-100 text-teal-600 flex items-center justify-center flex-shrink-0 shadow-inner">
                            <span class="material-symbols-outlined text-[20px]">home_pin</span>
                        </div>
                        <div>
                            <p class="text-sm font-extrabold text-gray-900 leading-tight">Desa {{ auth()->user()->desa->nama_desa ?? '-' }}</p>
                            <p class="text-[11px] text-gray-500 font-semibold mt-0.5">Kec. {{ auth()->user()->desa->kecamatan->nama_kecamatan ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Widget 2: Pusat Informasi (Accent Card) -->
            <div class="relative overflow-hidden bg-[#0B1120] rounded-2xl p-6 text-white shadow-md flex-1 flex flex-col justify-center border border-white/10 group">
                <!-- Glowing abstract shape -->
                <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-blue-500/30 rounded-full blur-2xl mix-blend-screen group-hover:bg-blue-400/40 transition-all duration-500"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-xl flex items-center justify-center border border-white/20 shadow-lg">
                            <span class="material-symbols-outlined text-[20px] text-blue-300">campaign</span>
                        </div>
                        <h3 class="text-lg font-display font-extrabold text-white tracking-wide">Pusat Informasi</h3>
                    </div>
                    <p class="text-gray-300 text-xs leading-relaxed mb-5 font-medium">
                        Cek jadwal pembinaan, bimbingan teknis (Bimtek), dan pengumuman penting lainnya.
                    </p>
                    <a href="{{ route('desa.bimtek-informasi.index') }}" class="group/btn relative inline-flex items-center justify-center w-full px-5 py-3 bg-white/5 hover:bg-white/10 text-white rounded-xl text-xs font-bold transition-all duration-300 border border-white/10 hover:border-white/20 backdrop-blur-md overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-500/20 to-blue-400/20 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300"></div>
                        <span class="relative z-10">Lihat Pengumuman</span>
                        <svg class="relative z-10 w-4 h-4 ml-1.5 group-hover/btn:translate-x-1.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>