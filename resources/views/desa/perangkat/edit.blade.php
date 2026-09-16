<x-app-layout>
    @section('title', 'Edit Perangkat Desa')

    <div class="mb-6">
        <a href="{{ route('desa.perangkat.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 hover:text-slate-900 transition-all shadow-sm group">
            <svg class="w-4 h-4 mr-2 text-slate-500 group-hover:text-slate-700 group-hover:-translate-x-1 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar
        </a>
    </div>

    <div class="max-w-3xl mx-auto">

        <div class="bg-white rounded-card shadow-sm border border-border p-8">
            <form action="{{ route('desa.perangkat.update', $perangkat) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">Nama Lengkap <span
                                class="text-danger">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama', $perangkat->nama) }}" required
                            class="w-full rounded-md border-border text-sm shadow-sm focus:border-primary focus:ring-primary">
                        @error('nama') <span class="text-xs text-danger font-medium mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">Jabatan <span
                                class="text-danger">*</span></label>
                        <input type="text" name="jabatan" value="{{ old('jabatan', $perangkat->jabatan) }}" required
                            class="w-full rounded-md border-border text-sm shadow-sm focus:border-primary focus:ring-primary">
                        @error('jabatan') <span class="text-xs text-danger font-medium mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">Nomor SK Terakhir</label>
                        <input type="text" name="no_sk_terakhir"
                            value="{{ old('no_sk_terakhir', $perangkat->no_sk_terakhir) }}"
                            class="w-full rounded-md border-border text-sm shadow-sm focus:border-primary focus:ring-primary">
                        @error('no_sk_terakhir') <span
                        class="text-xs text-danger font-medium mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">Tanggal Mulai Menjabat</label>
                        <input type="date" name="tgl_mulai_jabatan"
                            value="{{ old('tgl_mulai_jabatan', $perangkat->tgl_mulai_jabatan ? $perangkat->tgl_mulai_jabatan->format('Y-m-d') : '') }}"
                            class="w-full rounded-md border-border text-sm shadow-sm focus:border-primary focus:ring-primary">
                        @error('tgl_mulai_jabatan') <span
                        class="text-xs text-danger font-medium mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">Upload File SK Baru (Opsional)</label>
                        @if($perangkat->file_sk)
                            <div class="mb-2">
                                <a href="{{ asset('storage/' . $perangkat->file_sk) }}" target="_blank" class="text-xs text-primary font-bold hover:underline">
                                    <span class="material-symbols-outlined text-[14px] align-middle">visibility</span> Lihat File SK Saat Ini
                                </a>
                            </div>
                        @endif
                        <input type="file" name="file_sk" accept=".pdf,.jpg,.jpeg,.png"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-light">
                        <p class="text-xs text-muted mt-1">Kosongkan jika tidak ingin mengubah file SK. Format: PDF, JPG, PNG (Maks 10MB)</p>
                        @error('file_sk') <span
                        class="text-xs text-danger font-medium mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mt-8 flex justify-end">
                    <button type="submit"
                        class="px-6 py-2.5 bg-primary text-white text-sm font-bold rounded-btn hover:bg-primary-light transition-all shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>