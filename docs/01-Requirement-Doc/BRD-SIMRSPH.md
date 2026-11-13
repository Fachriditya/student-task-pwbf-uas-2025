---
tags: [dokumentasi, requirement, brd, bisnis, rshp, simrs-hewan]
aliases: ["BRD SIMRSPH", "BRD RSHP UNAIR"]
fase: 01-Requirement
---
# Business Requirement Document (BRD) — SIMRSPH (Sistem Informasi Manajemen RSHP UNAIR)

> **Parent Document:** [README Proyek](../../README.md)
> **Dokumen Terkait:** [MRD](MRD-SIMRSPH.md) • [PRD](PRD-SIMRSPH.md) • [SRD](SRD-SIMRSPH.md)
> **Instruksi:** BRD menjawab **"mengapa proyek ini layak dibiayai dan dikerjakan"** dari sudut pandang bisnis. Hindari detail teknis — detail teknis masuk ke PRD/SRD.

---

## 1. Ringkasan Eksekutif

### 1.1 Identitas Proyek

| Field                              | Keterangan                                                                                       |
| :--------------------------------- | :----------------------------------------------------------------------------------------------- |
| **Nama Proyek**              | SIMRSPH — Sistem Informasi Manajemen RSHP UNAIR                                                 |
| **Kode Proyek**              | PWBF-UAS-2025 / `lararshp`                                                                     |
| **Sponsor / Pemilik Bisnis** | Kepala Unit Rumah Sakit Hewan Pendidikan UNAIR *(dalam konteks akademik: dosen pengampu PWBF)* |
| **Project Manager**          | Fachriditya (pengembang tunggal)                                                                 |
| **Versi Dokumen**            | 1.0.0                                                                                            |
| **Tanggal**                  | 2025-12-20                                                                                       |
| **Status**                   | Draft — dokumen akademik, tidak memerlukan persetujuan anggaran nyata                           |

### 1.2 Ringkasan (Executive Summary)

> Rumah Sakit Hewan Pendidikan (RSHP) UNAIR menerima puluhan pasien hewan setiap hari dari mahasiswa, dosen, dan masyarakat umum. Seluruh alur pelayanan masih bergantung pada pencatatan manual: antrean pendaftaran ditulis di buku, rekam medis diisi di formulir kertas per pasien, dan data pemilik/pet tidak terpusat sehingga sulit ditelusuri kembali. Kondisi ini memperlambat pelayanan, membuat riwayat kesehatan hewan tidak dapat diakses pemilik, serta menyulitkan penyusunan laporan kasus untuk keperluan pendidikan dan penelitian. Solusi yang diusulkan adalah **SIMRSPH**, aplikasi web terpadu berbasis peran yang mendigitalkan pendaftaran (temu dokter), rekam medis, serta data master klinik. Nilai bisnis yang diharapkan: pemangkasan waktu administrasi pendaftaran, rekam medis yang dapat diaudit dan ditelusuri, serta peningkatan pengalaman pemilik hewan melalui akses riwayat kesehatan. Keputusan yang diminta dari pembaca eksekutif: **persetujuan untuk menjadikan SIMRSPH sebagai sistem operasional wajib di lingkungan RSHP** (dalam konteks akademik: persetujuan nilai UAS proyek PWBF).

### 1.3 Kebutuhan Investasi

> Konteks proyek adalah **tugas akademik**, sehingga tidak ada biaya komersial. Estimasi biaya berikut menggunakan nilai ekuivalen jam kerja untuk menunjukkan kelayakan bila proyek dilanjutkan ke tahap produksi.

| Komponen                   | Estimasi Biaya                                                          | Keterangan                                              |
| :------------------------- | :---------------------------------------------------------------------- | :------------------------------------------------------ |
| Pengembangan               | Rp 0 (ekuivalen ±120 jam kerja)                                        | 1 developer × 6 minggu @ ±20 jam/minggu               |
| Infrastruktur              | Rp 0 (development lokal) / ±Rp 150.000/bulan (produksi)                | VPS 1 vCPU/2 GB + domain; XAMPP lokal saat pengembangan |
| Operasional & Pemeliharaan | Rp 0 / ±Rp 300.000/bulan                                               | Perbaikan bug, backup harian, pembaruan dependensi      |
| **Total**            | **±Rp 0 (akademik)** / **±Rp 4.500.000/tahun (produksi)** | Periode 1 tahun pertama                                 |

---

## 2. Tujuan Bisnis

### 2.1 Tujuan Strategis

| No | Tujuan Bisnis                                                              | Selaras Dengan                        | Target Waktu |
| :- | :------------------------------------------------------------------------- | :------------------------------------ | :----------- |
| B1 | Mendigitalkan 100% alur pendaftaran pasien (temu dokter) RSHP              | Modernisasi layanan pendidikan        | Q1 2026      |
| B2 | Menghilangkan ketergantungan pada rekam medis kertas untuk pasien baru     | Efisiensi operasional & keamanan data | Q1 2026      |
| B3 | Memberi pemilik hewan akses mandiri atas riwayat kesehatan hewannya        | Peningkatan pengalaman pelanggan      | Q2 2026      |
| B4 | Menyediakan data kasus terstruktur untuk penelitian & pendidikan veteriner | Tridharma perguruan tinggi            | Q2 2026      |
| B5 | Menegakkan pemisahan hak akses data medis sesuai peran staf                | Kepatuhan & tata kelola data          | Q1 2026      |

### 2.2 Analisis Masalah Bisnis

| Aspek                                           | Penjelasan                                                                                                                                                                                                                                                 |
| :---------------------------------------------- | :--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Masalah Bisnis**                        | Administrasi RSHP berjalan paralel di banyak media (buku antrean, formulir kertas, spreadsheet) sehingga data pasien, pemilik, dan tindakan tidak saling terhubung.                                                                                        |
| **Biaya Masalah (Cost of Doing Nothing)** | Waktu staf resepsionis tersita ±3–5 menit/pasien untuk pencatatan manual; rekam medis sulit dicari ulang saat pasien kontrol (berisiko kehilangan riwayat); laporan kasus bulanan harus direkap manual ±1 hari kerja; potensi kehilangan dokumen fisik. |
| **Peluang yang Hilang**                   | Data klinik yang menumpuk tidak dapat dianalisis untuk penelitian; pemilik hewan beralih ke klinik swasta yang menawarkan riwayat digital; reputasi RSHP sebagai pusat rujukan veteriner modern tidak terbangun.                                           |
| **Pemicu (Trigger)**                      | Kebutuhan tugas UAS mata kuliah PWBF (implementasi nyata framework Laravel) **dan** kebutuhan nyata RSHP akan sistem terpusat sebelum volume pasien meningkat pada periode libur akademik.                                                           |

### 2.3 Alternatif Solusi yang Dipertimbangkan

| Opsi | Deskripsi                                            | Estimasi Biaya       | Kelebihan                                                                                    | Kekurangan                                                                                                                                     | Keputusan         |
| :--- | :--------------------------------------------------- | :------------------- | :------------------------------------------------------------------------------------------- | :--------------------------------------------------------------------------------------------------------------------------------------------- | :---------------- |
| A    | Bangun aplikasi web sendiri dengan Laravel (SIMRSPH) | Rp 0 (akademik)      | Kontrol penuh atas alur klinik, sesuai skema data RSHP, sekaligus memenuhi tugas mata kuliah | Waktu pengembangan terbatas 6 minggu, hanya 1 developer                                                                                        | **Dipilih** |
| B    | Berlangganan SIM rumah sakit hewan komersial         | ±Rp 1–3 juta/bulan | Cepat, fitur lengkap, ada dukungan vendor                                                    | Biaya berulang, alur generik tidak cocok dengan struktur `temu_dokter`/`rekam_medis` RSHP, tidak memenuhi capaian pembelajaran mata kuliah | Ditolak           |
| C    | Lanjutkan pencatatan manual + spreadsheet            | Rp 0                 | Tanpa biaya, staf sudah terbiasa                                                             | Masalah tetap berlanjut: data tidak terhubung, tidak ada RBAC, tidak ada audit trail                                                           | Ditolak           |

---

## 3. Indikator Keberhasilan (KPI)

### 3.1 KPI Utama

| KPI                                       | Definisi                                                                           | Baseline Saat Ini     | Target      | Waktu Evaluasi      | Pemilik     |
| :---------------------------------------- | :--------------------------------------------------------------------------------- | :-------------------- | :---------- | :------------------ | :---------- |
| **Digitalisasi pendaftaran**        | % pasien baru yang didaftarkan via modul Temu Dokter                               | 0%                    | ≥ 90%      | 2 bulan pasca rilis | Resepsionis |
| **Waktu administrasi pendaftaran**  | Rata-rata waktu resepsionis menyelesaikan 1 pendaftaran                            | ±3–5 menit (manual) | ≤ 60 detik | 1 bulan pasca rilis | Resepsionis |
| **Kelengkapan rekam medis digital** | % kunjungan yang memiliki `anamnesa`, `temuan_klinis`, dan `diagnosa` terisi | 0%                    | ≥ 85%      | 2 bulan pasca rilis | Dokter      |
| **Akses mandiri pemilik**           | % pemilik yang pernah membuka halaman riwayat/rekam medis hewannya                 | 0%                    | ≥ 40%      | 3 bulan pasca rilis | Resepsionis |
| **Akurasi data master**             | % data pet dengan `idras_hewan` & `idpemilik` valid (tidak orphan)             | Tidak terukur         | 100%        | 1 bulan pasca rilis | Admin       |

### 3.2 KPI Pendukung

| KPI                                       | Target                                                  | Catatan                                               |
| :---------------------------------------- | :------------------------------------------------------ | :---------------------------------------------------- |
| **Uptime sistem (jam operasional)** | ≥ 99% pada 08.00–17.00 WIB                            | Diukur manual; belum ada monitoring otomatis          |
| **Waktu muat halaman panel**        | ≤ 2 detik pada jaringan kampus                         | Server lokal, dataset kecil                           |
| **Bug kritis pasca rilis**          | 0                                                       | Bug yang memblokir login atau penyimpanan rekam medis |
| **Cakupan peran teruji**            | 5/5 role (Admin, Dokter, Perawat, Resepsionis, Pemilik) | Setiap role memiliki minimal 1 skenario uji akses     |

### 3.3 Metode Pengukuran

| KPI                      | Sumber Data                                   | Frekuensi      | Alat                         |
| :----------------------- | :-------------------------------------------- | :------------- | :--------------------------- |
| Digitalisasi pendaftaran | Tabel `temu_dokter` (jumlah baris per hari) | Bulanan        | Query SQL manual             |
| Waktu administrasi       | Observasi langsung di resepsionis             | Sekali (pilot) | Stopwatch + lembar observasi |
| Kelengkapan rekam medis  | Tabel `rekam_medis` (cek field NULL/kosong) | Bulanan        | Query SQL manual             |
| Akses mandiri pemilik    | Log akses route `pemilik.rekam-medis.index` | Bulanan        | `storage/logs/laravel.log` |
| Akurasi data master      | Query `LEFT JOIN` pet → ras_hewan/pemilik  | Bulanan        | Query SQL manual             |

---

## 4. Kebutuhan Pasar

### 4.1 Gambaran Pasar

| Aspek                                      | Data / Keterangan                                                                                                                                                                        |
| :----------------------------------------- | :--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Ukuran Pasar (TAM)**               | Seluruh unit layanan kesehatan hewan di lingkungan perguruan tinggi Indonesia (setiap FKH umumnya memiliki RSHP/teaching hospital) — estimasi 10–15 unit `[asumsi]`                  |
| **Pasar yang Dapat Dilayani (SAM)**  | RSHP UNAIR + unit sejenis di Jawa Timur yang masih manual `[asumsi]`                                                                                                                   |
| **Pasar yang Dapat Dijangkau (SOM)** | 1 unit (RSHP UNAIR) pada fase akademik; potensi replikasi ke FKH lain setelah sistem stabil `[asumsi]`                                                                                 |
| **Tren Pasar**                       | Digitalisasi layanan kesehatan (SIMRS) menyebar ke layanan veteriner; pemilik hewan makin terbiasa mengakses riwayat layanan secara daring                                               |
| **Regulasi Relevan**                 | UU No. 27/2022 (Pelindungan Data Pribadi) — data pemilik (nama, no. WA, alamat) tergolong data pribadi; UU No. 18/2009 tentang Peternakan & Kesehatan Hewan (konteks layanan veteriner) |

### 4.2 Analisis Kompetitor

| Kompetitor                               | Kelebihan                                           | Kekurangan                                                              | Pangsa / Pengguna                          | Peluang Kita                                                                     |
| :--------------------------------------- | :-------------------------------------------------- | :---------------------------------------------------------------------- | :----------------------------------------- | :------------------------------------------------------------------------------- |
| **SIM klinik hewan komersial**     | Fitur lengkap: kasir, stok obat, appointment online | Biaya berulang, kustomisasi mahal, alur kaku                            | Digunakan klinik swasta besar `[asumsi]` | Gratis/open-source, dapat disesuaikan alur RSHP pendidikan                       |
| **Aplikasi klinik mobile generik** | Murah, cepat dipakai                                | Fokus kasir & stok, rekam medis minim, tidak ada detail tindakan/terapi | UMKM klinik kecil `[asumsi]`             | Kedalaman rekam medis (anamnesa → temuan klinis → diagnosa → detail tindakan) |
| **Alternatif manual/spreadsheet**  | Gratis, familiar bagi staf                          | Tidak efisien, rawan error, tidak ada RBAC/audit                        | Dominan di RSHP pendidikan                 | Efisiensi & otomasi + jejak audit (`deleted_by`, soft delete)                  |

### 4.3 Diferensiasi & Positioning

> Untuk **rumah sakit hewan pendidikan (teaching hospital)** yang **membutuhkan pencatatan rekam medis terstruktur untuk pelayanan sekaligus penelitian**, **SIMRSPH** adalah **sistem informasi klinik veteriner berbasis peran** yang memberikan **alur lengkap dari pendaftaran (temu dokter) hingga detail tindakan/terapi dengan pemisahan akses 5 peran dan soft-delete audit trail**, berbeda dari **SIM klinik komersial** yang **berorientasi kasir/stok dan tidak mendukung alur pendidikan (mahasiswa/dokter/perawat sebagai pengguna sistem)**.

### 4.4 Validasi Pasar

| Metode                                                                        | Hasil                                                                                                              | Tanggal    |
| :---------------------------------------------------------------------------- | :----------------------------------------------------------------------------------------------------------------- | :--------- |
| Observasi alur kerja RSHP (asumsi dari struktur data `db_uaspwbf_2025.sql`) | Alur nyata: pemilik → pet → temu dokter → rekam medis → detail tindakan/terapi; role dipisah via `role_user` | 2025-08-20 |
| Wawancara pengguna (n=3: 1 staf resepsionis, 1 dokter, 1 pemilik hewan)       | `[asumsi]` — belum dilaksanakan formal; kebutuhan diturunkan dari observasi struktur data & materi perkuliahan  | —         |
| Uji prototipe                                                                 | UAT internal oleh pengembang terhadap 5 role                                                                       | 2025-12-20 |

---

## 5. Asumsi Finansial & Sumber Daya

### 5.1 Model Pendapatan (Business Model)

| Sumber Pendapatan                                        | Mekanisme                                                          | Estimasi / Periode |
| :------------------------------------------------------- | :----------------------------------------------------------------- | :----------------- |
| **Tidak ada (akademik)**                           | Proyek tugas mata kuliah, tanpa monetisasi                         | Rp 0               |
| **(Potensi) Hibah pengembangan teaching hospital** | Pengajuan dana digitalisasi unit layanan pendidikan                | `[opsional]`     |
| **(Potensi) Replikasi ke FKH lain**                | Paket instalasi + pelatihan staf (open source + jasa implementasi) | `[opsional]`     |

### 5.2 Proyeksi Finansial (3 Tahun)

| Tahun   | Pendapatan | Biaya Operasional             | Laba/Rugi      | Catatan                         |
| :------ | :--------- | :---------------------------- | :------------- | :------------------------------ |
| Tahun 1 | Rp 0       | Rp 0 (lokal)                  | Rp 0           | Fase akademik, deployment lokal |
| Tahun 2 | Rp 0       | ±Rp 1.800.000 (VPS + domain) | −Rp 1.800.000 | Bila dilanjutkan ke produksi    |
| Tahun 3 | Rp 0       | ±Rp 3.600.000                | −Rp 3.600.000 | Biaya ditanggung unit RSHP      |

> Proyek ini **bukan produk komersial**. Analisis finansial disajikan untuk menunjukkan kelayakan biaya operasional minimal bila dilanjutkan.

### 5.3 Analisis Titik Impas (Break-Even)

| Item                                  | Nilai                                                                                                               |
| :------------------------------------ | :------------------------------------------------------------------------------------------------------------------ |
| **Biaya Tetap (Fixed Cost)**    | ±Rp 150.000/bulan (VPS)                                                                                            |
| **Biaya Variabel per Pengguna** | Rp 0 (single-tenant, pengguna internal)                                                                             |
| **Harga Jual per Pengguna**     | Rp 0 (tidak dijual)                                                                                                 |
| **Margin Kontribusi**           | N/A                                                                                                                 |
| **Break-Even Point (BEP)**      | N/A — digantikan ukuran **penghematan waktu**: 4 menit × 30 pasien/hari = 2 jam/hari kerja staf resepsionis |
| **Estimasi Waktu BEP**          | Tidak berlaku; ROI diukur dari penghematan waktu & akurasi data                                                     |

### 5.4 Kebutuhan Sumber Daya

| Peran                               | Jumlah | Durasi Keterlibatan | Alokasi (%) | Sumber                          |
| :---------------------------------- | :----- | :------------------ | :---------- | :------------------------------ |
| Project Manager / Developer         | 1      | 6 minggu            | 100%        | Mahasiswa (Fachriditya)         |
| Dosen Pengampu (reviewer & penguji) | 1      | 1 minggu            | 10%         | Internal kampus                 |
| Staf RSHP (validator alur bisnis)   | 2      | 1 minggu            | 20%         | RSHP UNAIR                      |
| UI/UX Designer                      | 0      | —                  | —          | Dikerjakan sendiri (CSS manual) |
| QA Engineer                         | 0      | —                  | —          | Pengujian mandiri (lihat STP)   |

### 5.5 Timeline Kasar

| Fase                   | Durasi   | Deliverable                                                                   |
| :--------------------- | :------- | :---------------------------------------------------------------------------- |
| Requirement & Planning | 1 minggu | BRD, MRD, PRD, SRD                                                            |
| Design & Specification | 1 minggu | TECH_SPEC, DATA_SPEC, SEC_SPEC, UIUX_SPEC, API_SPEC                           |
| Development            | 3 minggu | Situs publik, auth + RBAC, 5 dashboard, CRUD master, temu dokter, rekam medis |
| Testing & UAT          | 1 minggu | STP, RTM, laporan uji manual per role                                         |
| Deployment & Demo      | 1 hari   | Demo lokal (`php artisan serve`) + presentasi UAS                           |

### 5.6 Asumsi & Ketergantungan

| No | Asumsi / Ketergantungan                                            | Risiko Jika Tidak Terpenuhi                                                                |
| :- | :----------------------------------------------------------------- | :----------------------------------------------------------------------------------------- |
| 1  | Skema database legacy (`db_uaspwbf_2025.sql`) dipakai apa adanya | Perubahan skema memaksa refactor seluruh model & controller (primary key non-konvensional) |
| 2  | Lingkungan XAMPP/MySQL lokal tersedia saat demo                    | Demo gagal; perlu fallback screenshot/video                                                |
| 3  | Staf RSHP bersedia menjadi validator alur bisnis                   | Alur sistem berisiko tidak sesuai praktik nyata                                            |
| 4  | Pengembang tunggal tersedia penuh 6 minggu                         | Cakupan harus dipangkas ke MoSCoW `Must Have`                                            |
| 5  | Tidak ada kebutuhan integrasi pembayaran/BPJS hewan                | Menambah kompleksitas & kebutuhan kepatuhan baru                                           |

---

## 6. Analisis Risiko Bisnis

| ID    | Risiko                                                         | Probabilitas | Dampak | Tingkat | Mitigasi                                                                                                          |
| :---- | :------------------------------------------------------------- | :----------- | :----- | :------ | :---------------------------------------------------------------------------------------------------------------- |
| RB-01 | Staf RSHP menolak beralih dari pencatatan manual               | Sedang       | Tinggi | Tinggi  | Soft launch pada 1 shift; sediakan pendampingan; tunjukkan penghematan waktu (≤ 60 detik/pendaftaran)            |
| RB-02 | Cakupan 6 minggu tidak selesai (fitur CRUD masif)              | Tinggi       | Sedang | Tinggi  | Prioritaskan MoSCoW `Must Have`; CRUD master memakai pola seragam (index/create/edit + destroy)                 |
| RB-03 | Data pemilik hewan (PII) bocor karena salah konfigurasi akses  | Sedang       | Tinggi | Tinggi  | RBAC 5 middleware + object-level scoping (`pemilik` hanya melihat data miliknya); audit `deleted_by`          |
| RB-04 | Skema legacy tidak terdokumentasi sehingga salah tafsir relasi | Sedang       | Sedang | Sedang  | Dokumentasikan ERD di [DATA_SPEC](../02-Specification-Doc/DATA_SPEC-SIMRSPH.md); verifikasi dengan query langsung |
| RB-05 | Sistem bergantung pada 1 pengembang (bus factor = 1)           | Tinggi       | Sedang | Tinggi  | Dokumentasi lengkap di `docs/` + konvensi kode seragam agar mudah diambil alih                                  |
| RB-06 | Data uji hilang karena soft delete tidak konsisten             | Rendah       | Sedang | Rendah  | Seluruh model utama memakai `SoftDeletes` + `deleted_by`; uji restore via `withTrashed()`                   |

---

## 7. Rekomendasi & Keputusan

- **Rekomendasi:** **Lanjutkan** pengembangan SIMRSPH dan jadikan sebagai sistem operasional RSHP pada fase berikutnya, dengan alasan ROI berupa penghematan ±2 jam kerja administrasi per hari serta terbukanya data klinik untuk penelitian dan pendidikan.
- **Keputusan yang Dibutuhkan:** Persetujuan penggunaan sistem pada 1 shift layanan sebagai pilot (bukan persetujuan anggaran).
- **Pemilik Keputusan:** Kepala Unit RSHP UNAIR / Dosen Pengampu PWBF.

| Peran             | Nama                   | Keputusan               | Tanggal    |
| :---------------- | :--------------------- | :---------------------- | :--------- |
| Sponsor           | Kepala Unit RSHP UNAIR | Pending                 | —         |
| Reviewer Akademik | Dosen Pengampu PWBF    | Pending                 | —         |
| Developer         | Fachriditya            | Approved (implementasi) | 2025-12-20 |

---

**Navigasi:** [← README Proyek](../../README.md) | [← MRD](MRD-SIMRSPH.md) | [PRD →](PRD-SIMRSPH.md) | [SRD →](SRD-SIMRSPH.md)
