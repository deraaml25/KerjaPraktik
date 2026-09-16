# Flowchart Fitur Admin

Berikut adalah *source code* Mermaid untuk flowchart setiap fitur di halaman Admin, mengadaptasi dari contoh struktur gambar yang diberikan (CRUD: Tambah/Edit, Toggle/Ubah Status, Hapus). Anda dapat menyalin kode Mermaid di bawah ini dan menempelkannya di Markdown editor atau website [Mermaid Live Editor](https://mermaid.live).

## 1. Fitur Ajuan (Data Ajuan)
```mermaid
graph TD
    A([Mulai]) --> B[Halaman Data Ajuan]
    B --> C{Pilih aksi}
    
    C -->|Tambah/Edit| D[Tambah/Edit Ajuan]
    D --> E[Tampilan Form Ajuan]
    E --> F[/Input Data Ajuan/]
    F --> G{Validasi input?}
    G -->|Tidak| D
    G -->|Ya| H[Simpan ke database]
    
    C -->|Ubah Status| I[Ubah Status Ajuan]
    I --> J[/Klik tombol ubah status/]
    J --> K[Update status ajuan]
    K --> H
    
    C -->|Hapus| L[Hapus Ajuan]
    L --> M[/Klik tombol hapus/]
    M --> N{Konfirmasi hapus?}
    N -->|Tidak| B
    N -->|Ya| O[Data terhapus]
    O --> H
    
    H --> B
    H --> P([Selesai])
```

## 2. Fitur Akun Desa
```mermaid
graph TD
    A([Mulai]) --> B[Halaman Data Akun Desa]
    B --> C{Pilih aksi}
    
    C -->|Tambah/Edit| D[Tambah/Edit Akun]
    D --> E[Tampilan Form Akun]
    E --> F[/Input Username, Password, dll/]
    F --> G{Validasi input?}
    G -->|Tidak| D
    G -->|Ya| H[Simpan ke database]
    
    C -->|Ubah Status| I[Ubah Status Akun]
    I --> J[/Klik tombol Aktif/Nonaktif/]
    J --> K[Ubah status aktif <--> nonaktif]
    K --> H
    
    C -->|Hapus| L[Hapus Akun]
    L --> M[/Klik tombol hapus/]
    M --> N{Konfirmasi hapus?}
    N -->|Tidak| B
    N -->|Ya| O[Data terhapus]
    O --> H
    
    H --> B
    H --> P([Selesai])
```

## 3. Fitur Bimtek / Informasi
```mermaid
graph TD
    A([Mulai]) --> B[Halaman Data Bimtek & Informasi]
    B --> C{Pilih aksi}
    
    C -->|Tambah/Edit| D[Tambah/Edit Informasi]
    D --> E[Tampilan Form Informasi]
    E --> F[/Input Judul, Deskripsi, dll/]
    F --> G{Validasi input?}
    G -->|Tidak| D
    G -->|Ya| H[Simpan ke database]
    
    C -->|Ubah Status| I[Ubah Status Publikasi]
    I --> J[/Klik tombol Publish/Draft/]
    J --> K[Ubah status publikasi]
    K --> H
    
    C -->|Hapus| L[Hapus Informasi]
    L --> M[/Klik tombol hapus/]
    M --> N{Konfirmasi hapus?}
    N -->|Tidak| B
    N -->|Ya| O[Data terhapus]
    O --> H
    
    H --> B
    H --> P([Selesai])
```

## 4. Fitur BPD (Data BPD)
```mermaid
graph TD
    A([Mulai]) --> B[Halaman Data BPD]
    B --> C{Pilih aksi}
    
    C -->|Tambah/Edit| D[Tambah/Edit Anggota BPD]
    D --> E[Tampilan Form BPD]
    E --> F[/Input Nama, Jabatan, dll/]
    F --> G{Validasi input?}
    G -->|Tidak| D
    G -->|Ya| H[Simpan ke database]
    
    C -->|Ubah Status| I[Ubah Status Anggota]
    I --> J[/Klik tombol status/]
    J --> K[Update status anggota]
    K --> H
    
    C -->|Hapus| L[Hapus Anggota BPD]
    L --> M[/Klik tombol hapus/]
    M --> N{Konfirmasi hapus?}
    N -->|Tidak| B
    N -->|Ya| O[Data terhapus]
    O --> H
    
    H --> B
    H --> P([Selesai])
```

## 5. Fitur Perangkat (Data Perangkat Desa)
```mermaid
graph TD
    A([Mulai]) --> B[Halaman Data Perangkat Desa]
    B --> C{Pilih aksi}
    
    C -->|Tambah/Edit| D[Tambah/Edit Perangkat]
    D --> E[Tampilan Form Perangkat]
    E --> F[/Input Nama, Jabatan, NIK, dll/]
    F --> G{Validasi input?}
    G -->|Tidak| D
    G -->|Ya| H[Simpan ke database]
    
    C -->|Ubah Status| I[Ubah Status Perangkat]
    I --> J[/Klik tombol status/]
    J --> K[Update status perangkat]
    K --> H
    
    C -->|Hapus| L[Hapus Perangkat]
    L --> M[/Klik tombol hapus/]
    M --> N{Konfirmasi hapus?}
    N -->|Tidak| B
    N -->|Ya| O[Data terhapus]
    O --> H
    
    H --> B
    H --> P([Selesai])
```

## 6. Fitur Verifikasi (Perangkat / BPD / dll)
*(Flowchart untuk proses verifikasi dari pihak Admin)*
```mermaid
graph TD
    A([Mulai]) --> B[Halaman Data Verifikasi]
    B --> C{Pilih aksi}
    
    C -->|Lihat Detail| D[Detail Ajuan / Data]
    D --> E[Tampilan Dokumen & Formulir]
    E --> F{Dokumen Lengkap?}
    F -->|Tidak| G[/Klik Tolak / Revisi/]
    F -->|Ya| H[/Klik Setujui / Verifikasi/]
    
    G --> I[Update status menjadi Ditolak/Revisi]
    H --> J[Update status menjadi Disetujui]
    
    I --> K[Simpan ke database]
    J --> K
    
    C -->|Hapus| L[Hapus Data]
    L --> M[/Klik tombol hapus/]
    M --> N{Konfirmasi hapus?}
    N -->|Tidak| B
    N -->|Ya| O[Data terhapus]
    O --> K
    
    K --> B
    K --> P([Selesai])
```

## 7. Fitur Regulasi
```mermaid
graph TD
    A([Mulai]) --> B[Halaman Data Regulasi]
    B --> C{Pilih aksi}
    
    C -->|Tambah/Edit| D[Tambah/Edit Regulasi]
    D --> E[Tampilan Form Regulasi]
    E --> F[/Input Judul, File Dokumen, dll/]
    F --> G{Validasi input?}
    G -->|Tidak| D
    G -->|Ya| H[Simpan ke database]
    
    C -->|Ubah Status| I[Ubah Status Regulasi]
    I --> J[/Klik tombol status/]
    J --> K[Update status regulasi]
    K --> H
    
    C -->|Hapus| L[Hapus Regulasi]
    L --> M[/Klik tombol hapus/]
    M --> N{Konfirmasi hapus?}
    N -->|Tidak| B
    N -->|Ya| O[Data terhapus]
    O --> H
    
    H --> B
    H --> P([Selesai])
```

## 8. Fitur Arsip (Arsip Rekomendasi / Data)
```mermaid
graph TD
    A([Mulai]) --> B[Halaman Data Arsip]
    B --> C{Pilih aksi}
    
    C -->|Tambah/Edit| D[Tambah/Edit Arsip]
    D --> E[Tampilan Form Arsip]
    E --> F[/Input Nama Dokumen, File, dll/]
    F --> G{Validasi input?}
    G -->|Tidak| D
    G -->|Ya| H[Simpan ke database]
    
    C -->|Download| I[Unduh Dokumen Arsip]
    I --> J[/Klik tombol download/]
    J --> K[Proses unduh file]
    
    C -->|Hapus| L[Hapus Arsip]
    L --> M[/Klik tombol hapus/]
    M --> N{Konfirmasi hapus?}
    N -->|Tidak| B
    N -->|Ya| O[Data terhapus]
    O --> H
    
    H --> B
    K --> P([Selesai])
    H --> P
```
