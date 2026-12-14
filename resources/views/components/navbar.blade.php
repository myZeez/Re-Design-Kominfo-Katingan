@props(['overlay' => false])

@php
    $isHome = request()->routeIs('home');
    $isProfil = request()->routeIs('profil', 'struktur', 'bidang');
    $isLayanan = request()->routeIs('katalog', 'pengajuan*', 'keluhan*');
    $isCctv = request()->routeIs('cctv');
    $isPublikasi = request()->routeIs('berita*', 'galeri', 'unduhan*', 'jajak*');
    $bidangs = \App\Services\KominfoData::bidangs();
@endphp

<header class="{{ $overlay ? 'absolute inset-x-0 top-0 z-30' : 'relative z-30' }}">
    <div class="mx-auto flex h-[68px] max-w-[1408px] items-center justify-between gap-2 px-3.5 min-[380px]:px-5 sm:h-[88px] sm:px-8 lg:px-11">
        {{-- Left: Brand Mark + Wordmark --}}
        <a href="{{ route('home') }}" class="group flex min-w-0 items-center gap-2 text-[#121212] no-underline sm:gap-2.5">
            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-[7px] bg-[#0b0b0f] text-white shadow-xs transition-transform group-hover:scale-[1.03] sm:h-8 sm:w-8 sm:rounded-[8px]">
                <svg class="h-4 w-4 sm:h-4.5 sm:w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 15c2.5-3 5.5-4.5 8-4.5s5.5 1.5 8 4.5" />
                    <path d="M7 11c1.8-2 3.5-3 5-3s3.2 1 5 3" />
                    <circle cx="12" cy="16.5" r="1.75" fill="currentColor" stroke="none" />
                </svg>
            </span>
            <span class="flex min-w-0 flex-col leading-none">
                <span class="truncate text-[13px] font-semibold tracking-[-0.04em] text-[#121212] min-[380px]:text-[14.5px] sm:text-[16px] sm:font-medium">DISKOMINFOSANTIK</span>
                <span class="mt-0.5 truncate font-mono-tech text-[9px] text-[#4b5563] sm:text-[9.5px]">Kab. Katingan</span>
            </span>
        </a>

        {{-- Center: Floating White Pill Navigation (Desktop) --}}
        <nav aria-label="Navigasi Utama" class="nav-pill hidden items-center gap-1 p-1 lg:flex">
            <a href="{{ route('home') }}"
               class="flex h-11 items-center rounded-[10px] px-4 text-[13px] font-medium transition-colors {{ $isHome ? 'bg-[#1b1b1b] text-white' : 'text-[#151515] hover:bg-[#f3f3ef]' }}">
                Beranda
            </a>

            {{-- Dropdown: Profil & Organisasi --}}
            <div class="group relative">
                <button type="button"
                        class="flex h-11 items-center gap-1 rounded-[10px] px-3.5 text-[13px] font-medium transition-colors {{ $isProfil ? 'bg-[#1b1b1b] text-white' : 'text-[#151515] hover:bg-[#f3f3ef]' }}"
                        aria-haspopup="true">
                    <span>Profil</span>
                    <x-icon name="chevron-down" class="h-3.5 w-3.5 opacity-70" />
                </button>
                <div class="invisible absolute left-0 top-full pt-2 opacity-0 transition-all duration-150 group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
                    <div class="w-72 rounded-2xl border border-[#ececec] bg-white p-2 shadow-[0_20px_50px_-24px_rgba(20,30,40,0.22)]">
                        <a href="{{ route('profil') }}" class="block rounded-xl px-3 py-2.5 hover:bg-[#f6f6f1]">
                            <div class="text-[13px] font-medium text-[#141414]">Profil, Visi & Misi</div>
                            <div class="text-[11px] text-[#6e6e6e]">Video profil & tugas pokok instansi</div>
                        </a>
                        <a href="{{ route('struktur') }}" class="block rounded-xl px-3 py-2.5 hover:bg-[#f6f6f1]">
                            <div class="text-[13px] font-medium text-[#141414]">Struktur Organisasi</div>
                            <div class="text-[11px] text-[#6e6e6e]">Pimpinan & daftar pegawai</div>
                        </a>
                        <div class="my-1.5 border-t border-[#f0f0ed] px-3 pt-2 pb-1 font-mono-tech text-[10px] uppercase tracking-wider text-[#8d8d8d]">
                            5 Bidang Kantor
                        </div>
                        @foreach ($bidangs as $bidang)
                            <a href="{{ route('bidang', $bidang['id']) }}" class="block rounded-lg px-3 py-1.5 text-[12.5px] text-[#262626] hover:bg-[#f6f6f1] hover:text-[#111]">
                                {{ $bidang['name'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Dropdown: Layanan & Help Desk --}}
            <div class="group relative">
                <button type="button"
                        class="flex h-11 items-center gap-1 rounded-[10px] px-3.5 text-[13px] font-medium transition-colors {{ $isLayanan ? 'bg-[#1b1b1b] text-white' : 'text-[#151515] hover:bg-[#f3f3ef]' }}"
                        aria-haspopup="true">
                    <span>Layanan</span>
                    <x-icon name="chevron-down" class="h-3.5 w-3.5 opacity-70" />
                </button>
                <div class="invisible absolute left-0 top-full pt-2 opacity-0 transition-all duration-150 group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
                    <div class="w-64 rounded-2xl border border-[#ececec] bg-white p-2 shadow-[0_20px_50px_-24px_rgba(20,30,40,0.22)]">
                        <a href="{{ route('katalog') }}" class="block rounded-xl px-3 py-2.5 hover:bg-[#f6f6f1]">
                            <div class="text-[13px] font-medium text-[#141414]">Katalog Layanan</div>
                            <div class="text-[11px] text-[#6e6e6e]">8 layanan TIK gratis & 10 FAQ</div>
                        </a>
                        <a href="{{ route('pengajuan') }}" class="block rounded-xl px-3 py-2.5 hover:bg-[#f6f6f1]">
                            <div class="text-[13px] font-medium text-[#141414]">Help Desk Pengajuan</div>
                            <div class="text-[11px] text-[#6e6e6e]">Ajukan & lacak 11 kategori tiket</div>
                        </a>
                        <a href="{{ route('keluhan') }}" class="block rounded-xl px-3 py-2.5 hover:bg-[#f6f6f1]">
                            <div class="text-[13px] font-medium text-[#141414]">Help Desk Keluhan</div>
                            <div class="text-[11px] text-[#6e6e6e]">Lapor gangguan jaringan & aplikasi</div>
                        </a>
                    </div>
                </div>
            </div>

            <a href="{{ route('cctv') }}"
               class="flex h-11 items-center rounded-[10px] px-3.5 text-[13px] font-medium transition-colors {{ $isCctv ? 'bg-[#1b1b1b] text-white' : 'text-[#151515] hover:bg-[#f3f3ef]' }}">
                Smart City CCTV
            </a>

            {{-- Dropdown: Publikasi --}}
            <div class="group relative">
                <button type="button"
                        class="flex h-11 items-center gap-1 rounded-[10px] px-3.5 text-[13px] font-medium transition-colors {{ $isPublikasi ? 'bg-[#1b1b1b] text-white' : 'text-[#151515] hover:bg-[#f3f3ef]' }}"
                        aria-haspopup="true">
                    <span>Publikasi</span>
                    <x-icon name="chevron-down" class="h-3.5 w-3.5 opacity-70" />
                </button>
                <div class="invisible absolute right-0 top-full pt-2 opacity-0 transition-all duration-150 group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
                    <div class="w-60 rounded-2xl border border-[#ececec] bg-white p-2 shadow-[0_20px_50px_-24px_rgba(20,30,40,0.22)]">
                        <a href="{{ route('berita') }}" class="block rounded-xl px-3 py-2.5 hover:bg-[#f6f6f1]">
                            <div class="text-[13px] font-medium text-[#141414]">Berita Daerah</div>
                            <div class="text-[11px] text-[#6e6e6e]">Kabar & kegiatan terkini</div>
                        </a>
                        <a href="{{ route('galeri') }}" class="block rounded-xl px-3 py-2.5 hover:bg-[#f6f6f1]">
                            <div class="text-[13px] font-medium text-[#141414]">Galeri Foto</div>
                            <div class="text-[11px] text-[#6e6e6e]">Dokumentasi kegiatan dinas</div>
                        </a>
                        <a href="{{ route('unduhan') }}" class="block rounded-xl px-3 py-2.5 hover:bg-[#f6f6f1]">
                            <div class="text-[13px] font-medium text-[#141414]">Unduhan Dokumen</div>
                            <div class="text-[11px] text-[#6e6e6e]">RKA, LRA, RENSTRA, SOP & Manual</div>
                        </a>
                        <a href="{{ route('jajak') }}" class="block rounded-xl px-3 py-2.5 hover:bg-[#f6f6f1]">
                            <div class="text-[13px] font-medium text-[#141414]">Jajak Pendapat</div>
                            <div class="text-[11px] text-[#6e6e6e]">Survei kepuasan layanan publik</div>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Search Trigger inside Soft Pill Slot --}}
            <button type="button"
                    data-dialog-open="global-search-dialog"
                    aria-label="Cari layanan, berita, atau dokumen (Ctrl+K)"
                    class="flex h-11 items-center gap-2 rounded-[10px] bg-[#f6f6f1] px-3 text-[12px] text-[#3c3c3c] transition-colors hover:bg-[#ecece5]">
                <x-icon name="search" class="h-3.5 w-3.5" />
                <span class="font-mono-tech text-[10.5px] text-[#6e6e6e]">⌘K</span>
            </button>
        </nav>

        {{-- Right: White CTA & Mobile Menu Button --}}
        <div class="flex shrink-0 items-center gap-1.5 sm:gap-2">
            <button type="button"
                    data-dialog-open="global-search-dialog"
                    aria-label="Buka Pencarian"
                    class="btn-white-crisp flex h-9 w-9 items-center justify-center sm:h-11 sm:w-11 lg:hidden">
                <x-icon name="search" class="h-4 w-4" />
            </button>

            <a href="{{ route('hubungi') }}"
               class="btn-white-crisp hidden h-11 items-center justify-center px-5 text-[12.5px] font-medium sm:inline-flex">
                Hubungi Kami
            </a>

            <button type="button"
                    data-dialog-open="mobile-nav-dialog"
                    aria-label="Buka Menu Navigasi"
                    class="btn-white-crisp flex h-9 w-9 items-center justify-center sm:h-11 sm:w-11 lg:hidden">
                <x-icon name="menu" class="h-4.5 w-4.5 sm:h-5 sm:w-5" />
            </button>
        </div>
    </div>
</header>

{{-- Native Mobile Navigation Drawer <dialog> --}}
<dialog id="mobile-nav-dialog" closedby="any" aria-labelledby="mobile-nav-title" class="w-[min(92vw,420px)]">
    <div class="flex items-center justify-between border-b border-[#ececec] px-5 py-4">
        <h1 id="mobile-nav-title" class="text-sm font-semibold text-[#141414]">Navigasi DISKOMINFOSANTIK</h1>
        <button type="button" data-dialog-close aria-label="Tutup Menu" class="flex h-9 w-9 items-center justify-center rounded-lg hover:bg-[#f6f6f1]">
            <x-icon name="x" class="h-4.5 w-4.5" />
        </button>
    </div>
    <nav aria-label="Menu Mobile" class="max-h-[75dvh] overflow-y-auto p-4 space-y-4">
        <div class="space-y-1">
            <a href="{{ route('home') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium {{ $isHome ? 'bg-[#1b1b1b] text-white' : 'text-[#141414] hover:bg-[#f6f6f1]' }}">Beranda</a>
            <a href="{{ route('profil') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-[#141414] hover:bg-[#f6f6f1]">Profil, Visi & Misi</a>
            <a href="{{ route('struktur') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-[#141414] hover:bg-[#f6f6f1]">Struktur Organisasi & 5 Bidang</a>
        </div>
        <div class="border-t border-[#f0f0ed] pt-3 space-y-1">
            <div class="px-3.5 pb-1 font-mono-tech text-[10px] uppercase tracking-wider text-[#8d8d8d]">Layanan & Smart City</div>
            <a href="{{ route('katalog') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-[#141414] hover:bg-[#f6f6f1]">Katalog Layanan (8 Layanan + FAQ)</a>
            <a href="{{ route('pengajuan') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-[#141414] hover:bg-[#f6f6f1]">Help Desk — Pengajuan</a>
            <a href="{{ route('keluhan') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-[#141414] hover:bg-[#f6f6f1]">Help Desk — Keluhan</a>
            <a href="{{ route('cctv') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-[#141414] hover:bg-[#f6f6f1]">Smart City CCTV</a>
        </div>
        <div class="border-t border-[#f0f0ed] pt-3 space-y-1">
            <div class="px-3.5 pb-1 font-mono-tech text-[10px] uppercase tracking-wider text-[#8d8d8d]">Publikasi & Partisipasi</div>
            <a href="{{ route('berita') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-[#141414] hover:bg-[#f6f6f1]">Berita Daerah</a>
            <a href="{{ route('galeri') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-[#141414] hover:bg-[#f6f6f1]">Galeri Kegiatan</a>
            <a href="{{ route('unduhan') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-[#141414] hover:bg-[#f6f6f1]">Unduhan Dokumen Publik</a>
            <a href="{{ route('jajak') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-[#141414] hover:bg-[#f6f6f1]">Jajak Pendapat</a>
            <a href="{{ route('hubungi') }}" class="mt-2 block rounded-xl bg-[#1e1e1e] px-3.5 py-3 text-center text-sm font-medium text-white">Hubungi Kami</a>
        </div>
    </nav>
</dialog>
