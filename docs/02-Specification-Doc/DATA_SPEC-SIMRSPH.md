---
tags: [dokumentasi, spesifikasi, database, data, erd, rshp]
aliases: ["Data Spec SIMRSPH", "Skema Database SIMRSPH"]
fase: 02-Specification
---

# Data Specification — SIMRSPH (Sistem Informasi Manajemen RSHP UNAIR)

> **Parent Document:** [README Proyek](../../README.md)
> **Dokumen Terkait:** [Tech Spec](TECH_SPEC-SIMRSPH.md) • [API Spec](API_SPEC-SIMRSPH.md) • [Sec Spec §4](SEC_SPEC-SIMRSPH.md)
> **Sumber Kebenaran:** [`database/db_uaspwbf_2025.sql`](../../database/db_uaspwbf_2025.sql) — setiap perubahan skema wajib disertai pembaruan dokumen ini.

---

## 1. Informasi Dokumen

| Field | Keterangan |
| :--- | :--- |
| **Nama Dokumen** | Data Specification |
| **Nama Proyek** | SIMRSPH — Sistem Informasi Manajemen RSHP UNAIR |
| **Versi Skema** | 1.0.0 |
| **Versi Dokumen** | 1.0.0 |
| **Status** | Implemented |
| **Pemilik Data (Data Owner)** | Unit RSHP UNAIR (data operasional) / Fachriditya (data akademik) |
| **Tanggal** | 2025-12-20 |

### Riwayat Perubahan Skema

| Versi | Tanggal | Perubahan | Migrasi |
| :--- | :--- | :--- | :--- |
| 1.0.0 | 2025-08-20 | Skema awal: 14 tabel inti + seed master | `database/db_uaspwbf_2025.sql` (bagian 1–470) |
| 1.1.0 | 2025-08-20 | Restrukturisasi relasi klinik: `rekam_medis.idpet` dihapus → `idreservasi_dokter`; `pemilik.idpemilik` jadi AUTO_INCREMENT; `temu_dokter` dibuat | `database/db_uaspwbf_2025.sql` (baris 500–570) |
| 1.2.0 | 2025-08-20 | Tambah `deleted_at` + `deleted_by` (soft delete + audit) pada seluruh tabel utama | `database/db_uaspwbf_2025.sql` (baris 590–690) |
| 1.3.0 | 2025-12-20 | Tambah role `idrole = 5` (Pemilik) — dilakukan via data seed/CRUD, bukan ALTER | Lihat §7 |

> ⚠️ **Catatan penting:** Skema diterapkan melalui **dump SQL**, bukan `php artisan migrate`. Folder `database/migrations/` hanya berisi migrasi bawaan Laravel (`users`, `cache`, `jobs`). Lihat [ADR-001](../03-Execution-Doc/ADR-SIMRSPH.md).

---

## 2. Arsitektur Database

### 2.1 Ringkasan Teknis

| Aspek | Keputusan | Alasan |
| :--- | :--- | :--- |
| **DBMS** | MySQL 8.0 / MariaDB 10.4 | Tersedia di lingkungan lab; relasional kuat untuk data klinik |
| **Storage Engine** | InnoDB | Transaksi ACID + foreign key |
| **Charset / Collation** | `utf8mb4` / `utf8mb4_general_ci` | Mendukung nama hewan/pemilik non-ASCII |
| **Timezone** | Disimpan sesuai waktu server (`+00:00` di dump) | Menyederhanakan; tampilan mengikuti zona server |
| **Naming Convention** | snake_case; tabel **singular** (`user`, `role`, `pet`) | Mengikuti warisan skema legacy |
| **Primary Key** | `INT`/`BIGINT` AUTO_INCREMENT dengan nama **non-konvensional** (`iduser`, `idrole_user`, `id_dokter`, `idpet`) | Kompatibilitas data legacy; wajib dideklarasikan di setiap model |
| **Foreign Key Helper** | Prefix `id` + nama tabel (`idrole`, `idpemilik`, `idras_hewan`) | Konsisten dengan skema legacy |
| **Soft Delete** | Ya — `deleted_at` + `deleted_by` di seluruh tabel utama | Audit & pemulihan data klinik |
| **Versi Skema** | SQL dump (manual, idempoten tidak dijamin) | Lihat ADR-001 |

### 2.2 Pola Desain Data

- **Normalisasi:** 3NF pada tabel transaksional. Relasi master bersifat hierarkis (`jenis_hewan → ras_hewan → pet`) dan katalog (`kategori`/`kategori_klinis → kode_tindakan_terapi`).
- **Audit:** Kolom `created_at` hanya ada di `rekam_medis`, `temu_dokter` (`waktu_daftar`). Model memakai `public $timestamps = false` untuk mengikuti skema legacy; `RekamMedis` menetapkan `const UPDATED_AT = null`.
- **Audit penghapusan:** Setiap model utama memakai trait `SoftDeletes`; event `deleting` mengisi `deleted_by = Auth::id()`.
- **Enumerasi:** `status` pada `temu_dokter` bertipe `CHAR(1)`; `jenis_kelamin` bertipe `CHAR(1)` (`L`/`P`).
- **Uang/Nominal:** Tidak ada kolom nominal pada skema saat ini (modul kasir di luar cakupan).
- **Relasi:** Foreign key eksplisit dengan `ON DELETE NO ACTION ON UPDATE NO ACTION` (kecuali `dokter.id_user` & `perawat.id_user` → `CASCADE`).

### 2.3 Kapasitas & Estimasi Pertumbuhan

| Tabel | Baris Awal (seed) | Estimasi Baris / Tahun | Ukuran / Tahun |
| :--- | :--- | :--- | :--- |
| `user` | 1 | ± 50 | < 1 MB |
| `role` | 4 (+1 Pemilik) | 5 | < 1 MB |
| `role_user` | 1 | ± 60 | < 1 MB |
| `dokter` | 0 | ± 20 | < 1 MB |
| `perawat` | 0 | ± 30 | < 1 MB |
| `pemilik` | 0 | ± 5.000 | ~ 2 MB |
| `pet` | 0 | ± 7.000 | ~ 3 MB |
| `jenis_hewan` | 6 | 6 | < 1 MB |
| `ras_hewan` | 44 | ± 60 | < 1 MB |
| `kategori` | 8 | ± 12 | < 1 MB |
| `kategori_klinis` | 2 | 2 | < 1 MB |
| `kode_tindakan_terapi` | 32 | ± 50 | < 1 MB |
| `temu_dokter` | 0 | ± 15.000 | ~ 3 MB |
| `rekam_medis` | 0 | ± 12.000 | ~ 20 MB (field teks 1000 char) |
| `detail_rekam_medis` | 0 | ± 36.000 | ~ 10 MB |

> Total estimasi < 100 MB/tahun untuk 1 unit RSHP — masih nyaman di satu server.

### 2.4 Lingkungan Database

| Lingkungan | Host | Skema | Catatan |
| :--- | :--- | :--- | :--- |
| Local | `127.0.0.1:3306` | `pwbf_prak_2025` | Impor `db_uaspwbf_2025.sql` |
| Testing | SQLite `:memory:` | — | `phpunit.xml`; tabel legacy belum tersedia di sini (lihat §7 risiko) |
| Staging | — | — | Tidak tersedia |
| Production | Server kampus `[TBD]` | `rshp_prod` `[TBD]` | Belum di-deploy |

---

## 3. Diagram Relasi (ERD)

### 3.1 ERD Ringkas

```
                        ┌──────────┐        ┌──────────────────┐
                        │  role    │        │      user        │
                        ├──────────┤        ├──────────────────┤
                        │ idrole PK│        │ iduser PK        │
                        │ nama_role│        │ nama             │
                        └────┬─────┘        │ email UNIQUE     │
                             │ 1..N         │ password         │
                             │              │ deleted_at/by    │
                        ┌────▼──────────┐   └───┬────────┬─────┘
                        │   role_user   │       │        │
                        ├───────────────┤       │ 1:1    │ 1:1
                        │ idrole_user PK│◀──────┘        │
                        │ iduser FK     │  1..N          │
                        │ idrole FK     │                │
                        │ status        │       ┌────────▼──────┐  ┌───────────────┐
                        │ deleted_at/by │       │    pemilik    │  │    dokter     │
                        └───┬───┬───────┘       ├───────────────┤  ├───────────────┤
                            │   │               │ idpemilik PK  │  │ id_dokter PK  │
              ┌─────────────┘   └────────┐      │ no_wa         │  │ alamat        │
              │ 1..N (dokter pemeriksa)  │      │ alamat        │  │ no_hp         │
              │                          │      │ iduser FK     │  │ bidang_dokter │
              ▼                          ▼      └───────┬───────┘  │ jenis_kelamin │
     ┌─────────────────┐        ┌──────────────┐       │ 1..N     │ id_user FK    │
     │  temu_dokter    │        │   perawat    │       ▼          └───────────────┘
     ├─────────────────┤        ├──────────────┤  ┌─────────┐
     │idreservasi_dokter│       │ id_perawat PK│  │   pet   │
     │ no_urut         │        │ alamat       │  ├─────────┤
     │ waktu_daftar    │        │ no_hp        │  │ idpet PK│
     │ status CHAR(1)  │        │ jenis_kelamin│  │ nama    │
     │ idpet FK        │───────▶│ pendidikan   │  │ tgl_lahir│
     │ idrole_user FK  │        │ id_user FK   │  │ warna_tanda│
     │ deleted_at/by   │        └──────────────┘  │ jenis_kelamin│
     └────────┬────────┘                          │ idpemilik FK │
              │ 1..1                              │ idras_hewan FK│
              ▼                                   └──────┬───┘
     ┌─────────────────┐                                  │ N..1
     │  rekam_medis    │                    ┌─────────────▼────────┐
     ├─────────────────┤                    │      ras_hewan       │
     │ idrekam_medis PK│                    ├──────────────────────┤
     │ created_at      │                    │ idras_hewan PK       │
     │ anamnesa        │                    │ nama_ras             │
     │ temuan_klinis   │                    │ idjenis_hewan FK     │
     │ diagnosa        │                    └──────────┬───────────┘
     │ idreservasi_dokter FK (UNIQUE-1:1)             │ N..1
     │ dokter_pemeriksa FK → role_user                ▼
     │ deleted_at/by   │                    ┌──────────────────────┐
     └────────┬────────┘                    │     jenis_hewan      │
              │ 1..N                        ├──────────────────────┤
              ▼                             │ idjenis_hewan PK     │
     ┌───────────────────────┐              │ nama_jenis_hewan     │
     │  detail_rekam_medis   │              └──────────────────────┘
     ├───────────────────────┤
     │ iddetail_rekam_medis PK│   ┌──────────────────────────┐
     │ idrekam_medis FK      │   │  kode_tindakan_terapi    │
     │ idkode_tindakan_terapi│──▶├──────────────────────────┤
     │ detail (varchar 1000) │   │ idkode_tindakan_terapi PK│
     │ deleted_at/by         │   │ kode VARCHAR(5)          │
     └───────────────────────┘   │ deskripsi_...            │
                                 │ idkategori FK            │──▶ kategori
                                 │ idkategori_klinis FK     │──▶ kategori_klinis
                                 └──────────────────────────┘
```

### 3.2 Legenda & Konvensi Diagram

| Notasi | Arti |
| :--- | :--- |
| `PK` | Primary Key |
| `FK` | Foreign Key |
| `UNIQUE` | Nilai harus unik |
| `1..N` | Relasi satu-ke-banyak |
| `N..1` | Relasi banyak-ke-satu |
| `1:1` | Relasi satu-ke-satu (dibatasi constraint/logika aplikasi) |
| `deleted_at/by` | Kolom soft delete & audit penghapusan |

### 3.3 Daftar Relasi

| Tabel Asal | Kolom | Tabel Tujuan | Tipe | On Delete | On Update |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `role_user` | `iduser` | `user.iduser` | N..1 | `NO ACTION` | `NO ACTION` |
| `role_user` | `idrole` | `role.idrole` | N..1 | `NO ACTION` | `NO ACTION` |
| `pemilik` | `iduser` | `user.iduser` | N..1 | `NO ACTION` | `NO ACTION` |
| `dokter` | `id_user` | `user.iduser` | N..1 | `CASCADE` | `CASCADE` |
| `perawat` | `id_user` | `user.iduser` | N..1 | `CASCADE` | `CASCADE` |
| `pet` | `idpemilik` | `pemilik.idpemilik` | N..1 | `NO ACTION` | `NO ACTION` |
| `pet` | `idras_hewan` | `ras_hewan.idras_hewan` | N..1 | `NO ACTION` | `NO ACTION` |
| `ras_hewan` | `idjenis_hewan` | `jenis_hewan.idjenis_hewan` | N..1 | `NO ACTION` | `NO ACTION` |
| `kode_tindakan_terapi` | `idkategori` | `kategori.idkategori` | N..1 | `NO ACTION` | `NO ACTION` |
| `kode_tindakan_terapi` | `idkategori_klinis` | `kategori_klinis.idkategori_klinis` | N..1 | `NO ACTION` | `NO ACTION` |
| `temu_dokter` | `idpet` | `pet.idpet` | N..1 | `NO ACTION` | `NO ACTION` |
| `temu_dokter` | `idrole_user` | `role_user.idrole_user` | N..1 | `NO ACTION` | `NO ACTION` |
| `rekam_medis` | `idreservasi_dokter` | `temu_dokter.idreservasi_dokter` | N..1 (efektif 1:1) | `NO ACTION` | `NO ACTION` |
| `rekam_medis` | `dokter_pemeriksa` | `role_user.idrole_user` | N..1 | `NO ACTION` | `NO ACTION` |
| `detail_rekam_medis` | `idrekam_medis` | `rekam_medis.idrekam_medis` | N..1 | `NO ACTION` | `NO ACTION` |
| `detail_rekam_medis` | `idkode_tindakan_terapi` | `kode_tindakan_terapi.idkode_tindakan_terapi` | N..1 | `NO ACTION` | `NO ACTION` |

> ⚠️ Karena semua FK memakai `NO ACTION`, penghapusan **wajib** melalui soft delete di aplikasi. Hard delete pada parent akan gagal (FK constraint) atau meninggalkan orphan jika constraint dilepas manual.

### 3.4 ERD (Mermaid)

```mermaid
erDiagram
    ROLE ||--o{ ROLE_USER : "dimiliki"
    USER ||--o{ ROLE_USER : "memiliki role"
    USER ||--o| PEMILIK : "profil pemilik"
    USER ||--o| DOKTER : "profil dokter"
    USER ||--o| PERAWAT : "profil perawat"
    JENIS_HEWAN ||--o{ RAS_HEWAN : "memiliki ras"
    RAS_HEWAN ||--o{ PET : "diklasifikasikan"
    PEMILIK ||--o{ PET : "memiliki"
    PET ||--o{ TEMU_DOKTER : "mendaftar"
    ROLE_USER ||--o{ TEMU_DOKTER : "dokter bertugas"
    TEMU_DOKTER ||--o| REKAM_MEDIS : "menghasilkan"
    ROLE_USER ||--o{ REKAM_MEDIS : "dokter memeriksa"
    REKAM_MEDIS ||--o{ DETAIL_REKAM_MEDIS : "berisi tindakan"
    KODE_TINDAKAN_TERAPI ||--o{ DETAIL_REKAM_MEDIS : "dipakai"
    KATEGORI ||--o{ KODE_TINDAKAN_TERAPI : "mengklasifikasi"
    KATEGORI_KLINIS ||--o{ KODE_TINDAKAN_TERAPI : "mengklasifikasi"

    USER {
        bigint iduser PK
        varchar nama
        varchar email UK
        varchar password
        timestamp deleted_at
        int deleted_by
    }
    ROLE {
        int idrole PK
        varchar nama_role
    }
    ROLE_USER {
        int idrole_user PK
        bigint iduser FK
        int idrole FK
        tinyint status
    }
    PET {
        int idpet PK
        varchar nama
        date tanggal_lahir
        char jenis_kelamin
        int idpemilik FK
        int idras_hewan FK
    }
    TEMU_DOKTER {
        int idreservasi_dokter PK
        int no_urut
        timestamp waktu_daftar
        char status
        int idpet FK
        int idrole_user FK
    }
    REKAM_MEDIS {
        int idrekam_medis PK
        varchar anamnesa
        varchar temuan_klinis
        varchar diagnosa
        int idreservasi_dokter FK
        int dokter_pemeriksa FK
    }
    DETAIL_REKAM_MEDIS {
        int iddetail_rekam_medis PK
        int idrekam_medis FK
        int idkode_tindakan_terapi FK
        varchar detail
    }
```

---

## 4. Kamus Data

### 4.1 Tabel `user`

**Deskripsi:** Akun pengguna sistem (semua peran). Kredensial login tersimpan di sini.

| Kolom | Tipe | Null | Default | Constraint | Deskripsi |
| :--- | :--- | :---: | :--- | :--- | :--- |
| `iduser` | BIGINT(20) | ❌ | AUTO_INCREMENT | PK | Identitas unik pengguna |
| `nama` | VARCHAR(500) | ❌ | — | — | Nama tampilan (persona) |
| `email` | VARCHAR(200) | ❌ | — | UNIQUE `email` | Email login |
| `password` | VARCHAR(300) | ❌ | — | — | Hash bcrypt (`$2y$…`) |
| `deleted_at` | TIMESTAMP | ✅ | NULL | — | Soft delete |
| `deleted_by` | INT(11) | ✅ | NULL | — | `iduser` pelaku hapus |

**Index:** `PRIMARY (iduser)`, `UNIQUE email (email)`

**Aturan Bisnis:**
- `email` unik & dipakai sebagai kredensial login.
- `password` tidak pernah ditampilkan di UI/log.
- `deleted_at` ≠ NULL → user tidak dapat login lagi.

**Model:** `App\Models\User` (`$table = 'user'`, `$primaryKey = 'iduser'`)

---

### 4.2 Tabel `role`

**Deskripsi:** Daftar peran sistem.

| Kolom | Tipe | Null | Default | Constraint | Deskripsi |
| :--- | :--- | :---: | :--- | :--- | :--- |
| `idrole` | INT(11) | ❌ | AUTO_INCREMENT | PK | ID role (1–5 bersifat tetap) |
| `nama_role` | VARCHAR(100) | ✅ | NULL | — | Nama peran |
| `deleted_at` | TIMESTAMP | ✅ | NULL | — | Soft delete |
| `deleted_by` | INT(11) | ✅ | NULL | — | Pelaku hapus |

**Seed:**

| `idrole` | `nama_role` |
| :---: | :--- |
| 1 | Administrator |
| 2 | Dokter |
| 3 | Perawat |
| 4 | Resepsionis |
| 5 | Pemilik *(ditambahkan aplikasi — lihat §7)* |

**Aturan Bisnis:** BR-002 — nilai `idrole` 1–5 **tidak boleh diubah**, karena dirujuk langsung oleh controller, middleware, dan sidebar.

---

### 4.3 Tabel `role_user`

**Deskripsi:** Pivot penetapan role ke user (sumber nilai `session('user_role')`).

| Kolom | Tipe | Null | Default | Constraint | Deskripsi |
| :--- | :--- | :---: | :--- | :--- | :--- |
| `idrole_user` | INT(11) | ❌ | AUTO_INCREMENT | PK | ID penetapan |
| `iduser` | BIGINT(20) | ❌ | — | FK → `user.iduser` | User penerima role |
| `idrole` | INT(11) | ❌ | — | FK → `role.idrole` | Role yang diberikan |
| `status` | TINYINT(4) | ❌ | `1` | — | 1 = aktif |
| `deleted_at` | TIMESTAMP | ✅ | NULL | — | Soft delete |
| `deleted_by` | INT(11) | ✅ | NULL | — | Pelaku hapus |

**Index:** `PRIMARY (idrole_user)`, `fk_role_user_user_idx (iduser)`, `fk_role_user_role1_idx (idrole)`

**Aturan Bisnis:** BR-001 — satu user idealnya satu role aktif; `LoginController` mengambil baris **pertama** dari relasi `roles`.

**Model:** `App\Models\RoleUser` (relasi `role()`, `user()`)

---

### 4.4 Tabel `dokter`

**Deskripsi:** Profil klinis dokter, terhubung ke akun `user`.

| Kolom | Tipe | Null | Default | Constraint | Deskripsi |
| :--- | :--- | :---: | :--- | :--- | :--- |
| `id_dokter` | INT(11) | ❌ | AUTO_INCREMENT | PK | ID profil dokter |
| `alamat` | VARCHAR(100) | ✅ | NULL | — | Alamat praktik/rumah |
| `no_hp` | VARCHAR(45) | ✅ | NULL | — | Nomor HP |
| `bidang_dokter` | VARCHAR(100) | ✅ | NULL | — | Spesialisasi/bidang |
| `jenis_kelamin` | CHAR(1) | ✅ | NULL | — | `L` / `P` |
| `id_user` | BIGINT(20) | ❌ | — | FK → `user.iduser` (CASCADE) | Akun terkait |
| `deleted_at` / `deleted_by` | TIMESTAMP / INT | ✅ | NULL | — | Soft delete & audit |

**Model:** `App\Models\Dokter` (`$primaryKey = 'id_dokter'`)

---

### 4.5 Tabel `perawat`

**Deskripsi:** Profil klinis perawat, terhubung ke akun `user`.

| Kolom | Tipe | Null | Default | Constraint | Deskripsi |
| :--- | :--- | :---: | :--- | :--- | :--- |
| `id_perawat` | INT(11) | ❌ | AUTO_INCREMENT | PK | ID profil perawat |
| `alamat` | VARCHAR(100) | ✅ | NULL | — | Alamat |
| `no_hp` | VARCHAR(45) | ✅ | NULL | — | Nomor HP |
| `jenis_kelamin` | CHAR(1) | ✅ | NULL | — | `L` / `P` |
| `pendidikan` | VARCHAR(100) | ✅ | NULL | — | Pendidikan terakhir |
| `id_user` | BIGINT(20) | ❌ | — | FK → `user.iduser` (CASCADE) | Akun terkait |
| `deleted_at` / `deleted_by` | TIMESTAMP / INT | ✅ | NULL | — | Soft delete & audit |

---

### 4.6 Tabel `pemilik`

**Deskripsi:** Data pemilik hewan (klien RSHP) + relasi ke akun untuk portal pemilik.

| Kolom | Tipe | Null | Default | Constraint | Deskripsi |
| :--- | :--- | :---: | :--- | :--- | :--- |
| `idpemilik` | INT(11) | ❌ | AUTO_INCREMENT | PK | ID pemilik |
| `no_wa` | VARCHAR(45) | ✅ | NULL | — | Nomor WhatsApp |
| `alamat` | VARCHAR(100) | ✅ | NULL | — | Alamat |
| `iduser` | BIGINT(20) | ❌ | — | FK → `user.iduser` | Akun pemilik |
| `deleted_at` / `deleted_by` | TIMESTAMP / INT | ✅ | NULL | — | Soft delete & audit |

**Aturan Bisnis:** BR-003 — portal pemilik memfilter `pemilik.iduser = Auth::id()`.

---

### 4.7 Tabel `jenis_hewan`

**Deskripsi:** Master jenis/spesies hewan.

| Kolom | Tipe | Null | Default | Constraint | Deskripsi |
| :--- | :--- | :---: | :--- | :--- | :--- |
| `idjenis_hewan` | INT(11) | ❌ | AUTO_INCREMENT | PK | ID jenis |
| `nama_jenis_hewan` | VARCHAR(100) | ✅ | NULL | — | Nama jenis (nama ilmiah) |
| `deleted_at` / `deleted_by` | TIMESTAMP / INT | ✅ | NULL | — | Soft delete & audit |

**Seed (6 baris):** Anjing, Kucing, Kelinci, Burung, Reptil, Rodent/Hewan Kecil.

---

### 4.8 Tabel `ras_hewan`

**Deskripsi:** Master ras hewan, diklasifikasikan per jenis.

| Kolom | Tipe | Null | Default | Constraint | Deskripsi |
| :--- | :--- | :---: | :--- | :--- | :--- |
| `idras_hewan` | INT(11) | ❌ | AUTO_INCREMENT | PK | ID ras |
| `nama_ras` | VARCHAR(100) | ✅ | NULL | — | Nama ras |
| `idjenis_hewan` | INT(11) | ❌ | — | FK → `jenis_hewan` | Jenis induk |
| `deleted_at` / `deleted_by` | TIMESTAMP / INT | ✅ | NULL | — | Soft delete & audit |

**Seed (44 baris):** 10 ras anjing, 10 ras kucing, 7 ras kelinci, 7 jenis burung, 6 reptil, 4 rodent.

**Index:** `fk_ras_hewan_jenis_hewan1_idx (idjenis_hewan)`

---

### 4.9 Tabel `pet`

**Deskripsi:** Data hewan (pasien) milik pemilik tertentu.

| Kolom | Tipe | Null | Default | Constraint | Deskripsi |
| :--- | :--- | :---: | :--- | :--- | :--- |
| `idpet` | INT(11) | ❌ | AUTO_INCREMENT | PK | ID pasien |
| `nama` | VARCHAR(100) | ✅ | NULL | — | Nama hewan |
| `tanggal_lahir` | DATE | ✅ | NULL | — | Tanggal lahir (untuk hitung usia) |
| `warna_tanda` | VARCHAR(45) | ✅ | NULL | — | Warna/ciri penanda |
| `jenis_kelamin` | CHAR(1) | ✅ | NULL | — | `L` / `P` |
| `idpemilik` | INT(11) | ❌ | — | FK → `pemilik.idpemilik` | Pemilik |
| `idras_hewan` | INT(11) | ❌ | — | FK → `ras_hewan.idras_hewan` | Ras |
| `deleted_at` / `deleted_by` | TIMESTAMP / INT | ✅ | NULL | — | Soft delete & audit |

**Index:** `fk_pet_pemilik1_idx (idpemilik)`, `fk_pet_ras_hewan1_idx (idras_hewan)`

**Aturan Bisnis:** BR-007 — pet wajib punya pemilik & ras.

---

### 4.10 Tabel `kategori`

**Deskripsi:** Kategori tindakan/terapi (klasifikasi non-klinis).

| Kolom | Tipe | Null | Default | Constraint | Deskripsi |
| :--- | :--- | :---: | :--- | :--- | :--- |
| `idkategori` | INT(11) | ❌ | AUTO_INCREMENT | PK | ID kategori |
| `nama_kategori` | VARCHAR(100) | ✅ | NULL | — | Nama kategori |
| `deleted_at` / `deleted_by` | TIMESTAMP / INT | ✅ | NULL | — | Soft delete & audit |

**Seed (8 baris):** Vaksinasi, Bedah/Operasi, Cairan infus, Terapi Injeksi, Terapi Oral, Diagnostik, Rawat Inap, Lain-lain.

---

### 4.11 Tabel `kategori_klinis`

**Deskripsi:** Kategori klinis (Terapi / Tindakan).

| Kolom | Tipe | Null | Default | Constraint | Deskripsi |
| :--- | :--- | :---: | :--- | :--- | :--- |
| `idkategori_klinis` | INT(11) | ❌ | AUTO_INCREMENT | PK | ID kategori klinis |
| `nama_kategori_klinis` | VARCHAR(50) | ✅ | NULL | — | Nama (Terapi/Tindakan) |
| `deleted_at` / `deleted_by` | TIMESTAMP / INT | ✅ | NULL | — | Soft delete & audit |

**Seed (2 baris):** `1 = Terapi`, `2 = Tindakan`.

---

### 4.12 Tabel `kode_tindakan_terapi`

**Deskripsi:** Katalog kode tindakan/terapi standar RSHP (dirujuk oleh detail rekam medis).

| Kolom | Tipe | Null | Default | Constraint | Deskripsi |
| :--- | :--- | :---: | :--- | :--- | :--- |
| `idkode_tindakan_terapi` | INT(11) | ❌ | AUTO_INCREMENT | PK | ID katalog |
| `kode` | VARCHAR(5) | ✅ | NULL | — | Kode singkat (`T01`–`T32`) |
| `deskripsi_tindakan_terapi` | VARCHAR(1000) | ✅ | NULL | — | Nama/deskripsi tindakan |
| `idkategori` | INT(11) | ❌ | — | FK → `kategori` | Kategori |
| `idkategori_klinis` | INT(11) | ❌ | — | FK → `kategori_klinis` | Kategori klinis |
| `deleted_at` / `deleted_by` | TIMESTAMP / INT | ✅ | NULL | — | Soft delete & audit |

**Index:** `fk_kode_tindakan_terapi_kategori1_idx (idkategori)`, `fk_kode_tindakan_terapi_kategori_klinis1_idx (idkategori_klinis)`

**Seed (32 baris):** `T01` Vaksinasi Rabies … `T32` Ektoparasit control.

**Aturan Bisnis:** BR-006 — setiap kode wajib punya kategori & kategori klinis.

---

### 4.13 Tabel `temu_dokter`

**Deskripsi:** Reservasi/pendaftaran kunjungan (temu dokter) — titik awal rekam medis.

| Kolom | Tipe | Null | Default | Constraint | Deskripsi |
| :--- | :--- | :---: | :--- | :--- | :--- |
| `idreservasi_dokter` | INT(11) | ❌ | AUTO_INCREMENT | PK | ID reservasi |
| `no_urut` | INT(11) | ✅ | NULL | — | Nomor urut antrean |
| `waktu_daftar` | TIMESTAMP | ✅ | CURRENT_TIMESTAMP | — | Waktu pendaftaran |
| `status` | CHAR(1) | ✅ | NULL | — | Status kunjungan (mis. `0` menunggu, `1` selesai) |
| `idpet` | INT(11) | ❌ | — | FK → `pet.idpet` | Pasien |
| `idrole_user` | INT(11) | ❌ | — | FK → `role_user.idrole_user` | Dokter yang dituju |
| `deleted_at` / `deleted_by` | TIMESTAMP / INT | ✅ | NULL | — | Soft delete & audit |

**Model:** `App\Models\TemuDokter` (`$primaryKey = 'idreservasi_dokter'`)

**Aturan Bisnis:** Setiap reservasi merujuk tepat 1 pet & 1 `role_user` berperan dokter.

---

### 4.14 Tabel `rekam_medis`

**Deskripsi:** Inti data klinis per kunjungan (anamnesa → temuan klinis → diagnosa).

| Kolom | Tipe | Null | Default | Constraint | Deskripsi |
| :--- | :--- | :---: | :--- | :--- | :--- |
| `idrekam_medis` | INT(11) | ❌ | AUTO_INCREMENT | PK | ID rekam medis |
| `created_at` | TIMESTAMP | ✅ | NULL | — | Waktu pencatatan (satu-satunya timestamp) |
| `anamnesa` | VARCHAR(1000) | ✅ | NULL | — | Riwayat keluhan |
| `temuan_klinis` | VARCHAR(1000) | ✅ | NULL | — | Hasil pemeriksaan fisik |
| `diagnosa` | VARCHAR(1000) | ✅ | NULL | — | Diagnosis dokter |
| `idreservasi_dokter` | INT(11) | ❌ | — | FK → `temu_dokter` | Reservasi asal |
| `dokter_pemeriksa` | INT(11) | ❌ | — | FK → `role_user.idrole_user` | Dokter pemeriksa |
| `deleted_at` / `deleted_by` | TIMESTAMP / INT | ✅ | NULL | — | Soft delete & audit |

**Index:** `fk_rekam_medis_pet1_idx (idpet — kolom sudah dihapus, index warisan)`, `fk_rekam_medis_role_user1_idx (dokter_pemeriksa)`

**Model:** `App\Models\RekamMedis` — `public $timestamps = false`, `const UPDATED_AT = null`; relasi `reservasi()`, `dokter()`, `details()`; event `deleting` mengisi `deleted_by`.

**Aturan Bisnis:** BR-005 — rekam medis selalu berasal dari satu reservasi; `dokter_pemeriksa` merujuk `role_user` (bukan `dokter`).

> 📌 **Catatan teknis:** Kolom `idpet` pada `rekam_medis` sudah **dihapus** (`ALTER TABLE rekam_medis DROP COLUMN idpet`, baris 542 dump) dan diganti `idreservasi_dokter`. Akses pet dilakukan melalui `rekam_medis → temu_dokter → pet`.

---

### 4.15 Tabel `detail_rekam_medis`

**Deskripsi:** Rincian tindakan/terapi yang diberikan pada satu rekam medis.

| Kolom | Tipe | Null | Default | Constraint | Deskripsi |
| :--- | :--- | :---: | :--- | :--- | :--- |
| `iddetail_rekam_medis` | INT(11) | ❌ | AUTO_INCREMENT | PK | ID detail |
| `idrekam_medis` | INT(11) | ❌ | — | FK → `rekam_medis` | Rekam medis induk |
| `idkode_tindakan_terapi` | INT(11) | ❌ | — | FK → `kode_tindakan_terapi` | Tindakan/terapi |
| `detail` | VARCHAR(1000) | ✅ | NULL | — | Catatan pelaksanaan (dosis, hasil, catatan) |
| `deleted_at` / `deleted_by` | TIMESTAMP / INT | ✅ | NULL | — | Soft delete & audit |

**Model:** `App\Models\DetailRekamMedis` (`$primaryKey = 'iddetail_rekam_medis'`; relasi `rekamMedis()`, `tindakan()`)

---

## 5. Data Seed & Master

| Tabel | Jumlah Baris | Keterangan |
| :--- | :---: | :--- |
| `jenis_hewan` | 6 | Spesies dasar |
| `ras_hewan` | 44 | Ras per jenis |
| `kategori` | 8 | Klasifikasi tindakan |
| `kategori_klinis` | 2 | Terapi / Tindakan |
| `kode_tindakan_terapi` | 32 | `T01`–`T32` |
| `role` | 4 (+1 aplikasi) | Administrator, Dokter, Perawat, Resepsionis, (Pemilik) |
| `user` | 1 | `admin@mail.com` |
| `role_user` | 1 | user 6 → role 1 (Administrator) |

**Cara memuat ulang seed:**

```bash
mysql -u root -p pwbf_prak_2025 < database/db_uaspwbf_2025.sql
```

---

## 6. Strategi Backup & Retensi

### 6.1 Kebijakan Backup

| Item | Kebijakan |
| :--- | :--- |
| **Frekuensi Full Backup** | Harian, pukul 02.00 WIB (disarankan via cron/Task Scheduler) |
| **Incremental / WAL** | Belum dikonfigurasi (binlog MySQL dapat diaktifkan) |
| **Metode** | `mysqldump --single-transaction --routines --triggers` |
| **Enkripsi Backup** | Disarankan AES-256 sebelum disimpan off-site (data pemilik = PII) |
| **Lokasi** | Folder `backup/` di luar `public/` + salinan off-site (Google Drive/server kampus) |
| **Retensi** | Harian 14 hari · Mingguan 8 minggu · Bulanan 6 bulan |
| **Verifikasi** | Cek ukuran file + restore drill setiap semester |
| **Penanggung Jawab** | Admin sistem RSHP (setelah serah terima) |

### 6.2 RTO & RPO

| Metrik | Target | Keterangan |
| :--- | :--- | :--- |
| **RTO** | ≤ 4 jam | Waktu pemulihan layanan |
| **RPO** | ≤ 24 jam | Kehilangan data maksimal yang dapat diterima (backup harian) |

### 6.3 Prosedur Backup

```bash
# 1. Dump database
mysqldump --single-transaction --routines --triggers \
  -u root -p pwbf_prak_2025 | gzip > "backup/pwbf_prak_2025_$(date +%F_%H%M).sql.gz"

# 2. (Disarankan) Enkripsi
openssl enc -aes-256-cbc -salt -in backup/pwbf_prak_2025_*.sql.gz \
  -out backup/pwbf_prak_2025_*.sql.gz.enc -pass file:./backup.key

# 3. Salin ke lokasi off-site
#    contoh: rclone copy backup/ remote:rshp-backup/

# 4. Verifikasi
sha256sum backup/pwbf_prak_2025_*.sql.gz
```

### 6.4 Prosedur Restore (Teruji)

```bash
# 1. Siapkan database kosong
mysql -u root -p -e "DROP DATABASE IF EXISTS pwbf_restore; CREATE DATABASE pwbf_restore CHARACTER SET utf8mb4;"

# 2. Ekstrak & restore
gunzip -c backup/pwbf_prak_2025_YYYY-MM-DD_HHMM.sql.gz | mysql -u root -p pwbf_restore

# 3. Verifikasi integritas
mysql -u root -p pwbf_restore -e "
  SELECT 'user', COUNT(*) FROM user UNION ALL
  SELECT 'pet', COUNT(*) FROM pet UNION ALL
  SELECT 'temu_dokter', COUNT(*) FROM temu_dokter UNION ALL
  SELECT 'rekam_medis', COUNT(*) FROM rekam_medis UNION ALL
  SELECT 'detail_rekam_medis', COUNT(*) FROM detail_rekam_medis;"

# 4. Smoke test: arahkan .env ke database hasil restore & login sebagai admin
```

**Catatan:** Jangan menguji restore pada database produksi.

### 6.5 Kebijakan Retensi Data

| Jenis Data | Retensi | Aksi Setelah Retensi |
| :--- | :--- | :--- |
| Rekam medis & detail tindakan | ≥ 5 tahun (mengikuti praktik rekam medis) | Arsip terenkripsi → hapus |
| Data pemilik & pet | Selama masih aktif; 2 tahun setelah tidak aktif | Anonimisasi → hapus |
| Akun user terhapus (soft delete) | 90 hari | Hard delete (`forceDelete`) |
| Data master (jenis hewan, ras, kategori, tindakan) | Selamanya | Tidak dihapus permanen |
| Log aplikasi (`storage/logs`) | 90 hari | Rotasi & purge |
| Backup harian | 14 hari | Auto-expire / hapus manual |
| Session file | Sampai `SESSION_LIFETIME` (default 120 menit) | Pembersihan otomatis |

### 6.6 Anonimisasi & Pembersihan

| Situasi | Metode |
| :--- | :--- |
| Salin production → demo/testing | Ganti `user.nama`, `pemilik.no_wa`, `pemilik.alamat` dengan data dummy; reset semua password |
| Permintaan hapus data oleh pemilik | Soft delete `pemilik`/`pet`; pertahankan rekam medis dalam bentuk agregat tanpa identitas |
| Data untuk analitik/penelitian | Pseudonimisasi — gunakan `idpet` sebagai kunci, bukan nama pemilik |

### 6.7 Integritas & Pemantauan

| Pemeriksaan | Frekuensi | Aksi Jika Gagal |
| :--- | :--- | :--- |
| Backup job berhasil | Harian | Jalankan manual & catat penyebab |
| Restore drill | Per semester | Perbaiki prosedur & dokumentasi |
| Ukuran DB & pertumbuhan | Bulanan | Rencanakan kapasitas |
| Orphan check (FK hilang) | Bulanan | Query `LEFT JOIN … WHERE … IS NULL` pada `pet`, `temu_dokter`, `rekam_medis` |
| Slow query (> 1 detik) | Bulanan | Review index (lihat §6.8) |

### 6.8 Query & Optimasi (Catatan)

| Query Kritis | Tabel Terlibat | Index yang Dipakai | Target Waktu |
| :--- | :--- | :--- | :--- |
| Daftar pet milik satu pemilik | `pet`, `pemilik` | `fk_pet_pemilik1_idx` | ≤ 50 ms |
| Daftar temu dokter + nama pet + dokter | `temu_dokter`, `pet`, `role_user` | `PRIMARY`, FK index | ≤ 100 ms |
| Rekam medis berdasarkan reservasi | `rekam_medis`, `temu_dokter` | `fk_rekam_medis_role_user1_idx` + FK | ≤ 50 ms |
| Detail tindakan per rekam medis | `detail_rekam_medis`, `kode_tindakan_terapi` | FK index | ≤ 50 ms |
| Riwayat rekam medis per pemilik (via 3 join) | `pemilik → pet → temu_dokter → rekam_medis` | `fk_pet_pemilik1_idx` | ≤ 200 ms |

**Prinsip:**

1. Hindari `SELECT *` pada tabel dengan kolom teks 1000 char (`rekam_medis`, `detail_rekam_medis`).
2. Wajib pagination pada semua daftar (admin pet, temu dokter, rekam medis).
3. Gunakan eager loading (`with('pemilik','rasHewan')`) untuk mencegah N+1.
4. Index kolom `WHERE`/`JOIN` yang sering dipakai; analisis `EXPLAIN` sebelum menambah index.
5. Untuk laporan berat, buat query agregat (bukan memuat seluruh rekam medis).

---

## 7. Migrasi & Versioning

| Aturan | Keterangan |
| :--- | :--- |
| **Sumber perubahan skema** | `database/db_uaspwbf_2025.sql` (dump) — bukan migration Laravel |
| **Role Pemilik (`idrole=5`)** | Tidak ada di seed SQL; ditambahkan via CRUD role / SQL manual saat setup |
| **Perubahan skema wajib dokumentasi** | Perbarui dokumen ini + catat ADR bila mengubah relasi inti |
| **Migration Laravel** | Hanya untuk tabel bawaan (`users`, `cache`, `jobs`, `sessions`) |
| **Backward compatibility** | Tambah kolom nullable dulu → isi data → baru jadikan NOT NULL |
| **Destructive change** | Backup dulu; hapus kolom pada rilis berikutnya |
| **Testing** | Jalankan impor dump di DB kosong & DB berisi data sebelum rilis |

### 7.1 Backlog Migrasi (Disarankan)

| No | Item | Alasan |
| :--- | :--- | :--- |
| 1 | Konversi skema ke `migrations/` Laravel | Reproducible & rollback terkontrol |
| 2 | Tambah `created_at`/`updated_at` pada tabel master | Audit perubahan data master |
| 3 | Tambah `UNIQUE(idreservasi_dokter)` di `rekam_medis` | Menjamin relasi 1:1 reservasi–rekam medis |
| 4 | Tambah index `(idpet, waktu_daftar)` pada `temu_dokter` | Mempercepat daftar kunjungan per pasien |
| 5 | Konsistensi tipe `deleted_by` (INT vs BIGINT) | Saat ini dicampur BIGINT lalu di-`MODIFY` ke INT |
| 6 | Hapus index warisan `fk_rekam_medis_pet1_idx` | Kolom `idpet` sudah tidak ada |
| 7 | Tambah `CHECK (status IN ('0','1','2'))` atau enum terdokumentasi pada `temu_dokter.status` | Mencegah nilai status tidak valid |

---

**Navigasi:** [← README Proyek](../../README.md) | [← Tech Spec](TECH_SPEC-SIMRSPH.md) | [← UI/UX Spec](UIUX_SPEC-SIMRSPH.md) | [← API Spec](API_SPEC-SIMRSPH.md) | [← Sec Spec](SEC_SPEC-SIMRSPH.md)