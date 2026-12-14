<x-layouts.app title="Beranda" :hide-navbar="true">
    {{-- =====================================================================
         STAGE 1 & 2: ATMOSPHERIC EDITORIAL SCROLL STORY (DESIGN.md)
         ===================================================================== --}}
    <div id="floo-story-track" class="story-track mx-auto max-w-[1440px] px-2.5 pt-2.5 min-[380px]:px-3.5 min-[380px]:pt-3.5 sm:px-4 sm:pt-4">
        <div class="story-sticky flex flex-col gap-3 sm:gap-3.5">

            {{-- HERO SKY CONTAINER (Folds from full height to compact header on desktop scroll) --}}
            <section id="story-hero"
                     class="bento-hero relative flex min-h-[440px] w-full shrink-0 flex-col justify-between min-[380px]:min-h-[490px] sm:min-h-[580px] lg:min-h-0"
                     style="height: 100%;">
                {{-- Background Sky Scene --}}
                <div id="story-scene" class="absolute inset-0 origin-bottom will-change-transform">
                    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('/images/hero-sky.jpg');"></div>

                    {{-- Floating Workspace / Help Desk Live Preview Card (Sandwiched behind meadow foreground) --}}
                    <div id="story-crm"
                         class="floating-card absolute bottom-[8%] left-1/2 z-[2] hidden w-[min(92%,686px)] -translate-x-1/2 p-5 will-change-transform md:block lg:bottom-[5%]">
                        {{-- Top Bar --}}
                        <div class="flex items-center justify-between gap-4">
                            <div class="inline-flex items-center gap-2.5 rounded-full bg-white py-1.5 pl-2 pr-4 shadow-2xs">
                                <span class="flex h-6 w-6 items-center justify-center rounded-[7px] bg-[#0b0b0f] text-white">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M4 15c2.5-3 5.5-4.5 8-4.5s5.5 1.5 8 4.5" />
                                        <circle cx="12" cy="16.5" r="1.8" fill="currentColor" stroke="none" />
                                    </svg>
                                </span>
                                <div class="leading-tight">
                                    <div class="text-[10.5px] font-semibold text-[#141414]">Help Desk Katingan</div>
                                    <div class="text-[9px] text-[#8d8d8d]">layanan terpadu · SPBE</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5 text-[20px] tracking-[-0.03em] text-[#141414]">
                                <span class="text-[#a8a8a8]">Portal:</span>
                                <span>Katingan</span>
                                <span class="ml-1 inline-block h-2 w-2 rounded-full bg-[#7cc36a]" aria-hidden="true"></span>
                            </div>
                        </div>

                        {{-- Inner Dashboard Grid --}}
                        <div class="mt-4 grid grid-cols-12 gap-3">
                            {{-- KPI Cards --}}
                            <div class="col-span-5 space-y-2.5">
                                <div class="rounded-[12px] bg-[#fdfdfd] p-3">
                                    <div class="flex items-center justify-between text-[11px] text-[#9a9a9a]">
                                        <span>Tiket Help Desk</span>
                                        <span class="font-mono-tech">{{ $stats['tickets'] }}</span>
                                    </div>
                                    <div class="mt-3 grid grid-cols-3 gap-1">
                                        <div>
                                            <div class="text-[24px] leading-none tracking-[-0.04em] text-[#7d8954]">{{ $stats['services'] }}</div>
                                            <div class="mt-1 text-[8.5px] text-[#7d8954]">layanan</div>
                                        </div>
                                        <div>
                                            <div class="text-[24px] leading-none tracking-[-0.04em] text-[#141414]">{{ $stats['bidangs'] }}</div>
                                            <div class="mt-1 text-[8.5px] text-[#555]">bidang</div>
                                        </div>
                                        <div>
                                            <div class="text-[24px] leading-none tracking-[-0.04em] text-[#9b4a4a]">6</div>
                                            <div class="mt-1 text-[8.5px] text-[#9b4a4a]">CCTV</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="rounded-[12px] bg-[#fdfdfd] p-3">
                                    <div class="flex items-center justify-between text-[11px] text-[#9a9a9a]">
                                        <span>Berita & Arsip</span>
                                        <span>aktif</span>
                                    </div>
                                    <div class="mt-2.5 text-[28px] leading-none tracking-[-0.04em] text-[#7d8954]">
                                        {{ $stats['news'] }} <span class="text-[11px] tracking-normal text-[#8d8d8d]">publikasi</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Unit Strip --}}
                            <div class="col-span-1 flex flex-col items-center justify-start gap-2.5 rounded-[12px] bg-[#fdfdfd] py-3">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#1b1b1b] font-mono-tech text-[9px] text-white">TIK</span>
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#d97757] font-mono-tech text-[9px] text-white">HD</span>
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#627e4a] font-mono-tech text-[9px] text-white">PIP</span>
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#91ace9] font-mono-tech text-[9px] text-white">PKP</span>
                            </div>

                            {{-- Live Ticket Verification Feed --}}
                            <div class="col-span-6 flex flex-col gap-2 rounded-[12px] bg-[#fdfdfd] p-3">
                                <div class="rounded-[9px] bg-[#f4f4f4] px-3 py-2">
                                    <div class="flex items-center justify-between text-[10px]">
                                        <span class="font-semibold text-[#141414]">Kec. Katingan Hilir</span>
                                        <span class="font-mono-tech text-[8.5px] text-[#8d8d8d]">#KTG-PGJ-0247</span>
                                    </div>
                                    <p class="mt-1 text-[10px] text-[#262626]">
                                        <strong class="font-medium text-[#3b55f0]">@helpdesk</strong> pengajuan akun email resmi @katingankab.go.id.
                                    </p>
                                </div>

                                <div class="status-lookup-chip ml-auto inline-flex items-center gap-1.5 px-2.5 py-0.5 text-[9px]">
                                    <x-icon name="loader" class="spin-soft h-2.5 w-2.5 text-[#7f9a57]" />
                                    <span>Tim TIK memverifikasi berkas</span>
                                </div>

                                <div class="rounded-[9px] border border-[#f0f0ed] bg-white px-3 py-2 text-[10px] leading-snug text-[#4a4a4a]">
                                    <p class="font-medium text-[#141414]">Selesai diproses · SLA &lt; 2 hari kerja</p>
                                    <p class="mt-1">Akun aktif di mail.katingankab.go.id dan siap untuk aktivasi TTE BSrE.</p>
                                </div>
                            </div>
                        </div>

                        {{-- Animated Collaborator Cursor --}}
                        <div id="story-cursor" class="pointer-events-none absolute right-14 top-10 z-10 opacity-0" aria-hidden="true">
                            <svg class="h-4 w-4 drop-shadow-xs" viewBox="0 0 16 16">
                                <path d="M2 1.5l11.5 6.2-5.2 1.3-2.4 4.9z" fill="#d97757" stroke="#fff" stroke-width="1.2" stroke-linejoin="round" />
                            </svg>
                            <span class="ml-3 -mt-0.5 inline-flex h-[19px] items-center rounded-[6px] bg-[#d97757] px-2 text-[9.5px] font-medium text-white">
                                Tim Help Desk
                            </span>
                        </div>
                    </div>

                    {{-- Natural Parallax Sandwich Foreground Meadow --}}
                    <div class="hero-meadow-fg absolute inset-x-0 bottom-0 z-[3] h-[38%]"></div>
                </div>

                {{-- Floating Navigation Overlay --}}
                <x-navbar :overlay="true" />

                {{-- Initial Hero Center Content --}}
                <div class="relative z-[4] mx-auto flex w-full max-w-4xl flex-col items-center px-4 pt-[86px] pb-16 text-center min-[380px]:px-5 sm:px-6 sm:pt-32 lg:pt-36">
                    <div id="story-badge" class="inline-flex max-w-full items-center gap-1.5 rounded-[4px] bg-white/95 px-2.5 py-1 text-[10px] text-[#161616] shadow-2xs sm:h-[29px] sm:gap-2 sm:py-0 sm:text-[11px]">
                        <span class="hidden min-[360px]:inline">Portal Resmi</span>
                        <span class="flex h-3.5 w-3.5 shrink-0 items-center justify-center rounded-[2px] bg-[#d97757] text-[8px] font-bold text-white">K</span>
                        <span class="truncate font-mono-tech text-[9.5px] text-[#3d4450] sm:text-[10px]">DISKOMINFOSANTIK Kab. Katingan</span>
                    </div>

                    <h1 id="story-h1" tabindex="-1" class="font-editorial mt-4 break-words text-[30px] leading-[1.08] text-[#111111] min-[360px]:text-[36px] sm:mt-5 sm:text-[58px] sm:leading-[1.06] lg:text-[72px]">
                        <span class="block">Layanan digital terbuka</span>
                        <span class="block">untuk masyarakat Katingan.</span>
                        <span class="block">Cepat, aman, terpadu</span>
                    </h1>

                    <div id="story-cta" class="mt-5 flex w-full flex-col items-stretch justify-center gap-2 min-[360px]:w-auto min-[360px]:flex-row min-[360px]:items-center sm:mt-7 sm:gap-3">
                        <a href="{{ route('pengajuan') }}" class="btn-obsidian inline-flex h-11 items-center justify-center gap-2 px-5 text-[13px] font-medium sm:h-[54px] sm:px-7 sm:text-[14px]">
                            <span>Ajukan Layanan</span>
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                        <a href="{{ route('katalog') }}" class="btn-white-crisp inline-flex h-11 items-center justify-center px-5 text-[13px] font-medium sm:h-[54px] sm:px-6 sm:text-[13.5px]">
                            Katalog Layanan
                        </a>
                    </div>

                    {{-- Compact Mobile Live Status Strip (replaces hidden desktop CRM mockup) --}}
                    <div class="glass-card mt-6 grid w-full max-w-sm grid-cols-3 divide-x divide-[#e5e8e5]/80 px-2 py-2.5 text-center md:hidden">
                        <div class="px-1.5">
                            <div class="text-[16px] font-semibold leading-none text-[#627e4a]">{{ $stats['services'] }}</div>
                            <div class="mt-1 font-mono-tech text-[9px] text-[#4a4a4a]">Layanan</div>
                        </div>
                        <div class="px-1.5">
                            <div class="text-[16px] font-semibold leading-none text-[#141414]">{{ $stats['tickets'] }}</div>
                            <div class="mt-1 font-mono-tech text-[9px] text-[#4a4a4a]">Tiket</div>
                        </div>
                        <div class="px-1.5">
                            <div class="text-[16px] font-semibold leading-none text-[#627e4a]">5/6</div>
                            <div class="mt-1 font-mono-tech text-[9px] text-[#4a4a4a]">CCTV Live</div>
                        </div>
                    </div>
                </div>

                {{-- Scroll Indicator Hint (Desktop) --}}
                <div id="story-hint" class="pointer-events-none absolute bottom-6 left-1/2 z-[5] hidden h-[34px] w-[22px] -translate-x-1/2 rounded-[12px] border-2 border-white/90 lg:block" aria-hidden="true">
                    <span class="scroll-hint-dot absolute left-1/2 top-[7px] -ml-[1.5px] h-[7px] w-[3px] rounded-full bg-white"></span>
                </div>

                {{-- Folded Header Headline (Arrives when Hero folds on desktop scroll) --}}
                <h2 id="story-h2"
                    class="font-editorial pointer-events-none absolute inset-x-0 bottom-8 z-[4] hidden px-6 text-center text-[44px] leading-[1.03] text-[#121212] opacity-0 lg:block">
                    <span class="block">Satu pintu layanan digital</span>
                    <span class="block">Pemerintah Kabupaten Katingan.</span>
                </h2>
            </section>

            {{-- =================================================================
                 LOWER 2-COLUMN BENTO STORY (Layanan, Help Desk, Smart City, Publikasi)
                 ================================================================= --}}
            <div id="story-bento" class="grid flex-1 gap-3.5 lg:grid-cols-2 lg:opacity-0">
                {{-- LEFT PANEL: 4 Tabs with Olive Progress Bar + Editorial Copy --}}
                <section class="bento-panel flex flex-col justify-between overflow-hidden" aria-label="Pilar Layanan DISKOMINFOSANTIK">
                    {{-- 4-Tab Bar --}}
                    <div role="tablist" aria-label="Kategori Pilar Layanan" class="grid grid-cols-2 border-b border-[#ececec] sm:grid-cols-4">
                        @php
                            $chapters = [
                                ['title' => 'Layanan', 'sub' => '8 layanan TIK gratis'],
                                ['title' => 'Help Desk', 'sub' => 'Pengajuan & keluhan'],
                                ['title' => 'Smart City', 'sub' => 'CCTV & Pandu'],
                                ['title' => 'Publikasi', 'sub' => 'Berita & arsip'],
                            ];
                        @endphp
                        @foreach ($chapters as $idx => $ch)
                            <button type="button"
                                    role="tab"
                                    data-story-tab="{{ $idx }}"
                                    aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                                    class="relative px-3 py-3 text-left transition-colors hover:bg-[#f3f3ef]/60 min-[380px]:px-4 sm:px-5 sm:py-5 {{ $idx === 0 ? 'text-[#1a1a1a]' : 'text-[#8d8d8d]' }}">
                                <span class="block text-[12px] font-medium sm:text-[12.5px]">{{ $ch['title'] }}</span>
                                <span class="mt-0.5 block text-[10px] leading-tight text-[#8d8d8d] sm:mt-1 sm:text-[10.5px]">{{ $ch['sub'] }}</span>
                                <span class="absolute inset-x-0 bottom-0 h-[2px] overflow-hidden bg-transparent">
                                    <span data-story-bar="{{ $idx }}" class="block h-full bg-[#627e4a]" style="width: {{ $idx === 0 ? '100%' : '0%' }};"></span>
                                </span>
                            </button>
                        @endforeach
                    </div>

                    {{-- Chapter Copy Blocks --}}
                    <div class="flex flex-1 flex-col justify-end p-5 min-[380px]:p-6 sm:p-10">
                        {{-- Copy 0: Layanan --}}
                        <div data-story-copy="0" class="flex flex-col items-start">
                            <h3 class="font-editorial text-[30px] leading-[1.05] text-[#111] min-[360px]:text-[34px] sm:text-[50px]">Katalog Layanan</h3>
                            <p class="mt-3.5 max-w-md text-[13.5px] leading-relaxed text-[#3c3c3c] sm:mt-5 sm:text-[14.5px]">
                                Delapan layanan TIK dan SPBE gratis bagi perangkat daerah maupun desa: jaringan intranet, subdomain, hosting, email resmi, hingga pengembangan aplikasi.
                            </p>
                            <a href="{{ route('katalog') }}" class="btn-obsidian mt-5 inline-flex h-11 w-full items-center justify-center gap-2 px-5 text-[13px] font-medium min-[360px]:w-auto sm:mt-7 sm:h-[54px] sm:px-7 sm:text-[14px]">
                                <span>Buka Katalog Layanan</span>
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        </div>

                        {{-- Copy 1: Help Desk --}}
                        <div data-story-copy="1" class="hidden flex-col items-start">
                            <h3 class="font-editorial text-[30px] leading-[1.05] text-[#111] min-[360px]:text-[34px] sm:text-[50px]">Help Desk Terpadu</h3>
                            <p class="mt-3.5 max-w-md text-[13.5px] leading-relaxed text-[#3c3c3c] sm:mt-5 sm:text-[14.5px]">
                                Ajukan 11 kategori permohonan atau laporkan gangguan TIK dalam satu alur transparan. Setiap pengajuan mendapat nomor tiket untuk dilacak secara langsung.
                            </p>
                            <div class="mt-5 flex w-full flex-col gap-2 min-[360px]:w-auto min-[360px]:flex-row sm:mt-7 sm:gap-2.5">
                                <a href="{{ route('pengajuan') }}" class="btn-obsidian inline-flex h-11 items-center justify-center gap-2 px-5 text-[13px] font-medium sm:h-[54px] sm:px-7 sm:text-[14px]">
                                    <span>Ajukan Permohonan</span>
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </a>
                                <a href="{{ route('keluhan') }}" class="btn-white-crisp inline-flex h-11 items-center justify-center border border-[#ececec] px-5 text-[13px] font-medium sm:h-[54px] sm:text-[13.5px]">
                                    Lapor Gangguan
                                </a>
                            </div>
                        </div>

                        {{-- Copy 2: Smart City --}}
                        <div data-story-copy="2" class="hidden flex-col items-start">
                            <h3 class="font-editorial text-[30px] leading-[1.05] text-[#111] min-[360px]:text-[34px] sm:text-[50px]">Smart City Katingan</h3>
                            <p class="mt-3.5 max-w-md text-[13.5px] leading-relaxed text-[#3c3c3c] sm:mt-5 sm:text-[14.5px]">
                                Pantau kondisi lalu lintas dan ruang publik Kota Kasongan melalui peta Smart City CCTV interaktif serta akses cepat layanan lewat aplikasi mobile Pandu.
                            </p>
                            <div class="mt-5 flex w-full flex-col gap-2 min-[360px]:w-auto min-[360px]:flex-row sm:mt-7 sm:gap-2.5">
                                <a href="{{ route('cctv') }}" class="btn-obsidian inline-flex h-11 items-center justify-center gap-2 px-5 text-[13px] font-medium sm:h-[54px] sm:px-7 sm:text-[14px]">
                                    <span>Pantau CCTV Kasongan</span>
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </a>
                                <a href="{{ $agency['pandu_apk_url'] }}" target="_blank" rel="noopener noreferrer" class="btn-white-crisp inline-flex h-11 items-center justify-center gap-1.5 border border-[#ececec] px-5 text-[13px] font-medium sm:h-[54px] sm:text-[13.5px]">
                                    <x-icon name="download" class="h-4 w-4 text-[#627e4a]" />
                                    <span>Unduh Pandu</span>
                                </a>
                            </div>
                        </div>

                        {{-- Copy 3: Publikasi --}}
                        <div data-story-copy="3" class="hidden flex-col items-start">
                            <h3 class="font-editorial text-[30px] leading-[1.05] text-[#111] min-[360px]:text-[34px] sm:text-[50px]">Keterbukaan Publik</h3>
                            <p class="mt-3.5 max-w-md text-[13.5px] leading-relaxed text-[#3c3c3c] sm:mt-5 sm:text-[14.5px]">
                                Akses berita kegiatan terbaru, dokumentasi galeri, serta arsip dokumen publik seperti RKA, LRA, RENSTRA, SOP layanan, dan buku panduan website desa.
                            </p>
                            <div class="mt-5 flex w-full flex-col gap-2 min-[360px]:w-auto min-[360px]:flex-row sm:mt-7 sm:gap-2.5">
                                <a href="{{ route('unduhan') }}" class="btn-obsidian inline-flex h-11 items-center justify-center gap-2 px-5 text-[13px] font-medium sm:h-[54px] sm:px-7 sm:text-[14px]">
                                    <span>Arsip Dokumen</span>
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </a>
                                <a href="{{ route('berita') }}" class="btn-white-crisp inline-flex h-11 items-center justify-center border border-[#ececec] px-5 text-[13px] font-medium sm:h-[54px] sm:text-[13.5px]">
                                    Baca Berita
                                </a>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- RIGHT VISUAL CARD: Mossy Stone Nature Backdrop + Frosted Glass / Integration Grid --}}
                <section class="bento-pic relative flex min-h-[340px] items-start justify-center px-3.5 pt-5 pb-16 min-[380px]:px-5 sm:min-h-[440px] sm:px-10 sm:pt-10 sm:pb-24" aria-label="Pratinjau Layanan">
                    <div id="story-rock" class="absolute inset-0 origin-bottom bg-cover bg-center will-change-transform" style="background-image: url('/images/bento-nature.jpg');"></div>

                    {{-- Visual 0: Frosted Glass Ticket Card (Agents-inspired) --}}
                    <div data-story-visual="0" class="relative z-[2] flex w-full max-w-[375px] flex-col">
                        <div class="glass-card p-3.5 sm:p-5">
                            <div class="inline-flex items-center gap-1 rounded-[9px] bg-[#f9f9f9] p-1 shadow-2xs sm:gap-1.5 sm:p-1.5">
                                <span class="flex h-6 w-6 items-center justify-center rounded-[6px] bg-[#1b1b1b] text-white sm:h-7 sm:w-7"><x-icon name="mail" class="h-3.5 w-3.5" /></span>
                                <span class="flex h-6 w-6 items-center justify-center rounded-[6px] text-[#161616] sm:h-7 sm:w-7"><x-icon name="globe" class="h-3.5 w-3.5" /></span>
                                <span class="flex h-6 w-6 items-center justify-center rounded-[6px] text-[#161616] sm:h-7 sm:w-7"><x-icon name="wifi" class="h-3.5 w-3.5" /></span>
                                <span class="flex h-6 w-6 items-center justify-center rounded-[6px] text-[#161616] sm:h-7 sm:w-7"><x-icon name="shield" class="h-3.5 w-3.5" /></span>
                                <span class="flex h-6 w-6 items-center justify-center rounded-[6px] text-[#161616] sm:h-7 sm:w-7"><x-icon name="code" class="h-3.5 w-3.5" /></span>
                            </div>

                            <div class="mt-3.5 flex items-start gap-2 sm:mt-4 sm:gap-2.5">
                                <div class="relative flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#1b1b1b] font-mono-tech text-[9px] text-white ring-2 ring-white sm:h-8 sm:w-8 sm:text-[10px]">
                                    OPD
                                    <span class="absolute -right-0.5 top-0 h-2 w-2 rounded-full bg-[#7cc36a] ring-2 ring-white"></span>
                                </div>
                                <div class="min-w-0 flex-1 rounded-[9px] bg-white px-2.5 py-2 shadow-2xs sm:px-3 sm:py-2.5">
                                    <div class="flex items-center justify-between gap-1 text-[10px] sm:text-[10.5px]">
                                        <span class="truncate font-semibold text-[#141414]">Desa Tumbang Liting</span>
                                        <span class="shrink-0 font-mono-tech text-[8.5px] text-[#9a9a9a] sm:text-[9px]">#subdomain</span>
                                    </div>
                                    <p class="mt-1 text-[10.5px] text-[#262626] sm:text-[11px]">
                                        <strong class="font-medium text-[#3b55f0]">@diskominfo</strong> mohon aktivasi subdomain &amp; SSL website desa.
                                    </p>
                                </div>
                            </div>

                            <div class="status-lookup-chip ml-auto mt-2 inline-flex items-center gap-1.5 px-2.5 py-1 text-[9px] sm:mt-2.5 sm:text-[9.5px]">
                                <x-icon name="loader" class="spin-soft h-3 w-3 text-[#7f9a57]" />
                                <span>Memeriksa SOP &amp; DNS</span>
                            </div>

                            <div class="mt-2 rounded-[9px] bg-white px-3 py-2 text-[10.5px] leading-relaxed text-[#4a4a4a] shadow-2xs min-[380px]:ml-8 sm:ml-10 sm:mt-2.5 sm:px-3.5 sm:py-2.5 sm:text-[11px]">
                                <p class="font-medium text-[#141414]">Terverifikasi · Gratis (Rp 0)</p>
                                <p class="mt-1">Subdomain dan SSL HTTPS aktif dalam 1–3 hari kerja sesuai SOP resmi.</p>
                            </div>
                        </div>
                    </div>

                    {{-- Visual 1: 2x3 Help Desk Categories + Ecosystem Hub (Integrations-inspired) --}}
                    <div data-story-visual="1" class="relative z-[2] hidden w-full max-w-[430px] flex-col items-center">
                        <div class="grid w-full grid-cols-1 gap-1.5 min-[360px]:grid-cols-2">
                            @php
                                $topCats = [
                                    ['icon' => 'mail', 'name' => 'Email Resmi', 'meta' => '105 tiket'],
                                    ['icon' => 'video', 'name' => 'Zoom Meeting', 'meta' => '58 tiket'],
                                    ['icon' => 'wifi', 'name' => 'Jaringan / Net', 'meta' => '32 tiket'],
                                    ['icon' => 'shield', 'name' => 'TTE BSrE', 'meta' => '17 tiket'],
                                    ['icon' => 'code', 'name' => 'Aplikasi OPD', 'meta' => '11 tiket'],
                                    ['icon' => 'globe', 'name' => 'Hosting & DNS', 'meta' => '13 tiket'],
                                ];
                            @endphp
                            @foreach ($topCats as $tile)
                                <div class="flex h-[58px] items-center gap-2.5 rounded-[7px] bg-white/93 px-2.5 shadow-2xs sm:h-[68px] sm:gap-3 sm:px-3">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-[7px] bg-[#e7f0fc] text-[#6d8fd8] sm:h-10 sm:w-10 sm:rounded-[8px]">
                                        <x-icon :name="$tile['icon']" class="h-4 w-4 sm:h-4.5 sm:w-4.5" />
                                    </span>
                                    <div class="min-w-0 leading-tight">
                                        <div class="truncate text-[12px] font-medium tracking-[-0.02em] text-[#141414] sm:text-[13px]">{{ $tile['name'] }}</div>
                                        <div class="mt-0.5 text-[10.5px] text-[#8d8d8d] sm:text-[11.5px]">{{ $tile['meta'] }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="connector-wire h-8"></div>
                        <div class="ai-hub-gradient">
                            <div class="flex items-center gap-3 rounded-[9px] bg-white px-4 py-2.5 text-[11.5px] font-medium text-[#151515]">
                                <span class="text-[#d97757]">SPBE</span>
                                <span class="text-[#d4d4d4]">·</span>
                                <span>PPID</span>
                                <span class="text-[#d4d4d4]">·</span>
                                <span>LAPOR!</span>
                            </div>
                        </div>
                    </div>

                    {{-- Visual 2: Smart City CCTV + Pandu Glass Card --}}
                    <div data-story-visual="2" class="relative z-[2] hidden w-full max-w-[390px] flex-col">
                        <div class="glass-card p-5">
                            <div class="flex items-center justify-between">
                                <span class="font-mono-tech text-[10.5px] text-[#3d4450]">SMART CITY · KASONGAN</span>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-2.5 py-0.5 text-[10px] font-medium text-[#5b7338]">
                                    <span class="h-2 w-2 rounded-full bg-[#7cc36a]"></span>
                                    5/6 Kamera Online
                                </span>
                            </div>
                            <img src="/images/katingan-bridge.jpg" alt="Pratinjau CCTV Jembatan Katingan" class="mt-3 h-36 w-full rounded-[14px] object-cover">
                            <div class="mt-3 flex items-center justify-between rounded-[11px] bg-white px-3.5 py-2.5">
                                <div>
                                    <div class="text-[12.5px] font-medium text-[#141414]">Jembatan Katingan</div>
                                    <div class="font-mono-tech text-[10px] text-[#8d8d8d]">1080p · Katingan Hilir</div>
                                </div>
                                <a href="{{ route('cctv') }}" class="rounded-lg bg-[#1e1e1e] px-3 py-1.5 text-[11px] font-medium text-white">Buka Peta</a>
                            </div>
                        </div>
                    </div>

                    {{-- Visual 3: Public Documents & Transparency Card --}}
                    <div data-story-visual="3" class="relative z-[2] hidden w-full max-w-[390px] flex-col">
                        <div class="glass-card p-5">
                            <div class="flex items-center justify-between">
                                <span class="font-mono-tech text-[10.5px] text-[#3d4450]">ARSIP PUBLIK TERBUKA</span>
                                <span class="font-mono-tech text-[10px] text-[#627e4a]">{{ $stats['downloads'] }} berkas</span>
                            </div>
                            <div class="mt-3 space-y-2">
                                @foreach ($downloads->take(3) as $doc)
                                    <a href="{{ route('unduhan.file', $doc->id) }}" class="flex items-center justify-between gap-3 rounded-[11px] bg-white px-3 py-2.5 transition-colors hover:bg-[#f6f6f1]">
                                        <div class="min-w-0">
                                            <div class="truncate text-[12px] font-medium text-[#141414]">{{ $doc->title }}</div>
                                            <div class="font-mono-tech text-[10px] text-[#8d8d8d]">{{ $doc->category }} · {{ $doc->download_count }}× diunduh</div>
                                        </div>
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#e7f0fc] text-[#6d8fd8]">
                                            <x-icon name="download" class="h-3.5 w-3.5" />
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Natural Parallax Sandwich Foreground Mossy Stone --}}
                    <div class="bento-stone-fg absolute inset-x-0 bottom-0 z-[3] h-[34%]"></div>
                </section>
            </div>
        </div>
    </div>

    {{-- =====================================================================
         BELOW-FOLD EDITORIAL BENTO SECTIONS
         ===================================================================== --}}
    <div class="mx-auto mt-6 max-w-[1440px] space-y-3.5 px-2.5 min-[380px]:px-3.5 sm:mt-10 sm:space-y-4 sm:px-4">

        {{-- SECTION A: VIDEO PROFIL + ANGKA KINERJA + APLIKASI PANDU --}}
        <div class="grid gap-3.5 sm:gap-4 lg:grid-cols-12">
            {{-- Video Profil Bento --}}
            <section class="bento-panel flex flex-col justify-between p-5 min-[380px]:p-6 sm:p-10 lg:col-span-7">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="font-mono-tech text-[10.5px] uppercase tracking-wider text-[#627e4a] sm:text-[11px]">Video Profil Instansi</span>
                    <a href="{{ route('profil') }}" class="inline-flex items-center gap-1 text-[12px] font-medium text-[#3c3c3c] hover:text-[#111] sm:text-[12.5px]">
                        <span>Visi, Misi &amp; Tupoksi</span>
                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>
                </div>

                <h2 class="font-editorial mt-3.5 text-[23px] leading-[1.1] text-[#111] min-[360px]:text-[28px] sm:mt-4 sm:text-[42px]">
                    Mengenal DISKOMINFOSANTIK Kabupaten Katingan
                </h2>
                <p class="mt-2.5 max-w-xl text-[13.5px] leading-relaxed text-[#4a4a4a] sm:mt-3 sm:text-[14px]">
                    Mendorong transformasi digital, pengelolaan keamanan informasi, statistik sektoral, dan keterbukaan informasi publik yang transparan bagi masyarakat Katingan.
                </p>

                <button type="button"
                        data-dialog-open="video-profil-dialog"
                        class="group relative mt-5 block w-full overflow-hidden rounded-[16px] text-left sm:mt-6 sm:rounded-[22px]">
                    <img src="/images/katingan-office.jpg" alt="Kantor DISKOMINFOSANTIK Kabupaten Katingan" class="h-48 w-full object-cover transition-transform duration-500 group-hover:scale-[1.02] min-[380px]:h-56 sm:h-72">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-black/10 to-transparent"></div>
                    <div class="absolute bottom-3.5 left-3.5 right-3.5 flex items-center justify-between gap-3 sm:bottom-5 sm:left-5 sm:right-5 sm:gap-4">
                        <div class="min-w-0 text-white">
                            <div class="font-mono-tech text-[9.5px] opacity-85 sm:text-[10.5px]">YOUTUBE · PROFIL RESMI</div>
                            <div class="mt-0.5 truncate text-[13.5px] font-medium sm:text-[15px]">Putar Video Profil</div>
                        </div>
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-[#141414] shadow-md transition-transform group-hover:scale-105 sm:h-12 sm:w-12">
                            <x-icon name="play" class="ml-0.5 h-4 w-4 sm:h-5 sm:w-5" />
                        </span>
                    </div>
                </button>
            </section>

            {{-- Right Column: Key Metrics + Aplikasi Pandu --}}
            <div class="flex flex-col gap-3.5 sm:gap-4 lg:col-span-5">
                <section class="bento-panel p-5 min-[380px]:p-6 sm:p-8">
                    <span class="font-mono-tech text-[10.5px] uppercase tracking-wider text-[#627e4a] sm:text-[11px]">Data &amp; Informasi</span>
                    <h2 class="font-editorial mt-1.5 text-[28px] leading-none text-[#111] sm:text-[32px]">Dalam Angka</h2>
                    <div class="mt-5 grid grid-cols-2 gap-2.5 sm:mt-6 sm:gap-3">
                        <div class="rounded-2xl border border-[#f0f0ed] bg-white p-3.5 sm:p-4">
                            <div class="text-[26px] leading-none tracking-[-0.04em] text-[#7d8954] sm:text-[32px]">{{ $stats['services'] }}</div>
                            <div class="mt-1.5 text-[11.5px] leading-snug text-[#6e6e6e] sm:text-[12px]">Layanan TIK Gratis</div>
                        </div>
                        <div class="rounded-2xl border border-[#f0f0ed] bg-white p-3.5 sm:p-4">
                            <div class="text-[26px] leading-none tracking-[-0.04em] text-[#141414] sm:text-[32px]">{{ $stats['tickets'] }}</div>
                            <div class="mt-1.5 text-[11.5px] leading-snug text-[#6e6e6e] sm:text-[12px]">Tiket Terproses</div>
                        </div>
                        <div class="rounded-2xl border border-[#f0f0ed] bg-white p-3.5 sm:p-4">
                            <div class="text-[26px] leading-none tracking-[-0.04em] text-[#141414] sm:text-[32px]">{{ $stats['bidangs'] }}</div>
                            <div class="mt-1.5 text-[11.5px] leading-snug text-[#6e6e6e] sm:text-[12px]">Bidang &amp; Sekretariat</div>
                        </div>
                        <div class="rounded-2xl border border-[#f0f0ed] bg-white p-3.5 sm:p-4">
                            <div class="text-[26px] leading-none tracking-[-0.04em] text-[#7d8954] sm:text-[32px]">{{ $stats['news'] }}</div>
                            <div class="mt-1.5 text-[11.5px] leading-snug text-[#6e6e6e] sm:text-[12px]">Berita Dipublikasi</div>
                        </div>
                    </div>
                </section>

                <section class="bento-panel flex flex-1 flex-col justify-between p-5 min-[380px]:p-6 sm:p-8">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <span class="font-mono-tech text-[10.5px] uppercase tracking-wider text-[#627e4a] sm:text-[11px]">Aplikasi Mobile</span>
                            <h2 class="font-editorial mt-1.5 text-[26px] leading-none text-[#111] sm:text-[30px]">Aplikasi Pandu</h2>
                            <p class="mt-2 text-[13px] leading-relaxed text-[#4a4a4a] sm:mt-2.5 sm:text-[13.5px]">
                                Akses layanan DISKOMINFOSANTIK Kabupaten Katingan langsung dari ponsel Android Anda — lebih cepat dan praktis.
                            </p>
                        </div>
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#e7f0fc] text-[#6d8fd8] sm:h-11 sm:w-11">
                            <x-icon name="smartphone" class="h-5 w-5" />
                        </span>
                    </div>
                    <div class="mt-4 flex flex-wrap items-center gap-2.5 sm:mt-5 sm:gap-3">
                        <a href="{{ $agency['pandu_apk_url'] }}" target="_blank" rel="noopener noreferrer"
                           class="btn-obsidian inline-flex h-11 w-full items-center justify-center gap-2 px-5 text-[13px] font-medium min-[360px]:w-auto">
                            <x-icon name="download" class="h-4 w-4" />
                            <span>Unduh Pandu v1.2 (APK)</span>
                        </a>
                        <span class="font-mono-tech text-[11px] text-[#8d8d8d]">Android · Gratis</span>
                    </div>
                </section>
            </div>
        </div>

        {{-- SECTION B: BERITA TERBARU + AGENDA KEGIATAN --}}
        <div class="grid gap-3.5 sm:gap-4 lg:grid-cols-12">
            <section class="bento-panel p-5 min-[380px]:p-6 sm:p-10 lg:col-span-8">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <span class="font-mono-tech text-[10.5px] uppercase tracking-wider text-[#627e4a] sm:text-[11px]">Publikasi</span>
                        <h2 class="font-editorial mt-1.5 text-[30px] leading-none text-[#111] sm:text-[42px]">Berita Terbaru</h2>
                    </div>
                    <a href="{{ route('berita') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-[#e7e7e3] bg-white px-3.5 py-2 text-[12px] font-medium text-[#141414] hover:bg-[#f6f6f1] sm:px-4 sm:text-[12.5px]">
                        <span>Semua Berita</span>
                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>
                </div>

                <div class="mt-5 grid gap-4 sm:mt-7 sm:grid-cols-2 sm:gap-5">
                    @foreach ($news as $item)
                        <article class="group flex flex-col overflow-hidden rounded-[18px] border border-[#f0f0ed] bg-white transition-shadow hover:shadow-[0_16px_36px_-26px_rgba(20,30,40,0.28)] sm:rounded-[20px]">
                            <a href="{{ route('berita.detail', $item['id']) }}" class="block overflow-hidden">
                                <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="h-40 w-full object-cover transition-transform duration-500 group-hover:scale-[1.03] sm:h-44">
                            </a>
                            <div class="flex flex-1 flex-col p-4 sm:p-5">
                                <div class="flex items-center justify-between gap-2 font-mono-tech text-[10px] text-[#8d8d8d] sm:text-[10.5px]">
                                    <span class="truncate text-[#627e4a]">{{ $item['category'] }}</span>
                                    <span class="shrink-0">{{ \Carbon\Carbon::parse($item['date'])->translatedFormat('d M Y') }}</span>
                                </div>
                                <h3 class="mt-2 text-[15px] font-medium leading-snug tracking-[-0.015em] text-[#141414] sm:mt-2.5 sm:text-[15.5px]">
                                    <a href="{{ route('berita.detail', $item['id']) }}" class="hover:text-[#627e4a]">{{ $item['title'] }}</a>
                                </h3>
                                <p class="mt-2 line-clamp-2 text-[13px] leading-relaxed text-[#5c5c5c]">{{ $item['excerpt'] }}</p>
                                <div class="mt-auto pt-3.5 sm:pt-4">
                                    <a href="{{ route('berita.detail', $item['id']) }}" class="inline-flex items-center gap-1 text-[12.5px] font-medium text-[#141414] hover:text-[#627e4a]">
                                        <span>Baca Selengkapnya</span>
                                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            {{-- Agenda & Quick Participation Sidebar --}}
            <div class="flex flex-col gap-3.5 sm:gap-4 lg:col-span-4">
                <section class="bento-panel flex-1 p-5 min-[380px]:p-6 sm:p-8">
                    <span class="font-mono-tech text-[10.5px] uppercase tracking-wider text-[#627e4a] sm:text-[11px]">Jadwal Kegiatan</span>
                    <h2 class="font-editorial mt-1.5 text-[28px] leading-none text-[#111] sm:text-[32px]">Agenda Mendatang</h2>

                    <div class="mt-5 space-y-3 sm:mt-6">
                        @forelse ($agendas as $agenda)
                            <div class="rounded-2xl border border-[#f0f0ed] bg-white p-4">
                                <div class="flex items-center justify-between font-mono-tech text-[10.5px] text-[#627e4a]">
                                    <span>{{ $agenda['date'] }}</span>
                                    <span>{{ $agenda['time'] }}</span>
                                </div>
                                <h3 class="mt-2 text-[14px] font-medium leading-snug text-[#141414]">{{ $agenda['title'] }}</h3>
                                <p class="mt-1.5 flex items-center gap-1.5 text-[12px] text-[#6e6e6e]">
                                    <x-icon name="map-pin" class="h-3.5 w-3.5 shrink-0 text-[#8d8d8d]" />
                                    <span>{{ $agenda['location'] }}</span>
                                </p>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-[#dcdcd6] bg-white p-6 text-center text-[13px] text-[#6e6e6e]">
                                Belum ada agenda terjadwal saat ini.
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-5 border-t border-[#ececec] pt-5">
                        <div class="font-mono-tech text-[10.5px] uppercase tracking-wider text-[#8d8d8d]">Ekosistem Portal</div>
                        <div class="mt-3 grid grid-cols-1 gap-2 min-[360px]:grid-cols-2">
                            @foreach ($agency['ecosystem'] as $eco)
                                <a href="{{ $eco['url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="flex items-center justify-between gap-2 rounded-xl border border-[#f0f0ed] bg-white px-3 py-2 text-[12px] font-medium text-[#262626] transition-colors hover:border-[#627e4a] hover:text-[#111]">
                                    <span class="truncate">{{ $eco['name'] }}</span>
                                    <x-icon name="arrow-up-right" class="h-3 w-3 shrink-0 text-[#8d8d8d]" />
                                </a>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section class="bento-panel p-5 min-[380px]:p-6 sm:p-8">
                    <span class="font-mono-tech text-[10.5px] uppercase tracking-wider text-[#627e4a] sm:text-[11px]">Partisipasi Warga</span>
                    <h2 class="font-editorial mt-1.5 text-[26px] leading-tight text-[#111] sm:text-[28px]">Jajak Pendapat Layanan</h2>
                    <p class="mt-2 text-[13px] leading-relaxed text-[#4a4a4a] sm:text-[13.5px]">
                        Bantu kami meningkatkan kualitas portal dan layanan digital Kabupaten Katingan melalui survei singkat 1 klik.
                    </p>
                    <a href="{{ route('jajak') }}" class="btn-obsidian mt-4 inline-flex h-11 w-full items-center justify-center gap-2 px-5 text-[13px] font-medium min-[360px]:w-auto sm:mt-5">
                        <span>Isi Survei Sekarang</span>
                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>
                </section>
            </div>
        </div>

        {{-- SECTION C: GALERI KEGIATAN & DOKUMEN PUBLIK TERBARU --}}
        <div class="grid gap-3.5 sm:gap-4 lg:grid-cols-12">
            <section class="bento-panel p-5 min-[380px]:p-6 sm:p-10 lg:col-span-6">
                <div class="flex items-end justify-between gap-3">
                    <div>
                        <span class="font-mono-tech text-[10.5px] uppercase tracking-wider text-[#627e4a] sm:text-[11px]">Galeri Foto</span>
                        <h2 class="font-editorial mt-1.5 text-[28px] leading-none text-[#111] sm:text-[34px]">Kegiatan Terbaru</h2>
                    </div>
                    <a href="{{ route('galeri') }}" class="shrink-0 text-[12px] font-medium text-[#3c3c3c] hover:text-[#111] sm:text-[12.5px]">Semua →</a>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-2.5 sm:mt-6 sm:grid-cols-3 sm:gap-3">
                    @foreach ($gallery as $idx => $photo)
                        <button type="button"
                                data-gallery-index="{{ $idx }}"
                                data-gallery-img="{{ $photo['image'] }}"
                                data-gallery-title="{{ $photo['title'] }}"
                                data-gallery-category="{{ $photo['category'] }}"
                                data-gallery-date="{{ $photo['date'] }}"
                                class="group relative overflow-hidden rounded-[14px] text-left sm:rounded-[16px]">
                            <img src="{{ $photo['image'] }}" alt="{{ $photo['title'] }}" class="h-24 w-full object-cover transition-transform duration-500 group-hover:scale-105 min-[380px]:h-28 sm:h-32">
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/65 to-transparent p-2 opacity-0 transition-opacity group-hover:opacity-100">
                                <span class="line-clamp-2 text-[10.5px] leading-tight text-white">{{ $photo['title'] }}</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </section>

            <section class="bento-panel flex flex-col justify-between p-5 min-[380px]:p-6 sm:p-10 lg:col-span-6">
                <div>
                    <div class="flex items-end justify-between gap-3">
                        <div>
                            <span class="font-mono-tech text-[10.5px] uppercase tracking-wider text-[#627e4a] sm:text-[11px]">Dokumen &amp; Berkas</span>
                            <h2 class="font-editorial mt-1.5 text-[28px] leading-none text-[#111] sm:text-[34px]">Unduhan Publik</h2>
                        </div>
                        <a href="{{ route('unduhan') }}" class="shrink-0 text-[12px] font-medium text-[#3c3c3c] hover:text-[#111] sm:text-[12.5px]">Semua →</a>
                    </div>

                    <div class="mt-5 divide-y divide-[#ececec] rounded-2xl border border-[#f0f0ed] bg-white px-3.5 sm:mt-6 sm:px-4">
                        @foreach ($downloads as $doc)
                            <div class="flex items-center justify-between gap-3 py-3 sm:gap-4 sm:py-3.5">
                                <div class="min-w-0">
                                    <div class="truncate text-[13px] font-medium text-[#141414] sm:text-[13.5px]">{{ $doc->title }}</div>
                                    <div class="mt-0.5 flex flex-wrap items-center gap-x-1.5 gap-y-0.5 font-mono-tech text-[10px] text-[#8d8d8d] sm:text-[10.5px]">
                                        <span class="text-[#627e4a]">{{ $doc->category }}</span>
                                        <span>·</span>
                                        <span>{{ $doc->download_count }}×</span>
                                    </div>
                                </div>
                                <a href="{{ route('unduhan.file', $doc->id) }}"
                                   class="inline-flex h-8 shrink-0 items-center gap-1 rounded-lg bg-[#f6f6f1] px-2.5 text-[11.5px] font-medium text-[#141414] transition-colors hover:bg-[#1e1e1e] hover:text-white sm:h-9 sm:gap-1.5 sm:px-3 sm:text-[12px]">
                                    <x-icon name="download" class="h-3.5 w-3.5" />
                                    <span>PDF</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>

        {{-- SECTION D: PIMPINAN & 5 BIDANG ORGANISASI --}}
        <section class="bento-panel p-5 min-[380px]:p-6 sm:p-10">
            <div class="grid gap-6 sm:gap-8 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-5">
                    <span class="font-mono-tech text-[10.5px] uppercase tracking-wider text-[#627e4a] sm:text-[11px]">Organisasi</span>
                    <h2 class="font-editorial mt-2 text-[22px] leading-[1.1] text-[#111] min-[360px]:text-[28px] sm:text-[42px]">
                        Struktur Organisasi DISKOMINFOSANTIK
                    </h2>
                    <p class="mt-2.5 text-[13.5px] leading-relaxed text-[#4a4a4a] sm:mt-3 sm:text-[14px]">
                        Dipimpin oleh Kepala Dinas dan didukung Sekretaris Dinas bersama 5 Bidang teknis yang menjalankan fungsi komunikasi publik, TIK, persandian, dan statistik daerah.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-1.5 sm:mt-5 sm:gap-2">
                        @foreach ($bidangs as $bidang)
                            <a href="{{ route('bidang', $bidang['id']) }}"
                               class="rounded-lg border border-[#e7e7e3] bg-white px-2.5 py-1.5 text-[11.5px] font-medium text-[#262626] transition-colors hover:border-[#627e4a] hover:text-[#111] sm:px-3 sm:text-[12px]">
                                {{ $bidang['short'] }}
                            </a>
                        @endforeach
                    </div>
                    <a href="{{ route('struktur') }}" class="btn-obsidian mt-5 inline-flex h-11 w-full items-center justify-center gap-2 px-6 text-[13px] font-medium min-[360px]:w-auto sm:mt-6">
                        <span>Lihat Struktur Lengkap</span>
                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>
                </div>

                <div class="grid gap-3.5 sm:grid-cols-2 sm:gap-4 lg:col-span-7">
                    @foreach ($leaders as $leader)
                        <div class="rounded-[20px] border border-[#ecece8] bg-white p-5 sm:rounded-[24px] sm:p-6">
                            <div class="flex items-center gap-3 sm:gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#1b1b1b] font-editorial text-[20px] text-white sm:h-14 sm:w-14 sm:text-[22px]">
                                    {{ $leader['initials'] }}
                                </div>
                                <div class="min-w-0">
                                    <span class="inline-block rounded-md bg-[#f6f6f1] px-2 py-0.5 font-mono-tech text-[9.5px] uppercase text-[#627e4a] sm:px-2.5 sm:text-[10px]">{{ $leader['role'] }}</span>
                                    <div class="mt-1 truncate font-mono-tech text-[10px] text-[#8d8d8d] sm:text-[10.5px]">NIP. {{ $leader['nip'] }}</div>
                                </div>
                            </div>
                            <h3 class="mt-3.5 text-[15px] font-semibold leading-snug text-[#141414] sm:mt-4 sm:text-[16px]">{{ $leader['name'] }}</h3>
                            <p class="mt-2 text-[13px] leading-relaxed text-[#5c5c5c]">{{ $leader['summary'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>

    {{-- Native YouTube Video Profil Modal <dialog> --}}
    <dialog id="video-profil-dialog" closedby="any" aria-labelledby="video-profil-title" class="w-[min(94vw,880px)] overflow-hidden">
        <div class="flex items-center justify-between border-b border-[#ececec] px-5 py-3.5">
            <h1 id="video-profil-title" class="text-sm font-semibold text-[#141414]">Video Profil DISKOMINFOSANTIK Kabupaten Katingan</h1>
            <button type="button" data-dialog-close aria-label="Tutup Video" class="flex h-8 w-8 items-center justify-center rounded-lg hover:bg-[#f6f6f1]">
                <x-icon name="x" class="h-4 w-4" />
            </button>
        </div>
        <div class="aspect-video w-full bg-black">
            <iframe title="Video Profil DISKOMINFOSANTIK Kabupaten Katingan"
                    data-src="https://www.youtube.com/embed/{{ $agency['youtube_profile_id'] }}?rel=0"
                    src="https://www.youtube.com/embed/{{ $agency['youtube_profile_id'] }}?rel=0"
                    class="h-full w-full"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
        </div>
    </dialog>

    {{-- Native Gallery Lightbox <dialog> --}}
    <dialog id="gallery-lightbox" closedby="any" aria-labelledby="lb-title" class="w-[min(94vw,900px)] overflow-hidden">
        <div class="flex items-center justify-between border-b border-[#ececec] px-5 py-3.5">
            <div>
                <h1 id="lb-title" data-lb-title class="text-sm font-semibold text-[#141414]">Galeri Kegiatan</h1>
                <p data-lb-meta class="font-mono-tech text-[11px] text-[#8d8d8d]"></p>
            </div>
            <button type="button" data-dialog-close aria-label="Tutup Galeri" class="flex h-8 w-8 items-center justify-center rounded-lg hover:bg-[#f6f6f1]">
                <x-icon name="x" class="h-4 w-4" />
            </button>
        </div>
        <div class="relative bg-[#111]">
            <img data-lb-img src="" alt="" class="max-h-[70dvh] w-full object-contain">
            <div class="absolute inset-x-4 top-1/2 flex -translate-y-1/2 justify-between pointer-events-none">
                <button type="button" data-lb-prev aria-label="Foto Sebelumnya" class="pointer-events-auto flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-[#141414] shadow hover:bg-white">←</button>
                <button type="button" data-lb-next aria-label="Foto Berikutnya" class="pointer-events-auto flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-[#141414] shadow hover:bg-white">→</button>
            </div>
        </div>
    </dialog>
</x-layouts.app>
