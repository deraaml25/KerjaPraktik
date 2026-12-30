# SiPerangkat — Sistem Informasi Perangkat Desa

Aplikasi web untuk pengelolaan administrasi perangkat desa, BPD, regulasi desa, pembinaan, dan e-rekomendasi di lingkungan Pemerintah Kabupaten Banyumas.

## Fitur Utama

- **Dashboard**: Ringkasan data dan statistik ajuan.
- **Draft Regulasi**: Pengajuan, peninjauan, dan persetujuan rancangan regulasi desa.
- **Pembinaan**: Publikasi berita/informasi pembinaan serta pengajuan pembinaan dari desa.
- **e-Rekomendasi**: Pengajuan, verifikasi berkas, disposisi, dan arsip rekomendasi perangkat desa.
- **SK Kades (Pj Kades)**: Pengelolaan ajuan, verifikasi dokumen, dan penerbitan SK Penjabat Kepala Desa.
- **Rencana P3D**: Pengelolaan dan ekspor data rencana P3D.
- **Arsip Dokumen**: Penyimpanan dan pengelolaan dokumen bersama.
- **Data Kepala & Perangkat Desa / Data BPD / Ajuan BPD**: Pengelolaan dan verifikasi data perangkat desa serta BPD.
- **Manajemen Akun**: Pengelolaan akun operator desa oleh administrator.

## Persyaratan Sistem

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL / MariaDB

## Instalasi

1. Clone repositori dan masuk ke folder proyek:
   ```bash
   git clone https://github.com/deraaml25/KerjaPraktik.git
   cd sidmini
   ```

2. Install dependensi PHP dan JavaScript:
   ```bash
   composer install
   npm install && npm run build
   ```

3. Salin file konfigurasi `.env` dan buat application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Sesuaikan konfigurasi database dan `APP_URL` di `.env`, lalu jalankan migrasi dan seeder:
   ```bash
   php artisan migrate --seed
   ```

5. Buat symlink storage:
   ```bash
   php artisan storage:link
   ```

6. Jalankan server pengembangan:
   ```bash
   php artisan serve
   ```
