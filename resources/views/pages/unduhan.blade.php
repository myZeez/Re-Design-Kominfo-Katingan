<x-layouts.app title="Unduhan Dokumen Publik" description="Arsip dokumen resmi RKA, LRA, CALK, RENSTRA, SOP layanan, Manual Book Website Desa, dan pengumuman DISKOMINFOSANTIK Kabupaten Katingan.">
    <x-banner eyebrow="KETERBUKAAN INFORMASI · ARSIP PDF"
              title="Dokumen & Unduhan Publik"
              subtitle="Unduh dokumen perencanaan, laporan keuangan, Standar Operasional Prosedur (SOP), buku panduan, dan pengumuman resmi secara terbuka."
              :breadcrumbs="[['label' => 'Publikasi'], ['label' => 'Unduhan']]">
        <search class="mx-auto max-w-xl">
            <form action="{{ route('unduhan') }}" method="GET" class="nav-pill flex items-center gap-1.5 p-1 sm:gap-2 sm:p-1.5">
                @if ($activeCategory)
                    <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                @endif
                <label for="unduhan-search" class="visually-hidden">Cari dokumen PDF</label>
                <x-icon name="search" class="ml-2.5 h-4 w-4 shrink-0 text-[#6e6e6e] sm:ml-3" />
                <input id="unduhan-search" type="search" name="search" value="{{ $search }}" placeholder="Cari dokumen (SOP, RKA, RENSTRA)..."
                       class="h-10 min-w-0 w-full bg-transparent text-[13.5px] text-[#141414] placeholder:text-[#8d8d8d] focus:outline-none sm:text-[14px]">
                <button type="submit" class="btn-obsidian h-9 shrink-0 px-3.5 text-[12.5px] font-medium sm:h-10 sm:px-5 sm:text-[13px]">Cari</button>
            </form>
        </search>

        <div class="mt-4 flex flex-wrap items-center justify-center gap-1.5">
            <a href="{{ route('unduhan', $search ? ['search' => $search] : []) }}"
               class="rounded-full px-3.5 py-1.5 text-[12px] font-medium {{ $activeCategory === '' ? 'bg-[#1b1b1b] text-white' : 'bg-white/90 text-[#262626] hover:bg-white' }}">
                Semua ({{ $totalFiles }})
            </a>
            @foreach ($categories as $cat)
                <a href="{{ route('unduhan', array_filter(['kategori' => $cat, 'search' => $search])) }}"
                   class="rounded-full px-3.5 py-1.5 text-[12px] font-medium {{ $activeCategory === $cat ? 'bg-[#1b1b1b] text-white' : 'bg-white/90 text-[#262626] hover:bg-white' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    </x-banner>

    <div class="mx-auto mt-4 max-w-[1440px] px-2.5 min-[380px]:px-3.5 sm:mt-6 sm:px-4">
        <section class="bento-panel p-4 min-[380px]:p-6 sm:p-10" aria-label="Daftar Dokumen Unduhan">
            @if ($downloads->count())
                <div class="divide-y divide-[#ececec]">
                    @foreach ($downloads as $doc)
                        <div class="flex flex-col justify-between gap-4 py-5 first:pt-0 last:pb-0 md:flex-row md:items-center">
                            <div class="flex items-start gap-4">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#e7f0fc] text-[#6d8fd8]">
                                    <x-icon name="file" class="h-5 w-5" />
                                </span>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2 font-mono-tech text-[10.5px]">
                                        <span class="rounded-md bg-[#fbfdfb] px-2 py-0.5 text-[#627e4a] ring-1 ring-[#e7eee0]">{{ $doc->category }}</span>
                                        <span class="text-[#8d8d8d]">{{ $doc->file_type }} · {{ $doc->file_size }}</span>
                                        <span class="text-[#8d8d8d]">· {{ $doc->published_at->format('d M Y') }}</span>
                                        <span class="text-[#5c5c5c]">· {{ $doc->download_count }}× diunduh</span>
                                    </div>
                                    <h2 class="mt-1.5 text-[16px] font-semibold leading-snug text-[#141414]">{{ $doc->title }}</h2>
                                    @if ($doc->summary)
                                        <p class="mt-1 max-w-3xl text-[13.5px] leading-relaxed text-[#5c5c5c]">{{ $doc->summary }}</p>
                                    @endif
                                </div>
                            </div>

                            <a href="{{ route('unduhan.file', $doc->id) }}"
                               class="btn-obsidian inline-flex h-11 shrink-0 items-center justify-center gap-2 px-5 text-[13px] font-medium">
                                <x-icon name="download" class="h-4 w-4" />
                                <span>Unduh PDF</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-10 text-center">
                    <p class="text-[15px] text-[#4a4a4a]">Dokumen tidak ditemukan untuk pencarian <strong>"{{ $search }}"</strong>.</p>
                    <a href="{{ route('unduhan') }}" class="btn-obsidian mt-4 inline-flex h-10 items-center px-5 text-[13px] font-medium">Lihat Semua Dokumen</a>
                </div>
            @endif
        </section>
    </div>
</x-layouts.app>
