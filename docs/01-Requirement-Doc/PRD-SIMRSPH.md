---
tags: [dokumentasi, requirement, prd, produk, rshp, simrs-hewan]
aliases: ["PRD SIMRSPH", "PRD RSHP UNAIR"]
fase: 01-Requirement
---

# Product Requirement Document (PRD) — SIMRSPH (Sistem Informasi Manajemen RSHP UNAIR)

> **Parent Document:** [README Proyek](../../README.md)
> **Dokumen Terkait:** [MRD](MRD-SIMRSPH.md) • [BRD](BRD-SIMRSPH.md) • [SRD](SRD-SIMRSPH.md) • [Tech Spec](../02-Specification-Doc/TECH_SPEC-SIMRSPH.md) • [UI/UX Spec](../02-Specification-Doc/UIUX_SPEC-SIMRSPH.md)

---

## 1. Informasi Dokumen

| Field | Keterangan |
| :--- | :--- |
| **Nama Dokumen** | Product Requirement Document (PRD) |
| **Nama Proyek** | SIMRSPH — Sistem Informasi Manajemen RSHP UNAIR |
| **Kode / Codename** | SIMRSPH (`lararshp`) |
| **Versi Dokumen** | 1.0.0 |
| **Status** | Draft |
| **Penulis** | Fachriditya |
| **Reviewer** | Dosen Pengampu PWBF |
| **Tanggal Dibuat** | 2025-09-01 |
| **Terakhir Diperbarui** | 2025-12-20 |
| **Disetujui Oleh** | Belum (pending review akademik) |
| **Tingkat Kerahasiaan** | Internal |

### Riwayat Revisi

| Versi | Tanggal | Penulis | Ringkasan Perubahan |
| :--- | :--- | :--- | :--- |
| 1.0.0 | 2025-09-01 | Fachriditya | Versi awal dokumen |
| 1.1.0 | 2025-12-20 | Fachriditya | Penyesuaian dengan implementasi final (5 role, modul CRUD master, soft delete) |

---

## 2. Visi Produk

### 2.1 Pernyataan Visi

> **"Menjadi satu-satunya sistem yang dibutuhkan Rumah Sakit Hewan Pendidikan UNAIR untuk mencatat setiap langkah pelayanan hewan — dari pintu pendaftaran hingga rekam medis yang dapat ditelusuri kembali — dalam satu aplikasi berbasis peran."**

### 2.2 Pernyataan Masalah

| Aspek | Penjelasan |
| :--- | :--- |
| **Masalah Utama** | RSHP UNAIR mencatat pendaftaran pasien, data pemilik/pet, dan rekam medis secara terpisah (buku antrean + formulir kertas), sehingga tidak ada satu pun tempat yang menyimpan riwayat lengkap seekor hewan. |
| **Dampak Masalah** | (1) Staf resepsionis menghabiskan ±3–5 menit per pasien hanya untuk pencatatan; (2) rekam medis lama sulit ditemukan saat hewan kontrol; (3) pemilik tidak tahu riwayat vaksinasi/terapi hewannya; (4) data kasus tidak bisa direkap untuk penelitian; (5) siapa pun bisa membaca/mengubah berkas fisik — tidak ada kontrol akses. |
| **Kondisi Saat Ini (As-Is)** | Antrean ditulis tangan pada buku; resepsionis mencatat identitas pemilik & hewan pada lembar pendaftaran; dokter menulis diagnosa di form kertas yang disimpan dalam map per tanggal, bukan per hewan. |
| **Kesenjangan (Gap)** | Tidak ada pencarian riwayat per hewan; tidak ada hubungan terstruktur pemilik → pet → kunjungan → tindakan; tidak ada pembatasan akses per peran; tidak ada jejak siapa menghapus/mengubah data. |

### 2.3 Solusi yang Ditawarkan

SIMRSPH menghubungkan seluruh entitas pelayanan dalam satu basis data relasional dengan pemisahan akses 5 peran:

- **Situs publik** sebagai etalase & informasi layanan RSHP (beranda, tentang kami, layanan, kontak).
- **Resepsionis** mendaftarkan pemilik & hewan, lalu membuat reservasi temu dokter — menghasilkan nomor urut dan status kunjungan.
- **Dokter** membuka reservasi, menulis anamnesa → temuan klinis → diagnosa, dan menambahkan detail tindakan/terapi dari katalog kode tindakan.
- **Perawat** mendukung pencatatan rekam medis & profil.
- **Pemilik** masuk ke portal dan melihat data hewan serta riwayat rekam medisnya (hanya-baca).
- **Admin** mengelola seluruh data master (jenis hewan, ras, kategori, kategori klinis, kode tindakan/terapi, user, role, dokter, perawat) dengan jejak hapus (`deleted_by`).

### 2.4 Tujuan Produk (Product Goals)

| No | Tujuan | Metrik / Indikator | Target |
| :--- | :--- | :--- | :--- |
| G1 | Semua pendaftaran pasien tercatat digital | % pendaftaran via modul Temu Dokter | ≥ 90% |
| G2 | Rekam medis selalu terhubung ke kunjungan & tindakan | % rekam medis dengan `idreservasi_dokter` valid | 100% |
| G3 | Akses data terbatas sesuai peran | Jumlah endpoint tanpa middleware peran | 0 |
| G4 | Pemilik dapat mengakses riwayat hewannya sendiri | % pemilik aktif membuka riwayat | ≥ 40% |
| G5 | Data master konsisten & dapat dipulihkan | % entitas utama memakai `SoftDeletes` | 100% |

### 2.5 Nilai Unik (Value Proposition)

1. **Kedalaman klinis, bukan sekadar kasir** — model data mencatat anamnesa, temuan klinis, diagnosa, dokter pemeriksa, dan detail tindakan/terapi (kode `T01`–`T32` dengan kategori & kategori klinis), sesuatu yang tidak dimiliki aplikasi klinik generik.
2. **RBAC 5 peran dengan scoping data** — resepsionis, dokter, perawat, pemilik, dan admin memiliki dashboard & hak berbeda; pemilik hanya dapat melihat data miliknya sendiri.
3. **Dirancang untuk teaching hospital** — alur data mengikuti struktur `role_user`, `dokter`, `perawat`, `pemilik` yang memisahkan *akun sistem* dari *profil klinis*, sehingga mahasiswa/dokter/perawat dapat memakai sistem yang sama tanpa berbagi akun.

---

## 3. Target Pengguna

### 3.1 Segmentasi Pengguna

| Segmen | Deskripsi | Ukuran Pasar (estimasi) | Prioritas |
| :--- | :--- | :--- | :--- |
| **Staf pendaftaran (Resepsionis)** | Petugas meja depan RSHP yang menerima pemilik & hewan | 2–4 orang/unit `[asumsi]` | Primary |
| **Tenaga medis (Dokter & Perawat)** | Dokter hewan & perawat yang memeriksa dan menulis rekam medis | 5–15 orang/unit `[asumsi]` | Primary |
| **Pemilik hewan** | Mahasiswa, dosen, masyarakat umum yang membawa hewan | 30–60 pasien/hari `[asumsi]` | Primary |
| **Administrator sistem** | Pengelola akun, role, dan data master | 1–2 orang/unit | Secondary |
| **Pengunjung publik** | Calon klien yang melihat profil & layanan | Tidak terbatas | Secondary |

### 3.2 Persona Pengguna

#### Persona 1 — Rina (Resepsionis)

| Atribut | Detail |
| :--- | :--- |
| **Nama & Usia** | Rina, 26 tahun |
| **Pekerjaan / Peran** | Staf administrasi / resepsionis RSHP UNAIR |
| **Lokasi** | Surabaya, Jawa Timur |
| **Level Teknis** | Menengah (terbiasa spreadsheet & aplikasi web) |
| **Perangkat Utama** | Desktop PC di meja pendaftaran |

- **Kebutuhan:** Mendaftarkan pasien dalam < 1 menit, mencari data pemilik/pet yang sudah pernah datang, dan melihat status kunjungan hari ini.
- **Frustrasi:** Harus menulis ulang identitas pemilik dan hewan yang sama berulang kali; sulit menemukan data kunjungan sebelumnya di tumpukan kertas.
- **Kebiasaan:** Bekerja sambil berdiri melayani antrean, sering berpindah antara telepon dan layar.
- **Kutipan:** *"Kalau pemilik lama datang lagi, saya harus cari map kertas dulu. Kalau bukunya salah taruh, ya hilang."*

#### Persona 2 — drh. Bagus (Dokter Hewan)

| Atribut | Detail |
| :--- | :--- |
| **Nama & Usia** | drh. Bagus, 33 tahun |
| **Pekerjaan / Peran** | Dokter hewan pemeriksa + pengajar praktik mahasiswa |
| **Level Teknis** | Tinggi (terbiasa SIMRS & literatur digital) |

- **Kebutuhan:** Melihat riwayat kunjungan hewan sebelum memeriksa, mencatat anamnesa/temuan/diagnosa cepat, dan memilih tindakan dari katalog kode yang standar.
- **Frustrasi:** Rekam medis kertas tidak bisa dicari; riwayat vaksinasi hewan tidak terbaca sehingga harus menebak.
- **Kutipan:** *"Saya butuh 10 detik untuk tahu hewan ini terakhir divaksin kapan — bukan 10 menit mencari map."*

#### Persona 3 — Sari (Pemilik Hewan)

| Atribut | Detail |
| :--- | :--- |
| **Nama & Usia** | Sari, 21 tahun |
| **Pekerjaan / Peran** | Mahasiswi, pemilik 1 kucing |
| **Level Teknis** | Tinggi (mobile-first) |

- **Kebutuhan:** Tahu jadwal vaksin berikutnya dan riwayat pengobatan kucingnya tanpa harus menelepon RSHP.
- **Frustrasi:** Tidak diingatkan jadwal kontrol; lupa jenis obat yang terakhir diberikan.
- **Kutipan:** *"Saya cuma ingin lihat kapan terakhir kucing saya divaksin."*

### 3.3 Peran Pengguna di Dalam Sistem

| Role | `idrole` | Deskripsi | Hak Akses Utama |
| :--- | :---: | :--- | :--- |
| **Administrator** | 1 | Pengelola sistem & data master | Akses penuh semua modul admin (user, role, dokter, perawat, pemilik, pet, jenis hewan, ras hewan, kategori, kategori klinis, kode tindakan/terapi, temu dokter, rekam medis) |
| **Dokter** | 2 | Pemeriksa & penulis rekam medis | Dashboard dokter, daftar temu dokter miliknya, CRUD rekam medis + detail tindakan, profil sendiri |
| **Perawat** | 3 | Pendukung tindakan & rekam medis | Dashboard perawat, rekam medis (lihat/isi), profil sendiri |
| **Resepsionis** | 4 | Pendaftaran & administrasi pasien | Dashboard, CRUD temu dokter, CRUD pemilik, CRUD pet, lihat rekam medis |
| **Pemilik** | 5 | Pemilik hewan (read-only) | Dashboard pemilik, lihat pet miliknya, lihat rekam medis hewannya |
| **Publik (Guest)** | — | Belum login | Situs publik: beranda, tentang kami, layanan, kontak |

> Detail teknis otorisasi dibahas di [Sec Spec](../02-Specification-Doc/SEC_SPEC-SIMRSPH.md).

---

## 4. Fitur Utama (Metode MoSCoW)

Prioritas fitur menggunakan kerangka **MoSCoW**:

- **M — Must Have:** Wajib ada. Tanpa fitur ini produk dianggap gagal/tidak bisa rilis.
- **S — Should Have:** Penting dan seharusnya ada, tetapi bisa ditunda satu rilis bila terpaksa.
- **C — Could Have:** Nice-to-have. Dikerjakan bila waktu & sumber daya memungkinkan.
- **W — Won't Have (this time):** Secara sadar dikeluarkan dari cakupan rilis ini.

### 4.1 Tabel Fitur

| ID | Fitur | Deskripsi | Prioritas | Kriteria Penerimaan (Acceptance Criteria) |
| :--- | :--- | :--- | :---: | :--- |
| F-001 | Situs Publik | Halaman beranda, tentang kami, layanan, kontak dengan layout `site` + CSS di `public/css/main pages/` | **M** | [ ] 4 halaman dapat diakses tanpa login<br/>[ ] Menu utama tampil konsisten di semua halaman<br/>[ ] Tidak ada error 404 pada aset CSS/gambar |
| F-002 | Autentikasi & Pemetaan Role | Login email+password; setelah login sistem membaca `role_user` dan menyimpan `user_role` di session lalu mengarahkan ke dashboard sesuai peran | **M** | [ ] Login valid → redirect ke `/admin`, `/dokter`, `/perawat`, `/resepsionis`, atau `/pemilik` dashboard<br/>[ ] Password salah → kembali ke form dengan pesan error<br/>[ ] User tanpa role aktif → mendapat panel default & tidak bisa membuka dashboard peran |
| F-003 | Middleware Otorisasi Peran | 5 middleware (`isAdmin`, `isDokter`, `isPerawat`, `isResepsionis`, `isPemilik`) menjaga grup route | **M** | [ ] Akses lintas peran → 403/redirect<br/>[ ] Route grup peran tidak dapat diakses guest |
| F-004 | Dashboard per Peran | 5 dashboard berbeda (admin, dokter, perawat, resepsionis, pemilik) dengan sidebar sesuai hak akses | **M** | [ ] Sidebar hanya menampilkan menu milik peran tsb<br/>[ ] Judul sidebar menyesuaikan peran (`RSHP Admin`, `RSHP Dokter`, dst.) |
| F-005 | CRUD Data Master Klinik | CRUD Jenis Hewan, Ras Hewan, Kategori, Kategori Klinis, Kode Tindakan/Terapi | **M** | [ ] Create/Read/Update/Delete berfungsi untuk kelima entitas<br/>[ ] Delete = soft delete (`deleted_at` + `deleted_by` terisi)<br/>[ ] Data terhapus tidak tampil di daftar default |
| F-006 | CRUD User, Role & Role User | Manajemen akun, role, dan penetapan role ke user | **M** | [ ] User baru dapat dibuat dengan password ter-hash<br/>[ ] Role dapat ditetapkan/dicabut<br/>[ ] User terhapus tidak dapat login |
| F-007 | CRUD Dokter & Perawat | Profil dokter (alamat, no HP, bidang, jenis kelamin) dan perawat (alamat, no HP, jenis kelamin, pendidikan) terhubung ke akun user | **M** | [ ] Simpan profil gagal bila `id_user` tidak ada<br/>[ ] Data relasi `user` tampil di daftar |
| F-008 | CRUD Pemilik | Data pemilik (no WA, alamat, akun user) | **M** | [ ] No WA & alamat tersimpan<br/>[ ] Pemilik terhubung ke minimal 1 user |
| F-009 | CRUD Pet (Pasien) | Data hewan: nama, tanggal lahir, jenis kelamin, warna tanda, ras, pemilik | **M** | [ ] Pet wajib terhubung ke `pemilik` dan `ras_hewan`<br/>[ ] Daftar pet menampilkan nama pemilik & ras |
| F-010 | Modul Temu Dokter (Pendaftaran) | Reservasi kunjungan: nomor urut, waktu daftar, status, pet, dokter | **M** | [ ] Reservasi baru menghasilkan record `temu_dokter`<br/>[ ] Status kunjungan dapat diubah<br/>[ ] Reservasi terhubung ke 1 pet dan 1 dokter |
| F-011 | Modul Rekam Medis | Anamnesa, temuan klinis, diagnosa, dokter pemeriksa, terhubung ke reservasi | **M** | [ ] Rekam medis hanya dapat dibuat dari reservasi<br/>[ ] Field anamnesa/temuan/diagnosa tersimpan<br/>[ ] Hapus rekam medis menghapus detail terkait (cascade logic di model) |
| F-012 | Detail Rekam Medis (Tindakan/Terapi) | Penambahan baris tindakan/terapi pada rekam medis dengan catatan `detail` | **M** | [ ] Dapat menambah >1 tindakan per rekam medis<br/>[ ] Setiap baris merujuk `kode_tindakan_terapi` valid |
| F-013 | Portal Pemilik (Read-only) | Pemilik melihat daftar pet miliknya dan riwayat rekam medis hewannya | **M** | [ ] Pemilik A tidak dapat melihat pet/rekam medis pemilik B<br/>[ ] Tidak ada tombol create/edit/delete di portal pemilik |
| F-014 | Soft Delete & Audit Trail | Seluruh entitas utama memakai `SoftDeletes` + kolom `deleted_by` | **M** | [ ] Record terhapus memiliki `deleted_at` dan `deleted_by` = ID user penghapus<br/>[ ] Record terhapus masih dapat diambil via `withTrashed()` |
| F-015 | Profil Dokter/Perawat Mandiri | Dokter & perawat dapat melihat/mengubah profilnya sendiri | **S** | [ ] Perubahan hanya berlaku untuk profil miliknya<br/>[ ] Tidak dapat mengubah role sendiri |
| F-016 | Halaman Cek Koneksi Database | Endpoint `/cek-koneksi` untuk memverifikasi koneksi DB saat demo | **S** | [ ] Menampilkan status sukses/gagal koneksi |
| F-017 | Pencarian & Filter Daftar Data | Pencarian pada tabel daftar (user, pet, temu dokter, rekam medis) | **S** | [ ] Pencarian memfilter baris berdasarkan nama/kode<br/>[ ] Filter tetap aktif saat paginasi |
| F-018 | Registrasi Publik dengan Role Otomatis | `/register` membuat akun + role Pemilik otomatis | **C** | [ ] Akun baru langsung mendapat `idrole = 5`<br/>[ ] Verifikasi email opsional |
| F-019 | Laporan & Ekspor (PDF/Excel) | Rekap kunjungan, tindakan, dan rekam medis | **C** | [ ] Ekspor daftar kunjungan per periode |
| F-020 | Notifikasi WhatsApp / Email | Pengingat jadwal kontrol & vaksin | **C** | [ ] Integrasi gateway WA/email terkonfigurasi |
| F-021 | Manajemen Stok Obat & Kasir | Persediaan obat dan pembayaran | **W** | Direncanakan untuk rilis berikutnya (di luar cakupan akademik) |
| F-022 | Aplikasi Mobile Native | Versi Android/iOS | **W** | Direncanakan untuk rilis berikutnya |
| F-023 | Multi-klinik / Multi-tenant | Satu instalasi untuk beberapa unit | **W** | Direncanakan untuk rilis berikutnya |

### 4.2 Rincian Fitur Must Have

#### F-002 — Autentikasi & Pemetaan Role

- **Tujuan:** Memastikan setiap pengguna masuk ke panel yang sesuai dengan perannya tanpa memilih role secara manual.
- **Aktor:** Semua pengguna terdaftar.
- **Pemicu (Trigger):** Pengguna mengirim form login di `/login`.
- **Alur Singkat:** Validasi kredensial → cari `role_user` aktif untuk `iduser` → simpan `user_role` di session → redirect ke dashboard peran.
- **Kriteria Penerimaan:**
  - [ ] Diberikan kredensial valid dengan `idrole = 1`, ketika login, maka diarahkan ke dashboard admin.
  - [ ] Diberikan kredensial valid dengan `idrole = 5`, ketika login, maka diarahkan ke dashboard pemilik.
  - [ ] Diberikan password salah, ketika submit, maka kembali ke `/login` dengan pesan error validasi.
  - [ ] Diberikan user tanpa baris `role_user`, ketika login, maka tidak diarahkan ke dashboard peran mana pun.
  - [ ] Logout menginvalidasi session dan menghapus `user_role`.
- **Ketergantungan:** Tabel `user`, `role`, `role_user`; scaffolding `laravel/ui`.

#### F-010 — Modul Temu Dokter (Pendaftaran)

- **Tujuan:** Menggantikan buku antrean manual dengan reservasi digital yang menjadi titik awal seluruh rekam medis.
- **Aktor:** Resepsionis (create/update), Admin (penuh), Dokter (lihat), Pemilik (lihat miliknya).
- **Pemicu (Trigger):** Pemilik hewan datang ke meja pendaftaran.
- **Alur Singkat:** Pilih pet → pilih dokter → sistem membuat `temu_dokter` (nomor urut + waktu daftar + status) → dokter membuka reservasi → rekam medis dibuat.
- **Kriteria Penerimaan:**
  - [ ] Reservasi baru tersimpan dengan `idreservasi_dokter` auto-increment.
  - [ ] Setiap reservasi merujuk pada tepat 1 `pet` dan 1 `dokter`.
  - [ ] Status kunjungan dapat diperbarui (mis. menunggu → diperiksa → selesai).
  - [ ] Daftar temu dokter menampilkan nama pet, pemilik, dan dokter.
  - [ ] Reservasi yang dihapus memakai soft delete dan tidak muncul di daftar default.
- **Ketergantungan:** F-009 (Pet), F-007 (Dokter).

#### F-011 — Modul Rekam Medis

- **Tujuan:** Menyimpan inti data klinis yang dapat ditelusuri per hewan dan per kunjungan.
- **Aktor:** Dokter (utama), Perawat, Admin (penuh), Pemilik (read-only).
- **Pemicu (Trigger):** Dokter membuka reservasi yang belum punya rekam medis.
- **Alur Singkat:** Pilih reservasi → isi anamnesa → temuan klinis → diagnosa → simpan dengan `dokter_pemeriksa`.
- **Kriteria Penerimaan:**
  - [ ] Rekam medis hanya dapat dibuat dengan `idreservasi_dokter` valid.
  - [ ] `dokter_pemeriksa` merujuk `role_user` dokter yang memeriksa.
  - [ ] Field anamnesa, temuan klinis, diagnosa tersimpan dan tampil kembali saat edit.
  - [ ] Menghapus rekam medis menghapus detail tindakan terkait.
- **Ketergantungan:** F-010, F-012.

#### F-013 — Portal Pemilik (Read-only)

- **Tujuan:** Memberi pemilik hewan transparansi atas riwayat kesehatan hewannya tanpa membahayakan data pemilik lain.
- **Aktor:** Pemilik (`idrole = 5`).
- **Pemicu (Trigger):** Pemilik login dan membuka menu "Hewan Saya" / "Rekam Medis".
- **Kriteria Penerimaan:**
  - [ ] Query dibatasi pada `pemilik.iduser = Auth::id()`.
  - [ ] Pemilik tidak melihat tombol tambah/ubah/hapus.
  - [ ] Membuka URL data milik pemilik lain → 403 / 404.
- **Ketergantungan:** F-003, F-008, F-009.

### 4.3 Prioritas Rilis

| Rilis | Target Tanggal | Fitur yang Masuk |
| :--- | :--- | :--- |
| MVP / v1.0 | 2025-12-20 | F-001 … F-014 (semua Must Have) |
| v1.1 | 2026-01-31 | F-015, F-016, F-017 |
| v2.0 | TBD | F-018, F-019, F-020 |

---

## 5. Alur Pengguna (User Flow)

### 5.1 Alur Utama — Pendaftaran hingga Rekam Medis

```
[Mulai: pemilik datang ke RSHP]
   │
   ▼
[Resepsionis login] ──▶ [Dashboard Resepsionis]
   │
   ├─▶ [Cek pemilik ada?] ──Tidak─▶ [CRUD Pemilik: tambah pemilik + akun user]
   │                                │
   │                                ▼
   ├─▶ [Cek pet ada?] ─────Tidak─▶ [CRUD Pet: pilih ras & pemilik]
   │
   ▼
[Buat Temu Dokter: pilih pet + dokter + nomor urut + status]
   │
   ▼
[Dokter login] ──▶ [Daftar temu dokter] ──▶ [Buka reservasi]
   │
   ▼
[Isi Rekam Medis: anamnesa → temuan klinis → diagnosa]
   │
   ▼
[Tambah Detail Rekam Medis: kode tindakan/terapi + catatan]
   │
   ▼
[Pemilik login] ──▶ [Lihat riwayat rekam medis hewannya] ──▶ [Selesai]
```

### 5.2 Alur Sekunder — Login & Routing Peran

```
[Mulai] → [/login] → [Validasi kredensial]
                            │
          ┌─────────────────┴──────────────────┐
          ▼ gagal                              ▼ valid
   [Pesan error]                    [Baca role_user aktif]
   (kembali ke form)                          │
                          ┌──────────────────┼──────────────────┐
                          ▼         ▼        ▼        ▼         ▼
                       Admin     Dokter   Perawat  Resepsionis Pemilik
                      /admin    /dokter  /perawat /resepsionis /pemilik
                          │         │        │        │         │
                          └─────────┴────────┴────────┴─────────┘
                                              ▼
                                     [Dashboard peran]
```

### 5.3 Skenario Penggunaan (Use Case)

| ID | Skenario | Aktor | Precondition | Postcondition |
| :--- | :--- | :--- | :--- | :--- |
| UC-01 | Login dan diarahkan ke dashboard peran | Semua user | Akun aktif dengan role | Session berisi `user_role`; dashboard peran terbuka |
| UC-02 | Menambah data master jenis hewan | Admin | Login sebagai Admin | Baris `jenis_hewan` baru tersimpan |
| UC-03 | Menetapkan role pada user | Admin | User & role tersedia | Baris `role_user` dibuat/diperbarui |
| UC-04 | Mendaftarkan pemilik beserta akun | Resepsionis/Admin | Login sesuai peran | `pemilik` + `user` baru terhubung |
| UC-05 | Mendaftarkan pet/pasien | Resepsionis/Admin | Pemilik & ras tersedia | `pet` baru terhubung ke `pemilik` & `ras_hewan` |
| UC-06 | Membuat reservasi temu dokter | Resepsionis | Pet & dokter tersedia | `temu_dokter` baru dengan nomor urut & status |
| UC-07 | Mengisi rekam medis | Dokter | Reservasi belum punya rekam medis | `rekam_medis` baru dengan diagnosa |
| UC-08 | Menambah tindakan/terapi pada rekam medis | Dokter/Perawat | Rekam medis ada, kode tindakan tersedia | `detail_rekam_medis` baru |
| UC-09 | Melihat riwayat hewan | Pemilik | Login sebagai Pemilik | Hanya data hewan miliknya tampil |
| UC-10 | Menghapus user | Admin | Login sebagai Admin | `user.deleted_at` + `deleted_by` terisi; user tak bisa login |
| UC-11 | Akses lintas peran | Dokter | Login sebagai Dokter | Akses `/admin/*` ditolak |

### 5.4 Penanganan Kondisi Gagal (Error & Empty State)

| Situasi | Perilaku Sistem |
| :--- | :--- |
| Login: email/password salah | Kembali ke `/login` dengan pesan validasi "These credentials do not match our records." |
| User login tanpa role aktif | Masuk panel default; semua route peran menolak akses (redirect/403) |
| Validasi form gagal (field wajib kosong) | Redirect kembali dengan `$errors` + input lama (`old()`) |
| Relasi tidak ditemukan (mis. `idras_hewan` tidak ada) | Query gagal FK; form menampilkan error validasi |
| Daftar data kosong | Tabel tampil dengan baris kosong (empty state dasar) |
| Akses route peran lain | Middleware menolak (403/redirect) |
| Koneksi database gagal | `/cek-koneksi` menampilkan status gagal; halaman lain error 500 |
| Record sudah dihapus (soft delete) | Tidak muncul di daftar; tetap dapat diakses via `withTrashed()` bila diperlukan |

---

## 6. Di Luar Cakupan (Out of Scope)

| No | Item di Luar Cakupan | Alasan Dikeluarkan | Rencana Selanjutnya |
| :--- | :--- | :--- | :--- |
| 1 | Aplikasi mobile native (Android/iOS) | Fokus web responsif; sumber daya 1 developer | Dievaluasi di v2.0 |
| 2 | Kasir, pembayaran, dan manajemen stok obat | Memerlukan integrasi finansial & gudang di luar materi PWBF | Backlog F-021 |
| 3 | Notifikasi WhatsApp/email otomatis | Butuh gateway pihak ketiga & biaya | Backlog F-020 |
| 4 | Registrasi publik otomatis dengan role | Route `/register` masih bawaan `laravel/ui`; penambahan user diarahkan lewat Admin | Backlog F-018 |
| 5 | Multi-klinik / multi-tenant | Arsitektur single-tenant cukup untuk 1 unit RSHP | Backlog F-023 |
| 6 | Ekspor laporan PDF/Excel | Butuh library tambahan; rekap manual via SQL cukup untuk akademik | Backlog F-019 |
| 7 | Sinkronisasi migration Laravel penuh | Skema berasal dari dump SQL legacy | Lihat [ADR-001](../03-Execution-Doc/ADR-SIMRSPH.md) |

**Asumsi yang Berlaku:** Pengguna bersamaan ≤ 20 orang; volume data ≤ 50.000 rekam medis; satu instalasi melayani satu unit RSHP; jaringan lokal/intranet kampus.

---

## 7. Risiko & Pertanyaan Terbuka

| ID | Risiko / Pertanyaan | Dampak | Mitigasi / Keputusan Dibutuhkan Dari |
| :--- | :--- | :--- | :--- |
| R-01 | Fitur Must Have tidak selesai dalam 6 minggu | Tinggi | Fokus ke F-001–F-014; CRUD memakai pola seragam |
| R-02 | Skema legacy berubah di tengah pengembangan | Tinggi | Bekukan skema selama masa UAS; perubahan via ADR |
| R-03 | Kebocoran data pemilik antar pemilik | Tinggi | Scoping query `pemilik.iduser`; uji negatif antar-pemilik di STP |
| R-04 | Role ID hardcoded (1–5) rawan berubah | Sedang | Dokumentasikan di [ADR-002](../03-Execution-Doc/ADR-SIMRSPH.md); konstanta di satu tempat |
| R-05 | Tidak ada test otomatis | Sedang | Tambahkan feature test login & RBAC (lihat STP) |
| Q-01 | Apakah pendaftaran mandiri pemilik (register) diaktifkan? | Sedang | Dosen pengampu / Kepala RSHP |
| Q-02 | Perlu modul kasir pada rilis berikutnya? | Sedang | Kepala RSHP |
| Q-03 | Data pasien disimpan berapa lama? | Sedang | Lihat kebijakan retensi di [DATA_SPEC](../02-Specification-Doc/DATA_SPEC-SIMRSPH.md) |

---

## 8. Persetujuan

| Peran | Nama | Tanda Tangan / Persetujuan | Tanggal |
| :--- | :--- | :--- | :--- |
| Product Owner | Kepala Unit RSHP UNAIR | Pending | — |
| Tech Lead | Fachriditya | Approved | 2025-12-20 |
| Stakeholder | Dosen Pengampu PWBF | Pending | — |

---

## 9. Lampiran

- [UI/UX Spec — wireframe & design system](../02-Specification-Doc/UIUX_SPEC-SIMRSPH.md)
- [Data Spec — ERD & kamus data](../02-Specification-Doc/DATA_SPEC-SIMRSPH.md)
- [API Spec — daftar route & kontrak](../02-Specification-Doc/API_SPEC-SIMRSPH.md)
- [Skema SQL sumber kebenaran](../../database/db_uaspwbf_2025.sql)
- [RTM — keterlacakan fitur → test](../03-Execution-Doc/RTM-SIMRSPH.md)

---

**Navigasi:** [← README Proyek](../../README.md) | [← MRD](MRD-SIMRSPH.md) | [← BRD](BRD-SIMRSPH.md) | [SRD →](SRD-SIMRSPH.md)