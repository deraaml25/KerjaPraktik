<x-app-layout>
    @section('title', 'Ajuan BPD')

    <!-- Tabel -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 transition-shadow duration-300 hover:shadow-md">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Daftar Pengajuan Rekomendasi BPD</h3>
            </div>
            <a href="{{ route('desa.ajuan-bpd.create') }}" class="bg-[#0A1A3A] text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-900 transition-all hover:-translate-y-0.5 hover:shadow-lg active:scale-95 flex items-center gap-2">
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
                            <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Anggota BPD</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Kelengkapan Dokumen</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ajuans as $ajuan)
                            @php
                                $totalChecklist = $ajuan->checklists->count();
                                $approvedChecklist = $ajuan->checklists->where('status', 'terverifikasi')->count();
                                $percent = $totalChecklist > 0 ? ($approvedChecklist / $totalChecklist) * 100 : 0;
                            @endphp
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors group">
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="font-mono text-sm font-semibold text-ink">{{ $ajuan->no_registrasi }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-muted font-medium">
                                    {{ $ajuan->tgl_diajukan ? \Carbon\Carbon::parse($ajuan->tgl_diajukan)->translatedFormat('d/m/y') : ($ajuan->created_at ? $ajuan->created_at->translatedFormat('d/m/y') : '-') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @php
                                        $badgeColor = match($ajuan->jenis_ajuan) {
                                            'pemberhentian' => 'bg-red-100 text-danger',
                                            'peresmian' => 'bg-blue-100 text-blue-800',
                                            default => 'bg-gray-100 text-muted'
                                        };
                                    @endphp
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider {{ $badgeColor }}" style="width: 140px;">
                                        {{ str_replace('_', ' ', $ajuan->jenis_ajuan) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-ink uppercase">
                                    {{ $ajuan->metode }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-ink mb-0.5">
                                        {{ $ajuan->pesertas->first() ? $ajuan->pesertas->first()->bpd->nama : '-' }}
                                        @if($ajuan->pesertas->count() > 1) 
                                            <span class="text-primary font-bold ml-1">(+{{ $ajuan->pesertas->count() - 1 }})</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-blue-700 font-medium">{{ $ajuan->pesertas->first() ? $ajuan->pesertas->first()->bpd->jabatan : '-' }}</div>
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
                                        $statusLabel = ['menunggu_verifikasi' => 'MENUNGGU VERIFIKASI', 'revisi' => 'REVISI', 'diproses' => 'SEDANG DIPROSES', 'selesai' => 'SELESAI', 'draft' => 'DRAFT'];
                                        $statusWarna = ['menunggu_verifikasi' => 'bg-yellow-100 text-yellow-800', 'revisi' => 'bg-red-100 text-red-800', 'diproses' => 'bg-green-100 text-green-800', 'selesai' => 'bg-blue-100 text-blue-800', 'draft' => 'bg-gray-100 text-gray-800'];
                                    @endphp
                                    <span class="inline-flex justify-center items-center px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider uppercase {{ $statusWarna[$ajuan->status] ?? 'bg-gray-100 text-gray-800' }}" style="width: 160px;">
                                        {{ $statusLabel[$ajuan->status] ?? $ajuan->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('desa.ajuan-bpd.show', $ajuan) }}" class="inline-flex items-center px-2 py-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-700 text-xs font-medium rounded border border-blue-200 transition-all hover:scale-105" title="Tinjau">
                                            <span class="material-symbols-outlined text-[16px]">visibility</span>
                                        </a>
                                        <form action="{{ route('desa.ajuan-bpd.destroy', $ajuan->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ajuan ini secara permanen? Semua berkas terkait akan ikut terhapus.');" class="inline">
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
                                <td colspan="8" class="px-6 py-8 text-center text-sm text-muted">
                                    Belum ada ajuan BPD. Klik tombol <strong>+ Buat Ajuan Baru</strong> di atas untuk membuat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @if($ajuans->hasPages())
            <div class="mt-6 border-t border-slate-200 pt-4">{{ $ajuans->links() }}</div>
        @endif
    </div>
</x-app-layout>
