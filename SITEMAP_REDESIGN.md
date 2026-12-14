# Pemetaan Situs & Blueprint Perombakan Total — `katingankab.go.id`

> **Target Redesign:** `https://www.katingankab.go.id/` (**DISKOMINFOSANTIK Kabupaten Katingan** — *Dinas Komunikasi, Informatika, Persandian, dan Statistik Kabupaten Katingan*)  
> **Acuan Sistem Desain:** [DESIGN.md](./DESIGN.md) (*Atmospheric Editorial Scroll Landing* — `Newsreader` + `Inter` + `JetBrains Mono`, kanvas `#fdfdfd`, bento `34px–38px`, *Natural Parallax Sandwich*, aksen organik olive/pastel blue/terracotta, CTA `#1e1e1e`)

---

## 1. Ringkasan Temuan Audit Situs Eksisting

### 1.1 Identitas Resmi & Ekosistem
- **Instansi:** Dinas Komunikasi, Informatika, Persandian, dan Statistik Kabupaten Katingan (**DISKOMINFOSANTIK**)
- **Catatan Penting:** Domain utama `www.katingankab.go.id` saat ini berfungsi sebagai situs resmi **DISKOMINFOSANTIK**, sedangkan portal umum Kabupaten Katingan berada di subdomain `portal.katingankab.go.id`.
- **Alamat:** Kasongan Lama, Katingan Hilir, Kabupaten Katingan, Kalimantan Tengah 74413 (`-1.8732723, 113.4184596`)
- **Kontak:** WhatsApp/Telp `+625364043574` · Email `diskominfopersantik@katingankab.go.id`
- **Jam Operasional:** Senin–Kamis `07.30–16.00 WIB` · Jumat `07.30–16.30 WIB`
- **Media Sosial & Video:** Facebook (`diskominfo.kabupatenkatingan`), Instagram (`kominfo_katingan`), YouTube Video Profil (`db32p4TBCqw`)
- **Pimpinan Tercatat:**
  - Kepala Dinas: **Hotden Manto Manalu, S.Si., Apt., M.Si** (NIP `19711119 200012 0 001`)
  - Sekretaris Dinas: **Siti Mariati, S.Sos** (NIP `19711109 199103 2 005`)
- **Ekosistem Subdomain & Eksternal:**
  - `portal.katingankab.go.id` (Portal Katingan)
  - `ppid.katingankab.go.id` (PPID)
  - `mail.katingankab.go.id/mail/` (Webmail Kedinasan)
  - `www.lapor.go.id` (SP4N-LAPOR!)
  - `/apk/pandu_1.2.apk` (Aplikasi Mobile **Pandu**)

### 1.2 Masalah Kritis Eksisting yang Wajib Dibereskan
1. **Preloader Layar Penuh Memblokir Halaman:** Halaman `/katalog-layanan` (8 gambar `ERR_CONNECTION_RESET`) dan `/cctv` (script `hls.js` pending) sering macet di overlay `LOADING...`. → **Solusi:** Hapus total preloader pemblokir; gunakan *skeleton loading* ringan & *graceful fallback*.
2. **Entitas HTML & Markdown Mentah:** Deskripsi di `/katalog-layanan` menampilkan `&nbsp;`, `&amp;amp;`, link markdown mentah, dan kata menempel (`DinasKomunikasi`). → **Solusi:** Sanitasi data konten & render terstruktur (SLA, biaya, persyaratan, tombol langsung ke Help Desk).
3. **Inkonsistensi Penamaan Instansi:** Tercampur antara `DISKOMINFOSANTIK`, `DISKOMINFOPERSANTIK`, dan `Diskominfostandi`. → **Solusi:** Standarkan satu nama resmi (**DISKOMINFOSANTIK Kabupaten Katingan**) di seluruh UI dan metadata.
4. **Bug Teknis & Aksesibilitas:** Link pagination & share memakai `http://`, `<html lang="en">` (seharusnya `id`), `og:image` masih menunjuk vendor template (`archcode.dexignzone.com`), horizontal overflow di desktop, dan elemen AOS hilang (`opacity: 0`) sebelum di-scroll.
5. **Konten Usang & Kesenjangan Navigasi:** Polling di `/jajak-pendapat` masih menanyakan kinerja pandemi COVID-19 (dengan selisih 237 suara hilang), belum ada fitur pencarian global, tidak ada halaman khusus Profil/Visi-Misi, dan 4 dari 5 Bidang memiliki daftar pegawai kosong.

---

## 2. Peta Seluruh Halaman Eksisting (Full Sitemap Inventory)

Total ditemukan **12 tipe halaman / 16 rute internal aktif** + **4 tautan subdomain/eksternal** + **2 aset langsung**:

```mermaid
flowchart TD
    HOME["/ (Beranda)"]

    HOME --> ORG["Struktur Organisasi"]
    ORG --> PEG["/struktur-organisasi (Daftar Pegawai)"]
    ORG --> BID["Bidang Kantor (5 Halaman)"]
    BID --> B4["/bidang/4 — Bagian Sekretariat"]
    BID --> B5["/bidang/5 — Bidang Teknologi & Informatika"]
    BID --> B6["/bidang/6 — Bidang Persandian & Statistik"]
    BID --> B7["/bidang/7 — Bidang Pengelolaan Informasi Publik"]
    BID --> B8["/bidang/8 — Bidang Pengelolaan Komunikasi Publik"]

    HOME --> LAY["/katalog-layanan (8 Layanan + 10 FAQ)"]
    HOME --> HD["Help Desk"]
    HD --> HD1["/pengajuan (3 Tab · 11 Kategori · SOP)"]
    HD --> HD2["/keluhan (3 Tab · 2 Kategori)"]

    HOME --> CCTV["/cctv (Smart City CCTV · Peta & Grid HLS)"]

    HOME --> PUB["Publikasi"]
    PUB --> BER["/berita (222 Berita · Search & Pagination)"]
    BER --> BERD["/berita/:id (Detail Berita)"]
    PUB --> GAL["/galeri (25 Galeri Foto · Lightbox)"]
    PUB --> UND["/unduhan (48 Dokumen · /unduhan/file/:id)"]

    HOME --> POLL["/jajak-pendapat (Polling Publik)"]
    HOME --> KON["/hubungi-kami (Form Pesan · Maps · Info Kantor)"]

    HOME --> EXT["Ekosistem & Aset"]
    EXT --> E1["portal.katingankab.go.id"]
    EXT --> E2["ppid.katingankab.go.id"]
    EXT --> E3["mail.katingankab.go.id"]
    EXT --> E4["lapor.go.id & WhatsApp"]
    EXT --> E5["/apk/pandu_1.2.apk & YouTube Profil"]
```

### Tabel Pemetaan Rute Lama → Arsitektur Baru

| No | Rute Eksisting | Nama Halaman | Volume Konten Aktual | Kategori IA Baru | Status Rute Baru |
| :-: | :--- | :--- | :--- | :--- | :--- |
| 1 | `/` | Beranda | 9 seksi konten | Beranda | Dipertahankan `/` |
| 2 | `/struktur-organisasi` | Daftar Pegawai & Pimpinan | 2 profil tercatat + 3 slot kosong | Profil & Organisasi | Dipertahankan `/struktur-organisasi` |
| 3 | `/bidang/4` | Bagian Sekretariat | Deskripsi + 1 pegawai | Profil & Organisasi | Dipertahankan `/bidang/[id]` |
| 4 | `/bidang/5` | Bidang Teknologi & Informatika | Deskripsi + daftar pegawai | Profil & Organisasi | Dipertahankan `/bidang/[id]` |
| 5 | `/bidang/6` | Bidang Persandian & Statistik | Deskripsi + daftar pegawai | Profil & Organisasi | Dipertahankan `/bidang/[id]` |
| 6 | `/bidang/7` | Bidang Pengelolaan Informasi Publik | Deskripsi + daftar pegawai | Profil & Organisasi | Dipertahankan `/bidang/[id]` |
| 7 | `/bidang/8` | Bidang Pengelolaan Komunikasi Publik | Deskripsi + daftar pegawai | Profil & Organisasi | Dipertahankan `/bidang/[id]` |
| 8 | `/katalog-layanan` | Katalog Layanan & FAQ | 8 layanan TIK/SPBE + 10 FAQ | Layanan | Dipertahankan `/katalog-layanan` |
| 9 | `/pengajuan` | Help Desk — Pengajuan | 3 tab, 11 kategori (247 tiket), SOP | Help Desk | Dipertahankan `/pengajuan` |
| 10 | `/keluhan` | Help Desk — Keluhan | 3 tab, 2 kategori | Help Desk | Dipertahankan `/keluhan` |
| 11 | `/cctv` | Smart City CCTV | Peta Leaflet + HLS Live Grid | Smart City | Dipertahankan `/cctv` |
| 12 | `/berita` | Daftar Berita | 222 berita (25 hal) + cari | Publikasi | Dipertahankan `/berita` |
| 13 | `/berita/{id}` | Detail Berita | Artikel + share + sidebar 5 berita | Publikasi | Dipertahankan `/berita/[id]` |
| 14 | `/galeri` | Galeri Kegiatan | 25 foto (3 hal) + lightbox | Publikasi | Dipertahankan `/galeri` |
| 15 | `/unduhan` | Dokumen & Berkas Publik | 48 file PDF (RKA, LRA, SOP, dll) | Publikasi | Dipertahankan `/unduhan` |
| 16 | `/jajak-pendapat` | Jajak Pendapat / Survei | Polling 3 opsi + grafik hasil | Partisipasi | Dipertahankan `/jajak-pendapat` |
| 17 | `/hubungi-kami` | Hubungi Kami | Form kontak + Maps + jam layanan | Kontak | Dipertahankan `/hubungi-kami` |
| 18 | *(Baru — opsional)* | Profil, Visi-Misi & Video | Menyatukan video profil & tupoksi | Profil & Organisasi | Tambahan `/profil` |

---

## 3. Arsitektur Navigasi Baru (Sesuai `DESIGN.md`)

Header lama memiliki 8 menu utama + flyout 3 tingkat yang padat. Mengikuti **Floating Nav Pill** di [DESIGN.md](./DESIGN.md), navigasi diringkas menjadi **arsitektur 3 zona yang lapang**:

- **Zona Kiri (Brand):** Ikon tile `28×28px` (`#0b0b0f`, radius `8px` dengan emblem gelombang Kominfo putih) + wordmark **DISKOMINFOSANTIK** (`Inter 500`, sub-label `Kab. Katingan`).
- **Zona Tengah (Floating White Pill `height: 56px`, radius `13px`):** 5 grup menu inti (dengan dropdown popover bersih untuk sub-halaman):
  1. **Beranda** (`/`)
  2. **Profil** → `/profil`, `/struktur-organisasi`, `/bidang/4..8`
  3. **Layanan** → `/katalog-layanan`, `/pengajuan`, `/keluhan`, Aplikasi Pandu
  4. **Smart City** → `/cctv`
  5. **Publikasi** → `/berita`, `/galeri`, `/unduhan`, `/jajak-pendapat`
  - *(Plus tombol ikon Search `⌘K` di sisi kanan pill untuk pencarian lintas berita, layanan, dokumen, & CCTV)*
- **Zona Kanan (White CTA Button `height: 48px`, radius `7px`):**
  - **Help Desk** (atau **Hubungi Kami**) mengarah cepat ke `/pengajuan` / `/hubungi-kami`.

---

## 4. Rencana Perombakan Per Halaman Berbasis `DESIGN.md`

### 4.1 Beranda (`/`) — *Atmospheric Editorial Scroll Story*
Menerapkan langsung arsitektur `floo-landing-scroll` dari [DESIGN.md](./DESIGN.md) dengan narasi visual lokal Kabupaten Katingan:

1. **Stage 1 — Full-Bleed Sky Hero (`rounded-[38px]`, tinggi `1000px` → meluruh jadi `364px`):**
   - **Latar & Foreground Sandwich:** Foto langit pagi cerah bernuansa biru lembut (`#a7cbe0`) + potongan foreground PNG transparan siluet lanskap hijau alam Katingan di bawah.
   - **Announcement Badge (`29px`, putih, `JetBrains Mono`):** `Portal Resmi · DISKOMINFOSANTIK Kab. Katingan` (ikon kotak aksen terracotta `#d97757` / biru Kominfo).
   - **Headline H1 (`Newsreader 74px`, `-0.05em`, 3 baris *blur-lift*):**
     - Baris 1: `Layanan digital terbuka`
     - Baris 2: `untuk masyarakat Katingan.`
     - Baris 3: `Cepat, aman, terpadu`
   - **Primary CTA (`#1e1e1e`, `height: 58px`):** `Ajukan Layanan` → `/pengajuan`
   - **Floating Workspace Preview Card (`crm`, `rgba(244,245,245,0.97)`, `rounded-[27px]`):** Muncul dari balik siluet rumput saat scroll:
     - Header: `DISKOMINFOSANTIK · Kasongan` | `Status: Online`
     - KPI Card 1 (`Layanan Aktif`): `8` layanan · `247` tiket · `5` bidang
     - KPI Card 2 (`Publikasi`): `222` berita · `48` dokumen
     - Live Ticket Feed (menggantikan chat demo): Contoh pelacakan tiket `#TK-2026-105` (*Pengajuan Email Resmi / Jaringan*), status chip hijau berputar `Verifikasi Tim TIK`, dan balasan progres SLA transparan.

2. **Stage 2 — Hero Folded Header + Bento 2 Kolom Interaktif (`rounded-[34px]` & `rounded-[38px]`):**
   - **Header Terlipat (`H2 Newsreader 50px`):** `Satu pintu layanan digital / Pemerintah Kabupaten Katingan.`
   - **Panel Kiri (`#fafafa`) — 4 Tab dengan Olive Progress Bar (`#627e4a` / `#8fa17f`):**
     1. **Layanan** (`8 Layanan TIK & SPBE`) — Ringkasan layanan gratis (Jaringan, Hosting, Email, Aplikasi, SPBE) + CTA `Buka Katalog Layanan` (`/katalog-layanan`).
     2. **Help Desk** (`Pengajuan & Keluhan`) — Alur pengajuan berbasis tiket, lampiran surat pengantar, dan pelacakan transparan + CTA `Buat Tiket Baru` (`/pengajuan`).
     3. **Smart City** (`CCTV & Aplikasi Pandu`) — Pantauan lalu lintas/ruang publik real-time & akses mobile + CTA `Pantau CCTV` (`/cctv`).
     4. **Publikasi** (`Berita, Galeri & Dokumen`) — Keterbukaan informasi publik, arsip RKA/LRA/SOP, dan berita daerah + CTA `Jelajahi Publikasi` (`/berita`).
   - **Panel Kanan (`pic`) — Visual Latar Batu/Alam + Frosted Glass (`blur(14px)`):**
     - Tab 1–2: Frosted glass preview pelacakan tiket + grid 2×3 layanan unggulan (`Email Resmi · 105`, `Zoom Meeting · 58`, `Jaringan · 32`, `TTE · 17`, `Aplikasi · 11`, `Hosting · 7`) terhubung via garis gradien ke Hub Ekosistem (`Portal Katingan`, `PPID`, `SP4N-LAPOR!`).
     - Tab 3–4: Frosted glass preview mini-map titik CCTV Kasongan + kartu unduhan **Aplikasi Pandu** & dokumen publik terbaru.

3. **Seksi Bawah Fold (Bento Editorial di atas `#fdfdfd`, jarak konsisten `16px`):**
   - **Berita Terbaru & Agenda Kegiatan:** Grid editorial asimetris (1 berita utama besar + 3 kartu berita bersih) + panel samping *Agenda Mendatang* (dengan *empty state* editorial yang rapi bila belum ada jadwal).
   - **Video Profil & Angka Kinerja:** Kartu bento 2 kolom — kiri deskripsi visi/misi + tombol putar modal YouTube bersih; kanan 3 kartu angka (`5 Bidang`, `8 Layanan`, `222 Berita`, `247 Tiket Terlayani` — mengganti angka `2 Total Pegawai` yang kurang representatif).
   - **Galeri Kegiatan & Dokumen Publik Terbaru:** Split bento — kiri grid foto 3×2 dengan lightbox halus; kanan 4 dokumen PDF terbaru yang mengarah ke `/unduhan/file/{id}` (agar hitungan unduhan tercatat).
   - **Pimpinan & Struktur Organisasi:** Kartu profil Kepala Dinas & Sekretaris Dinas dalam gaya editorial minimalis + tautan ke 5 Bidang.
   - **Footer Editorial 3 Kolom:** Identitas & alamat Kasongan Lama, tautan Ekosistem (`Portal Katingan`, `PPID`, `LAPOR!`, `Webmail`), serta tombol WhatsApp + statistik pengunjung.

---

### 4.2 Blueprint 11 Halaman Dalam (Konsisten dengan `DESIGN.md`)

Seluruh halaman dalam memakai **Compact Atmospheric Header Banner** (mirip state terlipat Hero: `rounded-[38px]`, latar langit lembut `#a7cbe0`, tinggi `240px–300px`, breadcrumb halus, judul `Newsreader 44px–50px`, deskripsi singkat 1–2 baris) diikuti konten berbasis kartu bento `#fafafa` / `#ffffff` (`rounded-[24px]–[34px]`).

| Halaman | Rute | Perombakan Layout & UX Berdasarkan `DESIGN.md` |
| :--- | :--- | :--- |
| **Katalog Layanan** | `/katalog-layanan` | **Header Banner** + search bar pill bersih + counter chip (`8 Layanan · Gratis · 10 FAQ`). **Grid Bento 2 Kolom** (kartu `#fafafa`, nomor monospace `01`–`08`, kotak ikon pastel blue `#e7f0fc`, ringkasan SLA & biaya `Gratis`, tombol detail dalam *Sheet/Drawer* bersih — tanpa gambar rusak & tanpa entitas `&nbsp;`). Setiap detail punya tombol langsung **`Ajukan Layanan Ini →`** yang *pre-select* kategori di `/pengajuan`. Bagian bawah: **Accordion FAQ** 10 item dengan garis halus `#ececec`. |
| **Help Desk — Pengajuan** | `/pengajuan` | Pertahankan 3 tab (`Ajukan Permohonan`, `Lacak Tiket`, `Daftar Pengajuan`) dengan **Olive Underline Tab Bar** dari `DESIGN.md`. Layout 2 kolom (`8:4`): kiri formulir bertahap yang lapang (Data Pemohon, Detail 11 Kategori + tanggal target, *Drag-and-drop Upload* Surat Pengantar maks 5MB); kanan kartu `#fafafa` berisi **Filter 11 Kategori dengan Counter Live (247)**, **SOP Quick Viewer** (modal/drawer + link `/unduhan?search=SOP`), Info Penting, & tombol WhatsApp. |
| **Help Desk — Keluhan** | `/keluhan` | Pola 3 tab & 2 kolom yang seragam dengan `/pengajuan`, fokus pada 2 kategori (`Gangguan Jaringan/Internet` & `Error Aplikasi Khusus`), status SLA penanganan (maks 3 hari kerja), upload bukti tangkapan layar opsional, dan pelacakan nomor tiket real-time. |
| **Smart City CCTV** | `/cctv` | **Hapus preloader pemblokir & jQuery lama.** Segmented toggle pill (`Peta Interaktif` \| `Grid Semua Kamera`) seperti nav pill di `DESIGN.md`. Wadah peta Leaflet + daftar lokasi kamera dalam bento `rounded-[34px]`, status dot online/offline (`#7cc36a` / `#9b4a4a`), serta pemutar HLS modern dengan *lazy-load* & fallback otomatis bila stream offline. |
| **Berita & Detail Berita** | `/berita`, `/berita/[id]` | **Daftar:** Search pill + filter tahun/kategori, grid editorial 3 kolom (foto rasio 16:10 `rounded-[16px]`, tanggal & jumlah baca dalam `JetBrains Mono`, judul serif/sans tegas, pagination `https://`). **Detail:** Reading column terpusat yang nyaman dibaca (`max-w-3xl`, tipografi editorial, tombol bagikan WhatsApp/Facebook/Salin Tautan berbasis `https://`) + sidebar kartu `#fafafa` *Berita Terbaru*. |
| **Galeri Kegiatan** | `/galeri` | Search pill + grid foto masonry/3-kolom (`rounded-[20px]`), caption muncul elegan, klik membuka **Lightbox Frosted Glass** (`backdrop-blur`) dengan navigasi keyboard `← / → / Esc`. |
| **Unduhan (Dokumen Publik)** | `/unduhan` | Search pill + **Filter Cepat Kategori** (`Semua`, `SOP`, `Keuangan / RKA & LRA`, `Perencanaan / RENSTRA`, `Manual Book`, `Pengumuman`). Daftar dokumen bergaya baris minimalis (`border-b #ececec`), badge format `PDF`, tanggal, counter `xxx× diunduh`, dan tombol unduh `#1e1e1e` yang selalu melalui rute pelacakan `/unduhan/file/{id}`. |
| **Struktur Organisasi & 5 Bidang** | `/struktur-organisasi`, `/bidang/[id]` | **Organisasi:** Bagan hierarki editorial berjenjang (Kepala Dinas → Sekretaris → 5 Bidang sebagai kartu bento yang dapat diklik ke `/bidang/4..8`). Bagian yang datanya belum terisi tampil ringkas dan elegan tanpa blok kosong besar. **Detail Bidang:** Kartu info tupoksi (`Tentang Bidang`), tab/navigasi pindah cepat antar 5 bidang tanpa harus kembali ke menu, serta daftar pegawai. |
| **Jajak Pendapat** | `/jajak-pendapat` | Kartu bento terpusat (`rounded-[34px]`). **Perbarui topik survei** menjadi relevan dengan layanan digital & portal DISKOMINFOSANTIK 2026 (bukan pandemi COVID-19), 3–4 pilihan interaktif bergaya kartu, dan visualisasi hasil memakai **Olive Progress Bar** (`#627e4a`) dengan persentase akurat 100%. |
| **Hubungi Kami** | `/hubungi-kami` | Bento 2 kolom (`rounded-[34px]`): kiri formulir `"Kirim Pesan"` (validasi bersih, status pengiriman jelas); kanan peta Google Maps terbingkai `rounded-[24px]` + kartu Informasi Kantor (Alamat Kasongan Lama, Telepon/WA, Email, Jam Operasional Senin–Jumat). |
| **Profil Instansi** *(Baru)* | `/profil` | Menyatukan konten yang sebelumnya tersebar di Beranda: Video Profil YouTube (embedded player ringan), Visi & Misi, Tugas Pokok & Fungsi (Tupoksi), serta tautan langsung ke Struktur Organisasi & 5 Bidang. |

---

## 5. Penyesuaian Khusus untuk Konteks Instansi Pemerintah (Kominfo)

1. **Keseimbangan Estetika & Aksesibilitas Publik (SPBE / WCAG AA):**
   - Pertahankan suasana tenang, terang, dan editorial dari `DESIGN.md`, namun pastikan seluruh teks UI utama (terutama formulir Help Desk, dokumen, dan berita) memiliki kontras minimal `4.5:1` dan ukuran font body minimal `14px–16px` (tidak sekecil `10px` pada mockup mini).
2. **Standarisasi Bahasa & SEO:**
   - Gunakan `<html lang="id">`, metadata Open Graph resmi dengan gambar lokal (bukan vendor template), `sitemap.xml` otomatis, serta URL kanonik `https://www.katingankab.go.id/...`.
3. **Aset Visual Lokal:**
   - Ganti foto langit/rumput/batu referensi dengan aset berkualitas tinggi bernuansa **langit biru cerah + lanskap hijau/sungai/alam Kalimantan Tengah (Katingan)** (atau foto arsitektur kantor yang disunting terang-lembut) dengan lapisan cutout foreground PNG transparan agar efek *parallax sandwich* tetap ikonik sekaligus autentik bagi Kabupaten Katingan.

---

## 6. Roadmap Eksekusi Perombakan

1. **Fase 1 — Fondasi Proyek & Design System:** Setup Next.js (App Router) + TypeScript + Tailwind CSS + `shadcn/ui`, konfigurasi font (`Newsreader`, `Inter`, `JetBrains Mono`), CSS tokens dari [DESIGN.md](./DESIGN.md), serta komponen global (`FloatingNavbar`, `AtmosphericBanner`, `BentoCard`, `Footer`, `GlobalSearchModal`).
2. **Fase 2 — Beranda (`/`):** Bangun *Atmospheric Scroll Landing* (Hero fold-to-header, Floating Workspace/Help Desk Preview Card, Bento 4-Tab interaktif dengan olive progress bar, serta seksi Berita, Video Profil, Galeri/Unduhan, dan Organisasi).
3. **Fase 3 — Layanan & Help Desk (Prioritas Utama Warga/OPD):** Bangun `/katalog-layanan` (8 layanan + FAQ bersih), `/pengajuan` (3 tab + 11 kategori + SOP viewer), `/keluhan` (3 tab + 2 kategori), dan `/cctv` (Peta Leaflet + HLS grid).
4. **Fase 4 — Publikasi, Organisasi & Interaksi:** Bangun `/berita` + `/berita/[id]`, `/galeri`, `/unduhan`, `/struktur-organisasi` + `/bidang/[id]` (5 bidang), `/profil`, `/jajak-pendapat`, dan `/hubungi-kami`.
5. **Fase 5 — Responsif, Performa & QA:** Uji responsif Desktop/Tablet/Mobile, `prefers-reduced-motion`, bebas *preloader blocking*, serta verifikasi seluruh rute dan tautan `https://`.
