---
tags: [dokumentasi, requirement, mrd, pasar, marketing, rshp]
aliases: ["MRD SIMRSPH", "MRD RSHP UNAIR"]
fase: 01-Requirement
---

# Market Requirement Document (MRD) — SIMRSPH (Sistem Informasi Manajemen RSHP UNAIR)

> **Parent Document:** [README Proyek](../../README.md)
> **Dokumen Terkait:** [BRD](BRD-SIMRSPH.md) • [PRD](PRD-SIMRSPH.md) • [SRD](SRD-SIMRSPH.md)
> **Catatan:** Klaim tanpa sumber primer ditandai `[asumsi]`. Proyek ini bersifat akademik (non-komersial), sehingga analisis monetisasi disajikan sebagai skenario teoretis.

---

## 1. Informasi Dokumen

| Field | Keterangan |
| :--- | :--- |
| **Nama Dokumen** | Market Requirement Document (MRD) |
| **Nama Proyek** | SIMRSPH — Sistem Informasi Manajemen RSHP UNAIR |
| **Kode / Codename** | SIMRSPH (`lararshp`) |
| **Versi Dokumen** | 1.0.0 |
| **Status** | Draft |
| **Penulis** | Fachriditya |
| **Reviewer** | Dosen Pengampu PWBF |
| **Tanggal Dibuat** | 2025-09-05 |
| **Terakhir Diperbarui** | 2025-12-20 |
| **Tingkat Kerahasiaan** | Internal |
| **Referensi BRD** | [BRD versi 1.0.0](BRD-SIMRSPH.md) |

### Riwayat Revisi

| Versi | Tanggal | Penulis | Ringkasan Perubahan |
| :--- | :--- | :--- | :--- |
| 1.0.0 | 2025-09-05 | Fachriditya | Versi awal dokumen |
| 1.1.0 | 2025-12-20 | Fachriditya | Penyesuaian segmentasi (5 peran) & skenario replikasi antar-FKH |

### Posisi MRD dalam Alur Dokumen

```
MRD  →  BRD  →  PRD  →  SRD  →  Spesifikasi Teknis
"PASAR"  "BISNIS"  "PRODUK"  "SISTEM"  "IMPLEMENTASI"
```

---

## 2. Ringkasan Eksekutif

### 2.1 Ringkasan Pasar

Pasar yang dituju adalah **unit layanan kesehatan hewan di lingkungan perguruan tinggi (teaching hospital veteriner)** di Indonesia, dengan RSHP UNAIR sebagai titik masuk. Unit-unit ini melayani volume pasien tinggi (puluhan per hari `[asumsi]`) tetapi umumnya masih memakai pencatatan kertas — berbeda dari klinik hewan swasta yang sudah banyak mengadopsi aplikasi kasir/stok. Kesenjangan yang teridentifikasi: **belum ada sistem yang menempatkan rekam medis klinis terstruktur sebagai pusat**, sementara aplikasi yang beredar berorientasi transaksi. Peluangnya: SIMRSPH hadir sebagai sistem akademik yang gratis, dapat dikustomisasi, dan mencatat data klinis mendalam (anamnesa → temuan klinis → diagnosa → kode tindakan/terapi). Potensi komersialnya rendah secara langsung (bukan produk berbayar), namun tinggi sebagai **aset replikasi** ke FKH lain dan sebagai bukti kapabilitas pengembangan.

### 2.2 Peluang Pasar (Market Opportunity)

| Aspek | Data / Keterangan | Sumber |
| :--- | :--- | :--- |
| **Ukuran Pasar (TAM)** | ±10–15 unit RSHP/teaching hospital veteriner di Indonesia | `[asumsi]` — estimasi dari jumlah fakultas kedokteran hewan di Indonesia |
| **Pasar yang Dapat Dilayani (SAM)** | ±3–5 unit di Jawa Timur yang belum memiliki SIM klinik | `[asumsi]` |
| **Pasar yang Dapat Dijangkau (SOM)** | 1 unit (RSHP UNAIR) pada fase akademik | Estimasi internal |
| **Tingkat Pertumbuhan (CAGR)** | Tidak tersedia data publik spesifik | `[asumsi]` — pasar digitalisasi kesehatan tumbuh dua digit secara umum |
| **Tren Utama** | (1) Digitalisasi layanan pendidikan & kesehatan; (2) ekspektasi pemilik hewan atas riwayat digital; (3) kebijakan UU PDP 27/2022 mendorong kontrol akses data | Struktur regulasi & observasi lapangan |

### 2.3 Tesis Pasar (Market Thesis)

> **Sekarang** adalah waktu yang tepat karena RSHP pendidikan berada pada titik di mana volume pasien mulai melampaui kapasitas pencatatan manual, sementara regulator (UU PDP 27/2022) menuntut kontrol akses data pribadi pemilik hewan. **Segmen ini** (teaching hospital veteriner) belum dilayani dengan baik karena aplikasi komersial berorientasi kasir dan terlalu mahal untuk unit internal kampus. **Kita** dapat memenangkannya karena SIMRSPH dibangun langsung di atas skema data RSHP (bukan template generik), memisahkan akun sistem dari profil klinis (`role_user` vs `dokter`/`perawat`), dan mencatat detail tindakan/terapi yang dibutuhkan untuk pendidikan dan penelitian.

### 2.4 Ringkasan Rekomendasi

| Aspek | Rekomendasi |
| :--- | :--- |
| **Segmen Prioritas** | Staf operasional RSHP UNAIR: resepsionis, dokter, perawat (Primary); pemilik hewan (Primary, read-only) |
| **Posisi (Positioning)** | "SIM klinik veteriner berbasis peran yang dirancang untuk teaching hospital" |
| **Model Monetisasi** | Tidak ada (akademik). Skenario teoretis: instalasi + pelatihan untuk FKH lain |
| **Kanal Utama GTM** | Internal kampus: sosialisasi ke unit RSHP, demo pada dosen & mahasiswa, dokumentasi terbuka di repo |
| **Target 12 Bulan** | 100% pendaftaran pasien digital di RSHP UNAIR; 5 peran aktif menggunakan sistem |

---

## 3. Analisis Pasar & Kompetitor (Market & Competitor Analysis)

### 3.1 Segmentasi Pasar

| Segmen | Deskripsi | Ukuran | Daya Beli | Prioritas |
| :--- | :--- | :--- | :--- | :---: |
| **Teaching hospital veteriner** | RSHP milik FKH dengan pelayanan umum + praktik mahasiswa | ±10–15 unit `[asumsi]` | Sedang (anggaran kampus) | **Primary** |
| **Klinik hewan swasta kecil** | 1–3 dokter, masih manual/spreadsheet | Ribuan unit `[asumsi]` | Rendah–Sedang | Secondary |
| **Klinik hewan jaringan** | 5+ cabang, sudah punya SIM komersial | Puluhan `[asumsi]` | Tinggi | Watchlist |
| **Praktik dokter hewan mandiri** | 1 dokter, pasien terbatas | Ribuan `[asumsi]` | Rendah | Watchlist |

### 3.2 Ukuran & Pertumbuhan Pasar

| Metrik | Nilai | Sumber / Metode |
| :--- | :--- | :--- |
| **TAM** (Total Addressable Market) | ±10–15 unit × 1 instalasi | Top-down: jumlah RSHP/FKH |
| **SAM** (Serviceable Available Market) | ±3–5 unit Jawa Timur | Bottom-up: unit yang belum punya SIM klinik |
| **SOM** (Serviceable Obtainable Market) | 1 unit (RSHP UNAIR) | Realistis untuk 1 tahun pertama |
| **Pertumbuhan tahunan** | Tidak terukur | `[asumsi]` |

### 3.3 Tren Pasar & Pendorong (Market Drivers)

| Tren | Dampak ke Produk | Arah |
| :--- | :--- | :--- |
| Digitalisasi layanan kampus & rumah sakit pendidikan | Permintaan sistem terpusat meningkat | ✅ Mendukung |
| Ekspektasi pemilik hewan atas riwayat digital | Portal pemilik menjadi nilai tambah | ✅ Mendukung |
| UU PDP 27/2022 | Mendorong kontrol akses & audit trail (sudah dibangun via RBAC + `deleted_by`) | ⚠️ Menghambat (beban kepatuhan) |
| Aplikasi klinik murah berbasis mobile | Kompetisi untuk segmen klinik swasta kecil | ⚠️ Menghambat (di segmen sekunder) |
| Keterbatasan anggaran unit layanan pendidikan | Mendukung solusi gratis/open-source | ✅ Mendukung |

### 3.4 Hambatan Masuk (Barriers to Entry)

| Hambatan | Tingkat | Dampak pada Kita |
| :--- | :--- | :--- |
| Kebiasaan staf memakai pencatatan kertas | Tinggi | Butuh pendampingan & bukti penghematan waktu |
| Kepercayaan pada sistem buatan mahasiswa | Sedang | Perlu demo langsung, dokumentasi lengkap, dan uji peran |
| Ketergantungan pada 1 pengembang | Tinggi | Dokumentasi `docs/` lengkap menjadi kunci keberlanjutan |
| Kebutuhan kustomisasi per unit RSHP | Sedang | Skema legacy fleksibel; perubahan tercatat di ADR |

### 3.5 Profil Kompetitor

#### Kompetitor Langsung

| Kompetitor | Segmen | Harga | Kekuatan | Kelemahan | Pangsa (estimasi) |
| :--- | :--- | :--- | :--- | :--- | :--- |
| SIM klinik hewan komersial (vendor nasional) | Klinik swasta menengah–besar | ±Rp 1–3 juta/bulan `[asumsi]` | Fitur lengkap, dukungan vendor, stok & kasir | Mahal, alur kaku, tidak mencatat anamnesa/temuan klinis secara mendalam | Sedikit di segmen pendidikan `[asumsi]` |
| Aplikasi klinik mobile generik | Klinik kecil | ±Rp 100–500 rb/bulan `[asumsi]` | Murah, cepat dipakai | Rekam medis minim, tanpa detail tindakan/kategori klinis | Cukup luas di klinik kecil `[asumsi]` |

#### Kompetitor Tidak Langsung

| Alternatif | Deskripsi | Mengapa Pengguna Memilihnya |
| :--- | :--- | :--- |
| Buku antrean + formulir kertas | Pencatatan manual | Gratis, tidak perlu belajar tools baru, sudah menjadi kebiasaan |
| Spreadsheet (Excel/Sheets) | Rekap pasien sederhana | Fleksibel, familiar, bisa dikerjakan staf admin |
| SIMRS rumah sakit manusia yang dimodifikasi | Pakai sistem yang sudah ada | Sudah terpasang; namun entitas `pet`/`pemilik` tidak cocok |

### 3.6 Matriks Perbandingan Fitur

| Kapabilitas | **SIMRSPH** | SIM Klinik Komersial | Aplikasi Mobile Generik | Manual/Kertas |
| :--- | :---: | :---: | :---: | :---: |
| Rekam medis mendalam (anamnesa, temuan klinis, diagnosa) | ✅ | ⚠️ | ❌ | ⚠️ |
| Katalog kode tindakan/terapi + kategori klinis | ✅ | ⚠️ | ❌ | ❌ |
| RBAC 5 peran dengan dashboard terpisah | ✅ | ✅ | ⚠️ | ❌ |
| Portal pemilik (read-only) | ✅ | ⚠️ | ⚠️ | ❌ |
| Soft delete + audit `deleted_by` | ✅ | ⚠️ | ❌ | ❌ |
| Kasir & stok obat | ❌ | ✅ | ⚠️ | ❌ |
| Biaya | ✅ (gratis) | ❌ | ⚠️ | ✅ |
| Bahasa Indonesia | ✅ | ✅ | ⚠️ | ✅ |

### 3.7 Analisis SWOT

| **Strengths** (Kekuatan) | **Weaknesses** (Kelemahan) |
| :--- | :--- |
| Skema data sesuai alur klinik nyata RSHP (bukan template generik) | Belum ada test otomatis & CI |
| RBAC 5 peran + audit trail penghapusan | Skema dikelola lewat dump SQL, bukan migration penuh |
| Gratis & dapat dikustomisasi | Tidak ada kasir/stok obat |
| Dokumentasi lengkap (`docs/` 3 fase) | Single developer, UI/UX dikerjakan manual |

| **Opportunities** (Peluang) | **Threats** (Ancaman) |
| :--- | :--- |
| Replikasi ke FKH lain di Indonesia | Klinik swasta memilih SIM komersial yang sudah matang |
| Data klinik terstruktur untuk penelitian veteriner | Perubahan regulasi data pribadi menambah beban kepatuhan |
| Kolaborasi dengan unit IT kampus untuk hosting | Ketergantungan pada 1 pengembang (bus factor = 1) |

### 3.8 Positioning & Diferensiasi

> **Pernyataan Positioning:**
> Untuk **rumah sakit hewan pendidikan (teaching hospital) yang mencatat layanan secara manual**, **SIMRSPH** adalah **sistem informasi klinik veteriner berbasis web dan peran** yang memberikan **alur lengkap dari pendaftaran hingga detail tindakan/terapi dengan pengendalian akses lima peran dan jejak audit penghapusan**. Berbeda dari **SIM klinik komersial** yang **berorientasi kasir/stok dan mahal**, kami **menempatkan rekam medis klinis terstruktur sebagai pusat sistem dan menyediakannya tanpa biaya lisensi**.

| Dimensi Diferensiasi | SIMRSPH | Kompetitor | Mengapa Sulit Ditiru |
| :--- | :--- | :--- | :--- |
| **Kedalaman klinis** | Anamnesa, temuan klinis, diagnosa, detail tindakan (kode T01–T32) | Fokus transaksi & stok | Struktur data dibangun khusus dari alur RSHP |
| **Harga** | Rp 0 (akademik) | Rp 1–3 juta/bulan `[asumsi]` | Tanpa biaya vendor & lisensi |
| **Kesesuaian pendidikan** | Pemisahan akun sistem vs profil dokter/perawat | Tidak dipisahkan | Mengikuti struktur `role_user`, `dokter`, `perawat` RSHP |

---

## 4. Target Audiens & User Persona

### 4.1 Definisi Target Audiens

| Aspek | Detail |
| :--- | :--- |
| **Audiens Utama** | Staf operasional RSHP UNAIR (resepsionis, dokter hewan, perawat) |
| **Rentang Usia** | 20–45 tahun |
| **Lokasi Geografis** | Surabaya, Jawa Timur |
| **Level Literasi Digital** | Menengah–Tinggi |
| **Perangkat Utama** | Desktop PC di meja layanan; laptop untuk dokter |
| **Daya Beli untuk Software** | Rp 0 (pengguna internal, biaya ditanggung unit) |
| **Ukuran Audiens** | ±10–20 staf aktif + 30–60 pemilik hewan/hari `[asumsi]` |

### 4.2 Persona Utama (Primary Persona)

| Atribut | Detail |
| :--- | :--- |
| **Nama & Usia** | Rina, 26 tahun |
| **Peran / Pekerjaan** | Staf resepsionis RSHP UNAIR |
| **Lokasi** | Surabaya, Jawa Timur |
| **Pendapatan Usaha** | N/A (staf internal) |
| **Level Teknis** | Menengah — terbiasa spreadsheet & aplikasi web |

- **Tujuan (Goals):** Mendaftarkan 30–60 pasien/hari tanpa antrean menumpuk.
- **Frustrasi (Pain Points):** Menulis ulang identitas pemilik/hewan yang sama; mencari map kertas saat pasien kontrol.
- **Perilaku (Behaviors):** Bekerja sambil berdiri, berpindah antara telepon, layar, dan pemilik hewan.
- **Pemicu Pembelian (Buying Trigger):** N/A (pengguna internal); pemicu adopsi adalah instruksi unit RSHP.
- **Keberatan (Objections):** "Takut lebih lambat daripada buku"; "Siapa yang memperbaiki kalau error?"
- **Kutipan:** *"Kalau pemilik lama datang lagi, saya harus cari map kertas dulu."*
- **Kanal Informasi:** Instruksi internal unit, pendampingan langsung

### 4.3 Persona Sekunder (Secondary Persona)

| Atribut | Detail |
| :--- | :--- |
| **Nama & Usia** | drh. Bagus, 33 tahun |
| **Peran / Pekerjaan** | Dokter hewan pemeriksa & pengajar praktik |
| **Level Teknis** | Tinggi |

- **Tujuan:** Melihat riwayat hewan dalam hitungan detik sebelum memeriksa.
- **Frustrasi:** Riwayat vaksinasi/terapi tidak terbaca dari kertas.
- **Kutipan:** *"Saya butuh 10 detik untuk tahu hewan ini terakhir divaksin kapan."*

### 4.4 Anti-Persona (Siapa yang Bukan Target)

| Profil | Alasan Tidak Disasar |
| :--- | :--- |
| Jaringan klinik hewan besar (5+ cabang) | Butuh multi-tenant, kasir, integrasi akuntansi — di luar cakupan |
| Klinik yang belum punya komputer di meja layanan | Sistem berbasis web tidak dapat digunakan |
| Pengguna yang menuntut dukungan vendor 24/7 | Proyek akademik tanpa SLA |

### 4.5 Validasi Audiens

| Metode | Jumlah Responden | Temuan Kunci | Tanggal |
| :--- | :--- | :--- | :--- |
| Observasi struktur data `db_uaspwbf_2025.sql` | 1 skema | Alur nyata: pemilik → pet → temu dokter → rekam medis → detail tindakan | 2025-08-20 |
| Wawancara informal staf RSHP `[asumsi]` | n=3 | Kebutuhan utama: pencarian riwayat per hewan & kecepatan pendaftaran | 2025-09-10 |
| UAT internal per peran | n=5 (5 role) | Semua role dapat menyelesaikan tugas utamanya | 2025-12-20 |

---

## 5. Strategi Go-To-Market (GTM)

### 5.1 Tujuan GTM

| Horizon | Target | Metrik |
| :--- | :--- | :--- |
| **0–3 bulan** (Launch) | Sistem dipakai pada 1 shift layanan | 100% pendaftaran digital pada shift tsb |
| **3–6 bulan** (Traction) | Seluruh staf terlatih di 5 peran | ≥ 80% staf menyelesaikan onboarding |
| **6–12 bulan** (Scale) | Data klinik siap untuk penelitian | ≥ 1.000 rekam medis digital |

### 5.2 Strategi Peluncuran (Launch Strategy)

| Fase | Aktivitas | Kanal | Ukuran Keberhasilan |
| :--- | :--- | :--- | :--- |
| **Pre-launch** | Demo sistem ke kepala unit & staf; sediakan data master hasil seed | Presentasi internal, dokumentasi `docs/` | Persetujuan pilot |
| **Soft launch** | Uji coba 1 shift (resepsionis + 1 dokter) | Pendampingan langsung | 0 bug pemblokir |
| **Public launch** | Aktivasi untuk seluruh staf & portal pemilik | Sosialisasi unit RSHP | ≥ 90% pendaftaran digital |
| **Post-launch** | Evaluasi bulanan (KPI BRD §3) & perbaikan | Laporan internal | Kelengkapan rekam medis ≥ 85% |

### 5.3 Kanal Akuisisi (Acquisition Channels)

| Kanal | Taktik | Estimasi Biaya | Estimasi CAC | Prioritas |
| :--- | :--- | :--- | :--- | :---: |
| **Sosialisasi internal unit RSHP** | Presentasi & pendampingan staf | Rp 0 | Rp 0 | **Tinggi** |
| **Demo akademik (kelas/dosen)** | Demonstrasi saat presentasi UAS | Rp 0 | Rp 0 | Tinggi |
| **Dokumentasi terbuka di repo** | README + `docs/` sebagai bukti kualitas | Rp 0 | Rp 0 | Sedang |
| **Replikasi antar-FKH (teoretis)** | Paket instalasi + pelatihan | `[asumsi]` biaya perjalanan | — | Rendah |

### 5.4 Funnel Akuisisi (AARRR)

```
Awareness   → [sosialisasi internal & demo]              Target: 100% staf RSHP tahu sistem
    ↓
Acquisition → [akun dibuatkan Admin]                     Target: 10–20 akun aktif
    ↓
Activation  → [login & selesaikan 1 tugas peran]         Target: ≥ 80% dalam 1 minggu
    ↓
Retention   → [pemakaian harian saat layanan]            Target: D7 ≥ 70%, D30 ≥ 60%
    ↓
Revenue     → [N/A — non-komersial]                      Target: —
    ↓
Referral    → [staf merekomendasikan ke unit lain]       Target: ≥ 1 unit tertarik
```

### 5.5 Pesan Pemasaran (Messaging)

| Elemen | Isi |
| :--- | :--- |
| **Value Proposition** | "Satu sistem untuk seluruh alur pelayanan RSHP — dari pendaftaran sampai tindakan, tanpa kertas." |
| **Tagline** | "Rekam medis hewan, rapi dan tertelusur." |
| **Elevator Pitch** | "RSHP UNAIR mencatat puluhan pasien hewan per hari di buku dan formulir kertas. SIMRSPH memindahkan seluruh alur itu ke satu aplikasi berbasis peran: resepsionis mendaftar, dokter mengisi diagnosa, pemilik melihat riwayat. Efeknya: pendaftaran di bawah satu menit dan riwayat medis yang bisa dicari dalam hitungan detik." |
| **Pesan per Segmen** | Resepsionis: "Daftar 60 pasien tanpa buku." · Dokter: "Riwayat pasien dalam satu klik." · Pemilik: "Riwayat vaksin hewan Anda, kapan saja." |
| **Bukti (Social Proof)** | UAT 5 peran lulus; data master 32 kode tindakan siap pakai; dokumentasi 3 fase lengkap |
| **Call to Action** | "Aktifkan akun Anda melalui Admin RSHP." |

### 5.6 Onboarding & Aktivasi

| Langkah | Tujuan | Metrik |
| :--- | :--- | :--- |
| 1. Admin membuatkan akun + role | Menghindari registrasi liar & role salah | 100% akun punya role valid |
| 2. Login & diarahkan ke dashboard peran | Pengguna langsung paham batas aksesnya | 100% berhasil login sekali pertama |
| 3. Menyelesaikan 1 tugas inti per peran | Aktivasi cepat | ≥ 80% dalam 1 minggu |
| 4. Pendampingan modul lanjutan (rekam medis & detail tindakan) | Adopsi fitur klinis | ≥ 60% dokter aktif menulis rekam medis |

### 5.7 Retensi & Ekspansi

| Strategi | Taktik | Metrik |
| :--- | :--- | :--- |
| **Onboarding bertahap** | Panduan per peran + pendampingan shift pertama | Activation rate |
| **Kebiasaan (habit)** | Sistem menjadi alat wajib di meja pendaftaran | Pemakaian harian ≥ 90% |
| **Loyalty** | Perbaikan cepat atas keluhan staf | Jumlah keluhan/bulan menurun |
| **Ekspansi** | Menambah modul (laporan, pencarian) | Fitur `Should/Could` terpakai |
| **Win-back** | Evaluasi staf yang kembali ke kertas | 0 staf kembali ke pencatatan manual |

### 5.8 Tim & Kebutuhan GTM

| Peran | Tanggung Jawab | Alokasi |
| :--- | :--- | :--- |
| Developer / PM | Pengembangan, demo, perbaikan | 100% (6 minggu) |
| Kepala Unit RSHP | Keputusan adopsi & penugasan staf | 2 jam/minggu |
| Staf RSHP (validator) | Uji alur nyata & masukan | 2 jam/minggu |
| Dosen Pengampu | Review akademik & penilaian | 1 jam/minggu |

### 5.9 Risiko GTM

| Risiko | Dampak | Mitigasi |
| :--- | :--- | :--- |
| Staf kembali ke pencatatan kertas | Adopsi gagal | Pendampingan shift pertama + tunjukkan penghematan waktu |
| Kurangnya pelatihan karena waktu terbatas | Banyak salah input | Panduan singkat per peran + data master sudah terisi (seed) |
| Sistem dianggap "proyek mahasiswa" | Kepercayaan rendah | Demo langsung, dokumentasi lengkap, uji peran terbuka |

---

## 6. Model Harga / Monetisasi

### 6.1 Model Monetisasi

| Model | Deskripsi | Dipilih? | Alasan |
| :--- | :--- | :---: | :--- |
| **Subscription (SaaS)** | Bayar berkala | ❌ | Pengguna internal kampus; tidak ada entitas pembayar |
| **Freemium** | Dasar gratis, premium berbayar | ❌ | Tidak ada fitur premium yang direncanakan |
| **Free Trial** | Coba X hari | ❌ | Tidak relevan untuk sistem internal |
| **One-time License** | Bayar sekali | ❌ | Proyek akademik, tanpa lisensi komersial |
| **Usage-based** | Bayar sesuai pemakaian | ❌ | Tidak ada metering |
| **Add-on / Upsell** | Modul tambahan berbayar | ❌ | Di luar cakupan |
| **(Teoretis) Jasa implementasi** | Instalasi + pelatihan untuk FKH lain | ✅ (opsional) | Nilai ekonomi satu-satunya yang realistis |

**Model terpilih:** Tidak ada monetisasi. Nilai proyek diukur sebagai **penghematan waktu operasional** (±2 jam kerja administrasi/hari) dan **aset akademik** (data klinik terstruktur untuk penelitian).

### 6.2 Struktur Paket Harga (Pricing Tiers)

| Paket | Target Pengguna | Harga | Fitur Utama | Batasan |
| :--- | :--- | :--- | :--- | :--- |
| **Internal RSHP** | Staf & pemilik hewan RSHP UNAIR | Rp 0 | Seluruh fitur (F-001…F-017) | 1 instalasi, 1 unit |
| **Replikasi (opsional)** | FKH lain | Biaya instalasi & pelatihan `[asumsi]` | Sama, dengan kustomisasi | Per kontrak |

**Diskon:** N/A

### 6.3 Rasionalisasi Harga (Pricing Rationale)

| Metode | Temuan | Implikasi Harga |
| :--- | :--- | :--- |
| **Value-based** | Penghematan ±4 menit/pasien × 30 pasien ≈ 2 jam/hari | Nilai ekonomi nyata ada, tetapi tidak dimonetisasi |
| **Competitor-based** | SIM komersial ±Rp 1–3 juta/bulan `[asumsi]` | SIMRSPH menempati posisi "gratis dengan kedalaman klinis" |
| **Cost-plus** | Biaya operasional ±Rp 150.000/bulan bila diproduksi | Ditanggung unit RSHP bila dilanjutkan |
| **Willingness to pay** | Tidak diukur (pengguna internal) | N/A |

### 6.4 Proyeksi Pendapatan (12 Bulan Pertama)

| Bulan | Pengguna Aktif | Konversi Berbayar | ARPU | MRR | Catatan |
| :--- | :--- | :--- | :--- | :--- | :--- |
| M1 | 0 | — | Rp 0 | Rp 0 | Pengembangan |
| M3 | 5–10 | — | Rp 0 | Rp 0 | UAT akademik |
| M6 | 10–20 | — | Rp 0 | Rp 0 | Pilot internal |
| M12 | 10–20 + pemilik | — | Rp 0 | Rp 0 | Operasional harian |

### 6.5 Unit Economics

| Metrik | Nilai | Rumus / Catatan |
| :--- | :--- | :--- |
| **ARPU** | Rp 0 | Tidak ada pendapatan |
| **CAC** | Rp 0 | Akuisisi internal |
| **LTV** | Rp 0 | N/A |
| **LTV : CAC** | N/A | Tidak dapat dihitung |
| **Payback Period** | N/A | Tidak ada pendapatan |
| **Churn Rate** | Diukur sebagai % staf yang berhenti memakai sistem | Target ≤ 20% per 3 bulan |
| **Gross Margin** | N/A | Biaya operasional ditanggung unit |

> Karena tidak ada pendapatan, metrik pengganti yang dipakai adalah **penghematan waktu** dan **kelengkapan data** (lihat KPI BRD §3).

### 6.6 Strategi Harga Lanjutan

| Strategi | Rencana |
| :--- | :--- |
| **Price anchoring** | N/A |
| **Annual discount** | N/A |
| **Grandfathering** | N/A |
| **Kenaikan harga** | N/A |
| **Refund policy** | N/A |
| **Metode pembayaran** | N/A (bila replikasi: transfer bank/PNBP kampus) |

### 6.7 Risiko Monetisasi

| Risiko | Dampak | Mitigasi |
| :--- | :--- | :--- |
| Tidak ada anggaran pemeliharaan | Sistem terlantar setelah semester berakhir | Serahkan dokumentasi + kode ke unit; sertakan panduan instalasi di README |
| Ketergantungan pada pengembang tunggal | Perbaikan bug lambat | Dokumentasi `docs/` 3 fase & ADR lengkap |
| Biaya hosting bila diproduksi | Beban unit RSHP | Opsi on-premise di server kampus yang sudah ada |

---

## 7. Kesimpulan & Rekomendasi

- **Ringkasan peluang:** Pasar niche (teaching hospital veteriner) yang belum terlayani dengan baik; SIMRSPH menawarkan kedalaman klinis tanpa biaya lisensi.
- **Segmen prioritas:** Staf operasional RSHP UNAIR (resepsionis, dokter, perawat) + pemilik hewan.
- **Rekomendasi GTM:** Sosialisasi internal + pilot 1 shift + pendampingan per peran; replikasi ke FKH lain sebagai opsi jangka panjang.
- **Keputusan yang dibutuhkan:** Persetujuan pilot pemakaian pada 1 shift layanan.

| Peran | Nama | Keputusan | Tanggal |
| :--- | :--- | :--- | :--- |
| Business Owner | Kepala Unit RSHP UNAIR | Pending | — |
| Product Marketing | Fachriditya | Approved (internal) | 2025-12-20 |

---

## 8. Lampiran

- [Struktur data sumber kebenaran](../../database/db_uaspwbf_2025.sql)
- [Perbandingan fitur detail — PRD §4](PRD-SIMRSPH.md)
- [Analisis risiko bisnis — BRD §6](BRD-SIMRSPH.md)

---

**Navigasi:** [← README Proyek](../../README.md) | [BRD →](BRD-SIMRSPH.md) | [PRD →](PRD-SIMRSPH.md) | [SRD →](SRD-SIMRSPH.md)