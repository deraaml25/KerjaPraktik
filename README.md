# SiPerangkat — Sistem Informasi Perangkat Desa

**SiPerangkat** adalah aplikasi web terintegrasi untuk pengelolaan administrasi perangkat desa, Badan Permusyawaratan Desa (BPD), regulasi desa, pembinaan/bimtek, serta layanan rekomendasi dan penerbitan SK di lingkungan **Pemerintah Kabupaten Banyumas**.

---

## Peran Pengguna (Role)

Aplikasi ini membagi akses menjadi dua peran utama:

1. **Administrator (`super_admin`)**
   - Mengelola verifikasi ajuan dari desa (e-Rekomendasi, SK Pj Kades, BPD, Perangkat Desa, dan Draft Regulasi).
   - Mengelola informasi/berita pembinaan serta menanggapi pengajuan pembinaan dari desa.
   - Mengelola arsip dokumen, Drive bersama, data master (Kecamatan/Desa), serta akun operator desa.
   - Memantau statistik keseluruhan melalui Dashboard Admin.

2. **Operator Desa (`desa`)**
   - Mengajukan layanan administrasi desa (e-Rekomendasi, SK Pj Kades, Rencana P3D, Draft Regulasi, dan Pembinaan).
   - Mengelola data Kepala Desa, Perangkat Desa, dan anggota BPD di wilayah desanya.
   - Mengunduh dokumen arsip dan memantau status progres ajuan secara real-time.

---

## Fitur & Modul Utama

- **Dashboard**: Ringkasan statistik ajuan, status verifikasi, dan informasi terkini sesuai peran pengguna.
- **e-Regulasi (Draft Regulasi)**: Pengajuan rancangan regulasi desa oleh operator desa, peninjauan, pengembalian untuk revisi, hingga persetujuan oleh admin.
- **Pembinaan & Informasi Bimtek**: Publikasi berita/informasi pembinaan oleh admin serta fitur pengajuan permohonan pembinaan dari desa beserta balasannya.
- **e-Rekomendasi**: Alur pengajuan rekomendasi perangkat desa, verifikasi checklist berkas, pembaruan milestone/disposisi, hingga pengarsipan dan unduh dokumen rekomendasi.
- **SK Kades (Pj Kades)**: Pengelolaan ajuan Penjabat Kepala Desa, cetak syarat, verifikasi dokumen (satuan maupun massal), disposisi, hingga penerbitan SK.
- **Rencana P3D**: Pengelolaan data rencana P3D, pembaruan status, serta ekspor data ke format CSV.
- **Drive & Arsip Dokumen**: Penyimpanan, pengunggahan, pengunduhan (termasuk unduh massal ZIP), dan pengelolaan dokumen bersama.
- **Data Kepala & Perangkat Desa**: Pendataan, pembaruan, dan verifikasi data Kepala Desa serta Perangkat Desa.
- **Data & Ajuan BPD**: Pengelolaan dan verifikasi data keanggotaan serta ajuan terkait Badan Permusyawaratan Desa (BPD).
- **Manajemen Akun & Data Master**: Pengelolaan akun operator desa serta data master wilayah (kecamatan dan desa) oleh administrator.

---

## Teknologi yang Digunakan

- **Backend**: PHP `^8.3`, Laravel Framework `^13.8`
- **Autentikasi**: Laravel Breeze
- **Audit / Activity Log**: `spatie/laravel-activitylog`
- **Frontend**: Blade Templates, Tailwind CSS, Vite
- **Database**: MySQL / MariaDB (mendukung SQLite untuk pengembangan lokal)

---

## Persyaratan Sistem

- PHP >= 8.3
- Composer
- Node.js & NPM
- MySQL / MariaDB

---

## Instalasi

1. **Clone repositori dan masuk ke folder proyek:**
   ```bash
   git clone https://github.com/deraaml25/KerjaPraktik.git
   cd sidmini
   ```

2. **Install dependensi PHP dan JavaScript:**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Salin file konfigurasi `.env` dan buat application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database:**
   Sesuaikan pengaturan koneksi database (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) dan `APP_URL` di file `.env`.

5. **Jalankan migrasi dan seeder:**
   ```bash
   php artisan migrate --seed
   ```

6. **Buat symlink storage:**
   ```bash
   php artisan storage:link
   ```

7. **Jalankan server pengembangan:**
   ```bash
   php artisan serve
   ```
   Atau gunakan script bawaan Composer untuk menjalankan server, queue listener, dan Vite secara bersamaan:
   ```bash
   composer run dev
   ```

---

## Struktur Direktori Penting

- `app/Http/Controllers/Admin/` — Controller untuk seluruh modul Administrator (`super_admin`).
- `app/Http/Controllers/Desa/` — Controller untuk seluruh modul Operator Desa (`desa`).
- `app/Models/` — Model Eloquent untuk entitas desa, perangkat, BPD, regulasi, ajuan, pembinaan, dan arsip.
- `database/migrations/` & `database/seeders/` — Skema basis data dan data awal (seeder).
- `resources/views/` — Tampilan Blade yang dipisahkan berdasarkan peran (`admin/`, `desa/`, `layouts/`, `components/`).
- `routes/web.php` — Definisi seluruh rute aplikasi beserta middleware peran.
