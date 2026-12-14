<x-layouts.app :title="$article['title']" :description="$article['excerpt']">
    <x-banner :eyebrow="strtoupper($article['category']) . ' · ' . \Carbon\Carbon::parse($article['date'])->translatedFormat('d M Y')"
              :title="$article['title']"
              :breadcrumbs="[['label' => 'Berita', 'url' => route('berita')], ['label' => 'Detail Berita']]">
        <div class="flex flex-wrap items-center justify-center gap-3 font-mono-tech text-[11px] text-[#3d4450]">
            <span class="rounded-full bg-white/90 px-3 py-1">Penulis: {{ $article['author'] }}</span>
            <span class="rounded-full bg-white/90 px-3 py-1">{{ $article['views'] }}× dibaca</span>
        </div>
    </x-banner>

    <div class="mx-auto mt-4 max-w-[1440px] px-2.5 min-[380px]:px-3.5 sm:mt-6 sm:px-4">
        <div class="grid gap-4 sm:gap-5 lg:grid-cols-12">
            <article class="bento-panel p-4 min-[380px]:p-6 sm:p-10 lg:col-span-8">
                <a href="{{ route('berita') }}" class="inline-flex items-center gap-1.5 text-[13px] font-medium text-[#5c5c5c] hover:text-[#111]">
                    <span>← Kembali ke Daftar Berita</span>
                </a>

                <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" class="mt-5 h-72 w-full rounded-[24px] object-cover sm:h-96">

                <div class="mx-auto mt-8 max-w-3xl space-y-5 text-[16px] leading-[1.75] text-[#2b2b2b]">
                    @foreach ($article['body'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                @php
                    $shareUrl = urlencode(url()->current());
                    $shareText = urlencode($article['title'] . ' — DISKOMINFOSANTIK Kab. Katingan');
                @endphp
                <div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-[#ececec] pt-6">
                    <span class="font-mono-tech text-[11px] uppercase tracking-wider text-[#8d8d8d]">Bagikan Berita</span>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex h-9 items-center rounded-lg bg-[#627e4a] px-4 text-[12.5px] font-medium text-white hover:bg-[#526b3d]">
                            WhatsApp
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex h-9 items-center rounded-lg border border-[#dcdcd6] bg-white px-4 text-[12.5px] font-medium text-[#141414] hover:bg-[#f6f6f1]">
                            Facebook
                        </a>
                    </div>
                </div>
            </article>

            <aside class="space-y-4 lg:col-span-4">
                <div class="bento-panel p-6">
                    <h2 class="font-editorial text-[26px] leading-none text-[#111]">Berita Terbaru Lainnya</h2>
                    <div class="mt-5 divide-y divide-[#ececec]">
                        @foreach ($recent as $item)
                            <a href="{{ route('berita.detail', $item['id']) }}" class="block py-3.5 first:pt-0 last:pb-0 group">
                                <div class="font-mono-tech text-[10px] text-[#627e4a]">{{ $item['category'] }} · {{ \Carbon\Carbon::parse($item['date'])->format('d M Y') }}</div>
                                <div class="mt-1 text-[14px] font-medium leading-snug text-[#141414] group-hover:text-[#627e4a]">{{ $item['title'] }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.app>
