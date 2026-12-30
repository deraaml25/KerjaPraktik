<x-app-layout>
    @section('title', 'Rencana P3D')


    @if(session('success'))
        <div class="p-4 bg-green-50 text-green-800 rounded-lg border border-green-200 text-sm mb-6 font-medium">
            {{ session('success') }}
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
                <h3 class="text-lg font-bold text-slate-900">Daftar Pengajuan Rencana P3D</h3>
            </div>
            <a href="{{ route('desa.rencana-p3d.create') }}" class="bg-[#0A1A3A] text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-900 transition-all hover:-translate-y-0.5 hover:shadow-lg active:scale-95 flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Input Data P3D Baru
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Tahun / Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-ink uppercase tracking-wider">Formasi Kosong</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-ink uppercase tracking-wider">Jabatan yang Kosong</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-ink uppercase tracking-wider">Rencana Pelaksanaan</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-ink uppercase tracking-wider">Rencana Anggaran</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-ink uppercase tracking-wider">Kondisi / Keterangan</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-ink uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-ink uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-border">
                    @forelse ($rencana as $item)
                        <tr class="hover:bg-gray-50/50">
                            <td class="px-6 py-2 whitespace-nowrap text-center">
                                <div class="text-sm font-semibold text-ink font-mono text-center">Tahun {{ $item->tahun ?? '-' }}</div>
                                <div class="text-xs text-muted mt-0.5 text-center">{{ $item->created_at->format('d/m/y') }}</div>
                            </td>
                            <td class="px-6 py-2 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-800 border border-rose-100">
                                    {{ $item->jumlah_formasi_kosong }} Formasi
                                </span>
                            </td>
                            <td class="px-6 py-2">
                                <div class="text-sm text-ink max-w-[200px] truncate" title="{{ $item->jabatan_kosong }}">
                                    {{ $item->jabatan_kosong }}
                                </div>
                            </td>
                            <td class="px-6 py-2 whitespace-nowrap text-center">
                                <div class="text-sm text-ink font-medium text-center">
                                    {{ $item->rencana_pelaksanaan_mulai ? $item->rencana_pelaksanaan_mulai->format('d/m/y') : '-' }}
                                    @if($item->rencana_pelaksanaan_selesai)
                                        s/d {{ $item->rencana_pelaksanaan_selesai->format('d/m/y') }}
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-2 whitespace-nowrap">
                                <div class="text-sm font-bold text-ink">
                                    Rp {{ number_format($item->rencana_anggaran, 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-6 py-2">
                                <div class="text-sm text-muted max-w-[200px] truncate" title="{{ $item->keterangan }}">
                                    {{ $item->keterangan ?? '-' }}
                                </div>
                            </td>
                            <td class="px-6 py-2 whitespace-nowrap">
                                @if($item->status === 'disetujui')
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-[11px] font-bold uppercase bg-blue-100 text-blue-800">
                                        Disetujui
                                    </span>
                                @elseif($item->status === 'dikirim')
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-[11px] font-bold uppercase bg-green-100 text-green-800">
                                        Diproses
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-[11px] font-bold uppercase bg-red-100 text-red-800">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-2 whitespace-nowrap text-center text-sm font-medium">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('desa.rencana-p3d.edit', $item->id) }}"
                                        class="inline-flex items-center px-2 py-1.5 bg-yellow-50 text-yellow-700 hover:bg-yellow-100 hover:text-yellow-800 text-xs font-medium rounded border border-yellow-200 transition-all hover:scale-105" title="Ubah">
                                        <span class="material-symbols-outlined text-[16px]">edit</span>
                                    </a>
                                    <form action="{{ route('desa.rencana-p3d.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data rencana P3D ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center px-2 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-700 text-xs font-medium rounded border border-red-200 transition-all hover:scale-105" title="Hapus">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-muted">
                                <div class="flex flex-col items-center justify-center">
                                    <span class="material-symbols-outlined text-[48px] text-gray-300 mb-2">assignment_late</span>
                                    <p class="font-medium text-sm">Belum ada data Rencana P3D.</p>
                                    <p class="text-xs text-slate-400 mt-1">Klik tombol 'Input Data P3D Baru' untuk mulai menambahkan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($rencana->hasPages())
            <div class="px-6 py-4 border-t border-border">
                {{ $rencana->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
