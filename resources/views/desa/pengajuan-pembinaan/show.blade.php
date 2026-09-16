<x-app-layout>
    @section('title', 'Detail Pengajuan Pembinaan')

    <div class="mb-5 flex flex-wrap items-center gap-3">
        <a href="{{ route('desa.pengajuan-pembinaan.index') }}"
            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-full hover:bg-slate-50 hover:border-slate-400 transition-all w-fit shadow-sm">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            Kembali ke Halaman Pembinaan
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kiri: Dokumen -->
        <div class="lg:col-span-7 space-y-5">
            <div class="bg-white rounded-card shadow-sm border border-border overflow-hidden">
                <h3 class="text-md font-display font-bold text-ink px-6 py-4 border-b border-border flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-primary">attach_file</span>
                    Dokumen Persyaratan
                </h3>

                {{-- Surat Permohonan Narasumber --}}
                <div class="border-b border-border">
                    <div class="px-6 py-3 bg-gray-50 flex items-center justify-between">
                        <p class="text-sm font-medium text-ink">Surat Permohonan Narasumber</p>
                        @if($pengajuanPembinaan->file_surat_permohonan)
                            <a href="{{ asset('storage/' . $pengajuanPembinaan->file_surat_permohonan) }}" target="_blank"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary text-white text-xs font-medium rounded-btn hover:bg-primary-light transition-colors flex-shrink-0">
                                <span class="material-symbols-outlined text-[14px]">visibility</span>
                                Lihat
                            </a>
                        @else
                            <span class="text-xs text-muted italic">Tidak dilampirkan</span>
                        @endif
                    </div>
                    @if($pengajuanPembinaan->file_surat_permohonan)
                        @php $ext1 = strtolower(pathinfo($pengajuanPembinaan->file_surat_permohonan, PATHINFO_EXTENSION)); @endphp
                        @if($ext1 === 'pdf')
                            <iframe src="{{ asset('storage/' . $pengajuanPembinaan->file_surat_permohonan) }}"
                                class="w-full border-0" style="height: 480px;"></iframe>
                        @elseif(in_array($ext1, ['doc', 'docx']))
                            <div class="p-4 bg-white" style="min-height: 200px;">
                                <div id="doc-loading-1" class="flex items-center gap-2 text-slate-400 text-sm py-4">
                                    <svg class="animate-spin w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg>
                                    Memuat dokumen...
                                </div>
                                <div id="doc-content-1" class="hidden prose prose-sm max-w-none text-slate-800 leading-relaxed"></div>
                                <div id="doc-error-1" class="hidden text-xs text-slate-400 italic py-2">Gagal memuat pratinjau. Gunakan tombol Lihat.</div>
                            </div>
                        @endif
                    @endif
                </div>

                {{-- Surat Undangan --}}
                <div>
                    <div class="px-6 py-3 bg-gray-50 flex items-center justify-between">
                        <p class="text-sm font-medium text-ink">Surat Undangan</p>
                        @if($pengajuanPembinaan->file_undangan)
                            <a href="{{ asset('storage/' . $pengajuanPembinaan->file_undangan) }}" target="_blank"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary text-white text-xs font-medium rounded-btn hover:bg-primary-light transition-colors flex-shrink-0">
                                <span class="material-symbols-outlined text-[14px]">visibility</span>
                                Lihat
                            </a>
                        @else
                            <span class="text-xs text-muted italic">Tidak dilampirkan</span>
                        @endif
                    </div>
                    @if($pengajuanPembinaan->file_undangan)
                        @php $ext2 = strtolower(pathinfo($pengajuanPembinaan->file_undangan, PATHINFO_EXTENSION)); @endphp
                        @if($ext2 === 'pdf')
                            <iframe src="{{ asset('storage/' . $pengajuanPembinaan->file_undangan) }}"
                                class="w-full border-0" style="height: 480px;"></iframe>
                        @elseif(in_array($ext2, ['doc', 'docx']))
                            <div class="p-4 bg-white" style="min-height: 200px;">
                                <div id="doc-loading-2" class="flex items-center gap-2 text-slate-400 text-sm py-4">
                                    <svg class="animate-spin w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg>
                                    Memuat dokumen...
                                </div>
                                <div id="doc-content-2" class="hidden prose prose-sm max-w-none text-slate-800 leading-relaxed"></div>
                                <div id="doc-error-2" class="hidden text-xs text-slate-400 italic py-2">Gagal memuat pratinjau. Gunakan tombol Lihat.</div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        <!-- Kanan: Info + Balasan -->
        <div class="lg:col-span-5 space-y-5">
            <!-- Status Card -->
            <div class="bg-primary text-white rounded-card shadow-sm p-5">
                <div class="flex justify-between items-start mb-2 gap-2">
                    <div>
                        <p class="text-[10px] font-mono text-blue-200 uppercase tracking-wider">{{ $pengajuanPembinaan->created_at->format('d/m/y, H:i') }}</p>
                        <h2 class="text-lg font-display font-bold leading-tight mt-0.5">{{ $pengajuanPembinaan->judul_kegiatan }}</h2>
                    </div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] leading-none font-bold uppercase tracking-wider {{ $pengajuanPembinaan->status_color }} flex-shrink-0 shadow-sm border border-white/20">
                        {{ $pengajuanPembinaan->status_label }}
                    </span>
                </div>
                <div class="text-xs border-t border-white/20 pt-2 flex flex-col gap-1">
                    <p><span class="text-blue-200 inline-block w-28">Rencana Tanggal:</span> <span class="font-medium">{{ $pengajuanPembinaan->tanggal_diajukan->format('d F Y') }}</span></p>
                    @if($pengajuanPembinaan->deskripsi)
                        <p class="text-blue-100 mt-2 leading-relaxed">{{ $pengajuanPembinaan->deskripsi }}</p>
                    @endif
                </div>
            </div>

            <!-- Balasan Dinpermasdes -->
            @if($pengajuanPembinaan->catatan_admin)
                <div class="bg-blue-50 rounded-card border border-blue-200 p-5">
                    <h3 class="text-sm font-display font-bold text-blue-800 mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                        </svg>
                        Balasan dari Dinpermasdes
                        @if($pengajuanPembinaan->dibalas_at)
                            <span class="text-xs font-normal text-blue-500">({{ $pengajuanPembinaan->dibalas_at->format('d/m/y, H:i') }})</span>
                        @endif
                    </h3>
                    <p class="text-sm text-blue-900 leading-relaxed">{{ $pengajuanPembinaan->catatan_admin }}</p>
                </div>
            @else
                <div class="bg-yellow-50 rounded-card border border-yellow-200 p-5 flex items-center gap-3">
                    <svg class="w-5 h-5 text-yellow-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-sm text-yellow-800">Pengajuan masih menunggu balasan dari Dinpermasdes. Kami akan segera memberikan konfirmasi.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
