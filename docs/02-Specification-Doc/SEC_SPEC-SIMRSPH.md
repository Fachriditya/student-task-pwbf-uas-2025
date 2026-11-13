---
tags: [dokumentasi, spesifikasi, keamanan, security, threat-model, rshp]
aliases: ["Sec Spec SIMRSPH", "Threat Model SIMRSPH"]
fase: 02-Specification
---

# Security Specification (Sec Spec) — SIMRSPH (Sistem Informasi Manajemen RSHP UNAIR)

> **Parent Document:** [README Proyek](../../README.md)
> **Dokumen Terkait:** [SRD §4.3](../01-Requirement-Doc/SRD-SIMRSPH.md) • [Tech Spec](TECH_SPEC-SIMRSPH.md) • [API Spec](API_SPEC-SIMRSPH.md) • [Data Spec](DATA_SPEC-SIMRSPH.md)
> **Instruksi:** Dokumen ini bersifat **internal & sensitif**. Jangan mencantumkan kredensial nyata — gunakan placeholder seperti `[SECRET_ROTATED]`.

---

## 1. Informasi Dokumen

| Field | Keterangan |
| :--- | :--- |
| **Nama Dokumen** | Security Specification |
| **Nama Proyek** | SIMRSPH — Sistem Informasi Manajemen RSHP UNAIR |
| **Versi** | 1.0.0 |
| **Status** | Draft (belum diaudit independen) |
| **Pemilik Keamanan (Security Owner)** | Fachriditya |
| **Penulis** | Fachriditya |
| **Tanggal** | 2025-12-20 |
| **Jadwal Review Berikutnya** | 2026-06-20 (minimal 6 bulan sekali) |
| **Klasifikasi** | Internal |

---

## 2. Pemodelan Ancaman (Threat Model)

### 2.1 Ringkasan Pendekatan

Metode yang digunakan: **STRIDE** (Spoofing, Tampering, Repudiation, Information Disclosure, Denial of Service, Elevation of Privilege) dipetakan ke **OWASP Top 10:2025**.

Konteks khusus SIMRSPH:

- Aplikasi **monolit server-rendered** (Blade) — permukaan serangan terbatas pada form & session, tanpa JSON API publik.
- Data berisi **rekam medis hewan** dan **data pribadi pemilik** (nama, alamat, nomor WA) → termasuk **PII**.
- Akses berbasis **peran via session** dengan 5 middleware; ID role **hardcoded** (`1`–`5`).
- Tidak ada unggahan berkas dari pengguna, tidak ada integrasi pembayaran.

### 2.2 Aset yang Dilindungi (Assets)

| ID | Aset | Klasifikasi | Dampak Jika Bocor/Rusak |
| :--- | :--- | :--- | :--- |
| A-01 | Kredensial pengguna (`user.password`, hash bcrypt) | Sangat sensitif | Akun diambil alih; akses penuh ke panel peran |
| A-02 | Data pribadi pemilik (`pemilik.no_wa`, `pemilik.alamat`, `user.nama`, `user.email`) | Sensitif (PII) | Pelanggaran privasi / UU PDP |
| A-03 | Rekam medis (`rekam_medis.anamnesa/temuan_klinis/diagnosa`, `detail_rekam_medis`) | Sangat sensitif | Kebocoran data klinis; hilangnya kepercayaan |
| A-04 | Sesi login (`laravel_session`, `session('user_role')`) | Sensitif | Session hijacking → eskalasi peran |
| A-05 | Kredensial environment (`APP_KEY`, `DB_PASSWORD`, `MAIL_PASSWORD`) | Sangat sensitif | Akses penuh DB & dekripsi data terenkripsi |
| A-06 | Log aplikasi (`storage/logs/laravel.log`) | Internal | Kebocoran stack trace, path server, query SQL |
| A-07 | Integritas data klinis (soft delete + `deleted_by`) | Penting | Manipulasi riwayat medis tanpa jejak |

### 2.3 Trust Boundary & Entry Point

```
┌────────────────────────────────────────────────────────────────┐
│  ZONA PUBLIK (Internet / Jaringan Kampus — Tidak Dipercaya)     │
│  [Browser staf & pemilik] [Bot] [Penyerang]                     │
└───────────────────────────┬────────────────────────────────────┘
                            │ 🔒 TB#1 — HTTP/HTTPS + CSRF + Session cookie
┌───────────────────────────▼────────────────────────────────────┐
│  ZONA APLIKASI WEB                                             │
│  [Apache / artisan serve] → public/index.php → Laravel 12       │
│  Entry point:                                                 │
│   • / (site)  • /login, /register, /password/*                 │
│   • /admin/*, /resepsionis/*, /perawat/*, /dokter/*, /pemilik/*│
│   • /cek-koneksi  (diagnostik — TANPA auth)                    │
└───────────────────────────┬────────────────────────────────────┘
                            │ 🔒 TB#2 — Middleware peran + validasi input
┌───────────────────────────▼────────────────────────────────────┐
│  ZONA LOGIKA (Controller + Eloquent)                           │
└───────────────────────────┬────────────────────────────────────┘
                            │ 🔒 TB#3 — Kredensial DB (least privilege)
┌───────────────────────────▼────────────────────────────────────┐
│  ZONA DATA                                                     │
│  [MySQL/MariaDB pwbf_prak_2025] [storage/sessions] [storage/logs]│
└────────────────────────────────────────────────────────────────┘
```

### 2.4 Tabel Ancaman (STRIDE)

| ID | Kategori | Ancaman | Aset | Likelihood | Impact | Risiko | Mitigasi |
| :--- | :--- | :--- | :--- | :---: | :---: | :---: | :--- |
| T-01 | **S**poofing | Credential stuffing / brute force pada `/login` (tidak ada rate limit) | A-01, A-04 | Tinggi | Tinggi | 🔴 Kritis | `throttle:5,1` pada `/login`; lockout sementara; catat kegagalan login |
| T-02 | **S**poofing | Pencurian cookie sesi via XSS atau jaringan tidak terenkripsi | A-04 | Sedang | Tinggi | 🟠 Tinggi | `SESSION_SECURE_COOKIE=true` + HTTPS; Blade auto-escape; hindari `{!! !!}` |
| T-03 | **T**ampering | Manipulasi `idrole`/`iduser` pada form register atau form user | A-01, A-04 | Sedang | Tinggi | 🟠 Tinggi | Ambil `idrole` dari server/kebijakan, bukan input mentah; validasi `exists:` |
| T-04 | **T**ampering | Manipulasi `id` pada URL (`/admin/pet/{id}/edit`) → mengubah data milik pihak lain | A-03 | Sedang | Tinggi | 🟠 Tinggi | Middleware peran sudah membatasi per area; **belum ada** object-level check di area pemilik |
| T-05 | **R**epudiation | Staf menyangkal menghapus/mengubah rekam medis | A-03, A-07 | Sedang | Sedang | 🟡 Sedang | `SoftDeletes` + `deleted_by` (sudah ada); tambahkan audit update (`updated_by`) |
| T-06 | **I**nformation Disclosure | **IDOR** pada `/pemilik/*` — pemilik A membuka `rekam-medis/{id}` milik pemilik B | A-02, A-03 | **Tinggi** | Tinggi | 🔴 Kritis | Scoping wajib: `where('iduser', Auth::id())` pada `pemilik`, `pet`, `rekam_medis` |
| T-07 | **I**nformation Disclosure | `/cek-koneksi` membuka status & detail koneksi DB ke publik | A-05, A-06 | Tinggi | Sedang | 🟠 Tinggi | Hapus/proteksi route; hanya tampilkan "OK/FAIL" tanpa detail |
| T-08 | **I**nformation Disclosure | `APP_DEBUG=true` di produksi → stack trace + query SQL + kredensial | A-05, A-06 | Tinggi | Tinggi | 🔴 Kritis | Wajib `APP_DEBUG=false`, `APP_ENV=production` saat deploy |
| T-09 | **D**enial of Service | Loop `Model::all()` pada tabel tumbuh besar tanpa paginasi | Semua | Sedang | Sedang | 🟡 Sedang | Paginasi + eager loading; batasi akses panel ke staf |
| T-10 | **E**levation of Privilege | Perubahan `session('user_role')` tidak sinkron dengan DB setelah role diubah admin | A-04 | Sedang | Tinggi | 🟠 Tinggi | Ambil role dari DB tiap request (atau invalidasi sesi saat role berubah) |
| T-11 | **E**levation of Privilege | Middleware hanya `back()` (bukan abort) → tetap mengandalkan UI menyembunyikan menu | A-03 | Sedang | Sedang | 🟡 Sedang | Middleware sudah menolak sebelum controller; pertimbangkan `abort(403)` untuk auditable |
| T-12 | Injection (SQL) | Query mentah dengan input pengguna | Semua | Rendah | Tinggi | 🟡 Sedang | Semua akses via Eloquent (binding otomatis); larang `DB::raw()` dengan input |
| T-13 | Injection (XSS) | Output data pemilik/rekam medis tanpa escape | A-02, A-03 | Sedang | Tinggi | 🟠 Tinggi | Blade `{{ }}` auto-escape; larang `{!! !!}` untuk data pengguna |
| T-14 | Injection (CSRF) | Form tanpa `@csrf` / aksi state-changing via GET | A-03 | Rendah | Tinggi | 🟡 Sedang | Semua form memakai `@csrf`; `@method('DELETE')` untuk hapus |
| T-15 | Supply Chain | Dependency Laravel/laravel-ui usang | Infrastruktur | Sedang | Tinggi | 🟠 Tinggi | `composer audit` sebelum rilis; pin versi via `composer.lock` |
| T-16 | Secret Leak | `.env` dengan `APP_KEY` & `DB_PASSWORD` ter-commit | A-05 | **Tinggi** | Tinggi | 🔴 Kritis | Pastikan `.env` di `.gitignore`; rotasi `APP_KEY` & password DB; secret scan |

> **Skala:** Likelihood/Impact: Rendah / Sedang / Tinggi. Risiko: 🔴 Kritis / 🟠 Tinggi / 🟡 Sedang / 🟢 Rendah.

### 2.5 Matriks Risiko

```
        Impact
          ▲
   Tinggi │  T-14    T-02 T-03    T-01 T-06
          │          T-13 T-10    T-08 T-16
   Sedang │          T-09 T-11    T-07 T-15
   Rendah │  🟢      🟢           🟡
          └──────────────────────────────────▶ Likelihood
             Rendah   Sedang      Tinggi
```

---

## 3. Desain Autentikasi & Otorisasi

### 3.1 Metode Autentikasi

| Aspek | Keputusan | Catatan |
| :--- | :--- | :--- |
| **Metode Utama** | Email + Password (`laravel/ui`) | Satu-satunya jalur login |
| **Metode Tambahan** | — | Tidak ada OAuth/MFA |
| **Tipe Kredensial** | Session cookie (`laravel_session`) | Bukan JWT |
| **Masa Berlaku Sesi** | `SESSION_LIFETIME=120` menit (idle) | `.env` |
| **Penyimpanan Sesi** | File (`storage/framework/sessions`) — `SESSION_DRIVER=file` | `SESSION_ENCRYPT=false` |
| **Atribut Cookie** | `HttpOnly` (default Laravel), `SameSite=Lax` (default) | `SESSION_SECURE_COOKIE` **belum** diaktifkan |
| **Hashing Password** | `bcrypt` (`$2y$10$…`, cost 10) via `Hash::make()` | Tidak ada password plaintext |
| **Kebijakan Password** | `min:8` (validasi bawaan `RegisterController`) | Belum ada cek password bocor (HIBP) |
| **Lockout / Rate Limit** | ❌ **Belum ada** | Rekomendasi: `throttle:5,1` (T-01) |
| **Verifikasi Email** | Aktif via `Auth::routes(['verify' => true])` | Wajib untuk fitur tertentu bila diaktifkan |

### 3.2 Alur Autentikasi (Aktual)

```
Login:
[User] → GET /login  (form + CSRF)
       → POST /login {email, password, _token}
       → LoginController::login()
            ├─ $request->validate(email, password)
            ├─ $user = User::where('email',$email)->first()
            ├─ Hash::check($password, $user->password)
            ├─ Auth::login($user)
            ├─ session(['user_role' => $user->roles->first()?->idrole,
            │            'user_role_name' => …->nama_role])
            └─ switch(idrole): 1→admin, 2→dokter, 3→perawat, 4→resepsionis, 5→pemilik
       → redirect dashboard

Setiap request panel:
[Request] → middleware web (session + CSRF)
          → middleware peran (isAdmin dll.)
               ├─ !Auth::check() → redirect route('login')
               ├─ session('user_role') == <peran> → next()
               └─ selain itu → back()->with('error','Akses ditolak…')

Logout:
[User] → POST /logout → Auth::logout() + session invalidate + regenerate token
```

> 📌 **Temuan penting (T-10):** `session('user_role')` diisi **saat login saja**. Jika admin mengubah role seorang user, sesi user tersebut tetap memegang role lama sampai logout. Mitigasi: middleware membaca role dari DB, atau invalidasi sesi saat `role_user` diubah.

> 📌 **Temuan penting (T-11):** penolakan akses memakai `back()` + flash `error`, sehingga status HTTP tetap `302` (bukan `403`). Tidak ada log kegagalan otorisasi.

### 3.3 Pemulihan Akun

| Skenario | Mekanisme | Pengamanan |
| :--- | :--- | :--- |
| Lupa password | `laravel/ui` reset via email (token di tabel `password_reset_tokens`) | Token sekali pakai, kedaluwarsa (default 60 menit) |
| Ganti password | Belum tersedia di UI | ⬜ Backlog: halaman profil dengan konfirmasi password lama |
| Ganti email | Belum tersedia di UI | ⬜ Backlog |
| Registrasi publik | `/register` **terbuka** — user baru default tanpa role | ⚠️ Risiko: akun tanpa role; pertimbangkan menutup register atau auto-assign role `5` (Pemilik) |

### 3.4 Model Otorisasi

**Model yang dipakai:** **RBAC** berbasis nilai `session('user_role')` = `role.idrole`.

| Role ID | Nama Role | Deskripsi | Akses |
| :---: | :--- | :--- | :--- |
| `1` | Administrator | Pengelola sistem & master data | Semua `/admin/*` (14 modul CRUD) |
| `2` | Dokter | Pemeriksa & penulis rekam medis | `/dokter/*`: dashboard, profil (R/W), temu dokter (R), rekam medis (CRUD), pet (R) |
| `3` | Perawat | Pendamping klinis & pencatat | `/perawat/*`: dashboard, profil (R/W), temu dokter (R), rekam medis (CRUD), pet (R) |
| `4` | Resepsionis | Pendaftaran & data pasien | `/resepsionis/*`: dashboard, temu dokter (CRUD), pemilik (CRUD), pet (CRUD) |
| `5` | Pemilik | Klien — hanya data sendiri | `/pemilik/*`: dashboard, profil (R), temu dokter (R), pet (R), rekam medis (R) |
| — | Tanpa role (guest terautentikasi) | User hasil `/register` | ❌ Tidak ada panel; login tidak mengarahkan ke dashboard |

### 3.5 Matriks Akses Endpoint

| Area / Endpoint | Guest | role 1 Admin | role 2 Dokter | role 3 Perawat | role 4 Resepsionis | role 5 Pemilik |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| `/`, `/tentang-kami`, `/layanan`, `/kontak` | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| `/cek-koneksi` | ⚠️ ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| `/login`, `/register`, `/password/*` | ✅ | — | — | — | — | — |
| `/admin/*` | ❌ | ✅ | ❌ | ❌ | ❌ | ❌ |
| `/resepsionis/*` | ❌ | ❌ | ❌ | ❌ | ✅ | ❌ |
| `/perawat/*` | ❌ | ❌ | ❌ | ✅ | ❌ | ❌ |
| `/dokter/*` | ❌ | ❌ | ✅ | ❌ | ❌ | ❌ |
| `/pemilik/*` | ❌ | ❌ | ❌ | ❌ | ❌ | ✅ |

> ⚠️ Admin **tidak** dapat membuka panel peran lain (kecuali via `/admin/*` yang setara). Tidak ada "super user" lintas panel — sesuai desain, tetapi perlu diketahui saat troubleshooting.

### 3.6 Aturan Otorisasi Tingkat Objek (Object-Level)

```
Aturan wajib pada area /pemilik:
1. Ambil pemilik:  $pemilik = Pemilik::where('iduser', Auth::id())->firstOrFail();
2. Semua pet:      Pet::where('idpemilik', $pemilik->idpemilik)->get();
3. Temu dokter:    TemuDokter::whereHas('pet', fn($q) =>
                     $q->where('idpemilik', $pemilik->idpemilik))->get();
4. Rekam medis:    RekamMedis::whereHas('reservasi.pet', fn($q) =>
                     $q->where('idpemilik', $pemilik->idpemilik))->get();
5. show($id):      gunakan query berscope di atas + findOrFail($id)
                   → 404 jika id milik pemilik lain (jangan 403, agar tidak membocorkan eksistensi)

Aturan area staf:
- Admin: akses seluruh data, tetapi perubahan destruktif tercatat `deleted_by`.
- Dokter/Perawat: rekam medis sebaiknya dibatasi pada reservasi yang relevan
  (saat ini belum dibatasi → backlog).
- Jangan pernah memakai ID dari request untuk menentukan identitas pemilik.
```

**Status implementasi:** scoping pemilik **wajib diverifikasi** pada `App\Http\Controllers\Pemilik\*` — lihat checklist §7 dan backlog [RTM](../03-Execution-Doc/RTM-SIMRSPH.md).

### 3.7 Manajemen Sesi

| Aspek | Keputusan (aktual) | Rekomendasi |
| :--- | :--- | :--- |
| **Session Store** | `file` (`storage/framework/sessions`) | Cukup untuk single-node; Redis bila multi-node |
| **Enkripsi Sesi** | `SESSION_ENCRYPT=false` | Pertimbangkan `true` (data klinis di sesi tidak ada, namun role disimpan) |
| **Cookie Secure** | Belum di-set | `SESSION_SECURE_COOKIE=true` saat HTTPS |
| **Cookie SameSite** | Default `lax` | Pertahankan `lax`/`strict` |
| **Batas Sesi Aktif** | Tidak dibatasi | Tambahkan bila perlu kebijakan staf |
| **Idle Timeout** | 120 menit | Turunkan ke 30 menit untuk panel klinis |
| **Invalidasi** | Logout, ganti password (reset) | Tambahkan saat role berubah (T-10) |
| **Device Fingerprint** | Tidak ada | Opsional |

---

## 4. Privasi Data

### 4.1 Prinsip Privasi

1. **Data Minimization** — hanya nama, email, password, no WA, alamat; tidak ada NIK/tanggal lahir pemilik.
2. **Purpose Limitation** — data dipakai untuk pelayanan klinik & riwayat medis hewan.
3. **Storage Limitation** — soft delete + retensi (lihat [Data Spec §6.5](DATA_SPEC-SIMRSPH.md)).
4. **Privacy by Default** — portal pemilik hanya menampilkan data milik sendiri.
5. **Right to Erasure** — permintaan hapus dipenuhi via soft delete lalu hard delete setelah 90 hari.

### 4.2 Klasifikasi & Perlakuan Data

| Jenis Data | Kolom | Klasifikasi | Perlakuan Wajib |
| :--- | :--- | :--- | :--- |
| **PII langsung** | `user.nama`, `user.email`, `pemilik.no_wa`, `pemilik.alamat` | Sensitif | Akses terbatas per peran; mask di tampilan publik; jangan di-log |
| **Kredensial** | `user.password` | Sangat sensitif | `Hash::make()` bcrypt; tidak pernah ditampilkan/log |
| **Data klinis** | `rekam_medis.*`, `detail_rekam_medis.detail` | Sangat sensitif | Hanya staf klinis + pemilik terkait |
| **Data perilaku** | `storage/logs/laravel.log` | Internal | Rotasi; jangan log PII |
| **Data publik** | `jenis_hewan`, `ras_hewan`, `kategori`, `kode_tindakan_terapi` | Publik | Tanpa perlakuan khusus |

### 4.3 Enkripsi

| Lapisan | Mekanisme (aktual) | Keterangan |
| :--- | :--- | :--- |
| **In Transit** | HTTP pada dev (`http://localhost`) | ⚠️ **Wajib HTTPS** pada produksi + HSTS |
| **At Rest (DB)** | Tidak ada enkripsi kolom; mengandalkan enkripsi disk | Data klinis & PII tersimpan plaintext di DB |
| **Backup** | Belum dienkripsi | Disarankan AES-256 sebelum off-site |
| **Password** | bcrypt cost 10 | Naikkan cost bila performa mengizinkan |
| **`APP_KEY`** | `base64:…` di `.env` | ⚠️ Jangan commit; rotasi bila bocor |

### 4.4 Akses & Audit

| Aspek | Aturan |
| :--- | :--- |
| **Akses Production** | Belum ada produksi; rencana: hanya admin sistem via SSH key |
| **Akses DB Langsung** | Hanya admin; gunakan user DB selain `root` dengan privilege minimum |
| **Audit Log** | **Tidak ada tabel audit log.** Yang tersedia: `deleted_at` + `deleted_by` pada seluruh tabel utama |
| **Cakupan audit saat ini** | Hanya operasi hapus (soft delete) |
| **Gap** | Login sukses/gagal, update data, perubahan role **belum** tercatat |
| **Isi log aplikasi** | Laravel default: exception + query (mode debug) + event |
| **Larangan** | Jangan pernah log `password`, `_token`, atau isi rekam medis |
| **Retensi audit** | Mengikuti data (soft delete permanen) |

> 📌 **Backlog:** tabel `audit_log` (append-only) untuk login, update, perubahan role, dan ekspor data.

### 4.5 Retensi & Penghapusan

| Jenis Data | Masa Retensi | Metode Penghapusan |
| :--- | :--- | :--- |
| Akun pengguna | Selama akun aktif | Soft delete → hard delete setelah 90 hari |
| Rekam medis & detail tindakan | ≥ 5 tahun | Arsip → hapus |
| Data pemilik & pet | Aktif + 2 tahun | Anonimisasi → hapus |
| Log aplikasi | 90 hari | Rotasi & purge |
| Sesi | 120 menit idle | Pembersihan otomatis |
| Backup | 14 hari | Auto-expire |

### 4.6 Hak Subjek Data (Data Subject Rights)

| Hak | Cara Pemenuhan | SLA |
| :--- | :--- | :--- |
| Hak akses | Portal pemilik (`/pemilik/rekam-medis`) | Instan |
| Hak koreksi | Permintaan ke resepsionis/admin (belum self-service) | ≤ 7 hari |
| Hak penghapusan | Ajukan ke admin → soft delete → hard delete | ≤ 30 hari |
| Hak portabilitas | ⬜ Belum tersedia (rencana: ekspor CSV) | ≤ 30 hari |

### 4.7 Kepatuhan

| Regulasi / Standar | Status | Catatan |
| :--- | :--- | :--- |
| **UU PDP No. 27/2022** | Partial | Belum ada persetujuan (consent) eksplisit & kebijakan privasi tertulis |
| **GDPR** | N/A | Tidak ada pengguna di EU |
| **PCI-DSS** | N/A | Tidak ada data kartu/pembayaran |

---

## 5. Mitigasi Kerentanan (OWASP Top 10:2025)

| # | Kategori OWASP | Risiko pada SIMRSPH | Mitigasi yang Diterapkan | Status |
| :--- | :--- | :--- | :--- | :--- |
| A01 | **Broken Access Control** | IDOR di `/pemilik/*`; role hardcoded; middleware hanya `back()` | 5 middleware peran pada grup route; scoping `iduser` (perlu verifikasi); role dibekukan | 🟡 Sebagian |
| A02 | **Security Misconfiguration** | `APP_DEBUG=true`; `/cek-koneksi` terbuka; `/register` terbuka; `APP_NAME=Laravel` | Perlu checklist deploy; proteksi `/cek-koneksi`; pertimbangkan tutup register | 🔴 Gap |
| A03 | **Software Supply Chain Failures** | Laravel 12 & laravel/ui 4.6; tanpa `composer audit` otomatis | `composer.lock` ada; jalankan `composer audit` manual sebelum rilis | 🟡 Sebagian |
| A04 | **Cryptographic Failures** | HTTP pada dev; DB & backup tanpa enkripsi kolom; `SESSION_ENCRYPT=false` | bcrypt untuk password; HTTPS wajib di produksi | 🟡 Sebagian |
| A05 | **Injection** | Risiko XSS bila `{!! !!}` dipakai; SQL injection rendah (Eloquent binding) | Blade auto-escape; `@csrf` di semua form; `@method('DELETE')` | ✅ Baik |
| A06 | **Insecure Design** | Tidak ada batas percobaan login; tidak ada audit update; role hardcoded ID | Middleware peran + soft delete audit; perlu rate limit & audit log | 🟡 Sebagian |
| A07 | **Authentication Failures** | Tanpa rate limit/lockout; sesi tidak divalidasi ulang terhadap DB | `Hash::check`; `Auth::routes(['verify' => true])` | 🔴 Gap |
| A08 | **Software & Data Integrity Failures** | Tidak ada webhook; trust pada `composer.lock` | Tidak ada jalur deserialisasi tak aman | ✅ Baik |
| A09 | **Security Logging & Alerting Failures** | Tidak ada audit log akses/login; kegagalan otorisasi tidak dicatat | `deleted_by` sebagai jejak hapus | 🔴 Gap |
| A10 | **Mishandling of Exceptional Conditions** | `APP_DEBUG=true` → stack trace ke klien; tanpa custom error page | Matikan debug di produksi; `storage/logs` sebagai kanal detail | 🟡 Sebagian |

### 5.1 Mitigasi Tambahan (Beyond OWASP)

| Area | Kontrol | Status |
| :--- | :--- | :--- |
| **Security Headers** | `Strict-Transport-Security`, `Content-Security-Policy`, `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`, `Referrer-Policy` | ⬜ Belum diatur (dapat via middleware/`public/.htaccess`) |
| **CORS** | Tidak relevan (same-origin SSR) | ✅ |
| **CSRF** | `VerifyCsrfToken` aktif; semua form memakai `@csrf` | ✅ |
| **File Upload** | Tidak ada unggahan pengguna | ✅ N/A |
| **Rate Limiting** | Belum ada | ⬜ `throttle:5,1` untuk `/login` |
| **Dependency Scanning** | Manual (`composer audit`, `npm audit`) | 🟡 |
| **Secret Scanning** | Tidak ada; pastikan `.env` tidak ter-commit | ⬜ |
| **Backup Teruji** | Prosedur terdokumentasi; belum ada drill | ⬜ |

### 5.2 Rencana Pengujian Keamanan

| Jenis Pengujian | Frekuensi | Tools | Penanggung Jawab |
| :--- | :--- | :--- | :--- |
| **Lint/format** | Setiap perubahan | Laravel Pint | Developer |
| **Dependency Audit** | Setiap rilis | `composer audit` | Developer |
| **Uji otorisasi manual** | Setiap fitur baru | Checklist: login sebagai tiap role lalu akses URL role lain | QA/Developer |
| **Uji IDOR** | Setiap rilis | Manual: ganti `{id}` pada `/pemilik/*` | Developer |
| **DAST** | Sebelum rilis akhir | OWASP ZAP (baseline) | Security Owner |
| **SAST** | Opsional | Semgrep | Developer |
| **Pentest** | Tidak dijadwalkan | — | — |

**Skenario uji otorisasi minimum (smoke test):**

```
1. Login sebagai role 2 (Dokter) → GET /admin/pet  → harus ditolak (flash error)
2. Login sebagai role 5 (Pemilik) → GET /pemilik/rekam-medis/{id milik orang lain} → harus 404
3. Logout → GET /admin/dashboard → harus redirect /login
4. POST form tanpa _token → harus 419
5. GET /cek-koneksi → diperiksa apakah membocorkan detail
```

---

## 6. Rencana Respons Insiden

| Tahap | Aksi | Penanggung Jawab | SLA |
| :--- | :--- | :--- | :--- |
| **Deteksi** | Laporan pengguna / inspeksi manual `storage/logs/laravel.log` | Developer | < 1 hari |
| **Triase** | Tentukan lingkup (data apa & berapa user terdampak) | Security Owner | < 4 jam |
| **Containment** | `php artisan down`; nonaktifkan akun terdampak; rotasi `APP_KEY`/`DB_PASSWORD` | Developer | < 2 jam |
| **Eradikasi & Pemulihan** | Patch kode; restore DB dari backup terakhir yang bersih | Developer | < 24 jam |
| **Notifikasi** | Beri tahu pemilik data & pihak RSHP; jika PII bocor → kewajiban UU PDP (3×24 jam) | PM / Dosen pembimbing | ≤ 3×24 jam |
| **Post-mortem** | Dokumen akar masalah + tindakan perbaikan + ADR bila mengubah arsitektur | Semua | ≤ 7 hari |

**Saluran Pelaporan Kerentanan:** melalui dosen pengampu PWBF / issue privat di repo.

---

## 7. Checklist Keamanan Sebelum Rilis

- [ ] `.env` **tidak** ter-commit (`.gitignore` memuat `.env`); `APP_KEY` dirotasi bila pernah bocor
- [ ] `APP_ENV=production`, `APP_DEBUG=false` di server produksi
- [ ] HTTPS aktif + `SESSION_SECURE_COOKIE=true`
- [ ] Semua route panel memiliki middleware peran yang sesuai (`php artisan route:list` diperiksa)
- [ ] `/cek-koneksi` diproteksi atau dihapus di produksi
- [ ] Scoping `iduser` diverifikasi pada **semua** controller `App\Http\Controllers\Pemilik\*`
- [ ] Uji IDOR pada `/pemilik/rekam-medis/{id}` (gunakan ID milik pemilik lain) → harus 404
- [ ] Rate limiting aktif pada `/login` (`throttle:5,1`)
- [ ] Semua form memakai `@csrf`; tidak ada aksi state-changing via `GET`
- [ ] Tidak ada `{!! !!}` untuk data yang berasal dari input pengguna
- [ ] User DB produksi **bukan** `root`; privilege minimum
- [ ] Backup DB berjalan & **pernah diuji restore**
- [ ] `composer audit` bersih
- [ ] Halaman error produksi tidak menampilkan stack trace
- [ ] Kebijakan privasi & consent tersedia untuk pemilik (UU PDP)
- [ ] Pertimbangkan menutup `/register` publik atau auto-assign role Pemilik

---

**Navigasi:** [← README Proyek](../../README.md) | [← Tech Spec](TECH_SPEC-SIMRSPH.md) | [API Spec →](API_SPEC-SIMRSPH.md) | [Data Spec →](DATA_SPEC-SIMRSPH.md) | [RTM →](../03-Execution-Doc/RTM-SIMRSPH.md)