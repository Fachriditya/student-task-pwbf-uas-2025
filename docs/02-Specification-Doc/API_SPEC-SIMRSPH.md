---
tags: [dokumentasi, spesifikasi, api, endpoint, route, rshp]
aliases: ["API Spec SIMRSPH", "Daftar Route SIMRSPH"]
fase: 02-Specification
---

# API Specification — SIMRSPH (Sistem Informasi Manajemen RSHP UNAIR)

> **Parent Document:** [README Proyek](../../README.md)
> **Dokumen Terkait:** [Tech Spec](TECH_SPEC-SIMRSPH.md) • [Sec Spec §3](SEC_SPEC-SIMRSPH.md) • [Data Spec](DATA_SPEC-SIMRSPH.md) • [UI/UX Spec](UIUX_SPEC-SIMRSPH.md)
> **Instruksi:** Dokumen ini mendokumentasikan **kontrak HTTP** aplikasi. SIMRSPH tidak mengekspos JSON API publik (`routes/api.php` tidak ada); "endpoint" di sini adalah **route web server-rendered** (Blade) yang menjadi antarmuka resmi aplikasi.

---

## 1. Informasi Dokumen

| Field | Keterangan |
| :--- | :--- |
| **Nama Dokumen** | API Specification (Route Contract) |
| **Nama Proyek** | SIMRSPH — Sistem Informasi Manajemen RSHP UNAIR |
| **Versi Kontrak** | v1 (tanpa versioning URL) |
| **Versi Dokumen** | 1.0.0 |
| **Status** | Implemented |
| **Penulis** | Fachriditya |
| **Tanggal** | 2025-12-20 |

### Riwayat Versi Kontrak

| Versi | Tanggal Rilis | Perubahan Breaking | Status |
| :--- | :--- | :--- | :--- |
| v1 | 2025-08-20 | — | Aktif |

### Jenis Antarmuka

| Jenis | Tersedia | Keterangan |
| :--- | :---: | :--- |
| **Web route (HTML/Blade)** | ✅ | Seluruh fungsi aplikasi |
| **JSON API (`/api/v1/*`)** | ❌ | Tidak ada — tidak ada konsumen mobile/SPA |
| **Form submission (POST/PUT/DELETE)** | ✅ | Menggunakan `application/x-www-form-urlencoded` + `_token` CSRF |
| **Endpoint diagnostik** | ✅ | `GET /cek-koneksi` (cek koneksi DB) |

---

## 2. Base URL

| Lingkungan | Base URL | Keterangan |
| :--- | :--- | :--- |
| **Local (artisan serve)** | `http://localhost:8000` | Pengembangan harian |
| **Local (XAMPP)** | `http://localhost/lararshp/public` | Sesuai `APP_URL` di `.env` |
| **Production** | `https://[domain-kampus]` `[TBD]` | Belum di-deploy |

**Konvensi Umum:**

- Response utama berupa **HTML** (Blade).
- Encoding: **UTF-8** (`charset=utf-8`).
- Format tanggal pada UI: `d-m-Y` / `d F Y` (Indonesia); nilai tersimpan `DATE`/`TIMESTAMP` MySQL.
- Zona waktu: mengikuti `APP_TIMEZONE` (default `UTC` di `config/app.php`).
- Mata uang: tidak ada transaksi keuangan pada cakupan ini.
- Prefix area: `/admin`, `/resepsionis`, `/perawat`, `/dokter`, `/pemilik` (parameter `prefix` pada grup route).

---

## 3. Metode Autentikasi

### 3.1 Skema

| Aspek | Detail |
| :--- | :--- |
| **Tipe** | Session-based (Laravel guard `web`, driver `laravel/ui`) |
| **Cookie** | `laravel_session` (HttpOnly), `XSRF-TOKEN` |
| **Masa Berlaku** | `SESSION_LIFETIME` (default 120 menit idle) |
| **CSRF** | Wajib pada semua `POST`/`PUT`/`DELETE` — field `_token` atau header `X-CSRF-TOKEN` |
| **Otorisasi Peran** | Middleware `isAdmin`/`isDokter`/`isPerawat`/`isResepsionis`/`isPemilik` membaca `session('user_role')` |
| **Transport** | HTTPS wajib pada produksi |

### 3.2 Alur Otentikasi

```
1. GET  /login              → form login
2. POST /login {email,password}
     ├─ gagal   → redirect back + pesan error
     └─ berhasil→ Auth::login() + session(['user_role','user_role_name'])
                  lalu redirect ke route dashboard sesuai idrole:
                   1 → admin.dashboard.index
                   2 → dokter.dashboard.index
                   3 → perawat.dashboard.index
                   4 → resepsionis.dashboard.index
                   5 → pemilik.dashboard.index
3. Setiap request panel → middleware peran memeriksa session('user_role')
     ├─ belum login → redirect route('login')
     └─ role tidak cocok → back() + flash 'error'
4. POST /logout → invalidate session → redirect '/'
```

### 3.3 Contoh Request Terautentikasi

```http
GET /admin/pet HTTP/1.1
Host: localhost:8000
Cookie: laravel_session=eyJpdiI6...; XSRF-TOKEN=...
Accept: text/html
```

### 3.4 Endpoint Autentikasi

> Disediakan oleh package `laravel/ui` (`Auth::routes(['verify' => true])`).

| Method | Path | Deskripsi | Auth |
| :--- | :--- | :--- | :---: |
| GET | `/login` | Form login | ❌ |
| POST | `/login` | Proses login | ❌ |
| GET | `/register` | Form registrasi | ❌ |
| POST | `/register` | Proses registrasi | ❌ |
| POST | `/logout` | Logout | ✅ |
| GET | `/password/reset` | Form minta reset | ❌ |
| POST | `/password/email` | Kirim tautan reset | ❌ |
| GET | `/password/reset/{token}` | Form reset | ❌ |
| POST | `/password/reset` | Simpan password baru | ❌ |
| GET | `/email/verify` | Halaman verifikasi email | ✅ |
| GET | `/email/verify/{id}/{hash}` | Verifikasi via tautan | ✅ |
| POST | `/email/resend` | Kirim ulang email verifikasi | ✅ |

---

## 4. Format Request/Response Standar

### 4.1 Struktur Request (Form)

```http
POST /admin/pet HTTP/1.1
Content-Type: application/x-www-form-urlencoded

_token=<csrf>
nama=Buddy
tanggal_lahir=2023-05-01
warna_tanda=Coklat
jenis_kelamin=L
idpemilik=1
idras_hewan=1
```

> **Aturan:** `idpemilik` pada area `/pemilik/*` tidak pernah berasal dari input klien — diambil dari `Auth::id()` melalui scoping query.

### 4.2 Response Sukses

| Aksi | Status | Response | Efek |
| :--- | :---: | :--- | :--- |
| `index` | `200` | HTML daftar | — |
| `create` | `200` | HTML form | — |
| `store` | `302` | `redirect(route('….index'))` | Flash `success` + record baru |
| `show` | `200` | HTML detail | — |
| `edit` | `200` | HTML form terisi | — |
| `update` | `302` | `redirect(route('….index'))` | Flash `success` + record diubah |
| `destroy` | `302` | `redirect(route('….index'))` | Soft delete + `deleted_by` |

### 4.3 Response Gagal Validasi

| Kondisi | Status | Response |
| :--- | :---: | :--- |
| Validasi gagal | `302` | Redirect back + `$errors` + `old()` input |
| Belum login | `302` | Redirect `route('login')` |
| Role tidak cocok | `302` | Redirect back + flash `error`: `"Akses ditolak. Anda tidak memiliki izin."` |
| Record tidak ditemukan | `404` | Halaman error Laravel (route model binding manual `findOrFail`) |
| CSRF token tidak valid | `419` | Halaman "Page Expired" |
| Exception server | `500` | Halaman error + detail di `storage/logs/laravel.log` |

### 4.4 Flash Message Standar

| Key | Tipe | Pemakaian |
| :--- | :--- | :--- |
| `success` | string | Data berhasil disimpan/diubah/dihapus |
| `error` | string | Penolakan akses / kegagalan operasi |

```blade
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
```

### 4.5 Query Parameter Standar (Koleksi)

| Parameter | Tipe | Default | Deskripsi |
| :--- | :--- | :--- | :--- |
| `page` | integer | `1` | Halaman (bila controller memakai paginasi) |
| `search` | string | — | Pencarian teks (belum diimplementasikan di semua modul) |
| `sort` | string | — | Pengurutan (belum diimplementasikan) |

> **Catatan:** Saat ini controller memakai `Model::all()` / `get()` tanpa paginasi. Filter & pencarian masuk backlog (lihat [RTM](../03-Execution-Doc/RTM-SIMRSPH.md)).

### 4.6 Header Standar

| Header | Arah | Wajib | Keterangan |
| :--- | :--- | :---: | :--- |
| `Cookie: laravel_session` | Request | ✅* | *kecuali halaman publik & login |
| `X-CSRF-TOKEN` / `_token` | Request | ✅ | Semua method non-GET |
| `Accept: text/html` | Request | ❌ | Default |
| `Content-Type` | Request | ✅ | `application/x-www-form-urlencoded` / `multipart/form-data` |
| `X-Request-Id` | Request | ❌ | Tidak dipakai saat ini |
| `Set-Cookie` | Response | — | Session & XSRF |

---

## 5. Kode Error

### 5.1 HTTP Status Code

| Status | Arti | Kapan Dipakai di SIMRSPH |
| :--- | :--- | :--- |
| `200 OK` | Sukses | Halaman `index`/`create`/`edit`/`show` |
| `302 Found` | Redirect | Hasil `store`/`update`/`destroy`, penolakan akses, gagal validasi |
| `403 Forbidden` | Tidak berhak | Dapat muncul dari `ModelPolicy`/`abort(403)` bila ditambahkan |
| `404 Not Found` | Tidak ditemukan | `findOrFail` pada ID tidak valid |
| `419 Page Expired` | CSRF kedaluwarsa | Session habis saat submit form |
| `429 Too Many Requests` | Rate limit | Bila `throttle` diaktifkan (belum aktif) |
| `500 Internal Server Error` | Error server | Exception tak tertangani |
| `503 Service Unavailable` | Maintenance | `php artisan down` |

### 5.2 Application Error Code (Flash Message)

| Code (key) | HTTP | Pesan Pengguna | Penyebab |
| :--- | :---: | :--- | :--- |
| `success` | 302 | `"Data berhasil disimpan."` | Operasi CRUD sukses |
| `error` | 302 | `"Akses ditolak. Anda tidak memiliki izin."` | `session('user_role')` tidak cocok |
| `$errors` | 302 | `"The … field is required."` | Validasi `$request->validate()` gagal |
| `DB error` | 500 | `"SQLSTATE[23000]…"` (mode debug) | Pelanggaran FK / duplikat unique |

---

## 6. Template Endpoint

> Salin blok ini untuk setiap endpoint baru.

---

### [NAMA ENDPOINT] — `[METHOD] [PATH]`

#### Informasi

| Field | Keterangan |
| :--- | :--- |
| **Nama Endpoint** | [contoh: Daftar Pet (Admin)] |
| **Method** | `[GET / POST / PUT / DELETE]` |
| **Path** | `[contoh: /admin/pet]` |
| **Nama Route** | `[contoh: admin.pet.index]` |
| **Controller** | `[App\Http\Controllers\Admin\PetController@index]` |
| **Middleware** | `[isAdmin]` |
| **Role yang Diizinkan** | `[Administrator]` |
| **Response** | `[HTML / Redirect]` |

#### Path Parameter

| Parameter | Tipe | Wajib | Deskripsi | Contoh |
| :--- | :--- | :---: | :--- | :--- |
| `{id}` | integer | ✅ | [ID record] | `1` |

#### Body (Form)

| Field | Tipe | Wajib | Aturan Validasi | Deskripsi |
| :--- | :--- | :---: | :--- | :--- |
| `_token` | string | ✅ | CSRF | Token sesi |
| `[field]` | string | ✅ | `[min:3, max:100]` | [deskripsi] |

#### Contoh Request

```bash
curl -X [METHOD] "http://localhost:8000[PATH]" \
  -b cookies.txt -c cookies.txt \
  --data-urlencode "_token=<csrf>" \
  --data-urlencode "[field]=[nilai]"
```

#### Catatan

- [Efek samping: soft delete, audit `deleted_by`]
- [Aturan bisnis terkait: BR-xxx]
- [Batasan: hanya data milik sendiri (scoping)]

---

## 7. Ringkasan Daftar Endpoint

### 7.1 Publik & Diagnostik

| No | Method | Path | Nama Route | Deskripsi | Auth | Role |
| :--- | :--- | :--- | :--- | :--- | :---: | :--- |
| 1 | GET | `/` | `site.home` | Beranda situs RSHP | ❌ | — |
| 2 | GET | `/tentang-kami` | — (closure) | Halaman profil RSHP | ❌ | — |
| 3 | GET | `/layanan` | — (closure) | Daftar layanan | ❌ | — |
| 4 | GET | `/kontak` | — (closure) | Kontak & lokasi | ❌ | — |
| 5 | GET | `/cek-koneksi` | `site.cek-koneksi` | Diagnostik koneksi database | ❌ | — |

### 7.2 Admin — `/admin` (middleware `isAdmin`, `user_role = 1`)

Semua modul memakai pola CRUD yang sama: `index`, `create`, `store`, `edit`(`{id}`), `update`(`{id}`), `destroy`(`{id}`).

| No | Modul | Path Dasar | Prefix Nama Route | Controller | Catatan |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 6 | Dashboard | `/admin/dashboard` | `admin.dashboard` | `DashboardAdminController` | Hanya `index` |
| 7 | User | `/admin/user` | `admin.user` | `UserController` | Termasuk penetapan role |
| 8 | Role | `/admin/role` | `admin.role` | `RoleController` | Master peran |
| 9 | Dokter | `/admin/dokter` | `admin.dokter` | `DokterController` (Admin) | Profil dokter |
| 10 | Perawat | `/admin/perawat` | `admin.perawat` | `PerawatController` (Admin) | Profil perawat |
| 11 | Jenis Hewan | `/admin/jenis-hewan` | `admin.jenis-hewan` | `JenisHewanController` | ⚠️ `store` = `/jenis-hewan/store` |
| 12 | Ras Hewan | `/admin/ras-hewan` | `admin.ras-hewan` | `RasHewanController` | — |
| 13 | Pemilik | `/admin/pemilik` | `admin.pemilik` | `PemilikController` | — |
| 14 | Pet | `/admin/pet` | `admin.pet` | `PetController` | — |
| 15 | Kategori | `/admin/kategori` | `admin.kategori` | `KategoriController` | — |
| 16 | Kategori Klinis | `/admin/kategori-klinis` | `admin.kategori-klinis` | `KategoriKlinisController` | — |
| 17 | Tindakan/Terapi | `/admin/tindakan-terapi` | `admin.tindakan-terapi` | `TindakanTerapiController` | — |
| 18 | Temu Dokter | `/admin/temu-dokter` | `admin.temu-dokter` | `TemuDokterController` (Admin) | — |
| 19 | Rekam Medis | `/admin/rekam-medis` | `admin.rekam-medis` | `RekamMedisController` (Admin) | Memiliki `show` |

> ⚠️ **Inkonsistensi terdaftar:** route `admin.jenis-hewan.store` memakai path `/admin/jenis-hewan/store` (bukan `/admin/jenis-hewan` seperti modul lain). Lihat [RTM](../03-Execution-Doc/RTM-SIMRSPH.md) backlog.

### 7.3 Resepsionis — `/resepsionis` (middleware `isResepsionis`, `user_role = 4`)

| No | Modul | Path Dasar | Prefix Nama Route | Aksi |
| :--- | :--- | :--- | :--- | :--- |
| 20 | Dashboard | `/resepsionis/dashboard` | `resepsionis.dashboard` | `index` |
| 21 | Temu Dokter | `/resepsionis/temu-dokter` | `resepsionis.temu-dokter` | CRUD lengkap |
| 22 | Pemilik | `/resepsionis/pemilik` | `resepsionis.pemilik` | CRUD lengkap |
| 23 | Pet | `/resepsionis/pet` | `resepsionis.pet` | CRUD lengkap |

### 7.4 Perawat — `/perawat` (middleware `isPerawat`, `user_role = 3`)

| No | Modul | Path | Nama Route | Aksi |
| :--- | :--- | :--- | :--- | :--- |
| 24 | Dashboard | `/perawat/dashboard` | `perawat.dashboard.index` | `index` |
| 25 | Profil | `/perawat/profil` | `perawat.profil.index` | `index` |
| 26 | Profil | `/perawat/profil/edit` | `perawat.profil.edit` | `edit` |
| 27 | Profil | `/perawat/profil` | `perawat.profil.update` | `update` (PUT) |
| 28 | Temu Dokter | `/perawat/temu-dokter` | `perawat.temu-dokter.index` | `index` (read-only) |
| 29 | Rekam Medis | `/perawat/rekam-medis` | `perawat.rekam-medis.*` | CRUD lengkap + `show` |
| 30 | Pet | `/perawat/pet` | `perawat.pet.index` | `index` (read-only) |

### 7.5 Dokter — `/dokter` (middleware `isDokter`, `user_role = 2`)

| No | Modul | Path | Nama Route | Aksi |
| :--- | :--- | :--- | :--- | :--- |
| 31 | Dashboard | `/dokter/dashboard` | `dokter.dashboard.index` | `index` |
| 32 | Profil | `/dokter/profil` | `dokter.profil.index` | `index` |
| 33 | Profil | `/dokter/profil/edit` | `dokter.profil.edit` | `edit` |
| 34 | Profil | `/dokter/profil` | `dokter.profil.update` | `update` (PUT) |
| 35 | Temu Dokter | `/dokter/temu-dokter` | `dokter.temu-dokter.index` | `index` (read-only) |
| 36 | Rekam Medis | `/dokter/rekam-medis` | `dokter.rekam-medis.*` | CRUD lengkap + `show` |
| 37 | Pet | `/dokter/pet` | `dokter.pet.index` | `index` (read-only) |

### 7.6 Pemilik — `/pemilik` (middleware `isPemilik`, `user_role = 5`)

| No | Modul | Path | Nama Route | Aksi |
| :--- | :--- | :--- | :--- | :--- |
| 38 | Dashboard | `/pemilik/dashboard` | `pemilik.dashboard.index` | `index` |
| 39 | Profil | `/pemilik/profil` | `pemilik.profil.index` | `index` (read-only) |
| 40 | Temu Dokter | `/pemilik/temu-dokter` | `pemilik.temu-dokter.index` | `index` (hanya milik sendiri) |
| 41 | Pet | `/pemilik/pet` | `pemilik.pet.index` | `index` (hanya milik sendiri) |
| 42 | Rekam Medis | `/pemilik/rekam-medis` | `pemilik.rekam-medis.index` | `index` |
| 43 | Rekam Medis | `/pemilik/rekam-medis/{id}` | `pemilik.rekam-medis.show` | `show` |

**Total:** 43 kelompok endpoint (≈ 130 route individual).

---

## 8. Catatan Integrasi

- **Webhook:** tidak ada.
- **Versioning:** tidak ada versioning URL; perubahan breaking didokumentasikan di [ADR](../03-Execution-Doc/ADR-SIMRSPH.md) & [RTM](../03-Execution-Doc/RTM-SIMRSPH.md).
- **Rate Limit:** belum diaktifkan. Disarankan `throttle:60,1` pada `/login` (mitigasi brute force — lihat [Sec Spec](SEC_SPEC-SIMRSPH.md)).
- **Batas Ukuran Payload:** mengikuti `upload_max_filesize`/`post_max_size` PHP (default 2M/8M). Tidak ada unggahan berkas pengguna pada cakupan sekarang.
- **CORS:** tidak diperlukan (same-origin SSR).
- **Verifikasi route:** jalankan `php artisan route:list` — output adalah kontrak aktual; gunakan untuk menyinkronkan tabel §7.

---

## 9. Lampiran

- Skema & relasi data: [Data Spec](DATA_SPEC-SIMRSPH.md)
- Matriks otorisasi lengkap: [Sec Spec §3](SEC_SPEC-SIMRSPH.md)
- Route sumber: [`routes/web.php`](../../routes/web.php)

---

**Navigasi:** [← README Proyek](../../README.md) | [← Tech Spec](TECH_SPEC-SIMRSPH.md) | [← Sec Spec](SEC_SPEC-SIMRSPH.md) | [Data Spec →](DATA_SPEC-SIMRSPH.md)