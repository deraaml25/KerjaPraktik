<x-app-layout>
    @section('title', 'Daftar Ajuan Saya')

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-card bg-green-50 border border-green-200 text-green-700 flex items-start shadow-sm">
            <svg class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    <!-- Ajuan Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 transition-shadow duration-300 hover:shadow-md">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Daftar Pengajuan Rekomendasi Perangkat Desa</h3>
            </div>
            <a href="{{ route('desa.ajuan.create') }}" class="bg-[#0A1A3A] text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-900 transition-all hover:-translate-y-0.5 hover:shadow-lg active:scale-95 flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Buat Ajuan Baru
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200">
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">No. Registrasi</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider whitespace-nowrap">Tgl Diajukan</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Jenis Ajuan</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Metode</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Perangkat Desa</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Kelengkapan Dokumen</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ajuans as $ajuan)
                        @php
                            $totalChecklist = $ajuan->checklistAjuans->count();
                            $approvedChecklist = $ajuan->checklistAjuans->whereIn('status', ['lengkap', 'valid', 'terverifikasi'])->count();
                            $percent = $totalChecklist > 0 ? round(($approvedChecklist / $totalChecklist) * 100) : 0;
                        @endphp
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="font-mono text-sm font-semibold text-ink">{{ $ajuan->no_registrasi }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-muted font-medium">
                                {{ \Carbon\Carbon::parse($ajuan->tgl_diajukan)->format('d/m/y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $badgeColor = match($ajuan->jenisLayanan->nama) {
                                        'Pengangkatan' => 'bg-green-100 text-green-800',
                                        'Pemberhentian' => 'bg-red-100 text-red-800',
                                        'Rotasi' => 'bg-yellow-100 text-yellow-800',
                                        default => 'bg-gray-100 text-muted'
                                    };
                                @endphp
                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider {{ $badgeColor }}" style="width: 140px;">
                                    {{ $ajuan->jenisLayanan->nama }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-ink uppercase">
                                {{ $ajuan->metode }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-ink mb-0.5">
                                    {{ $ajuan->pesertas->first() ? $ajuan->pesertas->first()->perangkatDesa->nama : '-' }}
                                    @if($ajuan->pesertas->count() > 1) 
                                        <span class="text-primary font-bold ml-1">(+{{ $ajuan->pesertas->count() - 1 }})</span>
                                    @endif
                                </div>
                                <div class="text-xs text-blue-700 font-medium">{{ $ajuan->pesertas->first() ? $ajuan->pesertas->first()->perangkatDesa->jabatan : '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="inline-flex flex-col gap-1 items-start justify-center">
                                    <div class="flex items-center gap-2">
                                        <div class="w-24 bg-gray-200 rounded-full h-2.5 overflow-hidden">
                                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $percent }}%"></div>
                                        </div>
                                        <span class="text-xs font-bold text-ink">{{ $approvedChecklist }}/{{ $totalChecklist }}</span>
                                    </div>
                                    <div class="text-xs text-muted">{{ $approvedChecklist }} disetujui</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @php
                                    $statusLabel = ['submitted' => 'MENUNGGU VERIFIKASI', 'direvisi' => 'REVISI', 'diproses' => 'SEDANG DIPROSES', 'selesai' => 'SELESAI', 'draft' => 'DRAFT'];
                                    $statusWarna = ['submitted' => 'bg-yellow-100 text-yellow-800', 'direvisi' => 'bg-red-100 text-red-800', 'diproses' => 'bg-green-100 text-green-800', 'selesai' => 'bg-blue-100 text-blue-800', 'draft' => 'bg-gray-100 text-gray-800'];
                                @endphp
                                <span class="inline-flex justify-center items-center px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider uppercase {{ $statusWarna[$ajuan->status] ?? 'bg-gray-100 text-gray-800' }}" style="width: 160px;">
                                    {{ $statusLabel[$ajuan->status] ?? $ajuan->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('desa.ajuan.show', $ajuan) }}" class="inline-flex items-center px-2 py-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-700 text-xs font-medium rounded border border-blue-200 transition-all hover:scale-105" title="Tinjau">
                                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                                    </a>
                                    <form action="{{ route('desa.ajuan.destroy', $ajuan->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus usulan ini secara permanen? Semua berkas terkait akan ikut terhapus.');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-2 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-700 text-xs font-medium rounded-full border border-red-200 transition-all hover:scale-105" title="Hapus">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-0">
                                <x-empty-state 
                                    icon="<path stroke-linecap='round' stroke-linejoin='round' d='M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2' />"
                                    title="Belum ada ajuan yang dibuat"
                                    message="Mulai dengan membuat ajuan baru untuk memproses rekomendasi perangkat desa."
                                >
                                    <x-slot name="action">
                                        <a href="{{ route('desa.ajuan.create') }}" class="px-6 py-2.5 bg-primary text-white rounded-full text-sm font-bold shadow-md hover:bg-primary-light hover:shadow-lg hover:-translate-y-0.5 transition-all inline-flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                            Buat Ajuan Sekarang
                                        </a>
                                    </x-slot>
                                </x-empty-state>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($ajuans->hasPages())
            <div class="px-6 py-4 border-t border-border">
                {{ $ajuans->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
