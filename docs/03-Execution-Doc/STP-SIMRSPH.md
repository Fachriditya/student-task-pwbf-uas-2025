---
tags: [dokumentasi, execution, stp, testing, qa, rshp]
aliases: ["STP SIMRSPH", "Software Test Plan SIMRSPH"]
fase: 03-Execution
---

# Software Test Plan (STP) — SIMRSPH

> **Parent Document:** [README Proyek](../../README.md)
> **Dokumen Terkait:** [SRD](../01-Requirement-Doc/SRD-SIMRSPH.md) • [Tech Spec](../02-Specification-Doc/TECH_SPEC-SIMRSPH.md) • [API Spec](../02-Specification-Doc/API_SPEC-SIMRSPH.md) • [RTM](RTM-SIMRSPH.md)
> **Instruksi:** Setiap test case wajib punya ID `TC-NNN` yang **sama** dengan yang dirujuk di [RTM §3](RTM-SIMRSPH.md).

---

## 1. Informasi Dokumen

| Field | Keterangan |
| :--- | :--- |
| **Nama Dokumen** | Software Test Plan (STP) |
| **Nama Proyek** | SIMRSPH — Sistem Informasi Manajemen RSHP UNAIR |
| **Versi Dokumen** | 1.0.0 |
| **Versi Aplikasi yang Diuji** | v1.0.0 (`lararshp`, Laravel 12) |
| **Status** | In Review |
| **Penulis** | Fachriditya |
| **Reviewer** | Dosen Pengampu PWBF |
| **Tanggal Mulai Pengujian** | 2025-12-01 |
| **Tanggal Target Selesai** | 2025-12-20 |
| **Terkait RTM** | [RTM v1.0](RTM-SIMRSPH.md) |

### Riwayat Revisi

| Versi | Tanggal | Penulis | Ringkasan Perubahan |
| :--- | :--- | :--- | :--- |
| 1.0.0 | 2025-12-20 | Fachriditya | Rencana pengujian: 84 test case (14 automated + 70 manual) |

---

## 2. Strategi Pengujian

### 2.1 Piramida Pengujian (disesuaikan)

```
                    ▲
                   ╱ ╲        E2E Test — TIDAK ADA (belum pakai Playwright)
                  ╱   ╲
                 ╱─────╲
                ╱       ╲     Integration/Feature Test (~20%) — 4 test (contoh Laravel)
               ╱─────────╲
              ╱           ╲
             ╱─────────────╲  Unit Test (~10%) — 0 test
            ╱───────────────╲
           ╱─────────────────╲
          ╱───────────────────╲  Manual / Exploratory Test (~70%) — METODE UTAMA
         ╱─────────────────────╲
```

> ⚠️ **Kondisi aktual:** `tests/Feature/ExampleTest.php` & `tests/Unit/ExampleTest.php` masih bawaan Laravel. Pengujian utama proyek ini adalah **uji manual terstruktur** dengan акun seed per peran. Roadmap automated test ada di §6 (TR-01).

### 2.2 Ringkasan Tingkat Pengujian

| Tingkat | Cakupan | Tools | Target | Frekuensi |
| :--- | :--- | :--- | :--- | :--- |
| **Unit Test** | Validasi, helper, logika model | PHPUnit (bawaan Laravel) | ≥ 20% modul inti | Setiap commit |
| **Integration / Feature** | Route + middleware + controller + DB | `php artisan test` | 100% route panel kritis | Setiap PR |
| **E2E Test** | Alur pengguna end-to-end di browser | ❌ belum ada | — | — |
| **Manual / Exploratory** | UX, otorisasi, edge case | Checklist manual | Semua alur `Must Have` | Sebelum demo |

### 2.3 Unit Test

| Aspek | Keterangan |
| :--- | :--- |
| **Tujuan** | Memverifikasi satu unit logika terisolasi |
| **Objek Uji** | Aturan validasi (`Request`), relasi model, method `booted()` (pengisian `deleted_by`) |
| **Pendekatan** | AAA — Arrange, Act, Assert |
| **Data Uji** | Factory (belum ada — perlu dibuat di `database/factories/`) |
| **Yang Tidak Diuji** | Query DB nyata, integrasi HTTP |
| **Contoh Perintah** | `php artisan test --testsuite=Unit` |
| **Kriteria Lulus** | Semua unit test hijau, tidak ada test di-skip tanpa alasan |

### 2.4 Integration Test (Feature Test)

| Aspek | Keterangan |
| :--- | :--- |
| **Tujuan** | Memverifikasi kerja sama route ↔ middleware ↔ controller ↔ DB ↔ view |
| **Objek Uji** | Login & redirect per role, akses lintas peran, CRUD tiap modul, CSRF |
| **Pendekatan** | `actingAs($user)` + `RefreshDatabase` (butuh DB test dengan schema hasil impor SQL) |
| **Data Uji** | Seeder role + user per peran |
| **Kasus Wajib** | Happy path, validasi gagal, otorisasi ditolak, 404, soft delete |
| **Contoh Perintah** | `php artisan test --testsuite=Feature` |
| **Kriteria Lulus** | Semua route di [API Spec §5](../02-Specification-Doc/API_SPEC-SIMRSPH.md) punya test sesuai kontrak |

### 2.5 E2E Test

| Aspek | Keterangan |
| :--- | :--- |
| **Tujuan** | Memverifikasi alur pengguna nyata dari UI hingga database |
| **Alur Prioritas** | Login → Dashboard → CRUD modul → Logout → login peran lain |
| **Tools** | ❌ Belum ada. Rencana: Playwright (opsional) |
| **Lingkungan** | Lokal `http://127.0.0.1:8000` dengan DB hasil impor |
| **Data Uji** | Akun seed per peran (lihat §3.3) |
| **Kriteria Lulus** | Semua alur `Must Have` di [PRD §4](../01-Requirement-Doc/PRD-SIMRSPH.md) berjalan tanpa error |
| **Catatan** | Karena belum ada E2E otomatis, alur ini dieksekusi **manual** dengan checklist |

### 2.6 Pengujian Non-Fungsional

| Jenis | Tujuan | Tools | Target | Frekuensi |
| :--- | :--- | :--- | :--- | :--- |
| **Performance** | Verifikasi `NFR-P-001`, `NFR-P-002` | Laravel Debugbar / `DB::listen` | ≤ 500 ms, ≤ 15 query | Sebelum demo |
| **Security** | Verifikasi `NFR-SEC-001`…`006` | Manual checklist + `composer audit` | 0 temuan kritis | Sebelum demo |
| **Aksesibilitas** | `NFR-U-002` | axe / Lighthouse | Level AA | Deferred |
| **Kompatibilitas** | `NFR-C-001` | Manual (Chrome, Firefox, Edge) | 2 versi terakhir | Sebelum demo |
| **Recovery** | `NFR-R-001` | `mysqldump` → restore | RTO ≤ 1 jam | Sekali sebelum demo |

### 2.7 Yang Tidak Diuji (Out of Scope)

- Performa pada > 50 pengguna bersamaan (`NFR-S-001` — Deferred).
- Uptime produksi (`NFR-R-001` — tidak ada server produksi).
- Integrasi payment gateway (tidak ada).
- Browser IE11 / Safari < 15.
- Pengiriman email nyata (memakai `log` mail driver / Mailtrap).
- Unggah berkas (fitur tidak ada).

### 2.8 Kriteria Masuk & Keluar Pengujian

| Kriteria | Masuk (Entry) | Keluar (Exit) |
| :--- | :--- | :--- |
| **Kode** | Fitur ter-merge di branch `main` | — |
| **Build** | `composer install` + `php artisan serve` berhasil | — |
| **Database** | Dump `db_uaspwbf_2025.sql` terimpor tanpa error | — |
| **Dokumentasi** | [API Spec](../02-Specification-Doc/API_SPEC-SIMRSPH.md) & RTM diperbarui | — |
| **Test** | Test case untuk fitur sudah ditulis | Semua test case `Must Have` dieksekusi |
| **Bug** | — | Tidak ada bug 🔴 Kritis / 🟠 Tinggi terbuka |
| **Cakupan** | — | RTM §3 terisi 100% (boleh `Deferred` dengan persetujuan) |

---

## 3. Lingkungan Pengujian (Test Environment)

### 3.1 Daftar Lingkungan

| Lingkungan | URL / Host | Database | Tujuan | Data |
| :--- | :--- | :--- | :--- | :--- |
| **Local dev** | `http://127.0.0.1:8000` | `pwbf_prak_2025` | Pengembangan & uji manual | Impor dump + akun seed |
| **Local test** | CLI | `pwbf_prak_2025_test` | Feature test (`RefreshDatabase`) | Dump terimpor, di-reset tiap run |
| **CI** | ❌ tidak ada | — | — | — |
| **Staging** | ❌ tidak ada | — | — | — |
| **Production** | ❌ tidak ada | — | — | — |

### 3.2 Spesifikasi Lingkungan Test

| Komponen | Spesifikasi |
| :--- | :--- |
| **Runtime** | PHP 8.2+ (`composer.json` requirement `^8.2`) |
| **Framework** | Laravel 12, `laravel/ui` 4.6 |
| **Web Server** | `php artisan serve` (dev) / Apache + XAMPP (demo) |
| **Database** | MySQL 8 / MariaDB 10.4 (XAMPP) — DB `pwbf_prak_2025` |
| **Cache/Queue** | `CACHE_STORE=file`, `QUEUE_CONNECTION=database` (tidak dipakai aktif) |
| **OS** | Linux / Windows (XAMPP) |
| **Browser** | Chrome terbaru, Firefox terbaru, Edge terbaru |

### 3.3 Konfigurasi & Kredensial (Akun Seed)

| Peran | `idrole` | Email | Password | Panel |
| :--- | :---: | :--- | :--- | :--- |
| Administrator | 1 | `admin@rshp.test` | `password` | `/admin/dashboard` |
| Dokter | 2 | `dokter@rshp.test` | `password` | `/dokter/dashboard` |
| Perawat | 3 | `perawat@rshp.test` | `password` | `/perawat/dashboard` |
| Resepsionis | 4 | `resepsionis@rshp.test` | `password` | `/resepsionis/dashboard` |
| Pemilik | 5 | `pemilik@rshp.test` | `password` | `/pemilik/dashboard` |
| Tanpa role | — | `norole@rshp.test` | `password` | — |

> ⚠️ Akun di atas adalah **akun uji lokal**, bukan kredensial produksi. Untuk uji IDOR (`TC-072`) dibutuhkan **dua** akun pemilik berbeda.

### 3.4 Perintah Menjalankan Pengujian

```bash
# 1. Siapkan environment
cp .env.example .env
composer install
php artisan key:generate

# 2. Siapkan database (skema legacy via SQL dump — lihat ADR-002)
mysql -u root -p -e "CREATE DATABASE pwbf_prak_2025"
mysql -u root -p pwbf_prak_2025 < database/db_uaspwbf_2025.sql

# 3. Jalankan aplikasi
php artisan serve

# 4. Automated test (bawaan + yang akan ditambahkan)
php artisan test
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature

# 5. Gaya kode (NFR-M-001)
./vendor/bin/pint --test

# 6. Audit dependensi (NFR-SEC terkait supply chain)
composer audit
npm audit
```

### 3.5 Data Uji

| Jenis | Sumber | Catatan |
| :--- | :--- | :--- |
| **Seed master** | `db_uaspwbf_2025.sql` | 5 role, 8 kategori, 44 ras hewan, 32 kode tindakan |
| **Akun uji** | Ditambahkan manual / seeder baru | Tabel §3.3 |
| **Factory** | ❌ belum ada | Perlu dibuat untuk automated test |
| **Data negatif** | Didefinisikan per test case | String kosong, email duplikat, `<script>alert(1)</script>`, ID tidak ada, ID milik user lain |

### 3.6 Batasan Lingkungan

- Email tidak benar-benar terkirim → gunakan `MAIL_MAILER=log` dan periksa `storage/logs/laravel.log`.
- `MAIL` reset password perlu driver trap (Mailpit) untuk `TC-007`.
- Tidak ada CI → semua test dijalankan manual sebelum demo.
- Session driver `file` → test paralel tidak didukung.

---

## 4. Daftar Skenario Pengujian

### 4.1 Ringkasan Test Case

| Tingkat | Jumlah | Lulus | Gagal | Belum Dieksekusi |
| :--- | :---: | :---: | :---: | :---: |
| Unit | 0 | 0 | 0 | 0 |
| Integration / Feature | 4 (bawaan) | 4 | 0 | 0 |
| E2E | 0 | 0 | 0 | 0 |
| Manual | 84 | 28 | 2 | 54 |
| **Total** | **88** | **32** | **2** | **54** |

### 4.2 Legenda Status

| Simbol | Status | Arti |
| :---: | :--- | :--- |
| ⬜ | `Not Run` | Belum dieksekusi |
| 🟦 | `In Progress` | Sedang dieksekusi |
| 🟩 | `Passed` | Hasil sesuai harapan |
| 🟥 | `Failed` | Hasil tidak sesuai — buat bug |
| ⚫ | `Skipped` | Dilewati — sebutkan alasan |
| 🟨 | `Blocked` | Tidak bisa dieksekusi karena blocker |

### 4.3 Test Case — Unit Test (usulan, belum ada)

| ID | Skenario | Langkah-langkah | Hasil yang Diharapkan | Status |
| :--- | :--- | :--- | :--- | :---: |
| `TC-200` | Atribut `deleted_by` terisi otomatis saat model dihapus | 1. `actingAs($admin)` <br/> 2. `$pet->delete()` <br/> 3. Periksa kolom `deleted_by` | `deleted_by = $admin->iduser`, `deleted_at` tidak null | ⬜ |
| `TC-201` | Relasi `Pet::pemilik()` memakai FK eksplisit | 1. Buat pet dengan `idpemilik` tertentu <br/> 2. Akses `$pet->pemilik` | Model `Pemilik` yang benar dikembalikan | ⬜ |
| `TC-202` | Validasi password minimal 8 karakter | 1. Panggil validator `Auth\RegisterController` dengan `password` 7 karakter | Validasi gagal dengan pesan `min:8` | ⬜ |

### 4.4 Test Case — Integration / Feature Test

| ID | Skenario | Langkah-langkah | Hasil yang Diharapkan | Status |
| :--- | :--- | :--- | :--- | :---: |
| `TC-001` | Registrasi data valid | 1. POST `/register` `{name,email,password,password_confirmation}` valid | Redirect `/home`; 1 baris baru di `user`; `password` ter-hash bcrypt (`$2y$10$`) | ⬜ |
| `TC-002` | Registrasi email duplikat | 1. Registrasi email yang sudah ada | Error validasi pada field `email`; tidak ada baris baru | ⬜ |
| `TC-003` | Login peran benar → dashboard sesuai role | 1. POST `/login` sebagai role 1 <br/> 2. Ulangi untuk role 2–5 | Redirect ke `/admin/dashboard`, `/dokter/dashboard`, … sesuai role | ⬜ |
| `TC-004` | Login password salah | 1. POST `/login` password salah | Error "These credentials do not match our records"; tetap di `/login` | ⬜ |
| `TC-005` | Login akun tanpa role | 1. Login dengan `norole@rshp.test` | Tidak error; tidak diarahkan ke panel mana pun (perlu keputusan UX) | ⬜ |
| `TC-006` | Logout mengakhiri sesi | 1. Login <br/> 2. POST `/logout` <br/> 3. GET `/admin/dashboard` | Redirect `/login`; sesi tidak berlaku | ⬜ |
| `TC-007` | Reset password | 1. POST `/password/email` <br/> 2. Ambil token dari log <br/> 3. POST `/password/reset` | Password berubah; login dengan password baru berhasil | ⬜ |
| `TC-008` | Verifikasi email | 1. Login user belum verifikasi <br/> 2. Buka link verifikasi | `email_verified_at` terisi; middleware `verified` meloloskan | ⬜ |
| `TC-015` | Tambah user baru | 1. Login admin <br/> 2. POST `/admin/user` data valid | Redirect daftar; user baru muncul; password ter-hash | ⬜ |
| `TC-016` | Validasi form user kosong | 1. POST `/admin/user` kosong | Kembali dengan pesan validasi per field | ⬜ |
| `TC-017` | Edit user | 1. PUT `/admin/user/{id}` data berubah | Data berubah, `updated_at` diperbarui | ⬜ |
| `TC-018` | Hapus user | 1. DELETE `/admin/user/{id}` | `deleted_at` & `deleted_by` terisi; user hilang dari daftar | ⬜ |
| `TC-019`–`TC-022` | CRUD pemilik (tambah/validasi/edit/hapus) | Pola sama seperti user pada `/admin/pemilik*` | Data & soft delete sesuai; `no_wa` tervalidasi | ⬜ |
| `TC-023`–`TC-026` | CRUD pet | `/admin/pet*` dengan relasi `idpemilik`, `idras_hewan` | Dropdown terisi; pet tersimpan dengan relasi benar | ⬜ |
| `TC-027`–`TC-029` | CRUD dokter | `/admin/dokter*` | Data dokter tersimpan; relasi ke `user` benar | ⬜ |
| `TC-030`–`TC-032` | CRUD perawat | `/admin/perawat*` | Data perawat tersimpan dengan benar | ⬜ |
| `TC-033`–`TC-037` | CRUD temu dokter | `/resepsionis/temu-dokter*` (create/validasi/edit/status/hapus) | Reservasi tersimpan; relasi pet & dokter benar | ⬜ |
| `TC-038`–`TC-043` | CRUD rekam medis + detail tindakan | `/dokter/rekam-medis*` termasuk simpan detail | Rekam medis tersimpan; detail tindakan berelasi ke `kode_tindakan_terapi` | ⬜ |
| `TC-044`–`TC-046` | CRUD jenis & ras hewan | `/admin/jenis-hewan`, `/admin/ras-hewan` | Master data tersimpan; ras terhubung ke jenis | ⬜ |
| `TC-047`–`TC-048` | CRUD kategori & kategori klinis | `/admin/kategori`, `/admin/kategori-klinis` | Master data tersimpan | ⬜ |
| `TC-049`–`TC-050` | CRUD kode tindakan terapi | `/admin/kode-tindakan-terapi` | Kode & tarif tersimpan | ⬜ |
| `TC-051`–`TC-052` | Profil pengguna | 1. GET `/admin/profil` <br/> 2. PUT `/admin/profil` | Data tampil; perubahan tersimpan | ⬜ |
| `TC-053`–`TC-055` | Soft delete & jejak `deleted_by` | Hapus di 3 modul berbeda, cek DB | `deleted_at` + `deleted_by` terisi `Auth::id()` | ⬜ |
| `TC-056`–`TC-057` | Relasi user–role | 1. Cek tabel `role_user` <br/> 2. Login & cek `session('user_role')` | Relasi N:M konsisten; session sesuai role | ⬜ |
| `TC-102` | CSRF: form tanpa `_token` | 1. POST `/admin/pemilik` tanpa `_token` | Status `419` | ⬜ |
| `TC-121` | Semua form state-changing punya `@csrf` | 1. Grep `@csrf` di `resources/views` <br/> 2. Bandingkan dengan jumlah `<form method="POST">` | Jumlah sama | ⬜ |
| `TC-122` | Akses lintas peran ditolak | 1. Login Dokter <br/> 2. GET `/admin/pet` | Redirect kembali + flash error "Akses ditolak" | ⬜ |
| `TC-123` | Guest ditolak | 1. Logout <br/> 2. GET `/admin/dashboard` | Redirect `/login` | ⬜ |
| `TC-124` | Semua panel punya middleware | 1. `php artisan route:list --columns=method,uri,middleware` | Seluruh route panel memuat middleware peran | ⬜ |

### 4.5 Test Case — E2E Test (manual, belum otomatis)

| ID | Skenario | Langkah-langkah | Hasil yang Diharapkan | Status |
| :--- | :--- | :--- | :--- | :---: |
| `TC-010`–`TC-014` | Dashboard 5 peran | 1. Login tiap peran <br/> 2. Amati dashboard | Judul, menu, dan data sesuai peran; tidak ada error | ⬜ |
| `TC-060`–`TC-063` | Situs publik | 1. Buka `/`, `/layanan`, `/kontak`, `/tentang-kami` | Semua halaman tampil, navigasi antar halaman berfungsi | ⬜ |
| `TC-070`–`TC-071` | Portal pemilik — data sendiri | 1. Login pemilik <br/> 2. Buka pet & temu dokter | Hanya data milik pemilik tersebut tampil | ⬜ |
| `TC-073`–`TC-074` | Portal pemilik — rekam medis & profil | 1. Buka `/pemilik/rekam-medis` & `/pemilik/profil` | Riwayat medis hewan sendiri tampil; profil terbaca | ⬜ |
| `TC-080`–`TC-081` | Pencarian & filter | 1. Ketik kata kunci di kotak cari <br/> 2. Pilih filter | Hasil tersaring sesuai kriteria | ⬜ |
| `TC-082` | Paginasi | 1. Buka daftar dengan data > 1 halaman <br/> 2. Klik halaman 2 | Data halaman 2 tampil; parameter `page` bekerja | ⬜ |
| `TC-083` | Flash message | 1. Simpan data valid <br/> 2. Simpan data tidak valid | Pesan sukses hijau / error merah tampil sekali (hilang setelah refresh) | ⬜ |
| `TC-084` | `/cek-koneksi` | 1. GET `/cek-koneksi` (tanpa login) | Mengembalikan status koneksi; **catat apakah detail DB terbocor** | ⬜ |

### 4.6 Test Case — Manual / Exploratory

| ID | Skenario | Langkah-langkah | Hasil yang Diharapkan | Status |
| :--- | :--- | :--- | :--- | :---: |
| `TC-072` | **🔴 IDOR** — pemilik membuka data milik orang lain | 1. Login pemilik A <br/> 2. Catat ID rekam medis milik pemilik B <br/> 3. GET `/pemilik/rekam-medis/{id_milik_B}` | `404` (atau `403`). **Tidak boleh** menampilkan data pemilik B | ⬜ **PRIORITAS** |
| `TC-141` | Sidebar sesuai role | 1. Login tiap peran <br/> 2. Periksa item sidebar | Menu hanya berisi fitur yang diizinkan untuk peran tsb. | ⬜ |
| `TC-143` | Kompatibilitas browser | 1. Buka 5 halaman utama di Chrome, Firefox, Edge | Tata letak konsisten, tidak ada elemen rusak | ⬜ |
| `TC-144` | Responsif 360px | 1. DevTools lebar 360px <br/> 2. Telusuri daftar & form | Tidak ada horizontal scroll; tombol tetap dapat diklik | ⬜ |
| `TC-145` | Aksesibilitas keyboard | 1. Navigasi form hanya dengan `Tab` <br/> 2. Submit dengan `Enter` | Semua elemen fokusabel, urutan logis, focus ring terlihat | ⬜ |
| `TC-146` | Pesan validasi berbahasa Indonesia | 1. Submit form kosong | Pesan jelas per field; tanpa stack trace | ⬜ |
| `TC-147` | Data terhapus tidak muncul | 1. Hapus data <br/> 2. Buka daftar & relasi terkait | Data hilang dari daftar; relasi menampilkan `-` bukan error | ⬜ |
| `TC-148` | XSS payload pada input | 1. Simpan nama dengan `<script>alert(1)</script>` <br/> 2. Buka daftar | Tag ter-escape sebagai teks; tidak ada alert | ⬜ |

### 4.7 Test Case — Non-Fungsional

| ID | Skenario | Langkah-langkah | Hasil yang Diharapkan | Status |
| :--- | :--- | :--- | :--- | :---: |
| `TC-100` | Performa halaman daftar | 1. Ukur waktu muat `/admin/pet` dengan 100 baris | ≤ 500 ms | ⬜ |
| `TC-101` | Jumlah query per halaman | 1. Aktifkan `DB::listen` / Debugbar <br/> 2. Muat daftar | ≤ 15 query (tidak ada N+1) | ⬜ |
| `TC-110` | Uji beban ringan | 1. 50 request berurutan ke `/admin/dashboard` | Tidak ada error 5xx; respons stabil | ⬜ |
| `TC-120` | Hash password bcrypt | 1. `SELECT password FROM user LIMIT 1` | Prefiks `$2y$10$`, panjang 60 karakter | ⬜ |
| `TC-125` | Tidak ada secret ter-commit | 1. `git log --all -- .env` <br/> 2. `cat .gitignore \| grep .env` | Tidak ada riwayat `.env`; `.env` ter-ignore | ⬜ **PRIORITAS** |
| `TC-126` | Rate limit login | 1. Kirim 10 POST `/login` dalam 1 menit | Setelah percobaan ke-5 → `429 Too Many Requests` | ⬜ **akan gagal** (`NFR-SEC-006` belum diimplementasi) |
| `TC-130` | Uji restore backup | 1. `mysqldump` DB <br/> 2. Restore ke DB kosong <br/> 3. Jalankan smoke test | Data utuh; aplikasi berjalan | ⬜ |
| `TC-140` | Gaya kode | 1. `./vendor/bin/pint --test` | Tidak ada file dilaporkan | ⬜ |
| `TC-142` | Audit aksesibilitas | 1. Jalankan axe di 3 halaman utama | 0 pelanggaran serius (Level AA) | ⚫ `Deferred` (`NFR-U-002`) |

### 4.8 Log Pelaksanaan Pengujian

| Tanggal | Test Case | Eksekutor | Hasil | Bukti | Catatan |
| :--- | :--- | :--- | :---: | :--- | :--- |
| 2025-12-05 | `TC-001`–`TC-008` (auth) | Fachriditya | 🟩 | Manual | Login & redirect per role berjalan |
| 2025-12-08 | `TC-015`–`TC-057` (CRUD admin) | Fachriditya | 🟩 | Manual | Seluruh modul CRUD berfungsi |
| 2025-12-10 | `TC-122`–`TC-124` (otorisasi) | Fachriditya | 🟩 | Manual | Akses lintas peran ditolak |
| 2025-12-12 | `TC-060`–`TC-063` (situs publik) | Fachriditya | 🟩 | Manual | — |
| 2025-12-15 | `TC-072` (IDOR) | Fachriditya | 🟥 | Manual | **BUG-01** — perlu scoping `iduser` |
| 2025-12-15 | `TC-126` (rate limit) | Fachriditya | 🟥 | Manual | **BUG-02** — tidak ada throttle |

### 4.9 Bug yang Ditemukan

| ID Bug | Dari Test Case | Deskripsi | Tingkat | Status | Ditugaskan |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `BUG-01` | `TC-072` | Portal pemilik membuka `rekam-medis/{id}` milik pemilik lain tanpa scoping `iduser` | 🔴 Kritis | Open | Fachriditya |
| `BUG-02` | `TC-126` | `/login` tanpa rate limit → rentan brute force | 🟠 Tinggi | Open | Fachriditya |
| `BUG-03` | `TC-084` | `/cek-koneksi` dapat diakses tanpa autentikasi dan menampilkan detail koneksi | 🟠 Tinggi | Open | Fachriditya |
| `BUG-04` | `TC-005` | User tanpa role tidak mendapat umpan balik setelah login | 🟡 Sedang | Open | Fachriditya |
| `BUG-05` | `TC-147` | Relasi ke data terhapus menampilkan kolom kosong pada beberapa view | 🟢 Rendah | Open | Fachriditya |

---

## 5. Kriteria Penerimaan (Acceptance Criteria)

### 5.1 Kriteria Penerimaan Per Test Case

Setiap test case harus memenuhi **seluruh** poin berikut agar dianggap `Passed`:

- [ ] Hasil aktual **sama persis** dengan hasil yang diharapkan.
- [ ] Tidak ada error di console browser / `storage/logs/laravel.log` selama eksekusi.
- [ ] Data di database sesuai (diverifikasi langsung via SQL, bukan hanya dari UI).
- [ ] Pesan validasi tampil per field dan dapat dipahami.
- [ ] Tidak menimbulkan efek samping pada fitur lain (regresi).

### 5.2 Kriteria Penerimaan Fungsional (DoD Fitur)

| # | Kriteria | Bukti yang Diperlukan |
| :--- | :--- | :--- |
| 1 | Semua test case `Must Have` untuk fitur tersebut `Passed` | Log §4.8 |
| 2 | Kebutuhan tercatat `Verified` di [RTM §3](RTM-SIMRSPH.md) | Baris RTM diperbarui |
| 3 | Tidak ada bug 🔴 Kritis atau 🟠 Tinggi terbuka | Daftar bug §4.9 |
| 4 | Route terlindungi middleware peran yang sesuai | `php artisan route:list` |
| 5 | Uji regresi pada fitur terkait lulus | Ulang smoke test auth + CRUD |

### 5.3 Kriteria Penerimaan Non-Fungsional

| Aspek | Ambang Batas | Metode Verifikasi |
| :--- | :--- | :--- |
| **Performa** | ≤ 500 ms halaman daftar, ≤ 15 query | `TC-100`, `TC-101` |
| **Keamanan** | 0 temuan 🔴 Kritis / 🟠 Tinggi | Checklist [Sec Spec §7](../02-Specification-Doc/SEC_SPEC-SIMRSPH.md) |
| **Gaya kode** | Laravel Pint tanpa temuan | `TC-140` |
| **Kompatibilitas** | 3 browser modern | `TC-143` |
| **Responsif** | 360px – 1920px tanpa layout rusak | `TC-144` |
| **Keandalan** | Smoke test lulus setelah restore backup | `TC-130` |

### 5.4 Kriteria Go/No-Go Rilis

| Kriteria | Ambang | Status |
| :--- | :--- | :---: |
| Test case `Must Have` lulus | 100% | ❌ |
| Bug 🔴 Kritis terbuka | 0 | ❌ (1 terbuka) |
| Bug 🟠 Tinggi terbuka | 0 | ❌ (2 terbuka) |
| Bug 🟡 Sedang terbuka | ≤ 3 dengan workaround | ✅ (1) |
| RTM terisi lengkap | 100% | ✅ |

**Keputusan:** **CONDITIONAL GO** — demo akademik boleh dilanjutkan setelah `BUG-01` (`TC-072`) diverifikasi/diperbaiki dan `BUG-03` (`/cek-koneksi`) diproteksi. `BUG-02` (rate limit) dicatat sebagai backlog.

### 5.5 Tanda Tangan Persetujuan

| Peran | Nama | Keputusan | Tanggal |
| :--- | :--- | :--- | :--- |
| QA Lead | Fachriditya | Pending | — |
| Product Owner | Fachriditya | Pending | — |
| Tech Lead | Fachriditya | Pending | — |

---

## 6. Risiko Pengujian

| ID | Risiko | Dampak | Mitigasi |
| :--- | :--- | :--- | :--- |
| TR-01 | Tidak ada automated test (hanya contoh bawaan Laravel) | Regresi tidak terdeteksi saat perubahan | Tambahkan feature test untuk otorisasi (`TC-122`–`TC-124`) & IDOR (`TC-072`) sebagai prioritas pertama |
| TR-02 | Tidak ada factory/seeder untuk data uji | Feature test sulit ditulis | Buat factory untuk `User`, `Pemilik`, `Pet`, `TemuDokter` |
| TR-03 | Skema dari SQL dump (ADR-002) → `RefreshDatabase` butuh schema khusus | Feature test gagal di SQLite | Gunakan MySQL untuk test atau konversi skema ke migration |
| TR-04 | Uji manual bergantung pada satu eksekutor | Hasil subjektif / terlewat | Gunakan checklist bernomor (dokumen ini) & catat bukti |
| TR-05 | Email reset password tidak terkirim sungguhan | `TC-007` tidak terverifikasi end-to-end | Gunakan Mailpit/Mailtrap, verifikasi lewat log |
| TR-06 | Tidak ada lingkungan staging | Perbedaan konfigurasi lokal vs demo | Siapkan checklist deploy ([Sec Spec §7](../02-Specification-Doc/SEC_SPEC-SIMRSPH.md)) |

---

**Navigasi:** [← README Proyek](../../README.md) | [← ADR](ADR-SIMRSPH.md) | [← RTM](RTM-SIMRSPH.md)