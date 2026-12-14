# Redesign Portal DISKOMINFOSANTIK Kabupaten Katingan

Perombakan penuh situs resmi **Dinas Komunikasi, Informatika, Persandian, dan Statistik (DISKOMINFOSANTIK) Kabupaten Katingan** (`katingankab.go.id`) menggunakan **Laravel 13 + Tailwind CSS v4 + Vite 8** dengan pendekatan desain *Atmospheric Editorial Minimalism*.

## Before & After

| Before (`katingankab.go.id` Lama) | After (Redesign — Hero) |
| :---: | :---: |
| ![Before — Portal Lama DISKOMINFOSANTIK Katingan](docs/screenshots/before.jpg) | ![After — Hero Redesign DISKOMINFOSANTIK Katingan](docs/screenshots/after-hero.jpg) |

### After — Scroll Fold & Bento Interaktif
![After — Bento Interaktif Smart City Katingan](docs/screenshots/after-bento.jpg)

---

## Sistem Desain & Arsitektur
- **Gaya Visual:** *Atmospheric Editorial Minimalism* — memadukan fotografi alam bernuansa terang (*Natural Parallax Sandwich*) dengan kartu bento membulat (`34px–38px`) di atas kanvas `#fdfdfd`.
- **Tipografi:** `Newsreader` (editorial serif), `Inter` (UI sans), dan `JetBrains Mono` (label teknis & metadata).
- **Perombakan Total:** Menggantikan struktur lama yang macet oleh preloader dan inkonsistensi navigasi dengan 19 rute terstruktur, aksesibel, dan responsif penuh hingga layar `320px`.

## Halaman & Fitur Utama
- **Beranda (`/`)** — Hero atmosferik yang meluruh menjadi header saat digulir (*scroll-driven*), kartu pratinjau *Help Desk* melayang di balik siluet padang rumput, Bento 2 kolom 4-tab dengan *olive progress bar*, Video Profil modal, Aplikasi Pandu, Berita, Agenda, Galeri Lightbox, Unduhan PDF, dan Struktur Organisasi.
- **Katalog Layanan (`/katalog-layanan`)** — 8 layanan TIK & SPBE gratis lengkap dengan modal detail syarat/SLA dan 10 FAQ accordion.
- **Help Desk Pengajuan (`/pengajuan`) & Keluhan (`/keluhan`)** — 3 tab interaktif (*Ajukan Baru*, *Lacak Tiket*, *Daftar*), unggah lampiran (maks. 5 MB), SOP Viewer, dan persistensi tiket ke SQLite.
- **Smart City CCTV (`/cctv`)** — Peta interaktif Leaflet titik CCTV Kota Kasongan & tampilan grid seluruh kamera tanpa preloader pemblokir.
- **Publikasi (`/berita`, `/berita/{id}`, `/galeri`, `/unduhan`)** — Pencarian, filter kategori, lightbox foto berbasis keyboard, serta unduhan dokumen PDF terukur (`/unduhan/file/{id}`).
- **Profil & Organisasi (`/profil`, `/struktur-organisasi`, `/bidang/{4..8}`)** — Video profil, visi-misi, pimpinan dinas, dan rincian 5 bidang teknis.
- **Partisipasi & Kontak (`/jajak-pendapat`, `/hubungi-kami`)** — Survei kepuasan layanan dengan *live voting* dan formulir pesan + peta lokasi kantor Kasongan Lama.
- **Global Command Search (`Ctrl+K` / `⌘K`)** & responsif penuh hingga layar sempit `320px`.

## Cara Menjalankan Secara Lokal

### Prasyarat
- PHP `>= 8.3` & Composer
- Node.js `>= 20` & npm

### Langkah Instalasi
```bash
# 1. Instal dependensi PHP & Node
composer install
npm install

# 2. Siapkan environment & APP_KEY
cp .env.example .env
php artisan key:generate

# 3. Buat database SQLite, migrasi, seed data awal & tautan storage
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link

# 4. Build aset Tailwind CSS & Vite
npm run build

# 5. Jalankan server Laravel
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser. Untuk pengembangan CSS/JS secara *live reload*, jalankan `npm run dev` di terminal terpisah.

## Pengujian
```bash
php artisan test
```
