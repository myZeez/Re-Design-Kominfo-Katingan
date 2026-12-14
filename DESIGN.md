# Design System & Specification — Atmospheric Editorial Scroll Landing

> **Referensi Desain:** Floo.design Landing Scroll (`floo-landing-scroll.tsx`) & Expressive Editorial CTA (`cta-1.tsx`)  
> **Gaya Visual:** *Pastoral Editorial Minimalism* — memadukan fotografi alam bernuansa terang dan tenang (langit biru lembut, bukit rumput, batu berlumut) dengan antarmuka editorial modern yang sangat bersih, berkontras rendah, penuh ruang bernapas, dan ditutup dengan seksyen CTA tipografi ekspresif berinteraksi mikro 3D.

---

## 1. Filosofi & Arah Visual

Desain ini membangun rasa **tenang, terpercaya, dan kolaboratif** melalui empat prinsip utama:

1. **Kedalaman Alami (*Natural Parallax Sandwich*)**  
   Alih-alih menggunakan bayangan tebal atau efek *glow* sintetis, kartu UI disisipkan di antara lapisan latar belakang foto (`sky` / `rock`) dan lapisan potongan latar depan PNG transparan (`grass` / `rockfg`). Elemen antarmuka tampak muncul secara organik dari balik kontur alam.
2. **Kontras Tipografi Editorial × Utilitas**  
   Judul utama menggunakan serif editorial berkarakter lembut (`Newsreader`, tracking rapat `-0.05em`), dipadukan dengan sans-serif bersih (`Inter`) untuk UI serta monospace (`JetBrains Mono`) untuk label teknis/integrasi.
3. **Bingkai Bento Membulat (*Soft Framed Canvas*)**  
   Seluruh halaman dibingkai di atas kanvas putih hangat (`#fdfdfd`) dengan margin luar `16px` dan sudut melengkung besar (`34px–38px`), memberikan kesan majalah digital atau *app canvas* yang rapi.
4. **Koreografi Scroll Sinematik (*Scroll-Driven Narrative*)**  
   Hero layar penuh meluruh (*fold*) secara halus menjadi *header banner* ringkas saat pengguna menggulir, membuka tata letak bento 2 kolom yang memutar cerita produk bab demi bab.

---

## 2. Sistem Warna (*Color Tokens*)

### 2.1 Permukaan & Latar (*Surfaces*)

| Token | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `--surface-canvas` | `#fdfdfd` | Latar belakang utama viewport / bingkai luar |
| `--surface-panel` | `#fafafa` | Kartu bento panel kiri (fitur & tab) |
| `--surface-elevated` | `#ffffff` | Pill navigasi, badge hero, kartu metrik, tombol sekunder |
| `--surface-soft` | `#f6f6f1` | Tombol ikon navigasi sekunder (profil), hover lembut (`#f3f3ef`) |
| `--surface-bubble` | `#f4f4f4` | Gelembung pesan pengguna pada mockup chat |
| `--surface-workspace` | `rgba(244, 245, 245, 0.97)` | Kartu pratinjau kanvas/CRM pada Hero |
| `--surface-glass` | `rgba(246, 248, 248, 0.82)` | Kartu *frosted glass* di atas foto batu (`backdrop-filter: blur(14px)`) |
| `--surface-tile` | `rgba(255, 255, 255, 0.93)` | Kartu integrasi (grid 2×3) |
| `--bg-sky-fallback` | `#a7cbe0` | Warna cadangan latar Hero sebelum gambar langit termuat |
| `--bg-rock-fallback` | `#b8d4e2` | Warna cadangan latar kartu kanan sebelum gambar termuat |

### 2.2 Teks & Tinta (*Ink Hierarchy*)

| Token | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `--ink-display` | `#111111` / `#121212` | Headline H1, H2, H3, dan wordmark logo |
| `--ink-primary` | `#141414` – `#1a1a1a` | Teks utama UI, judul tab aktif, ikon aktif |
| `--ink-body` | `#262626` / `#3c3c3c` / `#4a4a4a` | Paragraf deskripsi, isi pesan chat |
| `--ink-mono` | `#3d4450` | Teks monospace pada badge pengumuman |
| `--ink-muted` | `#8d8d8d` – `#9c9c9c` | Subjudul tab, judul tab non-aktif, meta sekunder |
| `--ink-subtle` | `#a4a4a4` – `#bdbdbd` | Label metrik, counter, hashtag channel, sub-label |

### 2.3 Aksi & Aksen Organik (*Interactive & Semantic Accents*)

| Token | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `--btn-primary` | `#1e1e1e` | Tombol CTA utama (`Start designing`, `Copy config`, `Connect your tools`) |
| `--btn-active-pill` | `#1b1b1b` | Item aktif pada floating nav pill & model switcher |
| `--brand-tile` | `#0b0b0f` | Latar ikon logo utama |
| `--olive-d` | `#627e4a` | Progress bar tab yang sedang aktif |
| `--olive` | `#8fa17f` | Progress bar tab yang telah selesai dilewati |
| `--status-bg` | `#fbfdfb` | Latar chip status *loading* / aktivitas agen (border ring `#f0f3ec`) |
| `--status-text` | `#7f9a57` | Teks status aktivitas agen (ikon spinner `#b9c9a6`) |
| `--green` | `#7d8954` | Angka metrik positif (`ready for dev`, `Agent edits`) |
| `--online-dot` | `#7cc36a` | Indikator status online pada avatar |
| `--red` | `#9b4a4a` | Angka metrik peringatan / *draft* |
| `--blue` / `--blue-bg` | `#91ace9` / `#e7f0fc` | Ikon dan wadah persegi pada kartu integrasi |
| `--mention-blue` | `#3b55f0` | Highlight `@mention` di dalam pesan chat |
| `--accent-agent` | `#d97757` | Aksen agen AI (badge ikon, kursor kolaborator, avatar agen) |

### 2.4 Garis, Gradien & Bayangan (*Borders, Gradients & Elevation*)

- **Tab Divider:** `1.5px solid #ececec`
- **AI Hub Border Gradient:** `linear-gradient(90deg, #b9cdf5, #f3cdb4)` (periwinkle lembut ke peach hangat, padding `2px`)
- **Connector Wire Gradient:** `linear-gradient(#c9d6ef, #e9d6c9)` (lebar `1px`, tinggi `35px`)
- **Micro Elevation (Nav Pill & Secondary CTA):** `0 1px 2px rgba(20, 30, 40, 0.06)`
- **Floating Card Shadow (CRM & Glass Card):** `0 20px 50px -30px rgba(30, 50, 70, 0.35)`

---

## 3. Sistem Tipografi

### 3.1 Font Stack
```css
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&family=Newsreader:opsz,wght@6..72,400..500&display=swap');
```
- **Editorial Serif:** `'Newsreader', 'Times New Roman', serif` — wajib menyertakan `font-variation-settings: 'opsz' 72`, `font-weight: 450`, `letter-spacing: -0.05em`.
- **UI Sans:** `'Inter', system-ui, sans-serif` — `-webkit-font-smoothing: antialiased`, tracking dasar `-0.01em`.
- **Technical Mono:** `'JetBrains Mono', monospace` — tracking `0`.

### 3.2 Skala Tipografi (Referensi Desktop `1440px`)

| Peran | Font | Ukuran | Line Height | Weight | Tracking |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Hero H1** | Newsreader | `74px` | `78px` (`1.05`) | `450` | `-0.05em` |
| **Folded Banner H2** | Newsreader | `50px` | `51px` (`1.02`) | `450` | `-0.05em` |
| **Bento Section H3** | Newsreader | `50px` | `50px` (`1.00`) | `450` | `-0.05em` |
| **CTA Section H2 (`cta-1`)** | Newsreader / Inter | `36px` / `48px` / `56px` (`3.5rem`) | `1.15` | `450` (adaptasi) / `700` (ref) | `-0.03em` – `-0.05em` |
| **KPI Metric Value** | Inter | `31px` | `31px` (`1.00`) | `400` | `-0.04em` |
| **Mockup Page Title** | Inter | `25px` | `1.2` | `400` | `-0.03em` |
| **Brand Wordmark** | Inter | `20px` | `1.0` | `500` | `-0.04em` |
| **Body Copy & CTA** | Inter | `14px` | `18px` (`1.28`) | `400` | `-0.005em` |
| **Integration Title** | Inter | `13.5px` | `1.2` | `500` | `-0.02em` |
| **Header CTA / Sub-tile** | Inter | `12.5px` | `1.2` | `400` | `-0.01em` |
| **Tab Label / Card Header** | Inter | `12px` | `1.2` | `400` | `-0.01em` |
| **Badge / Tab Subtitle** | Inter | `10.5px` | `1.2` | `400` | `-0.01em` |
| **Badge Mono Label** | JetBrains Mono | `10px` | `1.2` | `400` | `0` |
| **Chat Body & Replies** | Inter | `10px` | `1.35` | `400` / `600` | `-0.01em` |
| **Micro Meta / Chips** | Inter | `8px` – `8.5px` | `1.15` | `400` | `0` |

---

## 4. Tata Letak, Grid & Geometri Spasial

### 4.1 Dimensi Kanvas Referensi (`1440 × 1036`)
- **Stage Sticky:** `1440px × 1036px`, `position: sticky; top: 0` di dalam kontainer scroll vertikal setinggi `3636px` (`STORY = 2600px` jarak animasi + `1036px` viewport).
- **Margin Bingkai Luar:** `16px` di kiri, kanan, dan atas.
- **State 1 (Hero Penuh):**
  - Kontainer Hero: `1408px × 1000px`, `border-radius: 38px`.
  - Lapisan Rumput Depan (`grass`): menempel di bawah (`top: 600px`, tinggi `401px`, `z-index: 3`).
  - Kartu Pratinjau (`crm`): `686px × 380px`, `z-index: 2` (di belakang rumput, di depan langit).
- **State 2 (Terlipat / Bento 2 Kolom):**
  - Header Banner Hero: `1408px × 364px` (menyusut `636px` dari tinggi awal), tetap mempertahankan `nav` di atas dan menampilkan `H2` di tengah (`top: 198px`).
  - Jarak vertikal ke Bento: `35px` (`top: 415px`).
  - **Kolom Kiri (`panel`):** `697px × 601px`, `border-radius: 34px`, latar `#fafafa`.
  - **Kolom Kanan (`pic`):** `697px × 601px`, `border-radius: 38px`, latar foto langit + batu (`rock` di `z-index: 1`, konten UI di `z-index: 2`, potongan depan batu/rumput `rockfg` di `z-index: 3`).
  - **Gutter Horizontal:** `14px` antar kolom.

### 4.2 Hierarki Border Radius

| Elemen | Radius |
| :--- | :--- |
| Kontainer Hero & Kartu Visual Kanan | `38px` |
| Kartu Panel Fitur Kiri | `34px` |
| Kartu Pratinjau Workspace (`crm`) | `27px` |
| Kartu Frosted Glass (`glass`) | `24px` |
| Avatar, Chip Identitas (`who`), Pill CTA & Input (`cta-1`) | `22px` – `9999px` (pill / lingkaran) |
| Floating Nav Pill | `13px` (tombol di dalamnya `10px`) |
| Sub-kartu Dashboard, Strip Avatar & Inline Hover Tile (`cta-1`) | `12px` (`rounded-xl`) |
| Bingkai AI Model Hub | `11px` (inner `9px`) |
| CTA Utama, Gelembung Chat, Status Chip, Channel Bar | `9px` |
| Ikon Logo & Kotak Ikon Integrasi | `8px` |
| Tombol Sekunder Navigasi (`Get started`) | `7px` |
| Kartu Integrasi (`int`) | `5px` |
| Badge Pengumuman Hero | `4px` |

---

## 5. Anatomi Komponen

### 5.1 Floating Navigation Bar (`nav`, tinggi `110px`)
- **Kiri (`left: 44px, top: 39px`):** Ikon tile `28×28px` (`#0b0b0f`, radius `8px`) + wordmark brand (`gap: 10px`).
- **Tengah (`top: 26px`):** Pill putih melayang (`height: 56px`, `padding: 4px`, `gap: 5px`, radius `13px`) berisi 5 tombol ikon (`46×48px`, radius `10px`):
  - Item aktif: latar `#1b1b1b`, ikon putih.
  - Item default: transparan, hover `#f3f3ef`.
  - Item terakhir (akun/user): latar lembut `#f6f6f1`.
- **Kanan (`top: 30px`):** Tombol sekunder putih (`125×48px`, radius `7px`, teks `12.5px`).

### 5.2 Hero Stack & Scroll Indicator
1. **Announcement Badge:** Tinggi `29px`, padding `0 9px`, putih solid, ikon kotak `14×14px` berwarna `#d97757`, label monospace.
2. **Headline H1:** 3 baris terpisah (`display: block` per `<span>`) agar bisa dianimasikan baris demi baris.
3. **Primary CTA:** `158×58px`, latar `#1e1e1e`, teks putih `14px`, radius `9px`.
4. **Scroll Hint:** Kapsul outline putih `22×34px` (`border: 2px solid rgba(255,255,255,0.9)`) dengan indikator roda `3×7px` bergerak turun-pudar berulang (`1.6s`).

### 5.3 Interactive Workspace Preview Card (`crm`, `686×380px`)
- **Baris Atas:** Chip nama ruang kerja di kiri + judul halaman (`Page: Landing`) di kanan.
- **Kolom Metrik Kiri (`235px`):**
  - Kartu 1 (`Frames`, tinggi `97px`): 3 angka KPI sejajar (hijau, hitam, merah bata) dengan sub-label `8.5px`.
  - Kartu 2 (`Agent edits`, tinggi `140px`): 1 angka besar `31px` berwarna hijau lumut.
- **Strip Avatar Tengah (`57×240px`):** Daftar vertikal avatar kolaborator manusia & agen AI (`25×25px`).
- **Panel Chat Kanan (`299×240px`):** Pesan pengguna (latar `#f4f4f4`), chip status dengan ikon berputar, dan kartu balasan putih multi-paragraf yang terbuka bertahap.
- **Live Cursor Overlay:** Panah berwarna `#d97757` dengan stroke putih `1.2px` + pill label agen di kanan bawahnya.

### 5.4 Tabbed Feature Panel (`panel`, `697×601px`)
- **Header Tab (`height: 92px`):** 4 tab horizontal (`Agents`, `Integrations`, `Prototype`, `Export`) dengan judul (`12px`) + sub-deskripsi (`10.5px`).
- **Progress Indicator:** Garis bawah `1.5px` di tepi bawah tab yang terisi dari kiri ke kanan mengikuti progres scroll (`#627e4a` saat aktif, `#8fa17f` saat selesai).
- **Area Konten Bawah (`top: 350px`):** Judul serif `50px`, paragraf maksimal 3 baris (`14px / 18px`), dan tombol CTA hitam (`height: 58px`, `padding: 0 30px`).
- **Interaksi Klik:** Klik tab menggulirkan kontainer secara halus (`behavior: 'smooth'`) ke titik cerita masing-masing (`Agents → 0.66`, `Integrations → 1.00`).

### 5.5 Showcase Visual Kanan (`pic`, `697×601px`)
Memiliki dua adegan yang saling *cross-fade* di belakang lapisan batu depan (`rockfg`):
- **Adegan A — Agents (Frosted Glass Card `351×345px`):**  
  Bar pemilih model AI di atas (`height: 41px`, 5 ikon), avatar dengan titik hijau online, pesan prompt putih, chip *lookup* berputar, dan balasan bertahap.
- **Adegan B — Integrations:**  
  Grid 2 kolom × 3 baris (`width: 416px`, `gap: 6px`) berisi 6 kartu integrasi (`height: 68px`, ikon `40×40px` bernuansa biru pastel `#e7f0fc`), terhubung lewat garis vertikal gradien `1×35px` ke kapsul AI Model Hub (`171×53px`) berbingkai gradien.

### 5.6 Expressive Editorial CTA & Subscription Section (`cta-1.tsx`)
Digunakan sebagai blok penutup (*closing conversion band*) di bawah seksyen bento dengan fokus tipografi ekspresif, objek media *inline*, formulir langganan pill, dan *social proof* ringkas.

- **Wadah & Penyelarasan:** Full-width section (`py-28 px-4 overflow-hidden`) di atas kanvas terang (`--surface-canvas` / `#ffffff`) dengan kontainer pusat `max-w-3xl mx-auto flex flex-col items-center text-center`.
- **Headline Tipografi Campuran (`h2`, `perspective: 800`, `mb-10`):**
  Terdiri dari 2 baris *flex-wrap* terpusat (`gap-x-3 gap-y-2`, jarak antar baris `mb-2`) yang memadukan teks dengan 4 aksen *inline*:
  1. **3D-Tilt Inline Media Tile (`HoverImage`):** Kotak gambar kecil di tengah kalimat (`44×44px` mobile / `52×52px` desktop, `rounded-xl`, `align-middle relative -top-1`, `shadow-lg`) yang miring secara 3D mengikuti posisi kursor.
  2. **Penekanan Editorial Miring (`<em>`):** Kata kunci berformat *italic* di dalam baris pertama untuk variasi ritme baca.
  3. **Glif Arah & Starburst (`←` & `✱`):** Panah tipis (`font-light`) di akhir baris pertama dan simbol starburst (`text-5xl leading-none`) sebagai pemisah ritmis pada baris kedua.
  4. **Outlined Pill Badge:** Kapsul berbingkai garis tegas (`border-2 rounded-full px-5 py-1 leading-none`) untuk menyorot nama brand/program utama di dalam kalimat.
- **Subline Deskriptif (`p`):** Teks pendek 1–2 baris (`text-sm`, `max-w-sm`, `mb-8`, warna abu-abu tenang `#71717a` / `--ink-muted`).
- **Formulir Langganan Email Pill (`max-w-lg w-full mb-5`, `gap-3`):**
  - **Input Email:** `flex-1`, bentuk pill penuh (`rounded-full px-5 py-3.5`), latar putih `#ffffff`, teks `14px`, border halus `#e4e4e7` yang menggelap saat fokus (`focus:border-zinc-400`).
  - **Tombol Submit:** Bentuk pill penuh (`rounded-full px-6 py-3.5`), teks `14px font-semibold whitespace-nowrap` dengan indikator panah (`→` / ikon `lucide-react`), latar gelap (`#1e1e1e` / `#000000`) dan hover lembut (`#27272a`).
- **Social Proof Strip (`gap-2.5`):**
  - Tumpukan 3 avatar bulat bertumpang tindih (`-space-x-2.5`, ukuran `28×28px`, `border-2 border-white`, `shadow-sm`).
  - Label metrik kepercayaan (`13px`, `#52525b` / `--ink-body`).

#### Harmonisasi Token `cta-1.tsx` ke Sistem Pastoral Editorial
Agar blok CTA menyatu dengan seksyen Hero & Bento tanpa terasa kontras berlebihan:

| Elemen Referensi (`cta-1.tsx`) | Nilai Asli Referensi | Adaptasi Sistem Desain Ini |
| :--- | :--- | :--- |
| Latar Seksyen | `#ffffff` (`bg-white`) | `--surface-canvas` (`#fdfdfd`) |
| Warna Headline & Border Pill | `#000000` (`text-black` / `border-black`) | `--ink-display` (`#111111`), border `1.5px–2px solid #111111` |
| Tipografi Headline | Sans `font-bold` + italic | `Newsreader` (`weight 450`, `-0.05em`) untuk kesan editorial konsisten, atau `Inter` `600` bila ingin kontras utilitas |
| Aksen Starburst (`✱`) | `#ef4444` (`text-red-500`) | `--accent-agent` (`#d97757` terracotta) atau `--red` (`#9b4a4a`) agar tetap organik |
| Tombol CTA Utama | `#000000` (`bg-black`) | `--btn-primary` (`#1e1e1e`) |
| Subline & Caption Social Proof | `zinc-500` / `zinc-600` | `--ink-muted` (`#8d8d8d`) & `--ink-body` (`#4a4a4a`) |
| Ikon Panah (`←`, `→`) | Karakter teks Unicode | Ikon `ArrowLeft` / `ArrowRight` dari `lucide-react` (stroke `1.75`) |

---

## 6. Koreografi Gerak & Animasi Scroll

### 6.1 Kurva Easing & Fisika
- **Ease-Out Cubic (`eo`):** `1 - (1 - x)³` — untuk semua kemunculan elemen (*entrances*).
- **Ease-In-Out Cubic (`eio`):** `x < 0.5 ? 4x³ : 1 - (-2x + 2)³ / 2` — untuk pelipatan layout, *parallax lift*, dan transisi antar tab.
- **Scroll Smoothing (Inertial Lerp):** `sCurrent += (sTarget - sCurrent) * 0.12` per frame `requestAnimationFrame` agar scrubbing terasa lembut dan berbobot.
- **Signature Reveal (*Blur-Lift*):** Elemen masuk dari `opacity: 0`, `filter: blur(6px–14px)`, `translateY(10px–16px)` menuju kondisi tajam (`opacity: 1`, `blur(0)`, `translateY(0)`).

### 6.2 Timeline Intro Otomatis (Saat Halaman Dimuat: `0.0s – 2.6s`)

| Waktu (`t`) | Elemen | Transformasi |
| :--- | :--- | :--- |
| `0.10s – 0.90s` | Hero Container | Tinggi membuka `0px → 1000px` (`eo`) |
| `0.72s – 1.15s` | Nav & Logo | Nav fade in (`0 → 1`); Logo scale `0.86 → 1.0` |
| `0.95s – 1.30s` | Announcement Badge | Blur-lift masuk (`blur 14px → 0`, `y: +10px → 0`) |
| `1.10s – 2.10s` | Headline H1 (3 baris) | Masuk berurutan tiap baris (`1.10s`, `1.32s`, `1.55s`) |
| `1.30s – 2.05s` | Workspace Card (`crm`) | Muncul naik dari balik rumput (`y: +150px → 0`) |
| `1.85s – 2.25s` | Primary CTA | Blur-lift masuk |
| `2.20s – 2.60s` | Scroll Hint | Fade in di bawah layar |

### 6.3 Timeline Cerita Scroll (`s = 0.00 → 1.00`)

| Progres Scroll (`s`) | Fase | Perilaku Visual |
| :--- | :--- | :--- |
| `0.00 – 0.12` | **1. Hero Lift** | Teks hero terangkat ke atas (`-110px`, kecepatan parallax berbeda `1.2x → 0.7x`) dan memudar (`0.015–0.10`). Scroll hint hilang (`0–0.015`). |
| `0.02 – 0.25` | **2. Live Agent Demo** | Kartu `crm` naik keluar dari balik rumput (`-250px`, scale `1.04`), scene zoom halus (`1.045`). Kursor agen bergerak melintas (`0.05–0.16`), spinner berputar (`s × 2400°`), paragraf balasan terbuka bertahap (`0.07–0.13`), lalu kartu turun kembali (`+330px`) dan memudar (`0.17–0.25`). |
| `0.20 – 0.35` | **3. Hero Fold** | Tinggi Hero menyusut `1000px → 364px` (`0.20–0.32`). Headline H2 masuk baris demi baris (`0.28–0.35`) dengan *blur-lift*. |
| `0.32 – 0.42` | **4. Bento Reveal** | Kartu visual kanan masuk dengan transisi `blur(10px → 0)` + `brightness(1.25 → 1.0)`. Panel kiri (`0.34–0.40`) dan bar tab (`0.36–0.42`) menyusul. |
| `0.38 – 0.74` | **5. Chapter: Agents** | Progress bar tab 0 terisi `0% → 100%`. Copy A & kartu kaca buram masuk (`0.38–0.47`), diikuti pesan chat (`0.45`), status lookup (`0.50`), dan 3 baris balasan (`0.54–0.68`). Latar batu zoom perlahan (`1.0 → 1.04` hingga akhir scroll). |
| `0.705 – 0.775` | **6. Tab Cross-Fade** | Pada titik `SPLIT = 0.74`: Copy A & kartu kaca memudar dengan blur; Copy B masuk; warna progress bar 0 melembut ke `#8fa17f`. |
| `0.74 – 1.00` | **7. Chapter: Integrations** | Progress bar tab 1 terisi `0% → 100%`. 6 kartu integrasi masuk bergantian (*stagger* `0.022` per item) dengan blur-lift + scale (`0.96 → 1.0`). Garis penghubung menarik turun (`0.90–0.94`, `scaleY: 0 → 1`), lalu kapsul AI Hub mendarat (`0.92–0.98`). |

### 6.4 Koreografi Reveal & Interaksi Mikro CTA (`cta-1.tsx` — `motion/react`)
Berbeda dari seksyen Hero & Bento yang menggunakan *scroll-scrubbing* kontinyu, seksyen CTA menggunakan animasi *viewport-triggered* satu kali (`whileInView`, `viewport={{ once: true }}`) dengan kurva *smooth quint-out* `[0.22, 1, 0.36, 1]`:

| Delay (`s`) | Elemen | Transformasi & Durasi |
| :--- | :--- | :--- |
| `0.00 → 0.19` | Baris 1 Headline (5 token: kata, `HoverImage`, italic, `←`) | Stagger `+0.04s–0.06s` per token; `opacity: 0 → 1`, `y: +20px → 0`, durasi `0.60s` (`[0.22, 1, 0.36, 1]`) |
| `0.23 → 0.39` | Baris 2 Headline (5 token: frasa, `✱`, kata, pill badge, `.`) | Stagger `+0.04s` per token; `opacity: 0 → 1`, `y: +20px → 0`, durasi `0.60s` |
| `0.44` | Subline Deskripsi | `opacity: 0 → 1`, `y: +10px → 0`, durasi `0.45s` (`easeOut`) |
| `0.48` | Baris Form Email + Tombol | `opacity: 0 → 1`, `y: +16px → 0`, durasi `0.50s` (`[0.22, 1, 0.36, 1]`) |
| `0.56` | Strip Social Proof (Avatar + Teks) | `opacity: 0 → 1`, `y: +10px → 0`, durasi `0.40s` (`easeOut`) |

**Fisika Interaksi Pointer (Spring Physics):**
- **3D Tilt `HoverImage`:** Posisi kursor dinormalisasi ke rentang `[-1, 1]` dari titik tengah elemen (`useMotionValue`), dipetakan ke `rotateX: [18°, -18°]` dan `rotateY: [-18°, 18°]` menggunakan pegas `{ stiffness: 300, damping: 25 }` (`transformStyle: "preserve-3d"`, `perspective: 600`). Saat hover, skala membesar `1.0 → 1.18` (`{ stiffness: 300, damping: 22 }`) disertai *ambient shadow* lembut; saat kursor keluar, semua sumbu kembali ke `0` dan skala ke `1.0`.
- **Tactile CTA Button:** `whileHover={{ scale: 1.04 }}` dan `whileTap={{ scale: 0.96 }}` untuk umpan balik tekan yang responsif.

---

## 7. Kebutuhan Aset Visual

Agar efek kedalaman *parallax sandwich* bekerja autentik (termasuk saat diadaptasi untuk proyek lain seperti redesain situs institusi/pemerintahan):

1. **Hero Sky Backdrop (`1412×1001`, JPG/WebP):** Langit siang hari berwarna biru pastel lembut, kontras rendah, tanpa awan terlalu ramai agar teks serif hitam tetap sangat terbaca (kontras WCAG AA/AAA).
2. **Hero Foreground Cutout (`1412×401`, PNG/WebP Transparan):** Siluet elemen alam bawah (bukit rumput / lanskap) dengan latar atas transparan untuk menutupi tepi bawah kartu UI.
3. **Bento Scenic Backdrop (`698×601`, JPG/WebP):** Foto pemandangan langit + elemen tanah/batu bertekstur lembut.
4. **Bento Foreground Cutout (`698×301`, PNG/WebP Transparan):** Potongan tepi atas batu/rumput yang sejajar persis dengan foto latar untuk efek kartu muncul dari balik permukaan.
5. **Avatar & Ikon:** Foto avatar bulat resolusi kecil (`64×64px`), ikon UI konsisten (`lucide-react`, stroke `1.75–2px` atau *filled monochrome* seperti pada referensi).
6. **Aset Seksyen CTA (`cta-1.tsx`):**
   - **Inline Hover Thumbnail (`128×128px` / rasio 1:1, WebP/PNG):** Foto atau ilustrasi ikonografis beresolusi tajam (minimal 2× untuk layar Retina) menggantikan *data URI* statis pada `HoverImage`.
   - **Avatar Stack Social Proof (3 foto potret, `64×64px`):** Foto potret nyata (mis. stok Unsplash atau foto representatif pengguna/masyarakat) dengan `object-cover` untuk strip kepercayaan di bawah form.

---

## 8. Panduan Implementasi & Adaptasi Responsif (Next.js / Tailwind / shadcn)

Komponen referensi asli menggunakan kanvas berukuran tetap `1440×1036` yang diskalakan lewat CSS `zoom`. Untuk implementasi produksi yang responsif dan aksesibel:

### 8.1 Struktur Proyek & Dependensi
- **Framework:** React / Next.js + TypeScript + Tailwind CSS + struktur `shadcn/ui` (simpan seluruh komponen UI reusable termasuk `floo-landing-scroll.tsx` dan `cta-1.tsx` di dalam `components/ui/` agar konsisten dengan konvensi impor alias `@/components/ui/*` dan CLI `shadcn`).
- **Dependensi Minimum:**
  - `motion` (`motion/react`) — wajib untuk animasi `FadeUp` stagger, 3D tilt spring (`useMotionValue`, `useSpring`, `useTransform`) pada `cta-1.tsx`, dan opsional untuk *scroll-linked motion* pada Hero/Bento.
  - `lucide-react` — untuk mengganti simbol SVG statis maupun panah teks pada navigasi, ikon fitur, dan tombol CTA.
  - `next/font/google` atau Google Fonts untuk memuat `Newsreader`, `Inter`, dan `JetBrains Mono`.

### 8.2 Strategi Responsif
- **Desktop (`>= 1280px`):** Pertahankan layout bento 2 kolom penuh + efek *sticky scroll-fold* (gunakan `max-w-[1440px] mx-auto px-4`), diikuti seksyen CTA (`py-28`, headline `56px`, form 1 baris horizontal `max-w-lg`).
- **Tablet (`768px – 1279px`):** Kurangi skala H1 ke `52px–60px`, H2/H3 ke `38px–42px` (CTA H2 `48px`, `HoverImage` `52×52px`); pertahankan bento 2 kolom atau ubah proporsi menjadi `1fr / 1fr` dengan padding dalam yang lebih ringkas.
- **Mobile (`< 768px`):**
  - Nonaktifkan penyusutan *sticky canvas* berbasis `zoom` agar teks tetap terbaca nyaman.
  - Ubah menjadi alur vertikal standar: Hero (`rounded-[28px]`, H1 `38px–44px`), navigasi ringkas (logo + CTA + menu), dan bento bertumpuk vertikal (`panel` di atas, `pic` di bawah dengan tab horizontal yang dapat digeser/klik).
  - Pada seksyen CTA (`cta-1.tsx`): kurangi padding vertikal (`py-16`), headline `36px` (`text-4xl`), `HoverImage` `44×44px` (tanpa efek tilt hover pada perangkat sentuh), dan tumpuk form email menjadi vertikal (`flex-col sm:flex-row`) agar tombol penuh (`w-full sm:w-auto`) mudah ditekan.

### 8.3 Aksesibilitas (*Accessibility*)
- Hormati `@media (prefers-reduced-motion: reduce)`: matikan *blur-lift*, *zoom parallax*, animasi kursor/spinner, stagger `FadeUp`, serta rotasi 3D `HoverImage`; tampilkan state akhir secara langsung dengan pergantian tab instan via klik.
- Pastikan semua elemen interaktif (`nav`, `cta`, `tab`) menggunakan elemen semantik `<button>` atau `<a href="...">` dengan `focus-visible:ring-2` yang jelas.
- Pada formulir langganan `cta-1.tsx`, bungkus input dan tombol di dalam elemen semantik `<form onSubmit={...}>` dengan `<label htmlFor="..." className="sr-only">` untuk *screen reader*, atribut `required`, serta umpan balik status kirim/validasi (`aria-live="polite"`). Dekorasi non-informatif (`HoverImage`, `←`, `✱`, avatar social proof) wajib memakai `aria-hidden="true"` atau `alt=""`.

---

## 9. Guardrails Desain (*Do's & Don'ts*)

| Lakukan (*Do*) | Hindari (*Don't*) |
| :--- | :--- |
| Pertahankan rasio ruang putih yang lega di sekitar judul serif dan di dalam panel kiri. | Jangan memenuhi panel fitur dengan teks panjang atau lebih dari 1 tombol CTA. |
| Gunakan warna aksen organik yang lembut (olive, biru pastel, terracotta) secara hemat. | Jangan gunakan gradien neon, ungu elektrik, atau efek *glow* berlebihan khas AI generik. |
| Gunakan lapisan foreground transparan untuk menciptakan kedalaman visual yang lembut. | Jangan gunakan `box-shadow` hitam pekat atau border tebal berkontras tinggi. |
| Jaga *tracking* negatif pada `Newsreader` (`-0.05em`) agar terasa seperti judul editorial cetak. | Jangan mencampur lebih dari satu jenis font serif atau menebalkan serif menjadi `700/800`. |
| Pastikan kontras teks `#111111` di atas foto langit selalu terjaga di area langit yang terang. | Jangan menaruh teks gelap di atas area foto yang terlalu gelap atau bertekstur ramai. |
| Batasi elemen *inline* pada headline CTA (maks. 1 *hover tile*, 1 glif aksen, 1 pill badge) agar kalimat tetap cepat dipindai. | Jangan menumpuk terlalu banyak badge, ikon warna-warni, atau *glow* terang pada `HoverImage` yang merusak nuansa tenang halaman. |
