<x-app-layout>
    @section('title', 'Draft Regulasi')
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 transition-shadow duration-300 hover:shadow-md mt-4">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Daftar Pengajuan Regulasi Produk Hukum Desa</h3>
            </div>
            <a href="{{ route('desa.regulasi.create') }}" class="bg-[#0A1A3A] text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-900 transition-all hover:-translate-y-0.5 hover:shadow-lg active:scale-95 flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Ajukan Regulasi Baru
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200">

                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-bold text-ink uppercase tracking-wider">No. Regulasi</th>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Judul /
                            Tipe</th>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Tanggal
                            Diajukan</th>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Dokumen</th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-bold text-ink tracking-wider uppercase">Status
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($regulasis as $reg)
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-ink font-medium">
                                {{ $reg->no_regulasi ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="text-sm font-medium text-ink font-display">{{ $reg->judul }}</div>
                                <div class="text-xs font-bold text-blue-700 mt-1.5 capitalize">{{ $reg->tipe }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-muted">
                                {{ $reg->tgl_diajukan ? $reg->tgl_diajukan->format('d/m/y') : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex flex-col items-center gap-1.5">
                                    @if($reg->file_path)
                                        <a href="{{ asset('storage/' . $reg->file_path) }}" target="_blank"
                                            class="text-blue-600 font-medium text-xs hover:underline flex items-center justify-center gap-1">
                                            <span class="material-symbols-outlined text-[14px]">description</span> Draf
                                        </a>
                                    @endif
                                    @if($reg->file_pdf)
                                        <a href="{{ asset('storage/' . $reg->file_pdf) }}" target="_blank"
                                            class="text-red-600 font-medium text-xs hover:underline flex items-center justify-center gap-1">
                                            <span class="material-symbols-outlined text-[14px]">picture_as_pdf</span> Final PDF
                                        </a>
                                    @endif
                                    @if(!$reg->file_path && !$reg->file_pdf)
                                        <span class="text-xs text-slate-400 italic">Belum ada</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($reg->status === 'disahkan')
                                    <span
                                        class="inline-flex items-center justify-center px-3 py-1 rounded-full text-[11px] font-bold uppercase bg-green-100 text-green-800" style="width: 180px;">DISAHKAN</span>
                                @elseif($reg->status === 'perlu_revisi')
                                    <span
                                        class="inline-flex items-center justify-center px-3 py-1 rounded-full text-[11px] font-bold uppercase bg-red-100 text-red-800" style="width: 180px;">PERLU REVISI</span>
                                @elseif($reg->status === 'disetujui')
                                    <span
                                        class="inline-flex items-center justify-center px-3 py-1 rounded-full text-[11px] font-bold uppercase bg-emerald-100 text-emerald-800" style="width: 180px;">SIAP DISAHKAN</span>
                                @else
                                    <span
                                        class="inline-flex items-center justify-center px-3 py-1 rounded-full text-[11px] font-bold uppercase bg-yellow-100 text-yellow-800" style="width: 180px;">MENUNGGU VERIFIKASI</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('desa.regulasi.show', $reg) }}"
                                        class="inline-flex items-center px-2 py-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-700 text-xs font-medium rounded border border-blue-200 transition-all hover:scale-105" title="Tinjau">
                                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                                    </a>
                                    <form action="{{ route('desa.regulasi.destroy', $reg->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data regulasi ini secara permanen?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-2 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-700 text-xs font-medium rounded-full border border-red-200 transition-all hover:scale-105" title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-0">
                                <x-empty-state
                                    icon="<path stroke-linecap='round' stroke-linejoin='round' d='M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z' />"
                                    title="Regulasi Kosong"
                                    message="Belum ada usulan produk hukum yang diajukan oleh desa Anda." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($regulasis->hasPages())
            <div class="px-6 py-4 border-t border-border">
                {{ $regulasis->links() }}
            </div>
        @endif
    </div>
</x-app-layout>