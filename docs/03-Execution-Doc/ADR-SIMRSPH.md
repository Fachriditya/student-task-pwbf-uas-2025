
---
tags: [dokumentasi, execution, adr, keputusan-arsitektur, rshp]
aliases: ["ADR SIMRSPH", "Architecture Decision Record SIMRSPH"]
fase: 03-Execution
---
# Architecture Decision Record (ADR) — SIMRSPH

> **Parent Document:** [README Proyek](../../README.md)
> **Dokumen Terkait:** [Tech Spec](../02-Specification-Doc/TECH_SPEC-SIMRSPH.md) • [Sec Spec](../02-Specification-Doc/SEC_SPEC-SIMRSPH.md) • [Data Spec](../02-Specification-Doc/DATA_SPEC-SIMRSPH.md) • [RTM](RTM-SIMRSPH.md) • [STP](STP-SIMRSPH.md)
> **Instruksi:** ADR bersifat **immutable**. Jika keputusan berubah, buat ADR baru dan tandai ADR lama sebagai `Superseded by ADR-XXX`.

---

## Indeks Keputusan

| No                                                                             | Judul                                                          | Kategori   | Dampak | Status                                 |
| :----------------------------------------------------------------------------- | :------------------------------------------------------------- | :--------- | :----- | :------------------------------------- |
| [ADR-001](#adr-001-gunakan-laravel-12-monolit-dengan-blade-ssr)                 | Gunakan Laravel 12 monolit dengan Blade SSR                    | Arsitektur | Tinggi | ✅ Accepted                            |
| [ADR-002](#adr-002-schema-dari-sql-dump-bukan-migration-laravel)                | Schema dari SQL dump, bukan migration Laravel                  | Data       | Tinggi | ✅ Accepted                            |
| [ADR-003](#adr-003-otorisasi-berbasis-sessionuser_role-dengan-middleware-peran) | Otorisasi berbasis `session('user_role')` + middleware peran | Keamanan   | Tinggi | ✅ Accepted                            |
| [ADR-004](#adr-004-soft-delete--deleted_by-pada-seluruh-entitas-utama)          | Soft delete + `deleted_by` pada seluruh entitas utama        | Data       | Sedang | ✅ Accepted                            |
| [ADR-005](#adr-005-satu-controller-per-peran-tidak-berbagi-aksi-lintas-panel)   | Satu controller per peran, tidak berbagi aksi lintas panel     | Arsitektur | Sedang | ✅ Accepted                            |
| [ADR-006](#adr-006-css-statis-per-area-daripada-satu-framework-css-tunggal)     | CSS statis per area daripada satu framework CSS tunggal        | UI/UX      | Sedang | ✅ Accepted                            |
| [ADR-007](#adr-007-laravelui-sebagai-scaffolding-autentikasi)                   | `laravel/ui` sebagai scaffolding autentikasi                 | Arsitektur | Sedang | ✅ Accepted                            |
| [ADR-008](#adr-008-primary-key-non-konvensional-mengikuti-skema-legacy)         | Primary key non-konvensional mengikuti skema legacy            | Data       | Tinggi | ⚠️ Deprecated (target: distandarkan) |

---

## ADR-001: Gunakan Laravel 12 Monolit dengan Blade SSR

| Field                       | Keterangan                                  |
| :-------------------------- | :------------------------------------------ |
| **Nomor ADR**         | ADR-001                                     |
| **Judul**             | Gunakan Laravel 12 monolit dengan Blade SSR |
| **Tanggal**           | 2025-08-20                                  |
| **Pembuat Keputusan** | Fachriditya                                 |
| **Reviewer**          | Dosen Pengampu PWBF                         |
| **Kategori**          | Arsitektur                                  |
| **Dampak (Impact)**   | Tinggi                                      |
| **Terkait**           | PRD F-01…F-23 • SRD NFR-001, NFR-005      |

### Status

**`Accepted`** — 2025-08-20

### Konteks & Latar Belakang

#### Situasi

Proyek ini adalah tugas akademik mata kuliah **Pengembangan Web Berbasis Framework (PWBF)**, Semester 3. Kebutuhan: aplikasi manajemen klinik hewan RSHP UNAIR dengan 5 peran pengguna, 14 modul CRUD, dan situs publik. Pengembang tunggal, tenggat satu semester, dinilai dari penerapan konsep MVC & framework.

#### Kekuatan yang Mempengaruhi (Forces)

| Kekuatan             | Deskripsi                                                         | Prioritas |
| :------------------- | :---------------------------------------------------------------- | :-------- |
| Kompetensi tim       | PHP + Laravel sudah dipelajari di kelas; React/Vue belum          | Tinggi    |
| Batas waktu          | Satu semester (± 14 minggu), dikerjakan sendiri                  | Tinggi    |
| Kebutuhan evaluasi   | Kode dinilai dosen → struktur harus konvensional & mudah diikuti | Tinggi    |
| Kebutuhan fungsional | 5 peran, 14 modul CRUD, tanpa realtime/mobile                     | Sedang    |
| Anggaran             | Nol — harus jalan di lingkungan lokal (XAMPP)                    | Tinggi    |
| Kepatuhan            | Materi kuliah mewajibkan penggunaan framework                     | Tinggi    |

#### Masalah yang Harus Diselesaikan

> Bagaimana membangun aplikasi multi-peran dengan cepat, sesuai materi perkuliahan, dan tetap mudah dipahami saat dinilai?

#### Alternatif yang Dipertimbangkan

| Opsi                                       | Deskripsi                            | Kelebihan                                                                                     | Kekurangan                                                  | Biaya / Usaha |
| :----------------------------------------- | :----------------------------------- | :-------------------------------------------------------------------------------------------- | :---------------------------------------------------------- | :------------ |
| **A. Laravel monolit + Blade SSR**   | Satu aplikasi, rendering server-side | Cepat dikembangkan; sesuai materi; tanpa build pipeline kompleks; SEO baik untuk situs publik | Kurang interaktif; reload penuh setiap aksi                 | Rendah        |
| **B. Laravel API + SPA (Vue/React)** | Backend JSON, frontend terpisah      | UX modern; decoupled                                                                          | 2 codebase; butuh auth token; kurva belajar; waktu 2×      | Tinggi        |
| **C. CodeIgniter/PHP native**        | Framework lebih sederhana            | Ringan                                                                                        | Fitur ORM/auth minim; tidak sesuai penekanan materi Laravel | Rendah        |
| **D. Tidak melakukan apa-apa**       | —                                   | —                                                                                            | Tidak ada aplikasi                                          | —            |

### Keputusan Utama

> **Kami memutuskan untuk membangun SIMRSPH sebagai aplikasi Laravel 12 monolit dengan Blade SSR, karena paling sesuai kompetensi tim dan materi kuliah, cepat dikembangkan, dan tidak memerlukan infrastruktur terpisah.**

#### Rincian Keputusan

| Aspek                     | Rincian                                                           |
| :------------------------ | :---------------------------------------------------------------- |
| **Opsi Terpilih**   | A                                                                 |
| **Cakupan**         | Seluruh aplikasi (situs publik + 5 panel peran)                   |
| **Tanggal Berlaku** | 2025-08-20                                                        |
| **Evaluasi Ulang**  | Jika muncul kebutuhan aplikasi mobile atau integrasi pihak ketiga |

#### Alasan (Rationale)

1. **Efisiensi waktu** — Blade menghilangkan kebutuhan membuat lapisan API + state management di klien, memangkas ± 40% pekerjaan.
2. **Kesesuaian akademik** — Laravel MVC (Route → Controller → Model → View) adalah inti materi yang dinilai.
3. **Tanpa build pipeline wajib** — CSS statis di `public/css/` dimuat langsung, sehingga aplikasi tetap jalan walau `npm run dev` tidak dijalankan.
4. **Pemeliharaan oleh satu orang** — satu codebase, satu bahasa, satu deployment.

#### Keputusan Turunan

| Area                  | Konsekuensi                                                                                              |
| :-------------------- | :------------------------------------------------------------------------------------------------------- |
| **Arsitektur**  | Route → Middleware → Controller → Eloquent → Blade. Tidak ada layer service/DTO (logika CRUD ringan) |
| **Data**        | Eloquent dipakai langsung; query kompleks ditulis di controller dengan `with()`                        |
| **Keamanan**    | CSRF wajib di semua form; otorisasi di middleware + scoping query                                        |
| **Operasional** | Deployment = salin kode + `composer install` + import SQL; document root `public/`                   |

### Konsekuensi

#### Kelebihan

| # | Kelebihan                          | Dampak Terukur                                 |
| :- | :--------------------------------- | :--------------------------------------------- |
| 1 | Rendering cepat & sederhana        | Halaman daftar tampil < 200 ms pada data kecil |
| 2 | Satu bahasa (PHP) di seluruh stack | Onboarding cepat                               |
| 3 | Mudah dinilai/direview             | Struktur folder standar Laravel                |
| 4 | SEO ramah untuk situs publik       | Halaman `/`, `/layanan` terindeks          |

#### Kekurangan

| # | Kekurangan                             | Dampak / Risiko             | Mitigasi                                         |
| :- | :------------------------------------- | :-------------------------- | :----------------------------------------------- |
| 1 | Full page reload setiap aksi           | UX terasa kurang responsif  | Skeleton/loading state (backlog)                 |
| 2 | Tidak ada API untuk konsumen eksternal | Tidak bisa integrasi mobile | Tambahkan `routes/api.php` bila dibutuhkan     |
| 3 | Logika bisnis menumpuk di controller   | Controller membengkak       | Ekstrak ke Form Request/Service bila > 200 baris |
| 4 | State peran di session (bukan token)   | Tidak cocok multi-node      | Session driver `file` cukup untuk single-node  |

#### Netral

- Asset pipeline (Vite) tetap ada untuk view bawaan Laravel, tetapi tidak dipakai untuk CSS utama.
- Tidak ada versioning API karena tidak ada API.

#### Biaya & Usaha Implementasi

| Item                                   | Estimasi                            |
| :------------------------------------- | :---------------------------------- |
| **Waktu implementasi**           | Baseline (0 hari — fondasi proyek) |
| **Biaya infrastruktur tambahan** | Rp 0 (lokal)                        |
| **Biaya pemeliharaan**           | ± 4 jam/bulan                      |
| **Kebutuhan pelatihan tim**      | Rendah                              |

### Tindak Lanjut

| # | Aksi                                               | Penanggung Jawab | Status |
| :- | :------------------------------------------------- | :--------------- | :----- |
| 1 | Dokumentasikan struktur direktori di Tech Spec §5 | Fachriditya      | ✅     |
| 2 | Terapkan pola CRUD seragam di 14 modul admin       | Fachriditya      | ✅     |
| 3 | Evaluasi kebutuhan API bila ada permintaan mobile  | Fachriditya      | ⬜     |

### Referensi

- [Tech Spec §2](../02-Specification-Doc/TECH_SPEC-SIMRSPH.md)
- Materi kuliah PWBF — konsep MVC Laravel

---

## ADR-002: Schema dari SQL Dump, bukan Migration Laravel

| Field                       | Keterangan                                    |
| :-------------------------- | :-------------------------------------------- |
| **Nomor ADR**         | ADR-002                                       |
| **Judul**             | Schema dari SQL dump, bukan migration Laravel |
| **Tanggal**           | 2025-08-20                                    |
| **Pembuat Keputusan** | Fachriditya                                   |
| **Reviewer**          | Dosen Pengampu PWBF                           |
| **Kategori**          | Data                                          |
| **Dampak (Impact)**   | Tinggi                                        |
| **Terkait**           | Data Spec §7 • SRD NFR-002                  |

### Status

**`Accepted`** — 2025-08-20

### Konteks & Latar Belakang

#### Situasi

Skema database sudah tersedia sebagai file `database/db_uaspwbf_2025.sql` (± 700 baris) yang berisi `CREATE TABLE`, seed master (ras hewan, kode tindakan), dan serangkaian `ALTER TABLE` untuk restrukturisasi relasi serta penambahan kolom soft delete. Skema ini adalah warisan dari tugas UAS PWBF sebelumnya.

#### Kekuatan yang Mempengaruhi (Forces)

| Kekuatan        | Deskripsi                                             | Prioritas |
| :-------------- | :---------------------------------------------------- | :-------- |
| Data existing   | Sudah ada data seed & struktur hasil tugas sebelumnya | Tinggi    |
| Batas waktu     | Menulis 15 migration reversible butuh waktu           | Tinggi    |
| Konsistensi     | Skema harus sama persis dengan yang dipakai saat demo | Tinggi    |
| Maintainability | Perubahan skema di masa depan perlu terlacak          | Sedang    |

#### Masalah yang Harus Diselesaikan

> Bagaimana memakai kembali skema legacy tanpa menulis ulang 15 migration, sambil tetap menjaga satu sumber kebenaran?

#### Alternatif yang Dipertimbangkan

| Opsi                                   | Deskripsi                                              | Kelebihan                                      | Kekurangan                                           | Biaya / Usaha |
| :------------------------------------- | :----------------------------------------------------- | :--------------------------------------------- | :--------------------------------------------------- | :------------ |
| **A. Import SQL dump**           | `mysql < db_uaspwbf_2025.sql`                        | Instan; identik dengan demo; seed langsung ada | Tidak ada versioning/rollback; sulit di CI           | Rendah        |
| **B. Tulis ulang ke migrations** | 15 file migration + seeder                             | Reproducible; rollback; bisa di-test           | ± 3–4 hari kerja; risiko selisih dengan skema demo | Tinggi        |
| **C. Hybrid**                    | Dump untuk tabel legacy + migration untuk tabel bawaan | Seimbang                                       | Dua sumber kebenaran                                 | Sedang        |

### Keputusan Utama

> **Kami memutuskan untuk memakai SQL dump sebagai sumber skema, karena menjaga konsistensi dengan data & skema yang sudah ada serta menghemat waktu, dengan kompensasi dokumentasi skema yang ketat di Data Spec.**

#### Rincian Keputusan

| Aspek                     | Rincian                                                                                                                      |
| :------------------------ | :--------------------------------------------------------------------------------------------------------------------------- |
| **Opsi Terpilih**   | A (+ C untuk tabel bawaan Laravel)                                                                                           |
| **Cakupan**         | Seluruh tabel aplikasi (`user`, `role`, `pet`, …). Tabel `cache`, `jobs`, `sessions` tetap via migration bawaan |
| **Tanggal Berlaku** | 2025-08-20                                                                                                                   |
| **Evaluasi Ulang**  | Saat proyek masuk tahap produksi atau dikerjakan lebih dari 1 orang                                                          |

#### Alasan (Rationale)

1. **Menghemat waktu** — fokus pada implementasi fitur, bukan menulis ulang skema.
2. **Identik dengan kondisi demo** — snapshot yang dinilai dosen adalah DB hasil impor dump.
3. **Relasi kompleks sudah divalidasi** — serangkaian `ALTER TABLE` di dump sudah memastikan FK benar.
4. **Dokumentasi pengganti** — [Data Spec](../02-Specification-Doc/DATA_SPEC-SIMRSPH.md) berfungsi sebagai kamus data lengkap dengan riwayat versi skema.

#### Keputusan Turunan

| Area                  | Konsekuensi                                                              |
| :-------------------- | :----------------------------------------------------------------------- |
| **Data**        | Nama tabel/kolom non-konvensional harus dipetakan manual di setiap model |
| **Keamanan**    | Tidak ada `down()` — perubahan skema wajib backup dulu                |
| **Operasional** | Setup environment = `mysql < dump` (bukan `php artisan migrate`)     |
| **Tim**         | Setiap perubahan skema wajib dicatat di riwayat Data Spec                |

### Konsekuensi

#### Kelebihan

| # | Kelebihan                           | Dampak Terukur                                    |
| :- | :---------------------------------- | :------------------------------------------------ |
| 1 | Setup cepat                         | < 1 menit untuk DB siap pakai                     |
| 2 | Seed langsung tersedia              | 44 ras, 32 kode tindakan, 8 kategori tanpa seeder |
| 3 | Konsisten dengan skema yang dinilai | Nol risiko selisih                                |
| 4 | Tidak ada konflik migration         | —                                                |

#### Kekurangan

| # | Kekurangan                               | Dampak / Risiko                           | Mitigasi                                                        |
| :- | :--------------------------------------- | :---------------------------------------- | :-------------------------------------------------------------- |
| 1 | Tidak ada rollback otomatis              | Perubahan skema sulit dibatalkan          | Backup sebelum ALTER; catat di Data Spec §7                    |
| 2 | Tidak bisa dijalankan di CI dengan mudah | Test memakai SQLite tanpa tabel legacy    | Tulis feature test setelah impor DB; backlog konversi migration |
| 3 | Dump tidak idempoten                     | Impor ulang gagal / duplikat              | Selalu impor ke DB kosong                                       |
| 4 | Sulit dilacak di Git diff                | Perubahan skema tampak sebagai diff besar | Satu commit per perubahan skema + catatan ADR                   |

#### Netral

- `database/migrations/` tetap berisi migrasi bawaan Laravel (`users`, `cache`, `jobs`).
- `DatabaseSeeder.php` tidak dipakai untuk data legacy.

#### Biaya & Usaha Implementasi

| Item                                   | Estimasi                                   |
| :------------------------------------- | :----------------------------------------- |
| **Waktu implementasi**           | 0 hari (memakai dump yang ada)             |
| **Biaya infrastruktur tambahan** | Rp 0                                       |
| **Biaya pemeliharaan**           | ± 1 jam per perubahan skema (dokumentasi) |
| **Kebutuhan pelatihan tim**      | Rendah                                     |

### Tindak Lanjut

| # | Aksi                                                            | Penanggung Jawab | Status |
| :- | :-------------------------------------------------------------- | :--------------- | :----- |
| 1 | Dokumentasikan seluruh tabel di Data Spec §4                   | Fachriditya      | ✅     |
| 2 | Catat riwayat perubahan skema (1.0.0 → 1.3.0) di Data Spec §1 | Fachriditya      | ✅     |
| 3 | Backlog: konversi ke migrations                                 | Fachriditya      | ⬜     |

### Referensi

- [`database/db_uaspwbf_2025.sql`](../../database/db_uaspwbf_2025.sql)
- [Data Spec §7 Migrasi &amp; Versioning](../02-Specification-Doc/DATA_SPEC-SIMRSPH.md)

---

## ADR-003: Otorisasi Berbasis `session('user_role')` dengan Middleware Peran

| Field                       | Keterangan                                                          |
| :-------------------------- | :------------------------------------------------------------------ |
| **Nomor ADR**         | ADR-003                                                             |
| **Judul**             | Otorisasi berbasis `session('user_role')` dengan middleware peran |
| **Tanggal**           | 2025-09-10                                                          |
| **Pembuat Keputusan** | Fachriditya                                                         |
| **Kategori**          | Keamanan                                                            |
| **Dampak (Impact)**   | Tinggi                                                              |
| **Terkait**           | Sec Spec §3 • API Spec §3                                        |

### Status

**`Accepted`** — 2025-09-10

### Konteks & Latar Belakang

#### Situasi

Aplikasi memiliki 5 peran (Administrator, Dokter, Perawat, Resepsionis, Pemilik) yang harus dipisahkan secara tegas: tiap peran punya panel sendiri (`/admin`, `/dokter`, dst.). Relasi user–role disimpan di pivot `role_user` (N:M), tetapi setiap user praktis hanya memegang satu role.

#### Kekuatan yang Mempengaruhi (Forces)

| Kekuatan           | Deskripsi                                    | Prioritas |
| :----------------- | :------------------------------------------- | :-------- |
| Kejelasan kode     | Dosen menilai penerapan konsep middleware    | Tinggi    |
| Keamanan           | Tidak boleh ada akses lintas peran           | Tinggi    |
| Kesederhanaan      | Query role di setiap request harus murah     | Sedang    |
| Skalabilitas peran | Menambah peran baru (mis. Kasir) harus mudah | Rendah    |

#### Masalah yang Harus Diselesaikan

> Bagaimana menegakkan pemisahan panel per peran secara sederhana, mudah dibaca, dan cukup aman untuk konteks akademik?

#### Alternatif yang Dipertimbangkan

| Opsi                                                     | Deskripsi                                        | Kelebihan                                 | Kekurangan                                                 | Biaya / Usaha       |
| :------------------------------------------------------- | :----------------------------------------------- | :---------------------------------------- | :--------------------------------------------------------- | :------------------ |
| **A. Middleware peran + `session('user_role')`** | 5 middleware (`isAdmin` dll.) membaca session  | Sangat cepat; mudah dibaca; sesuai materi | Role basi bila diubah admin; ID hardcoded; butuh 5 file    | Rendah              |
| **B. Gate/Policy Laravel**                         | `Gate::define('admin', …)` + `@can` di view | Idiomatik; terpusat                       | Perlu mendaftarkan gate; satu peran ≠ satu gate sederhana | Sedang              |
| **C. Paket RBAC (spatie/laravel-permission)**      | Permission granular                              | Fleksibel; standar industri               | Dependensi tambahan; over-engineering untuk 5 peran statis | Sedang              |
| **D. Cek role di dalam setiap controller**         | `if (session('user_role') != 1) abort(403)`    | Tanpa file baru                           | Duplikasi 40+ kali; mudah terlupa → lubang keamanan       | Rendah (tapi rapuh) |

### Keputusan Utama

> **Kami memutuskan untuk memakai 5 middleware peran yang membaca `session('user_role')`, karena memberikan pemisahan panel yang eksplisit dan mudah diaudit per route, dengan biaya implementasi paling rendah.**

#### Rincian Keputusan

| Aspek                     | Rincian                                                          |
| :------------------------ | :--------------------------------------------------------------- |
| **Opsi Terpilih**   | A                                                                |
| **Cakupan**         | Semua route panel (admin, resepsionis, perawat, dokter, pemilik) |
| **Tanggal Berlaku** | 2025-09-10                                                       |
| **Evaluasi Ulang**  | Bila peran bertambah > 5 atau butuh permission granular          |

#### Alasan (Rationale)

1. **Eksplisit di route** — satu baris `middleware(['isAdmin'])` menampilkan siapa yang boleh masuk; mudah diverifikasi dengan `php artisan route:list`.
2. **Ongkos rendah** — membaca satu nilai session, tanpa query DB per request.
3. **Sesuai materi kuliah** — middleware adalah kompetensi yang dinilai.
4. **Konsisten dengan struktur view** — sidebar juga membaca `session('user_role')`, sehingga kontrol UI & route memakai sumber data yang sama.

#### Keputusan Turunan

| Area                  | Konsekuensi                                                                                          |
| :-------------------- | :--------------------------------------------------------------------------------------------------- |
| **Arsitektur**  | 5 kelas middleware + alias di `bootstrap/app.php`                                                  |
| **Data**        | `role.idrole` 1–5 dibekukan (BR-002)                                                              |
| **Keamanan**    | Role dibaca saat login → **stale** bila diubah; penolakan memakai `back()` (302, bukan 403) |
| **Operasional** | Menambah peran = file middleware baru + alias + grup route + cabang sidebar                          |

### Konsekuensi

#### Kelebihan

| # | Kelebihan               | Dampak Terukur                           |
| :- | :---------------------- | :--------------------------------------- |
| 1 | Tanpa query DB tambahan | 0 query per request untuk otorisasi      |
| 2 | Mudah dibaca & diaudit  | Grup route terlihat jelas per peran      |
| 3 | Terpusat                | Perubahan logika = ubah 1 file per peran |

#### Kekurangan

| # | Kekurangan                                    | Dampak / Risiko                                | Mitigasi                                                                                |
| :- | :-------------------------------------------- | :--------------------------------------------- | :-------------------------------------------------------------------------------------- |
| 1 | Role stale setelah diubah admin               | User tetap punya akses lama sampai logout      | Middleware baca role dari DB, atau invalidasi sesi saat `role_user` berubah (backlog) |
| 2 | ID role hardcoded (1–5)                      | Angka ajaib tersebar di controller/view        | Bekukan seed role; dokumentasikan BR-002; pertimbangkan konstanta `Role::ADMIN`       |
| 3 | Penolakan via `back()` bukan `abort(403)` | Tidak tercatat di log; status HTTP menyesatkan | Tambahkan `Log::warning()` sebelum `back()` (backlog)                               |
| 4 | Duplikasi 5 file hampir identik               | Perubahan harus disalin 5×                    | Abstraksi ke satu middleware berparameter `role:1` (backlog)                          |

#### Netral

- Tidak ada object-level authorization otomatis — harus dilakukan di query controller (lihat Sec Spec §3.6).
- View & middleware memakai sumber data yang sama (`session('user_role')`), memudahkan konsistensi.

#### Biaya & Usaha Implementasi

| Item                                   | Estimasi       |
| :------------------------------------- | :------------- |
| **Waktu implementasi**           | 1 hari/orang   |
| **Biaya infrastruktur tambahan** | Rp 0           |
| **Biaya pemeliharaan**           | ± 1 jam/bulan |
| **Kebutuhan pelatihan tim**      | Rendah         |

### Tindak Lanjut

| # | Aksi                                                | Penanggung Jawab | Status |
| :- | :-------------------------------------------------- | :--------------- | :----- |
| 1 | Daftarkan alias middleware di `bootstrap/app.php` | Fachriditya      | ✅     |
| 2 | Dokumentasikan matriks akses di Sec Spec §3.5      | Fachriditya      | ✅     |
| 3 | Tambahkan `Log::warning()` pada penolakan akses   | Fachriditya      | ⬜     |
| 4 | Validasi ulang role terhadap DB                     | Fachriditya      | ⬜     |

### Referensi

- [`app/Http/Middleware/isAdmin.php`](../../app/Http/Middleware/isAdmin.php)
- [Sec Spec §3](../02-Specification-Doc/SEC_SPEC-SIMRSPH.md)

---

## ADR-004: Soft Delete + `deleted_by` pada Seluruh Entitas Utama

| Field                       | Keterangan                                              |
| :-------------------------- | :------------------------------------------------------ |
| **Nomor ADR**         | ADR-004                                                 |
| **Judul**             | Soft delete + `deleted_by` pada seluruh entitas utama |
| **Tanggal**           | 2025-08-20                                              |
| **Pembuat Keputusan** | Fachriditya                                             |
| **Kategori**          | Data                                                    |
| **Dampak (Impact)**   | Sedang                                                  |
| **Terkait**           | Data Spec §2.2 • SRD FR-020                           |

### Status

**`Accepted`** — 2025-08-20

### Konteks & Latar Belakang

#### Situasi

Data klinik (rekam medis, reservasi, data pasien) tidak boleh hilang permanen karena kesalahan klik. Semua FK memakai `ON DELETE NO ACTION`, sehingga hard delete pada parent justru akan gagal. Dibutuhkan cara menghapus dari UI tanpa merusak integritas relasional, sekaligus menyimpan jejak siapa yang menghapus.

#### Kekuatan yang Mempengaruhi (Forces)

| Kekuatan         | Deskripsi                            | Prioritas |
| :--------------- | :----------------------------------- | :-------- |
| Integritas data  | FK `NO ACTION` menolak hard delete | Tinggi    |
| Audit            | Perlu tahu siapa menghapus apa       | Tinggi    |
| Kesederhanaan UI | Tombol Hapus tetap harus ada         | Sedang    |
| Ukuran data      | Data tumbuh lambat (< 100 MB/tahun)  | Rendah    |

#### Masalah yang Harus Diselesaikan

> Bagaimana mengizinkan "penghapusan" data oleh pengguna tanpa melanggar foreign key dan tanpa kehilangan jejak audit?

#### Alternatif yang Dipertimbangkan

| Opsi                                                       | Deskripsi                                  | Kelebihan                                      | Kekurangan                                                             | Biaya / Usaha |
| :--------------------------------------------------------- | :----------------------------------------- | :--------------------------------------------- | :--------------------------------------------------------------------- | :------------ |
| **A. Soft delete (`deleted_at`) + `deleted_by`** | Trait `SoftDeletes` + event `deleting` | Tidak melanggar FK; ada audit; bisa dipulihkan | Query harus konsisten (Eloquent sudah filter otomatis); baris menumpuk | Rendah        |
| **B. Hard delete + tabel audit terpisah**            | Hapus permanen, catat di `audit_log`     | Data bersih                                    | Melanggar FK / harus cascade manual; data klinis hilang                | Sedang        |
| **C. Status `aktif/nonaktif`**                     | Kolom status, tanpa hapus                  | Sederhana                                      | Tidak membedakan "nonaktif" vs "dihapus"; semantik kabur               | Rendah        |

### Keputusan Utama

> **Kami memutuskan untuk memakai `SoftDeletes` + kolom `deleted_by` pada seluruh entitas utama, karena menjaga integritas FK, menyediakan jejak audit pelaku, dan memungkinkan pemulihan data klinis.**

#### Rincian Keputusan

| Aspek                     | Rincian                                                                                                                                                                                                                                 |
| :------------------------ | :-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Opsi Terpilih**   | A                                                                                                                                                                                                                                       |
| **Cakupan**         | `user`, `role`, `role_user`, `dokter`, `perawat`, `pemilik`, `pet`, `jenis_hewan`, `ras_hewan`, `kategori`, `kategori_klinis`, `kode_tindakan_terapi`, `temu_dokter`, `rekam_medis`, `detail_rekam_medis` |
| **Tanggal Berlaku** | 2025-08-20                                                                                                                                                                                                                              |
| **Evaluasi Ulang**  | Bila baris terhapus melebihi 20% total                                                                                                                                                                                                  |

#### Alasan (Rationale)

1. **Kompatibel dengan FK `NO ACTION`** — baris induk tetap ada, sehingga anak-anaknya tidak menjadi orphan.
2. **Audit minimal** — `deleted_by` menyimpan `Auth::id()` lewat event `deleting` di model.
3. **Tidak ada perubahan UI** — tombol Hapus tetap ada; hanya efeknya berbeda.
4. **Eloquent menangani filter** — query biasa otomatis mengecualikan data terhapus (`withTrashed()` untuk melihat).

#### Keputusan Turunan

| Area                  | Konsekuensi                                                                         |
| :-------------------- | :---------------------------------------------------------------------------------- |
| **Data**        | Setiap tabel utama memiliki `deleted_at TIMESTAMP NULL` + `deleted_by INT NULL` |
| **Arsitektur**  | Trait `SoftDeletes` di 15 model; event `deleting` mengisi `deleted_by`        |
| **Keamanan**    | Tidak ada penghapusan permanen dari UI → mitigasi kehilangan data                  |
| **Operasional** | Perlu proses purge berkala (hard delete setelah 90 hari) — backlog                 |

### Konsekuensi

#### Kelebihan

| # | Kelebihan             | Dampak Terukur                                 |
| :- | :-------------------- | :--------------------------------------------- |
| 1 | Data dapat dipulihkan | `restore()` mengembalikan baris              |
| 2 | Audit pelaku hapus    | Kolom `deleted_by` terisi otomatis           |
| 3 | Nol pelanggaran FK    | Tidak ada error `SQLSTATE[23000]` saat hapus |

#### Kekurangan

| # | Kekurangan                                        | Dampak / Risiko                                   | Mitigasi                                         |
| :- | :------------------------------------------------ | :------------------------------------------------ | :----------------------------------------------- |
| 1 | Baris menumpuk                                    | Tabel membesar                                    | Purge berkala (backlog)                          |
| 2 | Unique constraint tidak menyadari soft delete     | Email yang "dihapus" masih menempati unique index | Intervensi manual / pertimbangkan unique parsial |
| 3 | Relasi ke data terhapus mengembalikan `null`    | UI menampilkan `-`/`Unknown`                  | Gunakan `?? '-'` di view (sudah diterapkan)    |
| 4 | `deleted_by` hanya mencatat hapus, bukan update | Perubahan data tidak terlacak                     | Backlog: `updated_by` + audit log              |

#### Netral

- Inkonsistensi tipe `deleted_by` (`BIGINT` lalu `MODIFY` ke `INT`) — lihat backlog Data Spec §7.1.

#### Biaya & Usaha Implementasi

| Item                                   | Estimasi     |
| :------------------------------------- | :----------- |
| **Waktu implementasi**           | 1 hari/orang |
| **Biaya infrastruktur tambahan** | Rp 0         |
| **Biaya pemeliharaan**           | Rendah       |
| **Kebutuhan pelatihan tim**      | Rendah       |

### Tindak Lanjut

| # | Aksi                                                         | Penanggung Jawab | Status |
| :- | :----------------------------------------------------------- | :--------------- | :----- |
| 1 | Tambah kolom `deleted_at`/`deleted_by` via ALTER di dump | Fachriditya      | ✅     |
| 2 | Pasang `SoftDeletes` + event `deleting` di 15 model      | Fachriditya      | ✅     |
| 3 | Backlog: perintah purge data > 90 hari                       | Fachriditya      | ⬜     |

### Referensi

- [`app/Models/RekamMedis.php`](../../app/Models/RekamMedis.php)
- [Data Spec §4](../02-Specification-Doc/DATA_SPEC-SIMRSPH.md)

---

## ADR-005: Satu Controller per Peran, Tidak Berbagi Aksi Lintas Panel

| Field                       | Keterangan                                                 |
| :-------------------------- | :--------------------------------------------------------- |
| **Nomor ADR**         | ADR-005                                                    |
| **Judul**             | Satu controller per peran, tidak berbagi aksi lintas panel |
| **Tanggal**           | 2025-09-15                                                 |
| **Pembuat Keputusan** | Fachriditya                                                |
| **Kategori**          | Arsitektur                                                 |
| **Dampak (Impact)**   | Sedang                                                     |
| **Terkait**           | Tech Spec §2.4 • API Spec §7                            |

### Status

**`Accepted`** — 2025-09-15

### Konteks & Latar Belakang

#### Situasi

Beberapa entitas (`pet`, `pemilik`, `temu_dokter`, `rekam_medis`) diakses oleh lebih dari satu peran, tetapi dengan **hak berbeda**: Resepsionis punya CRUD penuh pada `pet`/`pemilik`, sedangkan Dokter/Perawat/Pemilik hanya baca. Satu `PetController` bersama akan dipenuhi percabangan `if (role == …)` di setiap method.

#### Kekuatan yang Mempengaruhi (Forces)

| Kekuatan                | Deskripsi                                          | Prioritas |
| :---------------------- | :------------------------------------------------- | :-------- |
| Kejelasan hak akses     | Controller harus mencerminkan siapa yang boleh apa | Tinggi    |
| Kemudahan navigasi kode | Dosen/developer mencari file berdasarkan peran     | Sedang    |
| Duplikasi kode          | Logika CRUD mirip antar panel                      | Sedang    |
| Ukuran file             | Satu controller generik akan sangat besar          | Sedang    |

#### Masalah yang Harus Diselesaikan

> Bagaimana mengatur controller agar hak akses per peran jelas tanpa menulis logika bercabang di mana-mana?

#### Alternatif yang Dipertimbangkan

| Opsi                                        | Deskripsi                                                                            | Kelebihan                                    | Kekurangan                                      | Biaya / Usaha |
| :------------------------------------------ | :----------------------------------------------------------------------------------- | :------------------------------------------- | :---------------------------------------------- | :------------ |
| **A. Controller per peran per modul** | `Admin\PetController`, `Resepsionis\PetController`, `Dokter\PetController`, … | Hak akses terbaca dari namespace; file fokus | Duplikasi query/view                            | Sedang        |
| **B. Controller generik + cek role**  | Satu `PetController` dengan `if role`                                            | Tanpa duplikasi                              | Percabangan bertebaran; rawan lupa cek          | Rendah        |
| **C. Controller generik + Policy**    | Satu controller + Gate/Policy per aksi                                               | Terpusat                                     | Perlu pemahaman Policy; view tetap perlu cabang | Sedang        |

### Keputusan Utama

> **Kami memutuskan untuk membuat controller terpisah per peran (namespace `Admin`, `Resepsionis`, `Perawat`, `Dokter`, `Pemilik`), karena membuat hak akses terbaca langsung dari struktur kode dan menghindari percabangan role yang tersebar.**

#### Rincian Keputusan

| Aspek                     | Rincian                                                |
| :------------------------ | :----------------------------------------------------- |
| **Opsi Terpilih**   | A                                                      |
| **Cakupan**         | 30 controller di 5 namespace + 1 `Site` + 6 `Auth` |
| **Tanggal Berlaku** | 2025-09-15                                             |
| **Evaluasi Ulang**  | Bila jumlah peran bertambah signifikan                 |

#### Alasan (Rationale)

1. **Akses terbaca dari nama file** — `Dokter\PetController` jelas hanya baca; `Resepsionis\PetController` jelas CRUD.
2. **Selaras dengan route** — grup route per prefix memetakan 1:1 ke namespace controller.
3. **View dapat disesuaikan** — panel dokter bisa menampilkan kolom berbeda dari panel resepsionis.
4. **Mudah dinilai** — struktur direktori mencerminkan desain peran.

#### Keputusan Turunan

| Area                 | Konsekuensi                                                                                            |
| :------------------- | :----------------------------------------------------------------------------------------------------- |
| **Arsitektur** | 5 sub-namespace di `App\Http\Controllers`; alias `use … as` di `routes/web.php` untuk nama unik |
| **Data**       | Query mirip ditulis ulang per peran (dapat dioptimalkan nanti)                                         |
| **Keamanan**   | Hak akses tegas per controller → risiko percabangan lupa cek berkurang                                |
| **Tim**        | Menambah fitur = menentukan dulu panel/peran mana yang terdampak                                       |

### Konsekuensi

#### Kelebihan

| # | Kelebihan                    | Dampak Terukur                 |
| :- | :--------------------------- | :----------------------------- |
| 1 | Hak akses eksplisit          | Review keamanan per file cepat |
| 2 | File lebih kecil & fokus     | Rata-rata < 150 baris          |
| 3 | View dapat berbeda per peran | Kolom/fitur disesuaikan        |

#### Kekurangan

| # | Kekurangan                                        | Dampak / Risiko                                    | Mitigasi                                            |
| :- | :------------------------------------------------ | :------------------------------------------------- | :-------------------------------------------------- |
| 1 | Duplikasi logika CRUD                             | Perbaikan bug harus disalin ke beberapa controller | Ekstrak ke service/trait bersama bila sudah stabil  |
| 2 | Banyak file                                       | Navigasi butuh pemahaman namespace                 | Dokumentasi struktur di Tech Spec §5               |
| 3 | Alias `use … as` panjang di `routes/web.php` | Route file membengkak (250+ baris)                 | Pisahkan route per peran ke file terpisah (backlog) |

#### Netral

- Tabel/admin dapat memiliki controller yang "menggantikan" peran lain (mis. `Admin\RekamMedisController` setara `Dokter\RekamMedisController`).

#### Biaya & Usaha Implementasi

| Item                                   | Estimasi       |
| :------------------------------------- | :------------- |
| **Waktu implementasi**           | 3 hari/orang   |
| **Biaya infrastruktur tambahan** | Rp 0           |
| **Biaya pemeliharaan**           | ± 2 jam/bulan |
| **Kebutuhan pelatihan tim**      | Rendah         |

### Tindak Lanjut

| # | Aksi                                             | Penanggung Jawab | Status |
| :- | :----------------------------------------------- | :--------------- | :----- |
| 1 | Buat 5 namespace controller + grup route         | Fachriditya      | ✅     |
| 2 | Dokumentasikan struktur di Tech Spec §5         | Fachriditya      | ✅     |
| 3 | Backlog: ekstrak logika bersama ke trait/service | Fachriditya      | ⬜     |

### Referensi

- [`routes/web.php`](../../routes/web.php)
- [Tech Spec §2.4](../02-Specification-Doc/TECH_SPEC-SIMRSPH.md)

---

## ADR-006: CSS Statis per Area daripada Satu Framework CSS Tunggal

| Field                       | Keterangan                                              |
| :-------------------------- | :------------------------------------------------------ |
| **Nomor ADR**         | ADR-006                                                 |
| **Judul**             | CSS statis per area daripada satu framework CSS tunggal |
| **Tanggal**           | 2025-09-20                                              |
| **Pembuat Keputusan** | Fachriditya                                             |
| **Kategori**          | UI-UX                                                   |
| **Dampak (Impact)**   | Sedang                                                  |
| **Terkait**           | UI/UX Spec §3.8, §7 • Tech Spec §3.1                |

### Status

**`Accepted`** — 2025-09-20

### Konteks & Latar Belakang

#### Situasi

Aplikasi punya dua wajah berbeda: **situs publik** (beranda, layanan, kontak) dan **panel internal** (14 modul CRUD). Bootstrap sudah tersedia lewat `laravel/ui` untuk halaman auth, dan Tailwind tersedia untuk view bawaan Laravel. Namun keduanya menyisakan banyak pekerjaan penyesuaian untuk tampilan tabel & sidebar yang diinginkan.

#### Kekuatan yang Mempengaruhi (Forces)

| Kekuatan         | Deskripsi                                                                      | Prioritas |
| :--------------- | :----------------------------------------------------------------------------- | :-------- |
| Kontrol visual   | Butuh tabel & sidebar sesuai identitas RSHP (biru–emas)                       | Tinggi    |
| Kecepatan        | Menulis CSS sendiri untuk 2 area lebih cepat daripada mengonfigurasi framework | Tinggi    |
| Tanpa build step | Aplikasi harus jalan tanpa `npm run dev`                                     | Tinggi    |
| Konsistensi      | Satu pola visual di seluruh panel                                              | Sedang    |

#### Masalah yang Harus Diselesaikan

> Bagaimana menghasilkan tampilan yang sesuai identitas RSHP tanpa menambah beban konfigurasi build tool?

#### Alternatif yang Dipertimbangkan

| Opsi                             | Deskripsi                                                  | Kelebihan                         | Kekurangan                                      | Biaya / Usaha |
| :------------------------------- | :--------------------------------------------------------- | :-------------------------------- | :---------------------------------------------- | :------------ |
| **A. CSS statis per area** | `public/css/main pages/…`, `public/css/user pages/…` | Tanpa build; kontrol penuh; cepat | Duplikasi nilai; tanpa token; tidak ada purge   | Rendah        |
| **B. Tailwind penuh**      | Utility class di semua Blade                               | Konsisten; cepat iterasi          | Butuh build; markup penuh kelas; kurva belajar  | Sedang        |
| **C. Bootstrap penuh**     | Komponen siap pakai                                        | Cepat; terdokumentasi             | Tampilan generik; sulit dibedakan dari template | Rendah        |

### Keputusan Utama

> **Kami memutuskan untuk menulis CSS statis per area, karena memberi kontrol visual penuh dan aplikasi tetap berjalan tanpa build step, dengan kompensasi perlunya refactor ke CSS variables.**

#### Rincian Keputusan

| Aspek                     | Rincian                                                                                        |
| :------------------------ | :--------------------------------------------------------------------------------------------- |
| **Opsi Terpilih**   | A (+ Bootstrap untuk halaman auth, Tailwind untuk view bawaan, AdminLTE untuk `layouts/lte`) |
| **Cakupan**         | `public/css/main pages/*`, `public/css/user pages/*`                                       |
| **Tanggal Berlaku** | 2025-09-20                                                                                     |
| **Evaluasi Ulang**  | Bila jumlah layar bertambah > 50 atau butuh dark mode                                          |

#### Alasan (Rationale)

1. **Tanpa dependensi build** — `php artisan serve` sudah cukup; tidak ada risiko CSS hilang saat lupa `npm run dev`.
2. **Identitas terkontrol** — biru `#1e3a8a` + emas `#ffd700` diterapkan persis sesuai keinginan.
3. **Cepat** — satu file per halaman/area, langsung terlihat hasilnya.
4. **Tidak ada konflik spesifisitas** — tidak perlu melawan utility framework.

#### Keputusan Turunan

| Area                  | Konsekuensi                                                                        |
| :-------------------- | :--------------------------------------------------------------------------------- |
| **Arsitektur**  | CSS dimuat via `asset()` per layout (`layouts/main`, `layouts/site`)         |
| **UI/UX**       | Token warna terdokumentasi manual di UI/UX Spec §3.8 (belum berupa CSS variables) |
| **Operasional** | Tidak ada minifikasi/purge otomatis                                                |
| **Tim**         | Menambah halaman = menambah file CSS + tautan di layout                            |

### Konsekuensi

#### Kelebihan

| # | Kelebihan             | Dampak Terukur                  |
| :- | :-------------------- | :------------------------------ |
| 1 | Tanpa build step      | Aplikasi jalan hanya dengan PHP |
| 2 | Kontrol visual penuh  | Identitas RSHP konsisten        |
| 3 | File kecil & terfokus | Rata-rata < 300 baris per file  |

#### Kekurangan

| # | Kekurangan                               | Dampak / Risiko                      | Mitigasi                                                     |
| :- | :--------------------------------------- | :----------------------------------- | :----------------------------------------------------------- |
| 1 | Nilai warna/spacing di-hardcode berulang | Perubahan tema harus find-replace    | Refactor ke CSS variables (backlog)                          |
| 2 | Nama folder ber-spasi (`main pages`)   | Path URL rawan salah ketik (`%20`) | Konsistenkan `asset()`; pertimbangkan rename ke kebab-case |
| 3 | Tidak ada minifikasi/versioning aset     | Cache busting manual                 | Tambahkan query string versi (backlog)                       |
| 4 | Pemuatan CSS per halaman                 | Request CSS bertambah                | Gabungkan bila perlu                                         |

#### Netral

- Bootstrap 5.2 (`resources/sass/app.scss`) hanya untuk halaman auth.
- Tailwind 4 (`resources/css/app.css`) hanya untuk view bawaan Laravel yang tidak dipakai di alur utama.
- AdminLTE 4 dipakai terbatas pada `layouts/lte` (dashboard varian baru).

#### Biaya & Usaha Implementasi

| Item                                   | Estimasi       |
| :------------------------------------- | :------------- |
| **Waktu implementasi**           | 4 hari/orang   |
| **Biaya infrastruktur tambahan** | Rp 0           |
| **Biaya pemeliharaan**           | ± 2 jam/bulan |
| **Kebutuhan pelatihan tim**      | Rendah         |

### Tindak Lanjut

| # | Aksi                                                     | Penanggung Jawab | Status |
| :- | :------------------------------------------------------- | :--------------- | :----- |
| 1 | Dokumentasikan token warna & tipografi di UI/UX Spec §3 | Fachriditya      | ✅     |
| 2 | Refactor ke CSS variables `:root`                      | Fachriditya      | ⬜     |
| 3 | Rename folder `main pages` → `main-pages`           | Fachriditya      | ⬜     |
| 4 | Tambahkan cache-busting `asset()` versi                | Fachriditya      | ⬜     |

### Referensi

- [`public/css/user pages/admin/admin-styles.css`](<../../public/css/user%20pages/admin/admin-styles.css>)
- [UI/UX Spec §3.8](../02-Specification-Doc/UIUX_SPEC-SIMRSPH.md)

---

## ADR-007: `laravel/ui` sebagai Scaffolding Autentikasi

| Field                       | Keterangan                                     |
| :-------------------------- | :--------------------------------------------- |
| **Nomor ADR**         | ADR-007                                        |
| **Judul**             | `laravel/ui` sebagai scaffolding autentikasi |
| **Tanggal**           | 2025-09-01                                     |
| **Pembuat Keputusan** | Fachriditya                                    |
| **Kategori**          | Arsitektur                                     |
| **Dampak (Impact)**   | Sedang                                         |
| **Terkait**           | Sec Spec §3.1 • API Spec §3.4               |

### Status

**`Accepted`** — 2025-09-01

### Konteks & Latar Belakang

#### Situasi

Dibutuhkan halaman login, register, dan reset password yang berfungsi cepat. Laravel 12 tidak lagi menyertakan scaffolding auth bawaan; pilihannya `laravel/ui`, Breeze, Jetstream, atau menulis sendiri.

#### Kekuatan yang Mempengaruhi (Forces)

| Kekuatan             | Deskripsi                                     | Prioritas |
| :------------------- | :-------------------------------------------- | :-------- |
| Kecepatan            | Auth harus jalan di awal proyek               | Tinggi    |
| Kesederhanaan        | Tidak butuh fitur 2FA/teams/API token         | Tinggi    |
| Kemudahan kustom     | Tampilan login harus bisa diganti CSS sendiri | Tinggi    |
| Ketergantungan build | Idealnya tanpa Node                           | Sedang    |

#### Masalah yang Harus Diselesaikan

> Bagaimana mendapatkan auth lengkap (login/register/reset/verifikasi) dengan kustomisasi visual penuh dan dependensi minimal?

#### Alternatif yang Dipertimbangkan

| Opsi                        | Deskripsi                                            | Kelebihan                                                                       | Kekurangan                                                                        | Biaya / Usaha |
| :-------------------------- | :--------------------------------------------------- | :------------------------------------------------------------------------------ | :-------------------------------------------------------------------------------- | :------------ |
| **A. `laravel/ui`** | Scaffold route + controller + view Blade + Bootstrap | Tanpa Node; controller jelas (`LoginController` bisa dikustom); sesuai materi | Bootstrap terikat; tidak ada 2FA                                                  | Rendah        |
| **B. Laravel Breeze** | Starter kit Tailwind/Blade                           | Modern; Tailwind; lengkap                                                       | Butuh Node; `LoginController` abstrak (sulit disisipi `session('user_role')`) | Sedang        |
| **C. Jetstream**      | Fortify + Livewire/Inertia                           | Fitur lengkap (2FA, teams)                                                      | Berat; over-engineering                                                           | Tinggi        |
| **D. Tulis sendiri**  | Route + controller manual                            | Kontrol penuh                                                                   | Rawan bug keamanan; makan waktu                                                   | Sedang        |

### Keputusan Utama

> **Kami memutuskan untuk memakai `laravel/ui`, karena menghasilkan controller auth yang konkret (memudahkan penyisipan logika role ke session), tidak memerlukan Node, dan sesuai materi perkuliahan.**

#### Rincian Keputusan

| Aspek                     | Rincian                                                                                           |
| :------------------------ | :------------------------------------------------------------------------------------------------ |
| **Opsi Terpilih**   | A                                                                                                 |
| **Cakupan**         | `Auth::routes(['verify' => true])` — login, register, logout, reset password, verifikasi email |
| **Tanggal Berlaku** | 2025-09-01                                                                                        |
| **Evaluasi Ulang**  | Bila butuh 2FA atau login sosial                                                                  |

#### Alasan (Rationale)

1. **Controller konkret** — `LoginController` milik aplikasi sendiri, sehingga `session(['user_role' => …])` dan `switch` redirect dashboard mudah ditambahkan.
2. **Tanpa Node** — view memakai Bootstrap yang sudah ter-bundle (`resources/sass/app.scss`).
3. **Sesuai materi** — materi PWBF menggunakan `laravel/ui` untuk topik autentikasi.
4. **Cukup lengkap** — reset password & verifikasi email sudah termasuk.

#### Keputusan Turunan

| Area                 | Konsekuensi                                                                                               |
| :------------------- | :-------------------------------------------------------------------------------------------------------- |
| **Arsitektur** | 6 controller di `App\Http\Controllers\Auth`; route auth di `web.php`                                  |
| **Data**       | Memakai tabel `user` legacy (`$primaryKey = 'iduser'`) — perlu override di `config/auth.php`/model |
| **Keamanan**   | Bcrypt hashing; CSRF; reset token di `password_reset_tokens`                                            |
| **UI/UX**      | Halaman auth memakai `login-styles.css` (kustom), bukan tampilan Bootstrap default                      |

### Konsekuensi

#### Kelebihan

| # | Kelebihan                   | Dampak Terukur                            |
| :- | :-------------------------- | :---------------------------------------- |
| 1 | Auth lengkap dalam < 1 hari | Login/register/reset berfungsi            |
| 2 | Controller dapat dikustom   | Logika `user_role` + redirect per peran |
| 3 | Tanpa Node                  | `php artisan serve` cukup               |

#### Kekurangan

| # | Kekurangan                      | Dampak / Risiko                        | Mitigasi                                         |
| :- | :------------------------------ | :------------------------------------- | :----------------------------------------------- |
| 1 | Terikat Bootstrap               | Perlu override CSS untuk tampilan RSHP | Sudah diganti `login-styles.css`               |
| 2 | Tidak ada 2FA/MFA               | Risiko jika dipakai produksi           | Backlog bila perlu                               |
| 3 | Tidak ada rate limiting default | Brute force                            | Tambahkan `throttle` (backlog)                 |
| 4 | `/register` terbuka           | User tanpa role                        | Tutup register atau auto-assign role 5 (backlog) |

#### Netral

- Tabel `password_reset_tokens` & `sessions` disediakan migrasi bawaan Laravel.

#### Biaya & Usaha Implementasi

| Item                                   | Estimasi       |
| :------------------------------------- | :------------- |
| **Waktu implementasi**           | 0,5 hari/orang |
| **Biaya infrastruktur tambahan** | Rp 0           |
| **Biaya pemeliharaan**           | Rendah         |
| **Kebutuhan pelatihan tim**      | Rendah         |

### Tindak Lanjut

| # | Aksi                                                                         | Penanggung Jawab | Status |
| :- | :--------------------------------------------------------------------------- | :--------------- | :----- |
| 1 | Kustom `LoginController` untuk `session('user_role')` + switch dashboard | Fachriditya      | ✅     |
| 2 | Ganti tampilan auth dengan `login-styles.css`                              | Fachriditya      | ✅     |
| 3 | Backlog: `throttle:5,1` pada `/login`                                    | Fachriditya      | ⬜     |
| 4 | Backlog: kebijakan `/register`                                             | Fachriditya      | ⬜     |

### Referensi

- [`app/Http/Controllers/Auth/LoginController.php`](../../app/Http/Controllers/Auth/LoginController.php)
- [Sec Spec §3.1](../02-Specification-Doc/SEC_SPEC-SIMRSPH.md)

---

## ADR-008: Primary Key Non-Konvensional Mengikuti Skema Legacy

| Field                       | Keterangan                                          |
| :-------------------------- | :-------------------------------------------------- |
| **Nomor ADR**         | ADR-008                                             |
| **Judul**             | Primary key non-konvensional mengikuti skema legacy |
| **Tanggal**           | 2025-08-21                                          |
| **Pembuat Keputusan** | Fachriditya                                         |
| **Kategori**          | Data                                                |
| **Dampak (Impact)**   | Tinggi                                              |
| **Terkait**           | Data Spec §2.1, §7.1 • Tech Spec §2.2           |

### Status

**`Accepted`** — 2025-08-21 → **⚠️ `Deprecated`** — 2025-12-20 (target: standarkan bertahap; lihat §Tindak Lanjut)

### Konteks & Latar Belakang

#### Situasi

Skema legacy (lihat ADR-002) memakai primary key dan foreign key dengan nama tidak konvensional: `iduser`, `idrole_user`, `id_dokter`, `id_perawat`, `idpet`, `idpemilik`, `idreservasi_dokter`, `iddetail_rekam_medis`, `idrekam_medis`, `idkategori`, `idkategori_klinis`, `idjenis_hewan`, `idras_hewan`, `idkode_tindakan_terapi`. Konvensi Laravel mengasumsikan `id`.

#### Kekuatan yang Mempengaruhi (Forces)

| Kekuatan             | Deskripsi                                                   | Prioritas |
| :------------------- | :---------------------------------------------------------- | :-------- |
| Kompatibilitas data  | Harus cocok dengan dump & kode yang sudah ada               | Tinggi    |
| Batas waktu          | Menulis ulang skema berisiko tinggi                         | Tinggi    |
| Kenyamanan ORM       | Konvensi `id` mempermudah route model binding             | Sedang    |
| Konsistensi internal | Nama PK sendiri tidak seragam (`iduser` vs `id_dokter`) | Sedang    |

#### Masalah yang Harus Diselesaikan

> Bagaimana memetakan tabel legacy ke Eloquent tanpa mengubah skema, sambil meminimalkan kesalahan relasi?

#### Alternatif yang Dipertimbangkan

| Opsi                                           | Deskripsi                                            | Kelebihan                                | Kekurangan                                       | Biaya / Usaha |
| :--------------------------------------------- | :--------------------------------------------------- | :--------------------------------------- | :----------------------------------------------- | :------------ |
| **A. Deklarasikan eksplisit di model**   | `$table`, `$primaryKey`, `$fillable` per model | Tanpa ubah DB; aman                      | Rawan lupa → error relasi; route binding manual | Rendah        |
| **B. Rename kolom ke konvensi `id`**   | ALTER TABLE semua PK & FK                            | Konvensi Laravel; route binding otomatis | Menyentuh 15 tabel + semua query; risiko tinggi  | Tinggi        |
| **C. Ganti nama tabel + kolom bertahap** | Migrasi bertahap dengan view/alias                   | Kompatibel sambil menuju konvensi        | Kompleks                                         | Tinggi        |

### Keputusan Utama

> **Kami memutuskan untuk mempertahankan nama primary key legacy dan mendeklarasikannya eksplisit di setiap model, karena menjamin kompatibilitas dengan skema & data yang ada tanpa risiko refactor besar.**

#### Rincian Keputusan

| Aspek                     | Rincian                                                                                                |
| :------------------------ | :----------------------------------------------------------------------------------------------------- |
| **Opsi Terpilih**   | A                                                                                                      |
| **Cakupan**         | 15 model Eloquent                                                                                      |
| **Tanggal Berlaku** | 2025-08-21                                                                                             |
| **Evaluasi Ulang**  | 2025-12-20 → diputuskan untuk **distandarkan bertahap** (status berubah menjadi `Deprecated`) |

#### Alasan (Rationale)

1. **Nol risiko data** — tidak ada perubahan skema, sehingga data & relasi tetap utuh.
2. **Cepat** — cukup menambah 2–3 baris per model.
3. **Terdokumentasi** — Data Spec §4 mencatat PK setiap tabel, sehingga developer baru tahu apa yang diharapkan.

#### Keputusan Turunan

| Area                  | Konsekuensi                                                                                                 |
| :-------------------- | :---------------------------------------------------------------------------------------------------------- |
| **Data**        | Setiap model wajib `protected $table`, `protected $primaryKey`, `public $incrementing`, `$fillable` |
| **Arsitektur**  | Relasi wajib menyebut nama FK eksplisit (`hasMany(Pet::class, 'idpemilik', 'idpemilik')`)                 |
| **Keamanan**    | Route model binding tidak otomatis → controller memakai `findOrFail($id)` manual (tetap aman)            |
| **Operasional** | Kesalahan nama FK baru muncul saat runtime → wajib uji manual per modul                                    |

### Konsekuensi

#### Kelebihan

| # | Kelebihan                      | Dampak Terukur                |
| :- | :----------------------------- | :---------------------------- |
| 1 | Kompatibel penuh dengan dump   | 0 perubahan data              |
| 2 | Cepat diterapkan               | 15 model selesai dalam 1 hari |
| 3 | Tidak menyentuh query existing | Risiko regresi rendah         |

#### Kekurangan

| # | Kekurangan                                       | Dampak / Risiko                                                                   | Mitigasi                                   |
| :- | :----------------------------------------------- | :-------------------------------------------------------------------------------- | :----------------------------------------- |
| 1 | Rawan lupa deklarasi                             | Error `Column not found` / relasi salah                                         | Checklist review model; uji setiap modul   |
| 2 | Nama tidak seragam (`iduser` vs `id_dokter`) | Developer mudah salah menebak                                                     | Kamus data di Data Spec §4                |
| 3 | Route model binding tidak otomatis               | Kode controller lebih eksplisit                                                   | Gunakan `findOrFail()` konsisten         |
| 4 | Sulit memakai fitur Eloquent lanjutan            | Mis. `Model::find()` massal, `route('x', $model)` butuh `getRouteKeyName()` | Tambahkan `getRouteKeyName()` bila perlu |

#### Netral

- Tidak ada pengaruh ke performa.
- Timpa konvensi = lebih banyak kode boilerplate per model.

#### Biaya & Usaha Implementasi

| Item                                   | Estimasi                       |
| :------------------------------------- | :----------------------------- |
| **Waktu implementasi**           | 1 hari/orang                   |
| **Biaya infrastruktur tambahan** | Rp 0                           |
| **Biaya pemeliharaan**           | ± 1 jam/bulan                 |
| **Kebutuhan pelatihan tim**      | Sedang (perlu tahu nama kolom) |

### Tindak Lanjut

| # | Aksi                                                                                         | Penanggung Jawab | Status |
| :- | :------------------------------------------------------------------------------------------- | :--------------- | :----- |
| 1 | Deklarasikan `$table`/`$primaryKey`/`$fillable` di 15 model                            | Fachriditya      | ✅     |
| 2 | Catat PK & FK setiap tabel di Data Spec §4                                                  | Fachriditya      | ✅     |
| 3 | **(Deprecation)** Standarkan ke konvensi `id` + `{tabel}_id` pada rilis berikutnya | Fachriditya      | ⬜     |
| 4 | Sertakan `getRouteKeyName()` selama transisi                                               | Fachriditya      | ⬜     |

### Referensi

- [`app/Models/`](../../app/Models)
- [Data Spec §4 Kamus Data](../02-Specification-Doc/DATA_SPEC-SIMRSPH.md)

---

**Navigasi:** [← README Proyek](../../README.md) | [← Tech Spec](../02-Specification-Doc/TECH_SPEC-SIMRSPH.md) | [RTM →](RTM-SIMRSPH.md) | [STP →](STP-SIMRSPH.md)
