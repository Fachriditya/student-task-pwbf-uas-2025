---
tags: [dokumentasi, spesifikasi, ui, ux, design-system, rshp]
aliases: ["UI UX Spec SIMRSPH", "Design Spec SIMRSPH"]
fase: 02-Specification
---

# UI/UX Specification — SIMRSPH (Sistem Informasi Manajemen RSHP UNAIR)

> **Parent Document:** [README Proyek](../../README.md)
> **Dokumen Terkait:** [PRD](../01-Requirement-Doc/PRD-SIMRSPH.md) • [SRD §4.5](../01-Requirement-Doc/SRD-SIMRSPH.md) • [TECH_SPEC](TECH_SPEC-SIMRSPH.md) • [API Spec](API_SPEC-SIMRSPH.md) • [STP](../03-Execution-Doc/STP-SIMRSPH.md)
> **Instruksi:** Seluruh nilai (warna, ukuran, spacing) diambil dari implementasi nyata di `public/css/main pages/` dan `public/css/user pages/` agar dokumen ini menjadi kontrak desain yang dapat diverifikasi.

---

## 1. Informasi Dokumen

| Field | Keterangan |
| :--- | :--- |
| **Nama Dokumen** | UI/UX Specification |
| **Nama Proyek** | SIMRSPH — Sistem Informasi Manajemen RSHP UNAIR |
| **Versi Dokumen** | 1.0.0 |
| **Versi Desain** | v1 (implementasi CSS statis) |
| **Status** | Implemented |
| **UI/UX Designer** | Fachriditya |
| **Frontend Lead** | Fachriditya |
| **Reviewer** | Dosen Pengampu PWBF |
| **Tanggal** | 2025-12-20 |
| **Referensi PRD** | [PRD versi 1.0.0](../01-Requirement-Doc/PRD-SIMRSPH.md) |

### Riwayat Revisi

| Versi | Tanggal | Penulis | Ringkasan Perubahan |
| :--- | :--- | :--- | :--- |
| 1.0.0 | 2025-12-20 | Fachriditya | Spesifikasi desain awal berdasarkan implementasi CSS yang ada |

### Prinsip Desain (Design Principles)

1. **Kepercayaan medis di atas dekorasi** — biru tua (`#1e3a8a`) sebagai warna institusi, emas (`#ffd700`) sebagai aksen RSHP. Tanpa gradien atau animasi hias.
2. **Konsisten lintas peran** — 5 panel peran memakai layout sidebar yang identik; hanya item menu yang berubah. Pengguna yang berpindah peran tidak perlu belajar ulang.
3. **Label eksplisit berbahasa Indonesia** — semua label, tombol, dan pesan memakai Bahasa Indonesia (`Data Pet`, `Tambah Data Pet Baru`, `Hapus`).
4. **Aman secara default** — aksi destruktif selalu memakai tombol merah + `confirm()` sebelum eksekusi.
5. **Feedback langsung** — setiap aksi CRUD memberi flash message `success`/`error` di bagian atas konten.
6. **Satu pola CRUD untuk semua modul** — tabel + tombol `Tambah` + kolom `Aksi` (Edit/Hapus) di setiap halaman daftar.

---

## 2. Konsep & Tema Desain (Design Concept)

### 2.1 Arah Kreatif (Creative Direction)

| Aspek | Keputusan |
| :--- | :--- |
| **Kata Kunci Desain** | Bersih, institusional, tepercaya, sederhana, mudah dipindai |
| **Kesan yang Ingin Diciptakan** | "Alat kerja staf klinik" — cepat dipakai, tidak mengalihkan perhatian |
| **Referensi Visual** | AdminLTE (panel admin), situs resmi rumah sakit pendidikan, portal akademik UNAIR |
| **Yang Harus Dihindari** | Gradien berlebihan, ilustrasi 3D, animasi panjang, teks ALL CAPS panjang, ikon berwarna-warni |
| **Tingkat Kepadatan (Density)** | Sedang — tabel padat informasi tapi dengan padding 12–15px |
| **Personality Brand** | Hangat namun formal — rumah sakit pendidikan hewan dengan standar akademik |

### 2.2 Moodboard

> Tidak ada file moodboard formal. Arah visual diturunkan dari identitas RSHP UNAIR (biru–emas) dan pola AdminLTE.

| Referensi | Yang Diambil |
| :--- | :--- |
| Identitas RSHP UNAIR | Warna biru tua `#1e3a8a` + aksen emas `#ffd700` |
| AdminLTE 4 (Bootstrap 5) | Struktur sidebar, kartu statistik, komponen tabel |
| Situs institusi kampus | Tipografi sans-serif sistem, tata letak center untuk halaman publik |

### 2.3 Gaya Visual (Visual Style)

| Elemen | Gaya | Catatan |
| :--- | :--- | :--- |
| **Bentuk (Shape)** | Sudut membulat ringan: `radius 4px` (tombol), `8px` (kartu & `content-box`), `50%` (avatar) | Konsisten di seluruh panel |
| **Elevasi (Shadow)** | Minimalis 2 level: `0 2px 4px rgba(0,0,0,.1)` dan `0 4px 6px rgba(0,0,0,.1)` | Sidebar & navigasi saja |
| **Garis (Border)** | `1px solid #e0e0e0` (tabel & input), `1px solid rgba(255,255,255,.1)` (sidebar divider) | Pemisah tanpa shadow |
| **Ikonografi** | Bootstrap Icons (`bi bi-*`) — outline/filled campuran sesuai makna | Khusus `layouts/lte`; layout `main` tidak memakai ikon |
| **Ilustrasi** | Tidak ada | Hanya foto/gambar profil RSHP di halaman publik |
| **Motion** | `transition: all 0.3s ease` pada link sidebar & tombol | Tidak ada animasi halaman |

### 2.4 Hierarki Visual

```
Level 1 — Page Title        : 1.8em / bold / #333      (h1.page-title)
Level 2 — Section Heading   : 1.2em / 600 / #333       (h2 di content-box)
Level 3 — Card / Stat Title : 1.0em / 600 / #1e3a8a    (card header)
Level 4 — Body Text         : 14px / 400 / #333        (tabel, form)
Level 5 — Caption / Helper  : 0.85em / 400 / #666      (small.text-muted)
```

### 2.5 Layout & Grid

| Aspek | Nilai |
| :--- | :--- |
| **Grid System** | Tanpa grid formal — `flexbox` pada sidebar + `content`; `table` full-width |
| **Container Max Width** | `content` = 100% area kanan; `content-box` = 100% dengan padding 20–30px |
| **Gutter / Gap** | 15px (form group), 10px (tombol aksi), 30px (padding konten) |
| **Margin Halaman** | 30px desktop (padding `content`), 15px mobile |
| **Spacing Scale** | `5, 10, 15, 20, 25, 30, 40` px |

### 2.6 Breakpoint Responsif

| Nama | Lebar | Target Perangkat | Perubahan Layout |
| :--- | :--- | :--- | :--- |
| **Mobile** | `< 768px` | Smartphone | Sidebar menjadi bar atas statis (`width: 100%`, `height: auto`), tabel dapat di-scroll horizontal |
| **Tablet** | `768px – 1023px` | Tablet | Sidebar tetap 260px, konten menyesuaikan |
| **Desktop** | `≥ 1024px` | Laptop / PC | Sidebar `fixed` 260px + konten `margin-left: 260px` |

> **Catatan implementasi:** breakpoint didefinisikan via media query `@media (max-width: 768px)` pada `admin-styles.css`. Halaman publik (`main pages/site/`) memakai flex-wrap sederhana.

---

## 3. Palet Warna & Tipografi (Color & Typography)

### 3.1 Palet Warna — Brand & Primary

| Token | HEX | RGB | Penggunaan | Kontras di atas |
| :--- | :--- | :--- | :--- | :--- |
| `primary-900` | `#1e3a8a` | `rgb(30,58,138)` | Background sidebar & navigasi, warna judul sidebar | putih (AAA ✅) |
| `primary-700` | `#2563eb` | `rgb(37,99,235)` | Tombol `btn-blue`, link aktif | putih (AA ✅) |
| `primary-500` | `#3b82f6` | `rgb(59,130,246)` | Aksen/ikon informasi | putih (AA ✅ untuk teks besar) |
| `accent-400` | `#ffd700` | `rgb(255,215,0)` | Aksen emas: judul sidebar, hover link, hover tombol | `#1e3a8a` (AAA ✅) |

### 3.2 Palet Warna — Neutral

| Token | HEX | Penggunaan |
| :--- | :--- | :--- |
| `neutral-0` | `#ffffff` | Background kartu, tabel, sidebar text |
| `neutral-50` | `#f9fafb` | Background baris tabel genap |
| `neutral-100` | `#f4f7f6` | **Background halaman panel** (`body`) |
| `neutral-150` | `#f8f9fa` | Background form input readonly |
| `neutral-200` | `#e0e0e0` | Border tabel, border input |
| `neutral-250` | `#ddd` / `#ccc` | Border sekunder, placeholder |
| `neutral-500` | `#666` / `#64748b` | Teks sekunder, caption, ikon non-aktif |
| `neutral-600` | `#555` | Label tabel (`th`) |
| `neutral-900` | `#333` | Teks utama & heading |

### 3.3 Palet Warna — Semantik (Status)

| Token | HEX | Penggunaan | Ikon Pendamping |
| :--- | :--- | :--- | :--- |
| `success-500` | `#22c55e` | Statistik positif, badge sukses | ✅ |
| `success-bg` | `#d4edda` / border `#c3e6cb` | Alert sukses (Bootstrap) | — |
| `warning-500` | `#f59e0b` / `#d97706` | Statistik peringatan | ⚠️ |
| `danger-500` | `#ef4444` / `#dc2626` | Statistik negatif, tombol hapus | ❌ |
| `danger-bg` | `#f8d7da` / border `#f5c6cb` | Alert error (Bootstrap) | — |
| `danger-text` | `#721c24` | Teks alert error | — |
| `info-500` | `#3b82f6` | Statistik netral/informasi | ℹ️ |

> **Aturan aksesibilitas:** status tidak boleh dibedakan hanya dengan warna — selalu sertakan label teks (contoh: `Jantan`/`Betina`, bukan hanya warna badge).

### 3.4 Aturan Penggunaan Warna

| Aturan | Keterangan |
| :--- | :--- |
| **Kontras minimum** | Teks normal ≥ `4.5:1`; teks besar ≥ `3:1` |
| **Aksen maksimal** | Emas `#ffd700` hanya untuk hover/aksen — **jangan** untuk body text di atas putih (kontras rendah) |
| **Aksi destruktif** | Wajib `danger-500` (`#dc2626`) — tombol `Hapus` |
| **Aksi sekunder** | `btn-blue` (`#2563eb`) untuk Edit; `btn-primary` (biru) untuk Tambah |
| **Dark mode** | ❌ Tidak tersedia (hanya `layouts/lte` yang memakai `data-bs-theme="dark"` dari AdminLTE) |
| **Background vs surface** | `neutral-100` (halaman) → `neutral-0` (kartu/tabel) |

### 3.5 Tipografi — Font Family

| Peran | Font | Fallback Stack | Sumber |
| :--- | :--- | :--- | :--- |
| **Heading** | System UI | `-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif` | Font sistem (tanpa unduhan) |
| **Body** | System UI | idem | Font sistem |
| **Halaman login/resepsionis** | `Segoe UI` | `Tahoma, Geneva, Verdana, sans-serif` | Font sistem |
| **Monospace** | Tidak dipakai | — | — |

**Bobot yang Digunakan:** `400 Regular`, `500 Medium` (label tabel), `600 Semibold` (heading kartu), `700 Bold` (page title & brand).

### 3.6 Skala Tipografi (Type Scale)

| Token | Ukuran / Line-height | Bobot | Penggunaan |
| :--- | :--- | :--- | :--- |
| `text-xs` | `0.85em / 1.4` | 400 | Caption, teks `small` di tabel (`text-muted`) |
| `text-sm` | `0.9em / 1.5` | 400 | Label form, tombol kecil |
| `text-base` | `14px / 1.6` | 400 | Body default panel |
| `text-md` | `1.0em / 1.5` | 600 | Judul kartu statistik |
| `text-lg` | `1.2em / 1.4` | 600 | Section heading |
| `text-xl` | `1.5em / 1.3` | 700 | Judul sidebar brand |
| `text-2xl` | `1.8em / 1.3` | 700 | **Page title** (`h1.page-title`) |
| `text-hero` | `2.5em – 3em / 1.2` | 700 | Hero heading halaman publik |

### 3.7 Aturan Tipografi

| Aturan | Keterangan |
| :--- | :--- |
| **Panjang baris (measure)** | 45–75 karakter; teks panjang dipecah per paragraf |
| **Tinggi baris minimum** | `1.5–1.6` untuk body |
| **Perataan** | Rata kiri; angka ID di tabel rata tengah (`text-center`) |
| **Huruf kapital** | Hanya untuk label grup sidebar (`DASHBOARD`, `DATA USER & ROLE`) dan header tabel |
| **Angka & tanggal** | Format `d-m-Y` (`05-01-2023`) untuk tanggal di tabel |
| **Bahasa** | Bahasa Indonesia; istilah teknis (`Dashboard`, `Email`) tetap Inggris |

### 3.8 Token Desain (Implementasi)

```css
/* Token aktual — diekstrak dari public/css/user pages/admin/admin-styles.css */
:root {
  /* Brand */
  --color-primary-900: #1e3a8a;   /* sidebar, main-nav */
  --color-primary-700: #2563eb;   /* btn-blue */
  --color-primary-500: #3b82f6;
  --color-accent-400:  #ffd700;   /* hover & judul sidebar */

  /* Neutral */
  --color-neutral-0:   #ffffff;
  --color-neutral-50:  #f9fafb;
  --color-neutral-100: #f4f7f6;   /* body background */
  --color-neutral-150: #f8f9fa;
  --color-neutral-200: #e0e0e0;   /* border tabel/input */
  --color-neutral-500: #64748b;
  --color-neutral-600: #555555;
  --color-neutral-900: #333333;

  /* Semantic */
  --color-success-500: #22c55e;
  --color-warning-500: #f59e0b;
  --color-danger-500:  #dc2626;
  --color-info-500:    #3b82f6;

  /* Typography */
  --font-sans: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
  --text-base: 14px;
  --leading-base: 1.6;

  /* Spacing */
  --space-1: 5px;  --space-2: 10px; --space-3: 15px;
  --space-4: 20px; --space-5: 25px; --space-6: 30px;

  /* Radius & shadow */
  --radius-sm: 4px;  --radius-md: 8px;
  --shadow-sm: 0 2px 4px rgba(0,0,0,.1);
  --shadow-md: 0 4px 6px rgba(0,0,0,.1);
  --sidebar-width: 260px;

  /* Motion */
  --duration-base: 300ms;
  --easing-base: ease;
}
```

> ⚠️ **Catatan teknis:** CSS saat ini memakai nilai literal, belum CSS variables. Blok di atas adalah **target refactor** (lihat [RTM](../03-Execution-Doc/RTM-SIMRSPH.md) backlog). Nilai hex-nya sudah sesuai implementasi.

---

## 4. Tautan Wireframe / Mockup

### 4.1 Tautan Utama

| Jenis | Tool | Tautan | Akses | Status |
| :--- | :--- | :--- | :--- | :--- |
| **Wireframe (low-fi)** | — | Tidak ada (desain langsung di kode) | — | — |
| **Mockup (hi-fi)** | CSS statis | `public/css/main pages/`, `public/css/user pages/` | Repo | ✅ Implemented |
| **Prototype (interaktif)** | Aplikasi berjalan | `http://localhost:8000` | Repo | ✅ Implemented |
| **Design System / Components** | Dokumen ini §6 | — | — | v1 |
| **User Flow Diagram** | Dokumen ini §5 | — | — | v1 |

### 4.2 Pemetaan Layar (Screen Inventory)

| ID | Nama Layar | Tipe | View Blade | Status | Requirement Terkait |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `SCR-01` | Beranda (Home) | Public | `site/home.blade.php` | ✅ | F-01 |
| `SCR-02` | Tentang Kami | Public | `site/tentang-kami.blade.php` | ✅ | F-01 |
| `SCR-03` | Layanan | Public | `site/layanan.blade.php` | ✅ | F-01 |
| `SCR-04` | Kontak | Public | `site/kontak.blade.php` | ✅ | F-01 |
| `SCR-05` | Login | Auth | `auth/login.blade.php` | ✅ | F-02 / FR-003 |
| `SCR-06` | Register | Auth | `auth/register.blade.php` | ✅ | F-02 |
| `SCR-07` | Lupa Password | Auth | `auth/passwords/email.blade.php` | ✅ | F-02 |
| `SCR-08` | Dashboard Admin | App | `admin/dashboard/*` | ✅ | F-03 |
| `SCR-09` | Daftar Data (14 modul admin) | App | `admin/{modul}/index.blade.php` | ✅ | F-04…F-17 |
| `SCR-10` | Form Tambah/Ubah | App | `admin/{modul}/create` & `edit` | ✅ | F-04…F-17 |
| `SCR-11` | Dashboard Resepsionis | App | `resepsionis/dashboard/*` | ✅ | F-18 |
| `SCR-12` | Dashboard Dokter | App | `dokter/dashboard/*` | ✅ | F-19 |
| `SCR-13` | Dashboard Perawat | App | `perawat/dashboard/*` | ✅ | F-20 |
| `SCR-14` | Dashboard Pemilik | App | `pemilik/dashboard/*` | ✅ | F-21 |
| `SCR-15` | Rekam Medis (detail + tindakan) | App | `{peran}/rekam-medis/show.blade.php` | ✅ | F-22 |
| `SCR-16` | Profil Dokter/Perawat/Pemilik | App | `{peran}/profil/*` | ✅ | F-23 |
| `SCR-17` | Halaman Error 404/500 | System | `resources/views/errors/` (default Laravel) | ⬜ | — |

### 4.3 Konvensi Penamaan Frame

```
Karena desain hidup di kode, konvensi penamaan = nama folder Blade:
resources/views/{peran}/{modul}/{aksi}.blade.php
CSS          : public/css/{main pages|user pages}/{area}/{file}.css
```

### 4.4 Catatan Handoff Desain

| Aspek | Kesepakatan |
| :--- | :--- |
| **Format Ekspor Aset** | Gambar `webp`/`png` di `public/images/`; video `mp4` di `public/videos/` |
| **Penamaan Aset** | kebab-case deskriptif (`rshp-logo.png`) |
| **Spesifikasi Developer** | Nilai desain dirujuk dari `public/css/...`; dokumen ini adalah ringkasan kontraknya |
| **Redlines** | Tidak ada; developer membaca `admin-styles.css` & `form-styles.css` |
| **Versi Desain** | Mengikuti tag git repo |

---

## 5. Peta Perjalanan Pengguna (User Journey Maps)

### 5.1 Journey Map — Pengunjung Publik Mencari Informasi Layanan

| Tahap | 1. Awareness | 2. Kunjungan | 3. Eksplorasi | 4. Kontak | 5. Kunjungan Fisik |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Aksi Pengguna** | Mendengar RSHP dari kampus/medsos | Buka beranda | Lihat layanan & tentang kami | Cari alamat/telepon | Datang ke RSHP |
| **Titik Sentuh** | Medsos kampus | `SCR-01` | `SCR-03`, `SCR-02` | `SCR-04` | Loket |
| **Pikiran** | "Apa bedanya dengan klinik biasa?" | "Ini rumah sakit hewan pendidikan?" | "Layanan apa yang tersedia?" | "Di mana lokasinya?" | — |
| **Emosi** | 😐 | 🙂 | 🙂 | 😐 | 🙂 |
| **Pain Point** | Info tersebar | Tidak ada CTA jelas | Info layanan ringkas | Alamat bisa lebih jelas | — |
| **Peluang** | Konten seragam | CTA "Buat Janji Temu" | Tabel layanan + jam operasional | Peta & tombol telepon/WA | — |
| **Metrik** | — | Page view | Bounce rate | Klik kontak | — |

### 5.2 Journey Map — Resepsionis Mendaftarkan Kunjungan (alur inti)

| Tahap | 1. Login | 2. Cari Pemilik/Pet | 3. Daftar Temu Dokter | 4. Konfirmasi | 5. Pantau Antrean |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Aksi Pengguna** | Login sebagai resepsionis | Buka Data Pemilik / Pet | Buka Temu Dokter → Tambah | Simpan | Lihat daftar temu dokter |
| **Titik Sentuh** | `SCR-05` | `SCR-09` (pemilik/pet) | `SCR-10` | Tombol `Simpan` | `SCR-09` (temu dokter) |
| **Pikiran** | "Semoga cepat masuk" | "Sudah terdaftar atau baru?" | "Dokter mana & nomor urut berapa?" | "Apakah berhasil?" | "Siapa berikutnya?" |
| **Emosi** | 😐 | 😕 | 😐 | 😀 | 🙂 |
| **Pain Point** | — | Pencarian terbatas (scrolling) | Harus mengingat ID pet | Feedback hanya flash message | Tidak ada filter antrean |
| **Peluang** | Remember me | Pencarian/filter | Dropdown dengan pencarian | Highlight baris baru | Filter status antrean |
| **Layar** | `SCR-05` | `SCR-09` | `SCR-10` | `SCR-09` | `SCR-09` |

### 5.3 Journey Map — Dokter Mengisi Rekam Medis

| Tahap | 1. Login | 2. Lihat Temu Dokter | 3. Pilih Pasien | 4. Isi Rekam Medis | 5. Tambah Tindakan | 6. Simpan |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Aksi** | Login dokter | Buka menu Temu Dokter | Buka Rekam Medis → Tambah | Isi anamnesa/temuan/diagnosa | Pilih kode tindakan | Simpan |
| **Pikiran** | — | "Siapa pasien saya hari ini?" | "Benar pasien ini?" | "Field terlalu panjang?" | "Kode mana yang sesuai?" | "Apakah tersimpan?" |
| **Emosi** | 😐 | 🙂 | 😐 | 😕 | 😐 | 😀 |
| **Pain Point** | — | Tidak ada filter per dokter | Menebak dari nama pet | Textarea 1000 char tanpa counter | 32 kode tanpa pencarian | — |
| **Peluang** | — | Filter `idrole_user = dokter` | Tampilkan pemilik + ras | Helper text & counter | Autocomplete kode | Toast/redirect ke detail |
| **Layar** | `SCR-05` | `SCR-09` | `SCR-10` | `SCR-10` | `SCR-10` | `SCR-15` |

### 5.4 Titik Kritis (Moments of Truth)

| Momen | Mengapa Kritis | Rancangan Penanganan |
| :--- | :--- | :--- |
| Submit form dengan validasi gagal | Data yang diketik bisa hilang | Gunakan `old()` pada semua input + tampilkan `$errors` di atas field |
| Hapus data (soft delete) | Risiko kehilangan data klinis | `confirm()` dialog menyebut nama entitas; soft delete + `deleted_by` |
| Akses lintas peran ditolak | Pengguna bingung | Flash `error` jelas: "Akses ditolak. Anda tidak memiliki izin." |
| Login gagal | Frustasi berulang | Pesan generik "Email atau password salah" (tanpa membocorkan mana yang salah) |
| Rekam medis panjang | Kelelahan input | Kelompokkan field: Anamnesa → Temuan → Diagnosa → Tindakan; gunakan `textarea` |

### 5.5 Emotion Curve

```
Senang │                          ╭──╮        ╭──╮
       │        ╭──╮      ╭──╮    ╱    ╲      ╱    ╲
Netral │───╮   ╱    ╲    ╱    ╲  ╱      ╲    ╱      ╲
       │    ╲ ╱      ╲  ╱      ╲╱        ╲  ╱        ╲
Frustasi│    ╳        ╲╱                      ╲╱
       └───────────────────────────────────────────────▶
         Home  Login  Cari  Isi Form  Simpan  Verifikasi
                 ↑                 ↑
            perlu feedback    titik penguatan
```

---

## 6. Panduan Aset & Komponen (UI Assets & Components)

### 6.1 Inventaris Komponen

| Komponen | Varian | State | Status |
| :--- | :--- | :--- | :--- |
| **Sidebar** | 5 varian peran (admin, resepsionis, dokter, perawat, pemilik) | default, hover, active | ✅ |
| **Main Nav (publik)** | 1 varian | default, hover | ✅ |
| **Page Title** | `h1.page-title` | default | ✅ |
| **Content Box** | kartu konten | default | ✅ |
| **Button** | `btn-primary`, `btn-blue`, `btn-danger`, `btn-secondary` | default, hover, disabled | ✅ |
| **Table (`data-table`)** | default | default, hover row, zebra | ✅ |
| **Action Buttons** | Edit + Hapus (inline flex) | default, hover | ✅ |
| **Form Group** | text, date, select, textarea, number | default, focus, error, readonly | ✅ |
| **Alert / Flash** | `success`, `error` | visible | ✅ |
| **Stat Card (dashboard)** | default | default | ✅ |
| **Sidebar Label** | grup menu | default | ✅ |
| **Empty State** | `@forelse` → teks "Belum ada data" | default | ✅ (teks saja) |
| **Modal / Dialog** | `window.confirm()` bawaan browser | — | ⚠️ bukan komponen kustom |
| **Pagination** | — | — | ⬜ belum dipakai |
| **Toast** | — | — | ⬜ (memakai alert statis) |
| **Breadcrumb** | — | — | ⬜ |
| **Badge / Chip** | — | — | ⬜ |
| **Ikon** | Bootstrap Icons (hanya `layouts/lte`) | — | ✅ |

### 6.2 Spesifikasi Komponen Kunci

#### Sidebar (`.sidebar`)

| Properti | Nilai |
| :--- | :--- |
| **Width** | `260px` (`fixed`, `height: 100vh`) |
| **Background** | `#1e3a8a` |
| **Shadow** | `2px 0 5px rgba(0,0,0,.1)` |
| **Header padding** | `20px`, teks `#ffd700`, `1.5em`, bold |
| **Link padding** | `15px 25px` |
| **Link default** | `rgba(255,255,255,.8)` |
| **Link hover** | background `#ffd700`, teks `#1e3a8a`, `transition all .3s ease` |
| **Grup label** | UPPER CAPS, `rgba(255,255,255,.5)`, `0.75em`, letter-spacing |

#### Button

| Properti | Nilai |
| :--- | :--- |
| **Padding** | `10px 15px` |
| **Radius** | `4px` |
| **Font** | `0.9em` / 500 |
| **Transition** | `background-color .3s ease` |
| **Disabled** | `opacity: .6`, `cursor: not-allowed` |

| Varian | Background | Text | Hover |
| :--- | :--- | :--- | :--- |
| `btn-primary` | `#1e3a8a` | `#ffffff` | `#2563eb` |
| `btn-blue` | `#2563eb` | `#ffffff` | `#1e3a8a` |
| `btn-danger` | `#dc2626` | `#ffffff` | `#ef4444` |
| `btn-secondary` | `#f4f7f6` | `#333333` | `#e0e0e0` |

#### Table (`table.data-table`)

| Properti | Nilai |
| :--- | :--- |
| **Width** | `100%`, `border-collapse: collapse` |
| **Header (`th`)** | background `#1e3a8a`, teks `#ffffff`, `0.9em`, 600, padding `12px 15px`, rata kiri |
| **Cell (`td`)** | padding `12px 15px`, border-bottom `1px solid #e0e0e0`, `0.9em` |
| **Row zebra** | `tr:nth-child(even)` background `#f9fafb` |
| **Row hover** | background `#f4f7f6` |
| **Aksi** | `<div class="action-buttons">` — `display: flex; gap: 10px` |
| **Empty** | `td[colspan]` teks "Belum ada data" rata tengah, warna `#666` |

#### Form (`form-styles.css`)

| Properti | Nilai |
| :--- | :--- |
| **`.form-group`** | margin-bottom `15px` |
| **`label`** | `display: block`, `margin-bottom: 5px`, `0.9em`, 500, warna `#333` |
| **`input`, `select`, `textarea`** | width `100%`, padding `10px`, border `1px solid #ccc`, radius `4px`, font inherit |
| **Focus** | border `#1e3a8a` + `outline: none` |
| **Readonly/disabled** | background `#f8f9fa`, warna `#666` |
| **Error text** | `0.85em`, warna `#dc3545`, margin-top `5px` |
| **Textarea** | `min-height: 100px`, `resize: vertical` |

#### Alert / Flash Message

| Properti | Nilai |
| :--- | :--- |
| **Padding** | `10px 15px` |
| **Radius** | `4px` |
| **Margin** | `0 0 15px 0` |
| **`.alert-success`** | bg `#d4edda`, border `#c3e6cb`, teks `#155724` |
| **`.alert-error`** | bg `#f8d7da`, border `#f5c6cb`, teks `#721c24` |

### 6.3 State Wajib Setiap Komponen Interaktif

| State | Perilaku Visual |
| :--- | :--- |
| **Default** | Sesuai token di §6.2 |
| **Hover** | Link sidebar → bg emas; tombol → warna lebih gelap; baris tabel → `#f4f7f6` |
| **Focus** | Input → border `#1e3a8a`, `outline: none` (⚠️ lihat catatan aksesibilitas §6.7) |
| **Active** | Item sidebar aktif — **belum diimplementasikan** (⬜ backlog) |
| **Disabled** | `opacity .6`, `cursor: not-allowed` |
| **Loading** | ⬜ belum ada indikator; submit form bersifat sinkron |
| **Error** | Border `#dc2626` + teks error `0.85em` di bawah field |
| **Success** | Flash alert hijau di atas konten |
| **Empty** | Baris tabel "Belum ada data" |

### 6.4 Ikonografi

| Aspek | Ketentuan |
| :--- | :--- |
| **Set Ikon** | Bootstrap Icons (`bi bi-*`) — hanya pada `layouts/lte` (AdminLTE) |
| **Ukuran** | `16px` inline, `20px` tombol, `24px` nav-icon |
| **Stroke Width** | Ikut set Bootstrap Icons (filled/outline bervariasi) |
| **Warna** | `currentColor` (mengikuti teks induk) |
| **Aksesibilitas** | Ikon dekoratif wajib `aria-hidden="true"`; ikon fungsional wajib `aria-label` |

> 📌 Layout `main` (mayoritas halaman) **tidak** memakai ikon — navigasi berupa teks. Penggunaan ikon hanya di layout AdminLTE belum konsisten.

### 6.5 Aset Gambar & Ilustrasi

| Jenis | Format | Ukuran | Aturan |
| :--- | :--- | :--- | :--- |
| **Logo** | PNG | tinggi `50px` (nav), auto width | `public/images/` |
| **Hero / foto RSHP** | JPG/PNG | maks `1920×1080` | `loading="lazy"` |
| **Video profil** | MP4 | — | `public/videos/` |
| **Avatar** | — | — | ⬜ belum ada |

**Struktur Folder Aset:**

```
public/
├── css/
│   ├── main pages/          # situs publik (ber-spasi — lihat catatan)
│   │   ├── components/      # main-menu.css
│   │   └── site/            # home.css, layanan.css, kontak.css, tentang-kami.css
│   └── user pages/
│       ├── admin/           # admin-styles.css, form-styles.css
│       ├── resepsionis/
│       └── login-styles.css
├── images/
└── videos/
```

### 6.6 Pola Interaksi (Interaction Patterns)

| Pola | Ketentuan |
| :--- | :--- |
| **Form Validation** | Validasi server-side (`$request->validate()`); error ditampilkan di atas form + `old()` mempertahankan input |
| **Loading** | Tidak ada indikator; form submit navigasi penuh (SSR) |
| **Konfirmasi Destruktif** | `window.confirm('Hapus data {nama}?')` sebelum submit form `DELETE` |
| **Notifikasi** | Flash message statis di atas konten (bukan toast); hilang saat halaman berikutnya dimuat |
| **Pencarian** | ⬜ belum ada |
| **Pagination** | ⬜ belum ada (semua baris ditampilkan) |
| **Navigasi Keyboard** | Bawaan browser; focus outline dimatikan pada input (⚠️ perlu perbaikan) |
| **Navigasi Peran** | Menu sidebar berbeda per `session('user_role')`; tidak ada indikator halaman aktif |

### 6.7 Aksesibilitas (WCAG 2.1 Level AA)

- [x] Struktur heading hierarkis (`h1.page-title` → `h2` per section)
- [x] Form memiliki `<label>` yang terhubung ke input
- [x] Kontras teks utama `#333` di atas `#f4f7f6` memenuhi AA
- [x] Aksi destruktif memakai warna + label teks (`Hapus`)
- [ ] **Focus ring terlihat** — ⚠️ `outline: none` pada input menghilangkan indikator keyboard; ganti dengan `box-shadow: 0 0 0 2px #3b82f6`
- [ ] **Indikator menu aktif** — belum ada highlight item sidebar yang sedang dibuka
- [ ] **`aria-live` pada flash message** — belum diterapkan
- [ ] **`alt` teks pada gambar** — sebagian gambar belum memiliki `alt` deskriptif
- [ ] **Target sentuh minimum `44×44px`** — tombol aksi tabel masih kecil di mobile
- [ ] **Tabel responsif** — perlu wrapper `overflow-x: auto` pada layar kecil
- [ ] **`prefers-reduced-motion`** — belum dihormati (transisi 300 ms masih aktif)

### 6.8 Checklist Handoff Desain → Developer

- [x] Semua layar di §4.2 memiliki implementasi Blade
- [x] Token warna & spacing terdokumentasi (§3, §6.2)
- [x] State komponen utama (default/hover/focus/error/empty) tersedia
- [x] Teks final berbahasa Indonesia
- [ ] State `loading` dan `active` tersedia
- [ ] Review aksesibilitas selesai (§6.7)
- [ ] Semua breakpoint diverifikasi di perangkat nyata

---

## 7. Catatan Implementasi Frontend

| Aspek | Ketentuan |
| :--- | :--- |
| **Styling Approach** | CSS statis per halaman/area (tanpa framework untuk situs & panel), Bootstrap 5.2 untuk halaman auth, Tailwind 4 untuk view bawaan Laravel, AdminLTE 4 untuk `layouts/lte` |
| **Komponen Library** | Tidak ada; kelas CSS kustom (`content-box`, `data-table`, `btn-blue`) |
| **Sumber Token** | `public/css/user pages/admin/admin-styles.css` + `form-styles.css` (literal hex; target: CSS variables §3.8) |
| **Struktur Komponen** | `resources/views/layouts/{main,site,lte,app}.blade.php` + `components/main-menu.blade.php` |
| **Penamaan Kelas** | kebab-case deskriptif (`page-title`, `action-buttons`, `sidebar-label`) |
| **Storybook / Katalog** | Tidak ada |
| **Screenshot Test** | Tidak ada |
| **Aset Build** | Vite 7 hanya untuk `resources/css/app.css` & `resources/js/app.js`; CSS di `public/css/` dimuat langsung via `asset()` |
| **Peran Layout** | `layouts/main` → panel CRUD; `layouts/site` → halaman publik; `layouts/lte` → AdminLTE (dashboard varian baru); `layouts/app` → bawaan Laravel |

---

## 8. Lampiran

- [PRD — kebutuhan pengguna & persona](../01-Requirement-Doc/PRD-SIMRSPH.md)
- [SRD — user journey & requirement UI](../01-Requirement-Doc/SRD-SIMRSPH.md)
- [TECH_SPEC — arsitektur & struktur direktori](TECH_SPEC-SIMRSPH.md)
- [Sec Spec — pembatasan tampilan per peran](SEC_SPEC-SIMRSPH.md)
- CSS sumber: [`public/css/user pages/admin/admin-styles.css`](../../public/css/user%20pages/admin/admin-styles.css)

---

**Navigasi:** [← README Proyek](../../README.md) | [← PRD](../01-Requirement-Doc/PRD-SIMRSPH.md) | [TECH_SPEC →](TECH_SPEC-SIMRSPH.md) | [API_SPEC →](API_SPEC-SIMRSPH.md) | [DATA_SPEC →](DATA_SPEC-SIMRSPH.md)