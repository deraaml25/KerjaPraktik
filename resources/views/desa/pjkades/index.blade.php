<x-app-layout>
    @section('title', 'SK Kades')

    @if(session('success'))
        <div class="p-4 bg-green-50 text-green-800 rounded-lg border border-green-200 text-sm mb-6 font-medium flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-red-50 text-red-800 rounded-lg border border-red-200 text-sm mb-6 font-medium">
            {{ session('error') }}
        </div>
    @endif

    {{-- Table --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 transition-shadow duration-300 hover:shadow-md">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Daftar Pengajuan Rekomendasi Kepala Desa</h3>
            </div>
            <a href="{{ route('desa.pjkades.create') }}" class="bg-[#0A1A3A] text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-900 transition-all hover:-translate-y-0.5 hover:shadow-lg active:scale-95 flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Buat Usulan Baru
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200">
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">No. Registrasi</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider whitespace-nowrap">Tgl Diajukan</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Jenis Pemberhentian</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Metode</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Pengganti (Pj / Plt Kades)</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Kelengkapan Dokumen</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pjkades as $pj)
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="font-mono text-sm font-semibold text-ink">{{ $pj->no_registrasi ?? ('SKK-' . $pj->id) }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-muted font-medium">
                                {{ $pj->tgl_diajukan ? $pj->tgl_diajukan->format('d/m/y') : $pj->created_at->format('d/m/y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $alasanNama = $pj->alasan_nama ?? ($pj->alasanPemberhentian->nama ?? '-');
                                    $isCuti = stripos($alasanNama, 'cuti') !== false;
                                @endphp
                                @if($pj->kategori === 'plt_kades')
                                    @if($isCuti)
                                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-bold uppercase bg-green-100 text-green-800 border border-green-200" style="width: 230px;">
                                            Cuti
                                        </span>
                                    @else
                                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-bold uppercase bg-amber-100 text-amber-800 border border-amber-200" style="width: 230px;">
                                            Pemberhentian Sementara
                                        </span>
                                    @endif
                                @else
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-bold uppercase bg-red-100 text-red-800 border border-red-200" style="width: 230px;">
                                        Pemberhentian Kades
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-ink uppercase">
                                {{ $pj->metode }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($pj->kategori === 'plt_kades')
                                    <div class="text-sm font-bold text-ink mb-0.5">{{ $pj->nama_plt ?? '-' }}</div>
                                    <div class="text-xs text-blue-700 font-medium">Plt Kades</div>
                                @else
                                    <div class="text-sm font-bold text-ink mb-0.5">{{ $pj->nama_pns ?? '-' }}</div>
                                    <div class="text-xs text-blue-700 font-medium">Pj Kades</div>
                                    <div class="text-xs text-muted font-mono mt-0.5">NIP. {{ $pj->nip ?? '-' }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $totalChecklist = $pj->checklists->count();
                                    $approvedChecklist = $pj->checklists->where('status_verifikasi', 'valid')->count();
                                    $percent = $totalChecklist > 0 ? round(($approvedChecklist / $totalChecklist) * 100) : 0;
                                @endphp
                                <div class="flex flex-col gap-1">
                                    <div class="flex items-center gap-2">
                                        <div class="w-24 bg-gray-200 rounded-full h-2.5 overflow-hidden">
                                            <div class="bg-blue-500 h-2.5 rounded-full" style="width: {{ $percent }}%"></div>
                                        </div>
                                        <span class="text-xs font-bold text-ink">{{ $approvedChecklist }}/{{ $totalChecklist }}</span>
                                    </div>
                                    <div class="text-xs text-muted">{{ $approvedChecklist }} disetujui</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @php
                                    $statusLabel = ['submitted' => 'MENUNGGU VERIFIKASI', 'direvisi' => 'REVISI', 'diproses' => 'SEDANG DIPROSES', 'approved' => 'SELESAI', 'selesai' => 'SELESAI', 'rejected' => 'DITOLAK', 'draft' => 'DRAFT'];
                                    $statusWarna = ['submitted' => 'bg-yellow-100 text-yellow-800', 'direvisi' => 'bg-red-100 text-red-800', 'diproses' => 'bg-green-100 text-green-800', 'approved' => 'bg-blue-100 text-blue-800', 'selesai' => 'bg-blue-100 text-blue-800', 'rejected' => 'bg-red-100 text-red-800', 'draft' => 'bg-gray-100 text-gray-800'];
                                @endphp
                                <span class="inline-flex justify-center items-center px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider uppercase {{ $statusWarna[$pj->status] ?? 'bg-gray-100 text-gray-800' }}" style="width: 160px;">
                                    {{ $statusLabel[$pj->status] ?? $pj->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('desa.pjkades.show', $pj->id) }}"
                                        class="inline-flex items-center px-2 py-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-700 text-xs font-medium rounded border border-blue-200 transition-all hover:scale-105" title="Tinjau">
                                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                                    </a>
                                    <form action="{{ route('desa.pjkades.destroy', $pj->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus usulan ini secara permanen? Semua berkas terkait akan ikut terhapus.');" class="inline">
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
                            <td colspan="6" class="px-6 py-8 text-center text-sm text-muted">
                                Belum ada usulan SK Kades. Klik tombol <strong>+ Buat Usulan SK Pemberhentian & Kades Baru</strong> di atas untuk membuat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pjkades->hasPages())
            <div class="px-6 py-4 border-t border-border">
                {{ $pjkades->links() }}
            </div>
        @endif
    </div>
</x-app-layout>