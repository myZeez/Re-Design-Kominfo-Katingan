<x-layouts.app title="Berita Daerah" description="Berita resmi, kabar kegiatan, dan informasi transformasi digital DISKOMINFOSANTIK Kabupaten Katingan.">
    <x-banner eyebrow="PUBLIKASI · BERITA TERKINI"
              title="Berita & Informasi Daerah"
              subtitle="Rangkuman kegiatan, kebijakan SPBE, layanan publik, dan kabar pembangunan komunikasi & informatika Kabupaten Katingan."
              :breadcrumbs="[['label' => 'Publikasi'], ['label' => 'Berita']]">
        <search class="mx-auto max-w-xl">
            <form action="{{ route('berita') }}" method="GET" class="nav-pill flex items-center gap-1.5 p-1 sm:gap-2 sm:p-1.5">
                @if ($activeCategory)
                    <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                @endif
                <label for="berita-search" class="visually-hidden">Cari berita</label>
                <x-icon name="search" class="ml-2.5 h-4 w-4 shrink-0 text-[#6e6e6e] sm:ml-3" />
                <input id="berita-search" type="search" name="search" value="{{ $search }}" placeholder="Cari judul berita..."
                       class="h-10 min-w-0 w-full bg-transparent text-[13.5px] text-[#141414] placeholder:text-[#8d8d8d] focus:outline-none sm:text-[14px]">
                <button type="submit" class="btn-obsidian h-9 shrink-0 px-3.5 text-[12.5px] font-medium sm:h-10 sm:px-5 sm:text-[13px]">Cari</button>
            </form>
        </search>

        <div class="mt-4 flex flex-wrap items-center justify-center gap-1.5">
            <a href="{{ route('berita', $search ? ['search' => $search] : []) }}"
               class="rounded-full px-3.5 py-1.5 text-[12px] font-medium transition-colors {{ $activeCategory === '' ? 'bg-[#1b1b1b] text-white' : 'bg-white/90 text-[#262626] hover:bg-white' }}">
                Semua
            </a>
            @foreach ($categories as $cat)
                <a href="{{ route('berita', array_filter(['kategori' => $cat, 'search' => $search])) }}"
                   class="rounded-full px-3.5 py-1.5 text-[12px] font-medium transition-colors {{ $activeCategory === $cat ? 'bg-[#1b1b1b] text-white' : 'bg-white/90 text-[#262626] hover:bg-white' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    </x-banner>

    <div class="mx-auto mt-4 max-w-[1440px] px-2.5 min-[380px]:px-3.5 sm:mt-6 sm:px-4">
        @if (count($news))
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($news as $item)
                    <article class="bento-panel group flex flex-col overflow-hidden p-4 transition-colors hover:border-[#dcdcd6]">
                        <a href="{{ route('berita.detail', $item['id']) }}" class="block overflow-hidden rounded-[22px]">
                            <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="h-52 w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]">
                        </a>
                        <div class="flex flex-1 flex-col px-2 pt-5 pb-2">
                            <div class="flex items-center justify-between gap-2 font-mono-tech text-[10.5px] text-[#8d8d8d]">
                                <span class="text-[#627e4a]">{{ $item['category'] }}</span>
                                <span>{{ \Carbon\Carbon::parse($item['date'])->translatedFormat('d M Y') }} · {{ $item['views'] }}×</span>
                            </div>
                            <h2 class="font-editorial mt-2.5 text-[24px] leading-[1.15] text-[#111]">
                                <a href="{{ route('berita.detail', $item['id']) }}" class="hover:text-[#627e4a]">{{ $item['title'] }}</a>
                            </h2>
                            <p class="mt-2.5 text-[13.5px] leading-relaxed text-[#4a4a4a]">{{ $item['excerpt'] }}</p>
                            <div class="mt-auto flex items-center justify-between pt-5 text-[12.5px]">
                                <span class="font-mono-tech text-[11px] text-[#8d8d8d]">Oleh {{ $item['author'] }}</span>
                                <a href="{{ route('berita.detail', $item['id']) }}" class="inline-flex items-center gap-1 font-medium text-[#141414] hover:text-[#627e4a]">
                                    <span>Baca</span>
                                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="bento-panel p-12 text-center">
                <p class="text-[15px] text-[#4a4a4a]">Tidak ada berita ditemukan untuk filter pencarian saat ini.</p>
                <a href="{{ route('berita') }}" class="btn-obsidian mt-4 inline-flex h-10 items-center px-5 text-[13px] font-medium">Reset Pencarian</a>
            </div>
        @endif
    </div>
</x-layouts.app>
