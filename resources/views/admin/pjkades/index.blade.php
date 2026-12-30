<x-app-layout>
    @section('title', 'SK Pemberhentian Kades & Pengangkatan Pj/Plt Kades')

    @if(session('success') || session('error'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: '{{ session('success') ? "success" : "error" }}',
                    title: '{{ session('success') ? "Berhasil!" : "Gagal!" }}',
                    text: '{{ session('success') ?? session('error') }}',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true,
                    position: 'top'
                });
            });
        </script>
    @endif

    {{-- Alert Masa Jabatan Hampir Berakhir --}}
    @php
        $alertPj = $pjkades->filter(fn($p) => $p->status === 'approved' && $p->hampir_berakhir);
    @endphp
    @if($alertPj->count() > 0)
        <div class="p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-lg text-sm mb-6">
            <strong class="font-bold block">⚠️ PERINGATAN DINI — Masa Jabatan Hampir Habis</strong>
            <p class="text-xs mt-1">Terdapat <strong>{{ $alertPj->count() }}</strong> SK Kades yang masa jabatannya akan berakhir dalam 30 hari:</p>
            <ul class="list-disc ml-5 mt-1 text-xs">
                @foreach($alertPj as $a)
                    <li><strong>{{ $a->kategori === 'plt_kades' ? ($a->nama_plt ?? 'Plt Sekdes') : $a->nama_pns }}</strong> (Desa {{ $a->desa->nama_desa }}) — Sisa <strong>{{ $a->sisa_hari }} hari</strong></li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-card shadow-sm border border-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Kecamatan / Desa</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Layanan</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Pengganti (Pj / Plt Kades)</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Verifikasi Berkas</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-border">
                    @forelse ($pjkades as $pj)
                        <tr class="hover:bg-gray-50/50 {{ $pj->status === 'approved' && $pj->hampir_berakhir ? 'bg-red-50/30' : '' }}">
                            <td class="px-6 py-3 whitespace-nowrap text-left">
                                <div class="text-sm font-bold text-ink">Desa {{ $pj->desa->nama_desa }}</div>
                                <div class="text-xs text-blue-700 font-bold">Kec. {{ $pj->desa->kecamatan->nama_kecamatan ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-3 whitespace-nowrap text-center">
                                @php
                                    $alasanNama = $pj->alasan_nama ?? ($pj->alasanPemberhentian->nama ?? '-');
                                    $isCuti = stripos($alasanNama, 'cuti') !== false;
                                @endphp
                                @if($pj->kategori === 'plt_kades')
                                    @if($isCuti)
                                        <span class="inline-flex items-center justify-center px-4 py-1.5 rounded-full text-[11px] font-bold uppercase bg-green-100 text-green-800 border border-green-200" style="width: 190px;">
                                            Cuti
                                        </span>
                                    @else
                                        <span class="inline-flex items-center justify-center px-4 py-1.5 rounded-full text-[11px] font-bold uppercase bg-amber-100 text-amber-800 border border-amber-200" style="width: 190px;">
                                            Pemberhentian Sementara
                                        </span>
                                    @endif
                                @else
                                    <span class="inline-flex items-center justify-center px-4 py-1.5 rounded-full text-[11px] font-bold uppercase bg-red-100 text-red-800 border border-red-200" style="width: 190px;">
                                        Pemberhentian Kades
                                    </span>
                                @endif
                                <div class="text-[11px] font-extrabold text-ink uppercase mt-1">
                                    {{ $pj->metode }}
                                </div>
                            </td>
                            <td class="px-6 py-3 whitespace-nowrap text-left">
                                @if($pj->kategori === 'plt_kades')
                                    <div class="text-sm font-bold text-ink mb-0.5">{{ $pj->nama_plt ?? '-' }}</div>
                                    <div class="text-xs text-blue-700 font-medium">Plt Kades</div>
                                @else
                                    <div class="text-sm font-bold text-ink mb-0.5">{{ $pj->nama_pns ?? '-' }}</div>
                                    <div class="text-xs text-blue-700 font-medium">Pj Kades</div>
                                    <div class="text-xs text-muted font-mono mt-0.5">NIP. {{ $pj->nip ?? '-' }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-3 whitespace-nowrap text-center">
                                @php
                                    $totalChecklist = $pj->checklists->count();
                                    $approvedChecklist = $pj->checklists->where('status_verifikasi', 'valid')->count();
                                    $percent = $totalChecklist > 0 ? round(($approvedChecklist / $totalChecklist) * 100) : 0;
                                @endphp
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
                            <td class="px-6 py-3 whitespace-nowrap text-center">
                                @if($pj->status === 'approved')
                                    <span class="inline-flex justify-center items-center px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider uppercase bg-blue-100 text-blue-800" style="width: 170px;">
                                        DISETUJUI
                                    </span>
                                @elseif($pj->status === 'diproses')
                                    <span class="inline-flex justify-center items-center px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider uppercase bg-green-100 text-green-800" style="width: 170px;">
                                        SEDANG DIPROSES
                                    </span>
                                @elseif($pj->status === 'submitted')
                                    <span class="inline-flex justify-center items-center px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider uppercase bg-yellow-100 text-yellow-800" style="width: 170px;">
                                        MENUNGGU VERIFIKASI
                                    </span>
                                @elseif($pj->status === 'rejected')
                                    <span class="inline-flex justify-center items-center px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider uppercase bg-red-100 text-red-800" style="width: 170px;">
                                        DITOLAK
                                    </span>
                                @elseif($pj->status === 'direvisi')
                                    <span class="inline-flex justify-center items-center px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider uppercase bg-red-100 text-red-800" style="width: 170px;">
                                        DIREVISI
                                    </span>
                                @else
                                    <span class="inline-flex justify-center items-center px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider uppercase bg-gray-100 text-gray-800" style="width: 170px;">
                                        {{ $pj->status }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-3 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.pjkades.show', $pj->id) }}"
                                        class="inline-flex items-center px-2 py-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-700 text-xs font-medium rounded border border-blue-200 transition-all hover:scale-105" title="Verifikasi & SK">
                                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                                    </a>
                                    <form action="{{ route('admin.pjkades.destroy', $pj->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus usulan SK Kades ini secara permanen? Semua berkas terkait akan ikut terhapus.');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-2 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-700 text-xs font-medium rounded border border-red-200 transition-all hover:scale-105" title="Hapus">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-sm text-muted">
                                Belum ada usulan SK Kades dari desa.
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
