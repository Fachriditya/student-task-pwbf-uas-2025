---
tags: [dokumentasi, spesifikasi, arsitektur, tech-spec, laravel, rshp]
aliases: ["Tech Spec SIMRSPH", "Technical Specification SIMRSPH"]
fase: 02-Specification
---

# Technical Specification (Tech Spec) — SIMRSPH (Sistem Informasi Manajemen RSHP UNAIR)

> **Parent Document:** [README Proyek](../../README.md)
> **Dokumen Terkait:** [SRD](../01-Requirement-Doc/SRD-SIMRSPH.md) • [UI/UX Spec](UIUX_SPEC-SIMRSPH.md) • [Sec Spec](SEC_SPEC-SIMRSPH.md) • [API Spec](API_SPEC-SIMRSPH.md) • [Data Spec](DATA_SPEC-SIMRSPH.md) • [ADR](../03-Execution-Doc/ADR-SIMRSPH.md)

---

## 1. Informasi Dokumen

| Field | Keterangan |
| :--- | :--- |
| **Nama Dokumen** | Technical Specification |
| **Nama Proyek** | SIMRSPH — Sistem Informasi Manajemen RSHP UNAIR |
| **Versi** | 1.0.0 |
| **Status** | Draft |
| **Penulis** | Fachriditya |
| **Reviewer** | Dosen Pengampu PWBF |
| **Tanggal** | 2025-12-20 |
| **Referensi SRD** | [SRD versi 1.0.0](../01-Requirement-Doc/SRD-SIMRSPH.md) |

---

## 2. Arsitektur Utama

### 2.1 Gaya Arsitektur (Architecture Style)

| Aspek | Pilihan | Alasan |
| :--- | :--- | :--- |
| **Pola Utama** | Monolith (Laravel MVC) | Skala akademik, 1 developer, tanpa kebutuhan scaling horizontal |
| **Pola Lapisan (Layered)** | Route → Middleware → Controller → Model (Eloquent) → View (Blade) | Mengikuti konvensi Laravel; lapisan service belum diperlukan karena logika bisnis sederhana (CRUD) |
| **Komunikasi Antar Modul** | In-process call (PHP function call antar controller/model) | Tidak ada API terpisah/queue antar modul; satu proses |
| **Model Rendering** | SSR (Blade Template Server-Side Rendering) + CSS statis | Cepat dikembangkan, SEO-friendly untuk situs publik, tanpa kebutuhan state kompleks |
| **Auth** | Session-based (guard `web`, driver `file`) | Sesuai scaffolding `laravel/ui`; tidak ada konsumen API mobile |

### 2.2 Prinsip Desain

1. **Separation of Concerns** — Controller hanya mengurus request/response & validasi; pemetaan data & relasi di Model; tampilan di Blade.
2. **Single Source of Truth untuk skema** — `database/db_uaspwbf_2025.sql` adalah definisi resmi skema. Model wajib mencerminkan skema itu secara eksplisit (`$table`, `$primaryKey`, `$fillable`, `$timestamps`).
3. **Eksplisit di atas konvensi (legacy-compatible)** — Primary key non-konvensional (`iduser`, `idrole_user`, `idreservasi_dokter`, `iddetail_rekam_medis`) selalu dideklarasikan manual, tidak mengandalkan konvensi `id` Laravel.
4. **Keamanan berlapis** — Otorisasi pada lapisan route (middleware peran) **dan** lapisan data (scoping query per pemilik).
5. **Konfigurasi via environment** — Kredensial DB, `APP_KEY`, `APP_DEBUG` di `.env`, tidak di-hardcode.
6. **Audit by default** — Soft delete + `deleted_by` pada semua entitas utama; tidak ada delete permanen dari UI.
7. **Pola CRUD seragam** — 14 modul admin memakai pola `index → create → store → edit → update → destroy` dengan penamaan route konsisten (`admin.[modul].[aksi]`).

### 2.3 Komponen Utama

| Komponen | Tanggung Jawab | Teknologi |
| :--- | :--- | :--- |
| **Client / Frontend** | Menyajikan halaman publik & panel; form CRUD | Blade + CSS statis (`public/css/main pages/`, `public/css/user pages/`), Bootstrap 5 (auth pages), Tailwind (halaman bawaan) |
| **Router** | Memetakan URL ke controller; mengelompokkan per peran | `routes/web.php` (site, auth, admin, dokter, perawat, resepsionis, pemilik) |
| **Middleware Peran** | Menolak akses lintas peran berdasarkan `session('user_role')` | 5 kelas di `app/Http/Middleware/` + alias di `bootstrap/app.php` |
| **Controller** | Validasi input, orkestrasi model, memilih view, redirect | `App\Http\Controllers\{Site,Auth,Admin,Dokter,Perawat,Resepsionis,Pemilik}` |
| **Model / ORM** | Pemetaan tabel legacy, relasi, soft delete + audit | Eloquent (15 model) + `SoftDeletes` |
| **Database** | Persistensi relasional (InnoDB, utf8mb4) | MySQL 8 / MariaDB 10.4 |
| **Session Store** | Menyimpan status login & `user_role` | Driver `file` (`storage/framework/sessions`) |
| **Cache / Queue** | Cache konfigurasi; queue `database` (belum dipakai untuk job bisnis) | File cache + tabel `jobs` |
| **Log** | Mencatat error & aktivitas | `storage/logs/laravel.log` (stack driver), `php artisan pail` |
| **Build Tool** | Kompilasi asset Sass/JS | Vite 7 + `laravel-vite-plugin` |

### 2.4 Pembagian Modul (Module Boundaries)

| Modul | Cakupan | Dependensi Internal |
| :--- | :--- | :--- |
| `Site` | Beranda, tentang kami, layanan, kontak, cek koneksi DB | — |
| `Auth` | Login, register, reset password, verifikasi email (laravel/ui) | `User`, `RoleUser` |
| `Master` (Admin) | Jenis hewan, ras hewan, kategori, kategori klinis, kode tindakan/terapi | — |
| `Identity` (Admin) | User, role, role_user, dokter, perawat | `RoleUser` |
| `Patient` | Pemilik, pet | `Identity` |
| `Registration` | Temu dokter (reservasi) | `Patient`, `Identity` |
| `Medical Record` | Rekam medis + detail (tindakan/terapi) | `Registration`, `Master` |
| `Dashboard` | 5 dashboard per peran (statistik ringkas) | Semua modul (read-only aggregate) |

> **Aturan:** Setiap modul peran (Dokter/Perawat/Resepsionis/Pemilik) memiliki controller sendiri di namespace-nya dan **tidak** memanggil controller peran lain. Query lintas modul dilakukan langsung via model dengan scoping yang sesuai.

---

## 3. Tech Stack

### 3.1 Stack Aplikasi

| Layer | Teknologi | Versi | Alasan Pemilihan | Alternatif yang Ditolak |
| :--- | :--- | :--- | :--- | :--- |
| **Bahasa** | PHP | ^8.2 | Requirement Laravel 12; sudah dikuasai | Node.js — materi kuliah berbasis PHP |
| **Backend** | Laravel | ^12.0 | Ekosistem lengkap (ORM, auth, middleware), sesuai materi PWBF | CodeIgniter — fitur lebih minim |
| **Auth Scaffolding** | laravel/ui | ^4.6 | View & route auth siap pakai, dapat dikustom (tampilan CSS sendiri) | Breeze/Jetstream — butuh Node/Tailwind lebih banyak |
| **Frontend** | Blade Template | bawaan | SSR sederhana, tanpa build step kompleks | React/Vue SPA — overhead tidak sepadan |
| **Styling** | CSS statis + Bootstrap 5.2 + Tailwind 4 | ^5.2 / ^4.0 | CSS statis untuk desain situs & panel; Bootstrap untuk form auth; Tailwind hanya di view bawaan | Tailwind penuh — kurva belajar & build lebih berat |
| **Database** | MySQL / MariaDB | ≥ 8.0 / ≥ 10.4 | Relasional kuat, tersedia di lingkungan lab (XAMPP) | SQLite — tidak mendukung seluruh kebutuhan FK |
| **ORM** | Eloquent | bawaan | Pemetaan tabel legacy mudah via `$table`/`$primaryKey` | Query Builder murni — lebih verbose |
| **Session** | File driver | bawaan | Deployment single-node, tanpa dependensi Redis | Redis — infrastruktur tambahan |
| **Testing** | PHPUnit | ^11.5 | Bawaan Laravel, integrasi `php artisan test` | Pest — dependensi tambahan |
| **Linter/Formatter** | Laravel Pint | ^1.24 | PSR-12 otomatis, config minimal | PHP_CodeSniffer manual |
| **Build Tool** | Vite | ^7.0 | Cepat, terintegrasi Laravel | Webpack — lebih lambat & konfigurasi berat |
| **Dev Utilitas** | Pail, Tinker, Sail | bawaan | Log realtime, REPL, container opsional | — |

### 3.2 Stack Infrastruktur

| Kebutuhan | Layanan / Tools | Keterangan |
| :--- | :--- | :--- |
| **Hosting** | Lokal: XAMPP/Laragon (`php artisan serve`). Produksi: VPS kampus | Tanpa cloud berbayar pada fase akademik |
| **Web Server** | Apache (XAMPP) / PHP built-in server | `public/` sebagai document root |
| **Container** | Laravel Sail (Docker) — opsional | Belum dipakai pada alur utama |
| **Object Storage** | Tidak ada | Gambar/video profil disimpan langsung di `public/images`, `public/videos` |
| **Email** | SMTP / Mailpit (dev) | Hanya untuk reset password & verifikasi (opsional) |
| **Monitoring** | Tidak ada tool khusus | Cek manual `/cek-koneksi` + `storage/logs/laravel.log` |
| **Logging** | File log (stack driver) | `php artisan pail` untuk realtime |
| **DNS & TLS** | N/A pada dev; disarankan Cloudflare/Let's Encrypt untuk produksi | Wajib HTTPS saat `APP_ENV=production` |

### 3.3 Library / Package Penting

| Package | Fungsi | Alasan Dipakai |
| :--- | :--- | :--- |
| `laravel/framework` | Framework utama | Router, ORM, middleware, session, validasi |
| `laravel/ui` | Scaffolding login/register/reset password | Mempercepat modul auth + materi perkuliahan |
| `laravel/tinker` | REPL interaktif | Debug data & query saat verifikasi skema |
| `laravel/pail` | Tail log realtime | Mempercepat diagnosis error |
| `laravel/pint` | Formatter PSR-12 | Konsistensi gaya kode |
| `fakerphp/faker` | Data dummy | Persiapan factory & seeder (masa depan) |
| `nunomaduro/collision` | Error handling CLI | Pesan error `php artisan` lebih terbaca |
| `mockery/mockery` | Mocking di test | Dasar penulisan unit test |
| `phpunit/phpunit` | Test runner | Eksekusi `composer test` |

---

## 4. Diagram Sistem

### 4.1 Arsitektur Tingkat Tinggi

```
                          ┌──────────────────────────────┐
   [Browser: Publik /     │   Apache / artisan serve      │
    Resepsionis / Dokter /│   (document root: public/)    │
    Perawat / Pemilik /   │                               │
    Admin]  ─────────────▶│   routes/web.php              │
                          └───────────────┬───────────────┘
                                          │
                                          ▼
                          ┌──────────────────────────────┐
                          │  Middleware (web group)       │
                          │  • VerifyCsrfToken            │
                          │  • StartSession               │
                          │  • isAdmin/isDokter/…         │ ◀── cek session('user_role')
                          └───────────────┬───────────────┘
                                          ▼
                          ┌──────────────────────────────┐
                          │  Controller (per namespace)   │
                          │  • Validasi request           │
                          │  • Orkestrasi Eloquent        │
                          │  • Pilih view / redirect      │
                          └───────────────┬───────────────┘
                          ┌───────────────┴───────────────┐
                          ▼                               ▼
              ┌───────────────────────┐       ┌───────────────────────┐
              │  Eloquent Models (15) │       │  Blade Views          │
              │  SoftDeletes +        │       │  layouts/main         │
              │  deleted_by audit     │       │  layouts/site, lte    │
              └───────────┬───────────┘       └───────────────────────┘
                          ▼
              ┌───────────────────────┐       ┌───────────────────────┐
              │  MySQL / MariaDB      │       │  storage/framework/   │
              │  (InnoDB, utf8mb4)    │       │  sessions, cache, log │
              └───────────────────────┘       └───────────────────────┘
```

### 4.2 Alur Request (Sequence Diagram — Login)

```
Browser         Middleware(web)     LoginController      User/RoleUser        Session         DB
   │                  │                    │                  │                │             │
   │─ POST /login ───▶│                    │                  │                │             │
   │                  │─ CSRF check ──────▶│                  │                │             │
   │                  │                    │─ find by email ───────────────────────────────▶│
   │                  │                    │◀─ user + roles ──────────────────────────────── │
   │                  │                    │─ Hash::check ────│                │             │
   │                  │                    │  (gagal) ─▶ redirect back + error│             │
   │                  │                    │  (lolos)         │                │             │
   │                  │                    │─ Auth::login ───▶│                │             │
   │                  │                    │─ put(user_role…) ───────────────▶│             │
   │                  │                    │─ switch(idrole) → route(dashboard)│             │
   │◀─ 302 dashboard ─│◀───────────────────│                  │                │             │
```

### 4.3 Alur Otorisasi Peran (Authorization Flow)

```
Request ke /admin/... | /dokter/... | /perawat/... | /resepsionis/... | /pemilik/...
        │
        ▼
[Route masuk ke grup dengan middleware peran]
        │
        ▼
[Middleware membaca session('user_role')]
        │
   ┌────┴─────────────────────────┐
   ▼ cocok                        ▼ tidak cocok / null
[Lanjut ke Controller]      [Tolak akses → redirect/403]
```

### 4.4 Alur Data Klinik (Entity Flow)

```
[user] ──1:1──▶ [dokter] / [perawat] / [pemilik]
   │                    │                  │
   └──N:M via [role_user] ┘                 │
                                            ▼
                                       [pemilik] ──1:N──▶ [pet] ──N:1──▶ [ras_hewan] ──N:1──▶ [jenis_hewan]
                                                             │
                                                             ▼
                                                    [temu_dokter] ──N:1──▶ [dokter]
                                                             │
                                                             ▼
                                                    [rekam_medis] ──N:1──▶ [role_user (dokter_pemeriksa)]
                                                             │
                                                             ▼
                                                    [detail_rekam_medis] ──N:1──▶ [kode_tindakan_terapi]
                                                                                        │
                                                                        ┌───────────────┴───────────────┐
                                                                        ▼                               ▼
                                                                   [kategori]                  [kategori_klinis]
```

### 4.5 Diagram Deployment

```
[Pengguna: browser di jaringan kampus]
    │
    ▼
[XAMPP: Apache :80 / php artisan serve :8000]
    │── public/index.php  → Laravel bootstrap
    │── public/css, public/images, public/videos (aset statis)
    │
    ▼
[PHP-FPM / mod_php 8.2] ── Laravel 12
    │
    ▼
[MySQL/MariaDB :3306]  database: pwbf_prak_2025
    │
    ▼
[Backup: mysqldump harian → folder backup lokal/off-site]
```

---

## 5. Struktur Direktori

```
lararshp/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/               # Login, Register, ForgotPassword, ResetPassword, Verification, ConfirmPassword
│   │   │   ├── Site/               # SiteController (beranda + cekKoneksi)
│   │   │   ├── Admin/              # 14 controller CRUD (Dashboard, User, Role, Dokter, Perawat,
│   │   │   │                       #  JenisHewan, RasHewan, Kategori, KategoriKlinis, TindakanTerapi,
│   │   │   │                       #  Pemilik, Pet, TemuDokter, RekamMedis)
│   │   │   ├── Dokter/             # Dashboard, Dokter(profil), TemuDokter, RekamMedis, Pet
│   │   │   ├── Perawat/            # Dashboard, Perawat(profil), TemuDokter, RekamMedis, Pet
│   │   │   ├── Resepsionis/        # Dashboard, TemuDokter, Pemilik, Pet
│   │   │   └── Pemilik/            # Dashboard, Pemilik(profil), Pet, TemuDokter, RekamMedis (read-only)
│   │   └── Middleware/             # isAdmin, isDokter, isPerawat, isResepsionis, isPemilik
│   └── Models/                     # 15 model Eloquent
├── bootstrap/app.php               # Registrasi alias middleware peran
├── config/                         # app, database, session, filesystems, …
├── database/
│   ├── db_uaspwbf_2025.sql         # Skema + seed master (SQL dump)
│   ├── migrations/                 # Bawaan Laravel: users, cache, jobs
│   ├── factories/UserFactory.php
│   └── seeders/DatabaseSeeder.php
├── public/
│   ├── css/main pages/             # site/{home,layanan,kontak,tentang-kami}.css + components/main-menu.css
│   ├── css/user pages/             # admin/{admin-styles,form-styles}.css, login-styles.css, resepsionis/
│   ├── images/ videos/             # Aset profil RSHP
│   └── index.php
├── resources/
│   ├── css/app.css                 # Tailwind (view bawaan)
│   ├── js/app.js
│   ├── sass/app.scss               # Bootstrap (laravel/ui)
│   └── views/
│       ├── site/ auth/ admin/ dokter/ perawat/ resepsionis/ pemilik/
│       ├── layouts/{app,main,site}.blade.php + layouts/lte/
│       └── components/main-menu.blade.php
├── routes/web.php                  # Seluruh route
├── storage/                        # sessions, cache, logs
├── tests/{Feature,Unit}/
├── docs/                           # 📚 Dokumentasi 3 fase
├── composer.json  package.json  vite.config.js  phpunit.xml
└── README.md
```

### 5.1 Konvensi Penamaan (Naming Convention)

| Elemen | Konvensi | Contoh |
| :--- | :--- | :--- |
| **File/Kelas Controller** | PascalCase + suffix `Controller` | `TemuDokterController.php` |
| **Namespace** | `App\Http\Controllers\<Peran>` | `App\Http\Controllers\Resepsionis` |
| **Model** | PascalCase, singular, tanpa suffix | `TemuDokter.php`, `RekamMedis.php` |
| **Method Controller** | camelCase, resource-style | `index`, `create`, `store`, `edit`, `update`, `destroy`, `show` |
| **Nama Route** | `[peran].[modul].[aksi]` (kebab-case) | `admin.jenis-hewan.index`, `resepsionis.temu-dokter.store` |
| **Tabel Database** | snake_case, **singular** (mengikuti legacy) | `user`, `temu_dokter`, `rekam_medis` |
| **Kolom Database** | snake_case, prefix `id` untuk FK sesuai legacy | `iduser`, `idrole_user`, `idreservasi_dokter` |
| **Primary Key** | Bervariasi sesuai legacy | `iduser`, `id_dokter`, `idpet`, `idpemilik` |
| **View Blade** | kebab-case dalam folder modul | `resources/views/admin/temu-dokter/index.blade.php` |
| **Middleware** | camelCase dengan prefix `is` | `isAdmin.php`, `isResepsionis.php` |
| **CSS File** | kebab-case, folder berpola `main pages`/`user pages` | `public/css/main pages/site/home.css` |
| **Konstanta/Env** | UPPER_SNAKE_CASE | `APP_DEBUG`, `DB_DATABASE` |

---

## 6. Strategi Deployment

### 6.1 Lingkungan (Environments)

| Lingkungan | Tujuan | URL | Data |
| :--- | :--- | :--- | :--- |
| **Local** | Pengembangan & demo | `http://localhost:8000` (`artisan serve`) atau `http://localhost/lararshp/public` (XAMPP) | `pwbf_prak_2025` hasil impor SQL + data uji |
| **Testing** | Uji otomatis (`php artisan test`) | — | SQLite `:memory:` (lihat `phpunit.xml`) |
| **Staging** | Tidak tersedia | — | — |
| **Production** | Belum di-deploy; opsi server kampus | `https://rshp.[domain-kampus]` | Data asli RSHP |

### 6.2 Pipeline CI/CD

> **Status saat ini:** belum ada CI/CD. Karena repo tunggal & proyek akademik, verifikasi dilakukan manual.

```yaml
Rencana pipeline (GitHub Actions) — belum diimplementasikan:
  1. lint   → vendor/bin/pint --test
  2. test   → php artisan test (sqlite in-memory)
  3. build  → npm ci && npm run build
  4. deploy → (opsional) rsync ke server kampus + php artisan optimize
```

| Tahap | Trigger | Aksi | Gagal → |
| :--- | :--- | :--- | :--- |
| **CI (rencana)** | Pull Request | Pint check + PHPUnit | Blokir merge |
| **CD (rencana)** | Merge ke `main` | Deploy manual via SSH | Rollback ke commit sebelumnya |

### 6.3 Langkah Deployment Manual

```bash
# 1. Ambil kode terbaru
git pull origin main

# 2. Dependensi produksi
composer install --no-dev --optimize-autoloader
npm ci && npm run build          # opsional (CSS utama statis di public/)

# 3. Konfigurasi environment
cp .env.example .env
php artisan key:generate

# 4. Siapkan database (skema via dump SQL, bukan migrate)
mysql -u root -p -e "CREATE DATABASE pwbf_prak_2025 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
mysql -u root -p pwbf_prak_2025 < database/db_uaspwbf_2025.sql
php artisan migrate --graceful   # tabel bawaan: cache, jobs, sessions

# 5. Optimasi
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# 6. Pastikan APP_DEBUG=false dan document root mengarah ke public/
```

### 6.4 Strategi Rilis

| Aspek | Strategi | Catatan |
| :--- | :--- | :--- |
| **Model Rilis** | Recreate (restart service) | Tidak ada trafik tinggi; downtime singkat dapat diterima |
| **Versioning** | Semantic Versioning manual + tag git (`v0.1.0`) | Belum ada proses rilis formal |
| **Feature Flag** | Tidak | Fitur dirilis langsung |
| **Zero-Downtime** | Tidak | Single instance |

### 6.5 Rollback

```bash
# 1. Kembali ke commit/tag sebelumnya
git checkout <tag-sebelumnya>

# 2. Pulihkan dependensi & cache
composer install --no-dev --optimize-autoloader
php artisan optimize:clear && php artisan optimize

# 3. Jika skema berubah: pulihkan dari dump backup
mysql -u root -p pwbf_prak_2025 < backup/pwbf_prak_2025_YYYY-MM-DD.sql
```

**Kriteria rollback:** login gagal total / data rekam medis tidak tersimpan / error 500 pada alur pendaftaran / akses lintas peran terbuka.

### 6.6 Backup & Pemulihan (ringkas)

| Item | Frekuensi | Retensi | Lokasi |
| :--- | :--- | :--- | :--- |
| Database dump (`mysqldump`) | Harian (disarankan 02.00) | 14 hari | Folder `backup/` di luar `public/` + salinan off-site |
| Aset gambar/video profil | Setiap perubahan | Selamanya | Repo Git (`public/images`, `public/videos`) |
| Konfigurasi & secret (`.env`) | Setiap perubahan | Selamanya | Manajer sandi (tidak di repo) |

> Detail lengkap di [Data Spec §6](DATA_SPEC-SIMRSPH.md).

---

## 7. Risiko Teknis & Rencana Mitigasi

| ID | Risiko Teknis | Dampak | Mitigasi |
| :--- | :--- | :--- | :--- |
| TR-01 | Skema dikelola lewat dump SQL, bukan migration | Sulit melacak perubahan skema & rollback | Dokumentasikan perubahan di ADR; sediakan `migrations` bertahap (backlog) |
| TR-02 | Primary key & FK non-konvensional (`iduser`, `idrole_user`) | Salah relasi bila `$primaryKey`/`$foreignKey` tidak eksplisit | Selalu deklarasikan `$table`, `$primaryKey`, `$fillable`, dan nama FK pada relasi |
| TR-03 | Role ID hardcoded 1–5 di controller & view | Perubahan seed role merusak routing | Bekukan seed role; catat di ADR; pertimbangkan konstanta terpusat |
| TR-04 | Query N+1 pada daftar dengan relasi (pet → pemilik/ras) | Halaman daftar melambat | Gunakan eager loading (`with()`) di controller index |
| TR-05 | Tidak ada test otomatis | Regresi tidak terdeteksi | Tambahkan feature test login & RBAC (lihat STP); jalankan sebelum push |
| TR-06 | Session driver `file` | Tidak cocok untuk multi-node | Dokumentasikan single-node; pindah ke Redis bila scale out |
| TR-07 | `APP_DEBUG=true` terlanjur di produksi | Stack trace & kredensial bocor | Checklist deploy: `APP_DEBUG=false`, `APP_ENV=production` |
| TR-08 | CSS terpisah banyak file dengan nama ber-spasi (`main pages`) | Path URL rawan salah & sulit di-cache | Konsistenkan `asset('css/…')`; pertimbangkan rename folder bertanda hubung |
| TR-09 | Data uji & data nyata bercampur | Laporan tidak valid | Gunakan DB terpisah untuk demo/UAT |

---

## 8. Catatan Implementasi

- **Hal yang harus dihindari:** query di dalam loop (N+1); `Model::all()` pada tabel besar tanpa paginasi; `{!! !!}` untuk data dari pengguna (risiko XSS); menyimpan password tanpa `Hash::make()`; menambah route panel tanpa middleware peran.
- **Standar penulisan kode:** Laravel Pint (`vendor/bin/pint`), PSR-12; nama route mengikuti pola `[peran].[modul].[aksi]`.
- **Definition of Done:** kode berjalan di lokal + Pint lulus + `php artisan test` lulus + dokumentasi terkait diperbarui (`docs/` & ADR bila keputusan arsitektural) + diverifikasi manual untuk peran terkait.
- **Perintah harian:**

```bash
composer run dev     # serve + queue + pail + vite
php artisan test     # jalankan test
vendor/bin/pint      # format kode
php artisan route:list --path=admin   # verifikasi route & middleware
```

---

## 9. Lampiran

- [Data Spec — ERD & kamus data](DATA_SPEC-SIMRSPH.md)
- [Sec Spec — threat model & RBAC](SEC_SPEC-SIMRSPH.md)
- [API Spec — daftar route lengkap](API_SPEC-SIMRSPH.md)
- [ADR — keputusan arsitektur](../03-Execution-Doc/ADR-SIMRSPH.md)
- Skema sumber: [`database/db_uaspwbf_2025.sql`](../../database/db_uaspwbf_2025.sql)

---

**Navigasi:** [← README Proyek](../../README.md) | [← SRD](../01-Requirement-Doc/SRD-SIMRSPH.md) | [UI/UX Spec →](UIUX_SPEC-SIMRSPH.md) | [Sec Spec →](SEC_SPEC-SIMRSPH.md) | [API Spec →](API_SPEC-SIMRSPH.md) | [Data Spec →](DATA_SPEC-SIMRSPH.md)