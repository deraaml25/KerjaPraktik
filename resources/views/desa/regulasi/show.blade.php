<x-app-layout>
    @section('title', 'Detail & Revisi Regulasi')

    <div class="mb-5 flex flex-wrap items-center gap-3">
        <a href="{{ route('desa.regulasi.index') }}"
            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-full hover:bg-slate-50 hover:border-slate-400 transition-all w-fit shadow-sm">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            Kembali ke Daftar Regulasi
        </a>
    </div>

    <div class="flex flex-col lg:flex-row gap-6 h-[calc(100vh-140px)] min-h-[600px]">
        <!-- KIRI: Layar Tinjauan Dokumen -->
        <div class="w-full flex flex-col gap-0" style="width: 70%;">
            @php 
                $fileToPreview = $regulasi->status === 'disahkan' && $regulasi->file_pdf ? $regulasi->file_pdf : $regulasi->file_path;
                $ext = $fileToPreview ? strtolower(pathinfo($fileToPreview, PATHINFO_EXTENSION)) : null; 
            @endphp

            <div class="rounded-2xl border border-slate-200 overflow-hidden shadow-sm bg-white flex flex-col" style="height: 100%;">
                {{-- Header kartu --}}
                <div class="flex items-center justify-between px-4 py-3 bg-gray-50 border-b border-slate-200 flex-shrink-0">
                    <div>
                        <p class="text-sm font-medium text-ink">Draf Peraturan Desa</p>
                        <p class="text-xs text-muted mt-0.5">
                            {{ $fileToPreview ? $regulasi->judul : 'Belum ada dokumen diunggah' }}
                        </p>
                    </div>
                    @if($fileToPreview)
                        <a href="{{ asset('storage/' . $fileToPreview) }}" target="_blank"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-[#8db4e2] hover:bg-[#72a0d4] text-white text-sm font-semibold rounded-lg transition-colors flex-shrink-0 shadow-sm">
                            <span class="material-symbols-outlined text-[18px]">download</span> Unduh
                        </a>
                    @endif
                </div>

                {{-- Area preview dokumen --}}
                <div class="flex-1 overflow-y-auto bg-slate-50" style="min-height: 0;">
                    @if($fileToPreview)
                        @if($ext === 'pdf')
                            <iframe src="{{ asset('storage/' . $fileToPreview) }}"
                                class="w-full h-full border-0" style="min-height: 600px;"></iframe>
                        @elseif(in_array($ext, ['doc', 'docx']))
                            <div class="p-6 md:p-10">
                                <div id="docx-loading" class="flex flex-col items-center justify-center py-16 text-slate-400 gap-3">
                                    <svg class="animate-spin w-8 h-8 text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                                    </svg>
                                    <p class="text-sm">Memuat dokumen...</p>
                                </div>
                                <div id="docx-error" class="hidden flex-col items-center justify-center py-16 text-slate-400 gap-3">
                                    <span class="material-symbols-outlined text-5xl">description</span>
                                    <p class="text-sm">Gagal memuat pratinjau. Gunakan tombol Unduh.</p>
                                </div>
                                <div id="docx-content" class="hidden prose prose-sm max-w-none text-slate-800 leading-relaxed bg-white p-8 rounded-lg shadow-sm border border-slate-200 min-h-[800px]"></div>
                            </div>
                            <script>
                            (function () {
                                var fileUrl = '{{ asset('storage/' . $fileToPreview) }}';
                                var loading = document.getElementById('docx-loading');
                                var errorEl = document.getElementById('docx-error');
                                var contentEl = document.getElementById('docx-content');
                                function showError() {
                                    loading.classList.add('hidden');
                                    errorEl.classList.remove('hidden');
                                    errorEl.style.display = 'flex';
                                }
                                function loadScript(src, cb) {
                                    var s = document.createElement('script');
                                    s.src = src; s.onload = cb;
                                    s.onerror = function() { showError(); };
                                    document.head.appendChild(s);
                                }
                                loadScript('https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.8.0/mammoth.browser.min.js', function () {
                                    fetch(fileUrl).then(function(r) { return r.arrayBuffer(); })
                                        .then(function(buf) { return mammoth.convertToHtml({ arrayBuffer: buf }); })
                                        .then(function(result) {
                                            loading.classList.add('hidden');
                                            contentEl.innerHTML = result.value;
                                            contentEl.classList.remove('hidden');
                                        }).catch(function() { showError(); });
                                });
                            })();
                            </script>
                        @else
                            <div class="flex flex-col items-center justify-center py-20 text-slate-400 gap-3">
                                <span class="material-symbols-outlined text-6xl">description</span>
                                <p class="text-sm">Format file tidak dapat ditampilkan langsung.</p>
                                <a href="{{ asset('storage/' . $fileToPreview) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#8db4e2] hover:bg-[#72a0d4] text-white text-sm font-semibold rounded-lg transition-colors shadow-sm"><span class="material-symbols-outlined text-[18px]">download</span> Unduh</a>
                            </div>
                        @endif
                    @else
                        <div class="flex flex-col items-center justify-center py-20 text-slate-400 gap-3">
                            <span class="material-symbols-outlined text-6xl">upload_file</span>
                            <p class="text-sm">Draf belum diunggah oleh desa.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- KANAN: Panel Aksi & Status -->
        <div class="w-full flex flex-col h-full overflow-y-auto pr-2 custom-scrollbar" style="width: 30%;">
            
            <!-- Info Card (Blue) -->
            <div class="bg-[#8db4e2] text-white rounded-card shadow-sm p-4 mb-5">
                <div class="flex justify-between items-start mb-2 gap-2">
                    <div>
                        <p class="text-[10px] font-mono text-white/90 uppercase tracking-wider">{{ $regulasi->no_regulasi ?? 'DRAF' }}</p>
                        <h2 class="text-lg font-display font-bold leading-tight mt-0.5">{{ strtoupper($regulasi->desa->nama_desa ?? 'DESA') }}</h2>
                    </div>
                </div>
                <div class="text-xs border-t border-white/20 pt-2 flex flex-col gap-1.5">
                    <p><span class="text-white/90 inline-block w-20">Layanan:</span> <span class="font-medium">Evaluasi Hukum ({{ ucfirst(str_replace('_', ' ', $regulasi->tipe)) }})</span></p>
                    <p><span class="text-white/90 inline-block w-20">Tanggal:</span> <span class="font-medium">{{ $regulasi->tgl_diajukan ? $regulasi->tgl_diajukan->format('d/m/y') : '-' }}</span></p>
                </div>
            </div>

            <!-- Judul & Deskripsi Card -->
            <div class="bg-white rounded-card shadow-sm border border-border p-5 mb-5">
                <h3 class="text-xs font-bold text-ink uppercase tracking-wide mb-2">{{ $regulasi->judul }}</h3>
                @if($regulasi->deskripsi)
                    <p class="text-sm text-muted leading-relaxed whitespace-pre-wrap">{{ $regulasi->deskripsi }}</p>
                @else
                    <p class="text-sm text-muted italic">Tidak ada keterangan yang dilampirkan.</p>
                @endif
            </div>

            <!-- Panel Aksi -->
            <div class="bg-surface rounded-card border border-border shadow-sm flex flex-col mb-6 overflow-hidden flex-shrink-0">
                <div class="px-5 py-4 border-b border-border bg-gray-50 flex justify-between items-center">
                    <h3 class="font-display font-semibold text-ink">Status & Tindakan</h3>
                </div>
                
                <div class="p-5 flex flex-col gap-5">
                    @if($regulasi->status === 'disahkan')
                        <!-- Bukti Sah -->
                        <div class="bg-green-50 rounded-lg text-sm border border-green-200 p-4">
                            <div class="flex items-center gap-2 mb-2 font-bold text-green-900">
                                <span class="material-symbols-outlined">check_circle</span>
                                Selamat, Regulasi Sah!
                            </div>
                            <p class="text-xs text-green-800 mb-3">Produk hukum ini telah diregistrasi resmi oleh Dinpermasdes dan tercatat di Lembaran Desa.</p>
                            <div class="bg-white p-2 rounded text-xs text-ink font-mono font-bold text-center border border-green-200">
                                {{ $regulasi->no_regulasi }}
                            </div>
                        </div>
                    @elseif($regulasi->status === 'perlu_revisi')
                        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                            <div class="bg-rose-50 border-b border-rose-100 p-5 flex flex-col items-center text-center">
                                <div class="w-12 h-12 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mb-3 shadow-sm border border-rose-200">
                                    <span class="material-symbols-outlined text-[24px]">assignment_return</span>
                                </div>
                                <h4 class="font-display font-bold text-rose-900 text-sm">Butuh Perbaikan</h4>
                            </div>

                            <div class="p-5 border-b border-slate-100">
                                <div class="mb-4">
                                    <span class="text-[10px] text-slate-500 block mb-1.5 font-bold uppercase tracking-wider flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">comment</span> Catatan</span>
                                    <div class="bg-slate-50 p-3 rounded-lg text-xs text-slate-700 border border-slate-200 whitespace-pre-wrap leading-relaxed">{{ $regulasi->catatan_revisi }}</div>
                                </div>

                                @if($regulasi->file_catatan_dinas)
                                    <div>
                                        <span class="text-[10px] text-slate-500 block mb-1.5 font-bold uppercase tracking-wider flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">edit_document</span> Coretan Dinas</span>
                                        <a href="{{ asset('storage/' . $regulasi->file_catatan_dinas) }}" target="_blank"
                                            class="inline-flex items-center gap-2 px-3 py-1.5 bg-[#8db4e2] hover:bg-[#72a0d4] text-white text-xs font-semibold rounded-md transition-colors shadow-sm">
                                            <span class="material-symbols-outlined text-[16px]">download</span> Unduh
                                        </a>
                                    </div>
                                @endif
                            </div>

                            <form action="{{ route('desa.regulasi.kirim-revisi', $regulasi) }}" method="POST" enctype="multipart/form-data" class="p-5 bg-slate-50">
                                @csrf
                                <h4 class="text-xs font-bold text-slate-800 mb-3 flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">upload</span> Unggah Perbaikan</h4>
                                
                                @if($errors->any())
                                    <div class="mb-3 p-2 rounded bg-rose-50 border border-rose-200 text-rose-800 text-[10px]">
                                        <ul class="list-disc list-inside">
                                            @foreach($errors->all() as $e)
                                                <li>{{ $e }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="mb-4">
                                    <label for="file_revisi" class="block text-[10px] font-semibold text-slate-600 mb-1.5">Draf Hasil Perbaikan (.doc/.docx) <span class="text-rose-500">*</span></label>
                                    <input type="file" name="file_revisi" id="file_revisi" 
                                        class="block w-full text-[11px] text-slate-500 
                                            file:mr-3 file:py-2 file:px-3
                                            file:rounded-md file:border-0 
                                            file:text-[11px] file:font-semibold 
                                            file:bg-white file:text-slate-700 file:border file:border-slate-300
                                            hover:file:bg-slate-50 
                                            cursor-pointer border border-slate-200 rounded-lg bg-white
                                            focus:ring-2 focus:ring-primary focus:outline-none" 
                                        accept=".doc,.docx" required>
                                </div>
                                <button type="submit" class="w-full inline-flex justify-center items-center gap-2 px-4 py-2.5 bg-primary text-white font-bold rounded-lg hover:bg-primary-light transition-colors text-xs shadow-sm">
                                    <span class="material-symbols-outlined text-[16px]">send</span>
                                    Kirim Perbaikan
                                </button>
                            </form>
                        </div>
                    @elseif($regulasi->status === 'evaluasi_lanjutan')
                        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                            <div class="bg-amber-50 border-b border-amber-100 p-5 flex flex-col items-center text-center">
                                <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mb-3 shadow-sm border border-amber-200">
                                    <span class="material-symbols-outlined text-[24px]">pending_actions</span>
                                </div>
                                <h4 class="font-display font-bold text-amber-900 text-sm">Evaluasi Lanjutan</h4>
                                <p class="text-[11px] text-amber-700 mt-1.5 leading-relaxed">Dokumen perbaikan telah dikirim. Menunggu persetujuan Admin.</p>
                            </div>
                        </div>
                    @elseif($regulasi->status === 'disetujui')
                        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                            <div class="bg-emerald-50 border-b border-emerald-100 p-5 flex flex-col items-center text-center">
                                <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mb-3 shadow-sm border border-emerald-200">
                                    <span class="material-symbols-outlined text-[24px]">task_alt</span>
                                </div>
                                <h4 class="font-display font-bold text-emerald-900 text-sm">Draf Disetujui</h4>
                                <p class="text-[11px] text-emerald-700 mt-1.5 leading-relaxed">Unggah file dokumen produk desa yang sudah disahkan</p>
                            </div>
                            
                            <form action="{{ route('desa.regulasi.sahkan', $regulasi) }}" method="POST" enctype="multipart/form-data" class="p-5">
                                @csrf
                                <div class="mb-5">
                                    <label for="file_final" class="block text-xs font-semibold text-slate-700 mb-2">Dokumen Final <span class="text-red-500">*</span></label>
                                    <input type="file" name="file_final" id="file_final" 
                                        class="block w-full text-[11px] text-slate-500 
                                            file:mr-3 file:py-2 file:px-3
                                            file:rounded-md file:border-0 
                                            file:text-[11px] file:font-semibold 
                                            file:bg-slate-100 file:text-slate-700 
                                            hover:file:bg-slate-200 
                                            cursor-pointer border border-slate-200 rounded-lg bg-slate-50
                                            focus:ring-2 focus:ring-emerald-500 focus:outline-none" 
                                        accept=".pdf" required>
                                </div>
                                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin mengesahkan dan menerbitkan regulasi ini secara definitif?')" 
                                    class="w-full inline-flex justify-center items-center gap-2 px-4 py-2.5 font-bold rounded-lg transition-colors text-xs shadow-sm bg-emerald-600 hover:bg-emerald-700 text-white">
                                    <span class="material-symbols-outlined text-[16px]">verified</span>
                                    Sahkan Regulasi
                                </button>
                            </form>
                        </div>
                    @elseif($regulasi->status === 'menunggu_evaluasi')
                        <div class="bg-gray-50 rounded-lg border border-gray-200 p-5 text-center text-muted">
                            <svg class="w-10 h-10 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h3 class="text-sm font-semibold text-ink line-clamp-2">Sedang dievaluasi oleh Dinpermasdes</h3>
                        </div>
                    @endif
                </div>
                
            </div>
        </div>
    </div>

    @push('scripts')
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
    </style>
    @endpush
</x-app-layout>