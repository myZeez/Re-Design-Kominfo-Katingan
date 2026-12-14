<x-layouts.app title="Galeri Kegiatan" description="Dokumentasi foto kegiatan, infrastruktur Smart City, dan fasilitas DISKOMINFOSANTIK Kabupaten Katingan.">
    <x-banner eyebrow="PUBLIKASI · DOKUMENTASI VISUAL"
              title="Galeri Kegiatan"
              subtitle="Arsip foto kegiatan pemerintahan digital, pemantauan Smart City, pelatihan literasi, dan lanskap pelayanan di Kabupaten Katingan."
              :breadcrumbs="[['label' => 'Publikasi'], ['label' => 'Galeri']]">
        <search class="mx-auto max-w-xl">
            <form action="{{ route('galeri') }}" method="GET" class="nav-pill flex items-center gap-1.5 p-1 sm:gap-2 sm:p-1.5">
                <label for="galeri-search" class="visually-hidden">Cari foto galeri</label>
                <x-icon name="search" class="ml-2.5 h-4 w-4 shrink-0 text-[#6e6e6e] sm:ml-3" />
                <input id="galeri-search" type="search" name="search" value="{{ $search }}" placeholder="Cari kegiatan atau lokasi..."
                       class="h-10 min-w-0 w-full bg-transparent text-[13.5px] text-[#141414] placeholder:text-[#8d8d8d] focus:outline-none sm:text-[14px]">
                <button type="submit" class="btn-obsidian h-9 shrink-0 px-3.5 text-[12.5px] font-medium sm:h-10 sm:px-5 sm:text-[13px]">Cari</button>
            </form>
        </search>

        <div class="mt-4 flex flex-wrap items-center justify-center gap-1.5">
            <a href="{{ route('galeri') }}" class="rounded-full px-3.5 py-1.5 text-[12px] font-medium {{ $activeCategory === '' ? 'bg-[#1b1b1b] text-white' : 'bg-white/90 text-[#262626] hover:bg-white' }}">Semua</a>
            @foreach ($categories as $cat)
                <a href="{{ route('galeri', ['kategori' => $cat]) }}" class="rounded-full px-3.5 py-1.5 text-[12px] font-medium {{ $activeCategory === $cat ? 'bg-[#1b1b1b] text-white' : 'bg-white/90 text-[#262626] hover:bg-white' }}">{{ $cat }}</a>
            @endforeach
        </div>
    </x-banner>

    <div class="mx-auto mt-4 max-w-[1440px] px-2.5 min-[380px]:px-3.5 sm:mt-6 sm:px-4">
        @if (count($items))
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($items as $idx => $photo)
                    <button type="button"
                            data-gallery-index="{{ $idx }}"
                            data-gallery-img="{{ $photo['image'] }}"
                            data-gallery-title="{{ $photo['title'] }}"
                            data-gallery-category="{{ $photo['category'] }}"
                            data-gallery-date="{{ $photo['date'] }}"
                            class="bento-panel group overflow-hidden p-3.5 text-left transition-colors hover:border-[#dcdcd6]">
                        <div class="overflow-hidden rounded-[22px]">
                            <img src="{{ $photo['image'] }}" alt="{{ $photo['title'] }}" class="h-56 w-full object-cover transition-transform duration-500 group-hover:scale-105">
                        </div>
                        <div class="px-2 pt-4 pb-1">
                            <div class="flex items-center justify-between font-mono-tech text-[10.5px] text-[#8d8d8d]">
                                <span class="text-[#627e4a]">{{ $photo['category'] }}</span>
                                <span>{{ \Carbon\Carbon::parse($photo['date'])->format('d M Y') }}</span>
                            </div>
                            <h2 class="mt-1.5 text-[14.5px] font-medium leading-snug text-[#141414]">{{ $photo['title'] }}</h2>
                        </div>
                    </button>
                @endforeach
            </div>
        @else
            <div class="bento-panel p-12 text-center">
                <p class="text-[15px] text-[#4a4a4a]">Belum ada foto yang cocok dengan pencarian Anda.</p>
                <a href="{{ route('galeri') }}" class="btn-obsidian mt-4 inline-flex h-10 items-center px-5 text-[13px] font-medium">Tampilkan Semua</a>
            </div>
        @endif
    </div>

    {{-- Native Frosted-Glass Lightbox <dialog> --}}
    <dialog id="gallery-lightbox" closedby="any" aria-labelledby="lb-title" class="w-[min(94vw,920px)] overflow-hidden">
        <div class="flex items-center justify-between border-b border-[#ececec] px-5 py-3.5">
            <div>
                <h1 id="lb-title" data-lb-title class="text-sm font-semibold text-[#141414]">Galeri</h1>
                <p data-lb-meta class="font-mono-tech text-[11px] text-[#8d8d8d]"></p>
            </div>
            <button type="button" data-dialog-close aria-label="Tutup Lightbox" class="flex h-8 w-8 items-center justify-center rounded-lg hover:bg-[#f6f6f1]">
                <x-icon name="x" class="h-4 w-4" />
            </button>
        </div>
        <div class="relative bg-[#111]">
            <img data-lb-img src="" alt="" class="max-h-[72dvh] w-full object-contain">
            <div class="pointer-events-none absolute inset-x-4 top-1/2 flex -translate-y-1/2 justify-between">
                <button type="button" data-lb-prev aria-label="Foto Sebelumnya" class="pointer-events-auto flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-[#141414] shadow hover:bg-white">←</button>
                <button type="button" data-lb-next aria-label="Foto Berikutnya" class="pointer-events-auto flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-[#141414] shadow hover:bg-white">→</button>
            </div>
        </div>
    </dialog>
</x-layouts.app>
