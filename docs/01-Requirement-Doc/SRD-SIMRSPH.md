---
tags: [dokumentasi, requirement, srd, srs, rshp, simrs-hewan]
aliases: ["SRD SIMRSPH", "SRS SIMRSPH"]
fase: 01-Requirement
---

# Software Requirement Document (SRD) — SIMRSPH (Sistem Informasi Manajemen RSHP UNAIR)

> **Parent Document:** [README Proyek](../../README.md)
> **Dokumen Terkait:** [PRD](PRD-SIMRSPH.md) • [BRD](BRD-SIMRSPH.md) • [Tech Spec](../02-Specification-Doc/TECH_SPEC-SIMRSPH.md) • [UI/UX Spec](../02-Specification-Doc/UIUX_SPEC-SIMRSPH.md)

---

## 1. Informasi Dokumen

| Field | Keterangan |
| :--- | :--- |
| **Nama Dokumen** | Software Requirement Document (SRD) |
| **Nama Proyek** | SIMRSPH — Sistem Informasi Manajemen RSHP UNAIR |
| **Versi** | 1.0.0 |
| **Status** | Draft |
| **Penulis** | Fachriditya |
| **Reviewer** | Dosen Pengampu PWBF |
| **Tanggal** | 2025-12-20 |
| **Referensi PRD** | [PRD versi 1.1](PRD-SIMRSPH.md) |

### Riwayat Revisi

| Versi | Tanggal | Perubahan | Alasan |
| :--- | :--- | :--- | :--- |
| 1.0.0 | 2025-12-20 | Versi awal | Baseline kebutuhan berdasarkan implementasi final |

---

## 2. Gambaran Umum Sistem

### 2.1 Deskripsi Sistem

SIMRSPH adalah aplikasi web monolitik berbasis **Laravel 12** yang menyajikan dua lapisan antarmuka: **situs publik** (beranda, tentang kami, layanan, kontak) dan **panel operasional** (5 dashboard peran). Panel operasional mengelola alur klinik: pendaftaran pemilik & hewan → reservasi temu dokter → rekam medis (anamnesa/temuan klinis/diagnosa) → detail tindakan/terapi. Semua data disimpan pada satu basis data MySQL/MariaDB dengan skema relasional legacy (dump `db_uaspwbf_2025.sql`). Sistem mengidentifikasi peran pengguna melalui tabel pivot `role_user` dan menyimpan peran aktif di session (`user_role`), yang kemudian diperiksa oleh 5 middleware peran pada grup route masing-masing.

### 2.2 Konteks Sistem (Context Diagram)

```
                 ┌────────────────────────────────────────┐
 [Publik]    ──▶ │                                        │
 [Resepsionis]──▶│                                        │──▶ [MySQL/MariaDB]
 [Dokter]    ──▶ │        SIMRSPH (Laravel 12)            │      user, role, role_user,
 [Perawat]   ──▶ │   Blade + CSS • Session (file)         │      pemilik, pet, temu_dokter,
 [Pemilik]   ──▶ │   RBAC middleware • Eloquent ORM       │      rekam_medis, detail_rekam_medis
 [Admin]     ──▶ │                                        │──▶ [Filesystem: session, log, cache]
                 └────────────────────────────────────────┘
                                   │
                                   ▼
                         [Vite build (asset statis)]
```

### 2.3 Aktor & Entitas Eksternal

| Aktor / Sistem | Tipe | Interaksi dengan Sistem |
| :--- | :--- | :--- |
| Publik (guest) | Aktor manusia | Membaca halaman situs publik |
| Resepsionis (`idrole = 4`) | Aktor manusia | CRUD pemilik, pet, temu dokter; melihat rekam medis |
| Dokter (`idrole = 2`) | Aktor manusia | CRUD rekam medis & detail tindakan; dashboard & profil |
| Perawat (`idrole = 3`) | Aktor manusia | Melihat/mengisi rekam medis, profil |
| Pemilik (`idrole = 5`) | Aktor manusia | Melihat data pet & rekam medis miliknya (read-only) |
| Administrator (`idrole = 1`) | Aktor manusia | Akses penuh seluruh modul admin |
| MySQL / MariaDB | Sistem eksternal | Penyimpanan data relasional |
| Filesystem | Sistem eksternal | Session driver `file`, log, cache |
| Vite | Build tool | Kompilasi asset `resources/sass` & `resources/js` |

### 2.4 Batasan & Asumsi Awal

- **Batasan:** Skema database mengikuti dump legacy (`db_uaspwbf_2025.sql`) termasuk nama primary key non-konvensional (`iduser`, `idrole_user`, `idreservasi_dokter`, `iddetail_rekam_medis`). Laravel 12 + PHP 8.2. Satu instalasi = satu unit RSHP.
- **Batasan:** Role ID bersifat tetap (`1`–`5`) dan dirujuk langsung di controller/middleware.
- **Asumsi:** Pengguna mengakses melalui jaringan kampus; browser modern; jumlah pengguna bersamaan ≤ 20; volume data ≤ 50.000 rekam medis.

---

## 3. Kebutuhan Fungsional

Format ID: `FR-NNN`. Setiap kebutuhan memiliki **prioritas** dan **kriteria penerimaan** yang dapat diuji.

| ID | Kebutuhan Fungsional | Aktor | Prioritas | Kriteria Penerimaan | Terkait PRD |
| :--- | :--- | :--- | :---: | :--- | :--- |
| FR-001 | Sistem **harus** menampilkan halaman publik beranda, tentang kami, layanan, dan kontak tanpa autentikasi | Publik | M | Keempat URL merespons 200 tanpa session login | F-001 |
| FR-002 | Sistem **harus** mengautentikasi pengguna dengan email & password menggunakan guard session Laravel | Semua user | M | Kredensial valid → session dibuat + redirect; kredensial salah → kembali ke form dengan pesan error | F-002 |
| FR-003 | Sistem **harus** membaca baris `role_user` aktif untuk `iduser` dan menyimpan `user_role` (= `idrole`) ke session saat login | Sistem | M | Session berisi `user_role` sesuai `idrole` pada `role_user` | F-002 |
| FR-004 | Sistem **harus** mengarahkan pengguna ke dashboard sesuai `user_role`: 1→`/admin/dashboard`, 2→`/dokter/dashboard`, 3→`/perawat/dashboard`, 4→`/resepsionis/dashboard`, 5→`/pemilik/dashboard` | Sistem | M | Setiap role mendarat di URL yang benar | F-002, F-004 |
| FR-005 | Sistem **harus** menolak akses ke route grup peran bila `session('user_role')` tidak sesuai melalui middleware `isAdmin`/`isDokter`/`isPerawat`/`isResepsionis`/`isPemilik` | Sistem | M | Akses lintas peran menghasilkan penolakan (redirect/403), bukan data | F-003 |
| FR-006 | Sistem **harus** menginvalidasi session dan menghapus `user_role` saat logout | Semua user | M | Setelah logout, route peran tidak dapat diakses | F-002 |
| FR-007 | Sistem **harus** menyediakan CRUD penuh atas `jenis_hewan` | Admin | M | Create/Read/Update/Delete berfungsi; delete mengisi `deleted_at` & `deleted_by` | F-005 |
| FR-008 | Sistem **harus** menyediakan CRUD penuh atas `ras_hewan` yang terhubung ke `jenis_hewan` | Admin | M | Ras baru wajib memiliki `idjenis_hewan` valid | F-005 |
| FR-009 | Sistem **harus** menyediakan CRUD penuh atas `kategori` | Admin | M | CRUD berfungsi tanpa relasi wajib | F-005 |
| FR-010 | Sistem **harus** menyediakan CRUD penuh atas `kategori_klinis` | Admin | M | CRUD berfungsi tanpa relasi wajib | F-005 |
| FR-011 | Sistem **harus** menyediakan CRUD penuh atas `kode_tindakan_terapi` dengan relasi ke `kategori` dan `kategori_klinis` | Admin | M | Kode tindakan baru wajib memiliki `idkategori` & `idkategori_klinis` valid | F-005 |
| FR-012 | Sistem **harus** menyediakan CRUD atas `user` dengan password ter-hash | Admin | M | Password tersimpan sebagai bcrypt; user terhapus tidak dapat login | F-006 |
| FR-013 | Sistem **harus** menyediakan CRUD atas `role` dan penetapan relasi `role_user` | Admin | M | Baris `role_user` dapat dibuat/dihapus untuk pasangan user-role | F-006 |
| FR-014 | Sistem **harus** menyediakan CRUD profil `dokter` (alamat, no HP, bidang, jenis kelamin, `id_user`) | Admin | M | Profil dokter tidak dapat disimpan tanpa `id_user` valid | F-007 |
| FR-015 | Sistem **harus** menyediakan CRUD profil `perawat` (alamat, no HP, jenis kelamin, pendidikan, `id_user`) | Admin | M | Profil perawat tidak dapat disimpan tanpa `id_user` valid | F-007 |
| FR-016 | Sistem **harus** menyediakan CRUD `pemilik` (no WA, alamat, `iduser`) | Admin, Resepsionis | M | Pemilik baru wajib memiliki `iduser` valid | F-008 |
| FR-017 | Sistem **harus** menyediakan CRUD `pet` (nama, tanggal lahir, jenis kelamin, warna tanda, `idras_hewan`, `idpemilik`) | Admin, Resepsionis | M | Pet baru wajib memiliki ras & pemilik valid; daftar menampilkan nama pemilik | F-009 |
| FR-018 | Sistem **harus** menyediakan CRUD `temu_dokter` (pet, dokter, nomor urut, waktu daftar, status) | Admin, Resepsionis | M | Reservasi baru tersimpan dengan relasi pet & dokter valid | F-010 |
| FR-019 | Sistem **harus** memungkinkan perubahan status kunjungan pada `temu_dokter` | Admin, Resepsionis, Dokter | M | Status dapat diubah dan tersimpan | F-010 |
| FR-020 | Sistem **harus** menyediakan CRUD `rekam_medis` (anamnesa, temuan klinis, diagnosa, `dokter_pemeriksa`, `idreservasi_dokter`) | Admin, Dokter, Perawat | M | Rekam medis hanya tersimpan dengan reservasi valid; field klinis tersimpan & tampil saat edit | F-011 |
| FR-021 | Sistem **harus** menyediakan CRUD `detail_rekam_medis` (kode tindakan/terapi + catatan `detail`) | Admin, Dokter, Perawat | M | Satu rekam medis dapat memiliki banyak detail; setiap detail merujuk kode tindakan valid | F-012 |
| FR-022 | Sistem **harus** membatasi query portal pemilik pada data milik `Auth::id()` (melalui relasi `pemilik.iduser`) | Pemilik | M | Pemilik A tidak menerima data pemilik B | F-013 |
| FR-023 | Sistem **harus** menyembunyikan aksi create/update/delete dari portal pemilik | Pemilik | M | Tidak ada tombol mutasi & route mutasi menolak akses | F-013 |
| FR-024 | Sistem **harus** menerapkan soft delete (`deleted_at`) dan mencatat `deleted_by` = `Auth::id()` pada penghapusan entitas utama | Sistem | M | Record terhapus punya `deleted_at` & `deleted_by`; tetap dapat diambil via `withTrashed()` | F-014 |
| FR-025 | Sistem **harus** memungkinkan dokter & perawat melihat/mengubah profilnya sendiri | Dokter, Perawat | S | Perubahan hanya berdampak pada profil miliknya | F-015 |
| FR-026 | Sistem **harus** menyediakan endpoint `/cek-koneksi` untuk memverifikasi koneksi database | Admin | S | Menampilkan status sukses/gagal | F-016 |
| FR-027 | Sistem **harus** menampilkan data master klinik (`jenis_hewan` 6 baris, `kategori` 8 baris, `kategori_klinis` 2 baris, `kode_tindakan_terapi` 32 baris) dari seed SQL | Sistem | M | Setelah impor SQL, daftar menampilkan jumlah baris sesuai seed | F-005 |
| FR-028 | Sistem **harus** menolak permintaan tanpa CSRF token pada form mutasi | Sistem | M | POST tanpa token → 419 | — |
| FR-029 | Sistem **harus** menampilkan nama peran pada header sidebar panel (`RSHP Admin`, `RSHP Dokter`, `RSHP Perawat`, `RSHP Resepsionis`, `RSHP Pemilik`) | Sistem | S | Header sesuai peran yang login | F-004 |
| FR-030 | Sistem **harus** otomatis menampilkan menu sidebar sesuai peran | Sistem | M | Menu peran lain tidak dirender | F-004 |

### 3.1 Rincian Kebutuhan Fungsional Kritis

#### FR-003 — Pemetaan Role ke Session

| Aspek | Detail |
| :--- | :--- |
| **Deskripsi** | Setelah kredensial valid, sistem mencari baris `role_user` untuk `iduser` yang login, mengambil `idrole`, lalu menyimpannya sebagai `session(['user_role' => $idrole])`. Nilai ini menjadi dasar seluruh otorisasi UI & routing. |
| **Precondition** | User terautentikasi; baris `role_user` dengan `status` aktif tersedia |
| **Alur Normal** | 1. `Auth::attempt()` berhasil <br/> 2. Query `RoleUser::where('iduser', Auth::id())->first()` <br/> 3. Simpan `user_role` di session <br/> 4. Redirect berdasarkan nilai `user_role` |
| **Alur Alternatif** | Jika user memiliki lebih dari satu baris `role_user`, sistem memakai baris pertama yang ditemukan (perilaku saat ini) |
| **Alur Error** | Jika tidak ada baris `role_user`, `user_role` tidak diset → semua route peran menolak akses; panel default tampil |
| **Postcondition** | Session memuat `user_role`; pengguna berada pada dashboard peran |
| **Aturan Bisnis** | BR-001: satu user idealnya memiliki satu role aktif; BR-002: `idrole` 1–5 bersifat tetap |
| **Data yang Digunakan** | Tabel `user`, `role`, `role_user`; session (file driver) |

#### FR-022 — Isolasi Data Portal Pemilik

| Aspek | Detail |
| :--- | :--- |
| **Deskripsi** | Semua query di controller `Pemilik\*` dibatasi pada data milik pengguna login, dengan menelusuri `pemilik.iduser = Auth::id()` lalu memfilter `pet.idpemilik` dan `rekam_medis` melalui `temu_dokter` → `pet`. |
| **Precondition** | Login sebagai `idrole = 5` (Pemilik) |
| **Alur Normal** | 1. Ambil `pemilik` milik `Auth::id()` <br/> 2. Ambil `pet` dengan `idpemilik` tersebut <br/> 3. Ambil rekam medis melalui relasi reservasi <br/> 4. Render halaman read-only |
| **Alur Error** | Permintaan record milik pemilik lain → tidak ditemukan (404) atau ditolak (403) |
| **Postcondition** | Pemilik hanya melihat data miliknya; tidak ada tombol mutasi |
| **Aturan Bisnis** | BR-003: pemilik tidak boleh mengakses/mengubah data pemilik lain (object-level authorization) |
| **Data yang Digunakan** | `pemilik`, `pet`, `temu_dokter`, `rekam_medis`, `detail_rekam_medis` |

#### FR-024 — Soft Delete & Audit Trail

| Aspek | Detail |
| :--- | :--- |
| **Deskripsi** | Setiap model utama memakai trait `SoftDeletes` dan event `deleting` yang mengisi `deleted_by` dengan `Auth::id()` sebelum record ditandai terhapus. |
| **Precondition** | Pengguna terautentikasi menekan aksi hapus |
| **Alur Normal** | 1. Event `deleting` terpicu <br/> 2. `deleted_by` di-set ke `Auth::id()` dan disimpan <br/> 3. `deleted_at` terisi otomatis oleh `SoftDeletes` <br/> 4. Redirect ke daftar tanpa record tersebut |
| **Alur Error** | Bila `Auth::check()` false, `deleted_by` tidak diisi (tetap NULL) |
| **Postcondition** | Record tidak tampil di daftar default, tetap ada di tabel |
| **Aturan Bisnis** | BR-004: data klinik tidak boleh dihapus permanen tanpa persetujuan admin |
| **Data yang Digunakan** | Semua tabel dengan kolom `deleted_at` & `deleted_by` |

### 3.2 Aturan Bisnis (Business Rules)

| ID | Aturan Bisnis | Dampak ke Sistem |
| :--- | :--- | :--- |
| BR-001 | Satu user memiliki satu role aktif pada `role_user` | Login memakai baris pertama; UI mengandalkan satu nilai `user_role` |
| BR-002 | `idrole` tetap: 1=Admin, 2=Dokter, 3=Perawat, 4=Resepsionis, 5=Pemilik | Nilai hardcoded di controller & view; seed role tidak boleh diubah urutannya |
| BR-003 | Pemilik hanya boleh mengakses data miliknya | Scoping query memakai `pemilik.iduser = Auth::id()` |
| BR-004 | Penghapusan data adalah soft delete dan dicatat pelakunya | `SoftDeletes` + kolom `deleted_by` di semua entitas utama |
| BR-005 | Rekam medis selalu berasal dari satu reservasi temu dokter | `rekam_medis.idreservasi_dokter` NOT NULL (FK) |
| BR-006 | Kode tindakan/terapi wajib diklasifikasikan | `kode_tindakan_terapi.idkategori` & `idkategori_klinis` FK wajib |
| BR-007 | Pet wajib dimiliki satu pemilik dan satu ras | `pet.idpemilik` & `pet.idras_hewan` FK wajib |
| BR-008 | Profil dokter/perawat wajib terhubung ke akun user | `dokter.id_user` & `perawat.id_user` FK wajib |

---

## 4. Kebutuhan Non-Fungsional

### 4.1 Performa (Performance)

| ID | Kebutuhan | Metrik | Target | Cara Pengujian |
| :--- | :--- | :--- | :--- | :--- |
| NFR-P-001 | Waktu respons halaman situs publik | p95 latency | ≤ 500 ms (lokal) | Ukur via DevTools Network |
| NFR-P-002 | Waktu respons halaman daftar panel (≤ 1.000 baris) | p95 latency | ≤ 800 ms | Ukur manual; hindari N+1 dengan eager loading |
| NFR-P-003 | Waktu muat awal halaman panel (LCP) | Largest Contentful Paint | ≤ 2,5 s pada jaringan kampus | Lighthouse |
| NFR-P-004 | Waktu simpan form (create/update) | Durasi request | ≤ 1 s | DevTools Network |
| NFR-P-005 | Jumlah query per halaman daftar | Query count | ≤ 20 | Laravel Debugbar / query log |

### 4.2 Skalabilitas (Scalability)

| ID | Kebutuhan | Target |
| :--- | :--- | :--- |
| NFR-S-001 | Pengguna bersamaan | ≥ 20 tanpa degradasi > 20% |
| NFR-S-002 | Pertumbuhan data | ≥ 5 GB/tahun (rekam medis + detail) tertangani |
| NFR-S-003 | Model scaling | Vertical scaling (single node); tidak dirancang multi-node |
| NFR-S-004 | Paginasi daftar data | Wajib untuk tabel > 25 baris |

### 4.3 Keamanan (Security)

| ID | Kebutuhan | Implementasi Wajib |
| :--- | :--- | :--- |
| NFR-SEC-001 | Trafik terenkripsi saat produksi | HTTPS/TLS 1.2+ (redirect paksa, `APP_URL` https) |
| NFR-SEC-002 | Password tidak disimpan plaintext | `Hash::make()` (bcrypt, cost 12); verifikasi via `Auth::attempt()` |
| NFR-SEC-003 | Autentikasi berbasis session | Guard `web`, regenerasi session setelah login, invalidasi saat logout |
| NFR-SEC-004 | Otorisasi berbasis peran | 5 middleware peran + scoping data pemilik; tidak ada route panel tanpa middleware |
| NFR-SEC-005 | Proteksi injeksi SQL | Eloquent/Query Builder (prepared statement); tidak ada raw query dengan input user |
| NFR-SEC-006 | Proteksi XSS | Escaping Blade `{{ }}`; `{!! !!}` hanya untuk konten statis |
| NFR-SEC-007 | Proteksi CSRF | Middleware `VerifyCsrfToken` aktif untuk semua form POST/PUT/DELETE |
| NFR-SEC-008 | Mass assignment | Setiap model mendefinisikan `$fillable` eksplisit |
| NFR-SEC-009 | Manajemen secret | Kredensial hanya di `.env`; `.env` tidak masuk repo |
| NFR-SEC-010 | Mode produksi | `APP_DEBUG=false`; pesan error generik |
| NFR-SEC-011 | Audit penghapusan | Kolom `deleted_by` terisi pada setiap soft delete |

> Detail desain keamanan & mitigasi OWASP: [Sec Spec](../02-Specification-Doc/SEC_SPEC-SIMRSPH.md).

### 4.4 Keandalan & Ketersediaan (Reliability & Availability)

| ID | Kebutuhan | Target |
| :--- | :--- | :--- |
| NFR-R-001 | Uptime layanan (jam operasional 08.00–17.00 WIB) | ≥ 99% |
| NFR-R-002 | RTO (Recovery Time Objective) | ≤ 4 jam |
| NFR-R-003 | RPO (Recovery Point Objective) | ≤ 24 jam |
| NFR-R-004 | Backup database | Harian (`mysqldump`), retensi 14 hari |

### 4.5 Usability & Aksesibilitas

| ID | Kebutuhan | Target |
| :--- | :--- | :--- |
| NFR-U-001 | Standar aksesibilitas | Minimal WCAG 2.1 Level A (kontras teks, label form) |
| NFR-U-002 | Responsif | Berfungsi pada lebar layar 360 px – 1920 px |
| NFR-U-003 | Kompatibilitas browser | 2 versi terakhir Chrome, Edge, Firefox |
| NFR-U-004 | Pesan error | Bahasa Indonesia/Inggris bawaan Laravel yang jelas + menyebut field bermasalah |
| NFR-U-005 | Konsistensi navigasi | Sidebar panel tampil di semua halaman peran; menu publik konsisten via `components/main-menu.blade.php` |

### 4.6 Maintainability & Observability

| ID | Kebutuhan | Target |
| :--- | :--- | :--- |
| NFR-M-001 | Cakupan test | ≥ 40% pada alur kritis (login, RBAC, CRUD inti) — target realistis fase akademik |
| NFR-M-002 | Logging | `storage/logs/laravel.log` (driver `stack`); `php artisan pail` untuk realtime |
| NFR-M-003 | Health check | Endpoint `/cek-koneksi` memverifikasi koneksi DB |
| NFR-M-004 | Standar kode | Laravel Pint (PSR-12); `composer test` wajib lulus sebelum push |
| NFR-M-005 | Dokumentasi | Perubahan besar dicatat sebagai ADR; fitur baru menambah baris RTM |

### 4.7 Portabilitas & Lingkungan

| ID | Kebutuhan | Target |
| :--- | :--- | :--- |
| NFR-PT-001 | Lingkungan | Development lokal (XAMPP/Laragon) + satu lingkungan demo; belum ada staging terpisah |
| NFR-PT-002 | Kontainerisasi | Opsional (Laravel Sail tersedia di dependensi) |
| NFR-PT-003 | Timezone & lokalisasi | `Asia/Jakarta` (disarankan), format tanggal `DD-MM-YYYY`, bahasa UI Indonesia |

---

## 5. Batasan Sistem (Hardware / Software)

### 5.1 Batasan Hardware

| Komponen | Minimum (Development) | Rekomendasi (Production) |
| :--- | :--- | :--- |
| **CPU** | 2 core | 2–4 vCPU |
| **RAM** | 4 GB | 8 GB |
| **Storage** | 10 GB HDD | 40 GB SSD |
| **Bandwidth** | — | 10 Mbps |
| **Perangkat Klien** | Browser modern; mobile 4" ke atas | Desktop/laptop untuk staf |

### 5.2 Batasan Software

| Kategori | Requirement | Versi |
| :--- | :--- | :--- |
| **Runtime** | PHP (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`) | ≥ 8.2 |
| **Framework** | Laravel | ^12.0 |
| **Auth Scaffolding** | laravel/ui | ^4.6 |
| **Frontend** | Blade, Bootstrap 5.2, Tailwind 4 (terbatas) | — |
| **Database** | MySQL / MariaDB (InnoDB, utf8mb4) | ≥ 8.0 / ≥ 10.4 |
| **Web Server** | Apache (XAMPP) / `php artisan serve` | — |
| **Session / Cache** | File driver | — |
| **Queue** | Database driver | — |
| **OS** | Windows 10/11, Linux, macOS | — |
| **Browser Klien** | Chrome / Edge / Firefox | 2 versi terakhir |
| **Tool Tambahan** | Composer 2.x, Node.js ≥ 18, npm, Git | — |

### 5.3 Batasan Arsitektural & Organisasi

| Jenis Batasan | Deskripsi | Dampak |
| :--- | :--- | :--- |
| **Teknis** | Skema database legacy dengan primary key non-konvensional dan `$timestamps = false` | Setiap model wajib mendefinisikan `$table`, `$primaryKey`, `$fillable` manual |
| **Teknis** | Role ID hardcoded 1–5 | Perubahan ID role merusak seluruh routing & view |
| **Legal / Regulasi** | UU PDP 27/2022 — data pemilik (nama, no WA, alamat) adalah data pribadi | Perlu kontrol akses ketat & retensi terdokumentasi |
| **Anggaran** | Proyek akademik tanpa biaya infrastruktur | Deployment lokal, tanpa layanan berbayar |
| **Waktu** | Harus selesai sebelum UAS (6 minggu efektif) | Prioritas MoSCoW ketat; fitur `Could` ditunda |
| **Sumber Daya** | 1 developer | Tech stack dipilih yang sudah dikuasai (Laravel + Blade + CSS manual) |

### 5.4 Ketergantungan Eksternal (Dependencies)

| Layanan / Pihak Ketiga | Digunakan Untuk | Risiko Jika Tidak Tersedia |
| :--- | :--- | :--- |
| MySQL/MariaDB | Penyimpanan seluruh data | Aplikasi tidak dapat melayani permintaan (500) |
| Composer (Packagist) | Instalasi dependensi PHP | `composer install` gagal |
| npm registry | Instalasi dependensi frontend | Build Vite gagal (CSS manual tetap berfungsi) |
| CDN font/ikon (jika ada) | Tampilan tipografi | Tampilan degradasi (font fallback) |

---

## 6. Matriks Keterlacakan (Traceability Matrix)

| Kebutuhan (SRD) | Fitur (PRD) | Spesifikasi Teknis | Test Case | Status |
| :--- | :--- | :--- | :--- | :--- |
| FR-001 | F-001 | [TECH_SPEC §4](../02-Specification-Doc/TECH_SPEC-SIMRSPH.md) | TC-001 | Implemented |
| FR-002, FR-003, FR-004 | F-002 | [TECH_SPEC §5](../02-Specification-Doc/TECH_SPEC-SIMRSPH.md) | TC-002, TC-003 | Implemented |
| FR-005, FR-006 | F-003 | [SEC_SPEC §3.4](../02-Specification-Doc/SEC_SPEC-SIMRSPH.md) | TC-004, TC-005 | Implemented |
| FR-007 … FR-011 | F-005 | [DATA_SPEC §3](../02-Specification-Doc/DATA_SPEC-SIMRSPH.md) | TC-006 | Implemented |
| FR-012, FR-013 | F-006 | [DATA_SPEC §3](../02-Specification-Doc/DATA_SPEC-SIMRSPH.md) | TC-007 | Implemented |
| FR-014, FR-015, FR-025 | F-007, F-015 | [API_SPEC §4](../02-Specification-Doc/API_SPEC-SIMRSPH.md) | TC-008 | Implemented |
| FR-016 | F-008 | [API_SPEC §4](../02-Specification-Doc/API_SPEC-SIMRSPH.md) | TC-009 | Implemented |
| FR-017 | F-009 | [DATA_SPEC §3](../02-Specification-Doc/DATA_SPEC-SIMRSPH.md) | TC-010 | Implemented |
| FR-018, FR-019 | F-010 | [API_SPEC §4](../02-Specification-Doc/API_SPEC-SIMRSPH.md) | TC-011 | Implemented |
| FR-020 | F-011 | [DATA_SPEC §3](../02-Specification-Doc/DATA_SPEC-SIMRSPH.md) | TC-012 | Implemented |
| FR-021 | F-012 | [DATA_SPEC §3](../02-Specification-Doc/DATA_SPEC-SIMRSPH.md) | TC-013 | Implemented |
| FR-022, FR-023 | F-013 | [SEC_SPEC §3.6](../02-Specification-Doc/SEC_SPEC-SIMRSPH.md) | TC-014, TC-015 | Implemented |
| FR-024 | F-014 | [DATA_SPEC §6](../02-Specification-Doc/DATA_SPEC-SIMRSPH.md) | TC-016 | Implemented |
| FR-026 | F-016 | [API_SPEC §4](../02-Specification-Doc/API_SPEC-SIMRSPH.md) | TC-017 | Implemented |
| FR-027 | F-005 | [DATA_SPEC §5](../02-Specification-Doc/DATA_SPEC-SIMRSPH.md) | TC-018 | Planned |
| FR-028 | — | [SEC_SPEC §3.3](../02-Specification-Doc/SEC_SPEC-SIMRSPH.md) | TC-019 | Implemented |
| FR-029, FR-030 | F-004 | [UIUX_SPEC §5](../02-Specification-Doc/UIUX_SPEC-SIMRSPH.md) | TC-020 | Implemented |
| NFR-P-001 … NFR-P-005 | — | [TECH_SPEC §7](../02-Specification-Doc/TECH_SPEC-SIMRSPH.md) | TC-021 | Planned |
| NFR-SEC-001 … NFR-SEC-011 | — | [SEC_SPEC §3](../02-Specification-Doc/SEC_SPEC-SIMRSPH.md) | TC-022 | Partial |
| NFR-M-001 | — | [STP §4](../03-Execution-Doc/STP-SIMRSPH.md) | TC-023 | Planned |

---

**Navigasi:** [← README Proyek](../../README.md) | [← PRD](PRD-SIMRSPH.md) | [Tech Spec →](../02-Specification-Doc/TECH_SPEC-SIMRSPH.md)