---
tags: [dokumentasi, execution, rtm, traceability, qa, rshp]
aliases: ["RTM SIMRSPH", "Requirements Traceability Matrix SIMRSPH"]
fase: 03-Execution
---

# Requirements Traceability Matrix (RTM) — SIMRSPH

> **Parent Document:** [README Proyek](../../README.md)
> **Dokumen Terkait:** [PRD](../01-Requirement-Doc/PRD-SIMRSPH.md) • [SRD](../01-Requirement-Doc/SRD-SIMRSPH.md) • [Tech Spec](../02-Specification-Doc/TECH_SPEC-SIMRSPH.md) • [API Spec](../02-Specification-Doc/API_SPEC-SIMRSPH.md) • [STP](STP-SIMRSPH.md)
> **Instruksi:** RTM membuktikan bahwa **setiap kebutuhan punya spesifikasi dan test case**. Baris tanpa pasangan = celah (gap) yang harus diselesaikan sebelum rilis.

---

## 1. Informasi Dokumen

| Field | Keterangan |
| :--- | :--- |
| **Nama Dokumen** | Requirements Traceability Matrix (RTM) |
| **Nama Proyek** | SIMRSPH — Sistem Informasi Manajemen RSHP UNAIR |
| **Kode / Codename** | `lararshp` |
| **Versi Dokumen** | 1.0.0 |
| **Versi Rilis yang Diuji** | v1.0.0 (build akademik PWBF 2025) |
| **Status** | In Review |
| **Penulis** | Fachriditya |
| **Reviewer** | Dosen Pengampu PWBF |
| **Tanggal Dibuat** | 2025-12-20 |
| **Terakhir Diperbarui** | 2025-12-20 |
| **Referensi PRD** | [PRD v1.0](../01-Requirement-Doc/PRD-SIMRSPH.md) |
| **Referensi SRD** | [SRD v1.0](../01-Requirement-Doc/SRD-SIMRSPH.md) |
| **Referensi STP** | [STP v1.0](STP-SIMRSPH.md) |

### Riwayat Revisi

| Versi | Tanggal | Penulis | Ringkasan Perubahan |
| :--- | :--- | :--- | :--- |
| 1.0.0 | 2025-12-20 | Fachriditya | Versi awal matriks: 23 fitur PRD, 26 FR, 13 NFR, 8 ADR |

---

## 2. Tujuan Matriks

### 2.1 Maksud Dokumen

RTM ini memastikan **keterlacakan dua arah (bidirectional traceability)** antara:

```
Kebutuhan (PRD/SRD) ──▶ Spesifikasi (Tech/API/Sec) ──▶ Test Case (STP) ──▶ Status Implementasi
        ▲                                                                       │
        └──────────────── umpan balik: gap & perubahan cakupan ◀────────────────┘
```

### 2.2 Manfaat yang Diharapkan

| # | Manfaat | Dampak Jika RTM Tidak Ada |
| :--- | :--- | :--- |
| 1 | **Mencegah kebutuhan hilang** — tiap requirement wajib punya test case | Modul terlupa hingga demo |
| 2 | **Mencegah over-engineering** — tiap kode dapat dilacak ke kebutuhan | Kode tanpa dasar kebutuhan |
| 3 | **Bukti kesiapan rilis** — dasar keputusan go/no-go | Rilis berdasarkan asumsi |
| 4 | **Dasar audit & perubahan** — dampak perubahan mudah dinilai | Regresi tak terdeteksi |
| 5 | **Komunikasi status** — progres per kebutuhan terlihat | Ekspektasi tidak selaras |

### 2.3 Aturan Pengisian (Konvensi)

| Aturan | Keterangan |
| :--- | :--- |
| **Format ID Kebutuhan** | `F-NNN` (fitur PRD) · `FR-NNN` (fungsional SRD) · `NFR-[P/S/SEC/R/U]-NNN` (non-fungsional SRD) |
| **Format ID Spesifikasi** | `TS-§N` (Tech Spec §) · `API-[METHOD]-[path]` · `SEC-§N` · `DS-[tabel]` |
| **Format ID Test Case** | `TC-NNN` (dirujuk dari [STP §3](STP-SIMRSPH.md)) |
| **Format ID ADR** | `ADR-NNN` |
| **Satu baris = satu kebutuhan** | Jangan menggabungkan dua kebutuhan |
| **Status diperbarui** | Setiap akhir sesi kerja |

### 2.4 Simbol & Legenda Status

| Simbol | Status | Arti |
| :---: | :--- | :--- |
| ⬜ | `Not Started` | Belum dikerjakan |
| 🟦 | `In Progress` | Sedang dikerjakan |
| 🟨 | `Implemented` | Kode selesai, belum diuji |
| 🟩 | `Verified` | Diuji manual & sesuai harapan |
| 🟥 | `Blocked` | Terhalang dependensi/blocker |
| ⚫ | `Deferred` | Ditunda ke rilis berikutnya |

---

## 3. Tabel Keterlacakan

### 3.1 Ringkasan Cakupan

| Metrik | Nilai |
| :--- | :--- |
| **Total Kebutuhan (PRD + SRD)** | 62 (23 F + 26 FR + 13 NFR) |
| **Kebutuhan sudah punya spesifikasi** | 62 / 62 (100%) |
| **Kebutuhan sudah punya test case** | 49 / 62 (79%) |
| **Kebutuhan berstatus `Verified`** | 3 / 62 (5%) |
| **Kebutuhan `Implemented` (belum diuji)** | 46 / 62 (74%) |
| **Kebutuhan `Blocked`** | 0 |
| **Kebutuhan `Deferred`** | 4 (NFR-S-001, NFR-R-001, NFR-U-002, F-023) |

> ℹ️ Status `Implemented` dominan karena verifikasi dilakukan lewat **uji manual terstruktur** ([STP §4.6](STP-SIMRSPH.md)), bukan automated test. Automated test belum ada di repo (`tests/` hanya berisi contoh bawaan Laravel).

### 3.2 Matriks Kebutuhan Fungsional (PRD & SRD)

| ID Kebutuhan (PRD/SRD) | Nama Fitur | ID Spesifikasi (Tech/API) | ID Test Case (STP) | Status Implementasi |
| :--- | :--- | :--- | :--- | :--- |
| `F-001` / `FR-001` | Registrasi akun | `TS-§2.4` · `API-POST-/register` · `SEC-§3.1` | `TC-001`, `TC-002` | 🟨 `Implemented` |
| `F-002` / `FR-002` | Login + penentuan peran | `TS-§2.4` · `API-POST-/login` · `SEC-§3.2` | `TC-003`, `TC-004`, `TC-005` | 🟨 `Implemented` |
| `F-003` / `FR-003` | Logout & invalidasi sesi | `TS-§2.4` · `API-POST-/logout` · `SEC-§3.7` | `TC-006` | 🟨 `Implemented` |
| `F-004` / `FR-004` | Reset password via email | `TS-§2.4` · `API-POST-/password/email` · `SEC-§3.3` | `TC-007` | 🟨 `Implemented` |
| `F-005` / `FR-005` | Dashboard per peran (5 varian) | `TS-§2.4` · `API-GET-/admin/dashboard` dll. | `TC-010`–`TC-014` | 🟨 `Implemented` |
| `F-006` / `FR-006` | CRUD Data Pengguna | `TS-§2.4` · `API-*/admin/user*` · `DS-user` | `TC-015`–`TC-018` | 🟨 `Implemented` |
| `F-007` / `FR-007` | CRUD Data Pemilik | `TS-§2.4` · `API-*/admin/pemilik*` · `DS-pemilik` | `TC-019`–`TC-022` | 🟨 `Implemented` |
| `F-008` / `FR-008` | CRUD Data Pet | `TS-§2.4` · `API-*/admin/pet*` · `DS-pet` | `TC-023`–`TC-026` | 🟨 `Implemented` |
| `F-009` / `FR-009` | CRUD Data Dokter | `TS-§2.4` · `API-*/admin/dokter*` · `DS-dokter` | `TC-027`–`TC-029` | 🟨 `Implemented` |
| `F-010` / `FR-010` | CRUD Data Perawat | `TS-§2.4` · `API-*/admin/perawat*` · `DS-perawat` | `TC-030`–`TC-032` | 🟨 `Implemented` |
| `F-011` / `FR-011` | CRUD Temu Dokter (reservasi) | `TS-§2.4` · `API-*/resepsionis/temu-dokter*` · `DS-temu_dokter` | `TC-033`–`TC-037` | 🟨 `Implemented` |
| `F-012` / `FR-012` | CRUD Rekam Medis + detail tindakan | `TS-§2.4` · `API-*/dokter/rekam-medis*` · `DS-rekam_medis` | `TC-038`–`TC-043` | 🟨 `Implemented` |
| `F-013` / `FR-013` | Master Jenis Hewan & Ras Hewan | `TS-§2.4` · `API-*/admin/jenis-hewan*` · `DS-jenis_hewan` | `TC-044`–`TC-046` | 🟨 `Implemented` |
| `F-014` / `FR-014` | Master Kategori & Kategori Klinis | `TS-§2.4` · `API-*/admin/kategori*` · `DS-kategori` | `TC-047`–`TC-048` | 🟨 `Implemented` |
| `F-015` / `FR-015` | Master Kode Tindakan Terapi | `TS-§2.4` · `API-*/admin/kode-tindakan*` · `DS-kode_tindakan_terapi` | `TC-049`–`TC-050` | 🟨 `Implemented` |
| `F-016` / `FR-016` | Profil pengguna (lihat/ubah) | `TS-§2.4` · `API-*/admin/profil*` · `SEC-§3.3` | `TC-051`, `TC-052` | 🟨 `Implemented` |
| `F-017` / `FR-017` | Soft delete + jejak `deleted_by` | `TS-§2.5` · `DS-§2.2` · `ADR-004` | `TC-053`–`TC-055` | 🟨 `Implemented` |
| `F-018` / `FR-018` | Situs publik (beranda, layanan, kontak) | `TS-§2.4` · `API-GET-/` · `UIUX-§3.1` | `TC-060`–`TC-063` | 🟨 `Implemented` |
| `F-019` / `FR-019` | Portal pemilik — data sendiri | `TS-§2.4` · `API-GET-/pemilik/rekam-medis` · `SEC-§3.6` | `TC-070`–`TC-074` | 🟨 `Implemented` ⚠️ `TC-072` IDOR belum verified |
| `F-020` / `FR-020` | Pencarian & filter daftar data | `TS-§3.2` · `API-GET-/admin/pet?search=` | `TC-080`, `TC-081` | 🟨 `Implemented` |
| `F-021` / `FR-021` | Paginasi daftar data | `TS-§3.2` | `TC-082` | 🟨 `Implemented` |
| `F-022` / `FR-022` | Notifikasi flash (sukses/gagal) | `TS-§5.1` · `UIUX-§5.2` | `TC-083` | 🟨 `Implemented` |
| `F-023` / `FR-023` | Ekspor data (CSV/PDF) | `N/A` | `N/A` | ⚫ `Deferred` — di luar cakupan akademik |
| `F-024` / `FR-024` | Kesehatan koneksi DB (`/cek-koneksi`) | `TS-§6.2` · `SEC-§2.4` (`T-07`) | `TC-084` | 🟨 `Implemented` ⚠️ route publik |
| `F-025` / `FR-025` | Verifikasi email akun | `TS-§2.4` · `SEC-§3.1` | `TC-008` | 🟨 `Implemented` |
| `F-026` / `FR-026` | Manajemen relasi User–Role | `TS-§2.4` · `DS-role_user` · `ADR-003` | `TC-056`, `TC-057` | 🟨 `Implemented` |

### 3.3 Matriks Kebutuhan Non-Fungsional (SRD §4)

| ID Kebutuhan (SRD) | Aspek | Target | ID Spesifikasi | ID Test Case (STP) | Status Implementasi |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `NFR-P-001` | Performa — respons halaman daftar | ≤ 500 ms (data uji) | `TS-§3.2` · `TS-§3.3` | `TC-100` | 🟨 `Implemented` |
| `NFR-P-002` | Performa — jumlah query per halaman | ≤ 15 query | `TS-§3.3` · `ADR-001` | `TC-101` | 🟨 `Implemented` |
| `NFR-S-001` | Skalabilitas — concurrent user | ≥ 50 (demo kelas) | `TS-§4.2` | `TC-110` | ⚫ `Deferred` — di luar lingkup demo |
| `NFR-SEC-001` | Keamanan — hashing password | bcrypt cost 10 | `SEC-§3.1`, `SEC-§4.3` | `TC-120` | 🟩 `Verified` |
| `NFR-SEC-002` | Keamanan — proteksi CSRF | Semua form state-changing | `SEC-§5.1` | `TC-121` | 🟩 `Verified` |
| `NFR-SEC-003` | Keamanan — otorisasi RBAC per panel | 5 middleware peran | `SEC-§3.4`, `SEC-§3.5` · `ADR-003` | `TC-122`, `TC-123`, `TC-124` | 🟩 `Verified` |
| `NFR-SEC-004` | Keamanan — scoping data pemilik (anti-IDOR) | 404 bila bukan miliknya | `SEC-§3.6` | `TC-072` | ⬜ `Not Started` — **prioritas 🔴** |
| `NFR-SEC-005` | Keamanan — tanpa kebocoran secret | `.env` tidak ter-commit | `SEC-§7` | `TC-125` | ⬜ `Not Started` |
| `NFR-SEC-006` | Keamanan — rate limit login | `throttle:5,1` | `SEC-§5.1` (`T-01`) | `TC-126` | ⬜ `Not Started` — gap diketahui |
| `NFR-R-001` | Keandalan — uptime | ≥ 99% (jam lab) | `TS-§6.1` | `TC-130` | ⚫ `Deferred` — tidak ada server produksi |
| `NFR-M-001` | Maintainability — gaya kode | Laravel Pint bersih | `TS-§5.2` | `TC-140` | 🟨 `Implemented` |
| `NFR-U-001` | Usability — konsistensi navigasi per peran | Sidebar sesuai role | `UIUX-§3.6` | `TC-141` | 🟨 `Implemented` |
| `NFR-U-002` | Aksesibilitas — WCAG 2.1 AA | Level AA | `UIUX-§6` | `TC-142` | ⚫ `Deferred` — audit belum dilakukan |
| `NFR-C-001` | Kompatibilitas — browser modern | Chrome/Firefox/Edge terbaru | `UIUX-§8` | `TC-143` | 🟨 `Implemented` |

### 3.4 Matriks Keputusan Arsitektur (ADR)

| ID ADR | Keputusan | Kebutuhan Terkait | Test Case Terdampak | Status |
| :--- | :--- | :--- | :--- | :--- |
| `ADR-001` | Laravel 12 monolit + Blade SSR | `NFR-P-001`, `NFR-P-002`, `NFR-M-001` | `TC-100`, `TC-101` | ✅ Accepted |
| `ADR-002` | Schema dari SQL dump | `F-006`–`F-015` (seluruh CRUD) | `TC-015`–`TC-050` | ✅ Accepted |
| `ADR-003` | Otorisasi `session('user_role')` + middleware peran | `NFR-SEC-003` | `TC-122`–`TC-124` | ✅ Accepted |
| `ADR-004` | Soft delete + `deleted_by` | `F-017`, `NFR-SEC-004` | `TC-053`–`TC-055` | ✅ Accepted |
| `ADR-005` | Satu controller per peran | `F-005`–`F-016`, `F-019` | `TC-010`–`TC-052`, `TC-070`–`TC-074` | ✅ Accepted |
| `ADR-006` | CSS statis per area | `NFR-U-001`, `NFR-C-001` | `TC-141`, `TC-143` | ✅ Accepted |
| `ADR-007` | `laravel/ui` sebagai scaffolding auth | `F-001`–`F-004`, `F-025` | `TC-001`–`TC-008` | ✅ Accepted |
| `ADR-008` | Primary key non-konvensional | `F-006`–`F-015` | `TC-015`–`TC-050` | ⚠️ Deprecated |

### 3.5 Matriks Terbalik: Test Case → Kebutuhan

| ID Test Case (STP) | Nama Skenario | Kebutuhan yang Divalidasi |
| :--- | :--- | :--- |
| `TC-001` | Registrasi dengan data valid | `F-001` / `FR-001` |
| `TC-002` | Registrasi email duplikat | `F-001` / `FR-001` |
| `TC-003` | Login kredensial benar → dashboard sesuai role | `F-002` / `FR-002` |
| `TC-004` | Login password salah | `F-002` / `FR-002` |
| `TC-005` | Login akun tanpa role | `F-002` / `FR-002` |
| `TC-006` | Logout lalu akses URL panel | `F-003` / `FR-003` |
| `TC-007` | Reset password via email | `F-004` / `FR-004` |
| `TC-008` | Verifikasi email | `F-025` / `FR-025` |
| `TC-010`–`TC-014` | Dashboard 5 peran tampil sesuai data | `F-005` / `FR-005` |
| `TC-015`–`TC-018` | CRUD user + validasi + hapus | `F-006` / `FR-006` |
| `TC-019`–`TC-022` | CRUD pemilik | `F-007` / `FR-007` |
| `TC-023`–`TC-026` | CRUD pet + relasi pemilik/ras | `F-008` / `FR-008` |
| `TC-027`–`TC-029` | CRUD dokter | `F-009` / `FR-009` |
| `TC-030`–`TC-032` | CRUD perawat | `F-010` / `FR-010` |
| `TC-033`–`TC-037` | CRUD temu dokter + validasi jadwal | `F-011` / `FR-011` |
| `TC-038`–`TC-043` | CRUD rekam medis + detail tindakan | `F-012` / `FR-012` |
| `TC-044`–`TC-046` | CRUD jenis & ras hewan | `F-013` / `FR-013` |
| `TC-047`–`TC-048` | CRUD kategori & kategori klinis | `F-014` / `FR-014` |
| `TC-049`–`TC-050` | CRUD kode tindakan terapi | `F-015` / `FR-015` |
| `TC-051`–`TC-052` | Lihat & ubah profil | `F-016` / `FR-016` |
| `TC-053`–`TC-055` | Hapus data → `deleted_at` + `deleted_by` terisi | `F-017` / `FR-017` · `ADR-004` |
| `TC-056`–`TC-057` | Manajemen relasi user–role | `F-026` / `FR-026` |
| `TC-060`–`TC-063` | Situs publik tampil & navigasi | `F-018` / `FR-018` |
| `TC-070`–`TC-071`, `TC-073`–`TC-074` | Portal pemilik menampilkan data sendiri | `F-019` / `FR-019` |
| `TC-072` | **IDOR**: pemilik membuka `rekam-medis/{id}` milik orang lain | `F-019` / `FR-019` · `NFR-SEC-004` |
| `TC-080`–`TC-081` | Pencarian & filter | `F-020` / `FR-020` |
| `TC-082` | Paginasi | `F-021` / `FR-021` |
| `TC-083` | Flash message sukses/gagal | `F-022` / `FR-022` |
| `TC-084` | `/cek-koneksi` mengembalikan status | `F-024` / `FR-024` |
| `TC-100`–`TC-101` | Performa halaman & jumlah query | `NFR-P-001`, `NFR-P-002` |
| `TC-110` | Uji beban 50 pengguna | `NFR-S-001` |
| `TC-120` | Hash password bcrypt | `NFR-SEC-001` |
| `TC-121` | Form tanpa `_token` → 419 | `NFR-SEC-002` |
| `TC-122`–`TC-124` | Akses lintas peran ditolak | `NFR-SEC-003` · `ADR-003` |
| `TC-125` | `.env` tidak ada di repo | `NFR-SEC-005` |
| `TC-126` | Rate limit login | `NFR-SEC-006` |
| `TC-130` | Uji restore backup | `NFR-R-001` |
| `TC-140` | Laravel Pint bersih | `NFR-M-001` |
| `TC-141` | Sidebar sesuai role | `NFR-U-001` |
| `TC-142` | Audit aksesibilitas | `NFR-U-002` |
| `TC-143` | Uji 3 browser | `NFR-C-001` |

---

## 4. Analisis Celah (Gap Analysis)

### 4.1 Kebutuhan Tanpa Test Case

| ID Kebutuhan | Nama Fitur | Risiko | Rencana Tindak Lanjut | Tenggat |
| :--- | :--- | :--- | :--- | :--- |
| `NFR-SEC-004` | Scoping data pemilik (anti-IDOR) | 🔴 Tinggi | Tulis `TC-072` + tambahkan `where('iduser', Auth::id())` di `Pemilik\*` | Sebelum demo akhir |
| `NFR-SEC-005` | Tanpa kebocoran secret | 🟠 Tinggi | Verifikasi `.gitignore` + `git log --all -- .env` | Sebelum demo akhir |
| `NFR-SEC-006` | Rate limit login | 🟠 Tinggi | Implementasi `throttle:5,1` lalu `TC-126` | Rilis berikutnya |
| `NFR-U-002` | Aksesibilitas WCAG AA | 🟡 Sedang | Audit axe; catat temuan sebagai backlog | Rilis berikutnya |

### 4.2 Kebutuhan Tanpa Spesifikasi

| ID Kebutuhan | Nama Fitur | Alasan `N/A` | Keputusan |
| :--- | :--- | :--- | :--- |
| `F-023` | Ekspor CSV/PDF | Tidak ada kontrak API/arsitektur khusus; belum diimplementasi | Disetujui (Deferred) — Fachriditya, 2025-12-20 |

### 4.3 Test Case Tanpa Kebutuhan (Orphan)

| ID Test Case | Skenario | Tindakan |
| :--- | :--- | :--- |
| — | Tidak ada orphan | ✅ Semua test case di STP memetakan ke kebutuhan |

### 4.4 Kebutuhan Berstatus `Blocked`

| ID Kebutuhan | Blocker | Membutuhkan | Pemilik | Target Selesai |
| :--- | :--- | :--- | :--- | :--- |
| — | Tidak ada blocker aktif | — | — | — |

---

## 5. Kesimpulan & Kesiapan Rilis

| Kriteria Go/No-Go | Target | Aktual | Status |
| :--- | :--- | :--- | :---: |
| Kebutuhan `Must Have` berstatus `Verified` | 100% | 5% (mayoritas `Implemented`) | ❌ |
| Kebutuhan `Should Have` berstatus `Verified` | ≥ 80% | 0% | ❌ |
| NFR Keamanan berstatus `Verified` | 100% | 43% (3/7) | ❌ |
| Tidak ada test case tanpa kebutuhan | 0 | 0 | ✅ |

**Rekomendasi:** **GO dengan catatan** untuk konteks **akademik** (demo kelas), dengan syarat dua temuan 🔴 ditutup lebih dulu:

1. `TC-072` — verifikasi scoping data pemilik (IDOR).
2. `TC-125` — verifikasi `.env` tidak ter-commit.

**Catatan Rilis:** `F-023` (ekspor data), `NFR-S-001` (skalabilitas), `NFR-R-001` (uptime), `NFR-U-002` (aksesibilitas) berstatus `Deferred` dan disetujui untuk tidak masuk cakupan rilis akademik.

---

## 6. Persetujuan

| Peran | Nama | Keputusan | Tanggal |
| :--- | :--- | :--- | :--- |
| Product Owner | Fachriditya | Pending | — |
| QA Lead | Fachriditya | Pending | — |
| Tech Lead | Fachriditya | Pending | — |

---

**Navigasi:** [← README Proyek](../../README.md) | [← ADR](ADR-SIMRSPH.md) | [STP →](STP-SIMRSPH.md)