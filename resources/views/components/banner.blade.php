@props([
    'eyebrow' => 'DISKOMINFOSANTIK KAB. KATINGAN',
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
])

<div class="mx-auto max-w-[1440px] px-2.5 pt-2.5 min-[380px]:px-3.5 min-[380px]:pt-3.5 sm:px-4 sm:pt-4">
    <section class="bento-hero relative min-h-[215px] sm:min-h-[300px]" style="background-image: url('/images/hero-sky.jpg'); background-size: cover; background-position: center 22%;">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-white/10 via-transparent to-[#a7cbe0]/25"></div>

        <x-navbar :overlay="false" />

        <div class="relative z-10 mx-auto max-w-[1140px] px-4 pb-7 pt-2 text-center min-[380px]:px-5 sm:px-10 sm:pb-12 sm:pt-5">
            @if (count($breadcrumbs))
                <nav aria-label="Breadcrumb" class="mb-3 flex flex-wrap items-center justify-center gap-1 font-mono-tech text-[10px] text-[#3d4450] sm:mb-4 sm:gap-1.5 sm:text-[11px]">
                    <a href="{{ route('home') }}" class="hover:text-[#111]">Beranda</a>
                    @foreach ($breadcrumbs as $crumb)
                        <span aria-hidden="true">/</span>
                        @if (!empty($crumb['url']))
                            <a href="{{ $crumb['url'] }}" class="hover:text-[#111]">{{ $crumb['label'] }}</a>
                        @else
                            <span class="font-medium text-[#111]">{{ $crumb['label'] }}</span>
                        @endif
                    @endforeach
                </nav>
            @endif

            <div class="mx-auto mb-2.5 inline-flex max-w-full items-center gap-1.5 rounded-[4px] bg-white/95 px-2.5 py-1 text-[10px] text-[#161616] shadow-2xs sm:mb-3">
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#627e4a] sm:h-2 sm:w-2"></span>
                <span class="truncate font-mono-tech text-[9.5px] text-[#3d4450] sm:text-[10px]">{{ $eyebrow }}</span>
            </div>

            <h1 id="konten-utama" tabindex="-1" class="font-editorial text-[24px] leading-[1.1] text-[#111111] min-[360px]:text-[32px] sm:text-[52px] sm:leading-[1.04]">
                {{ html_entity_decode($title, ENT_QUOTES, 'UTF-8') }}
            </h1>

            @if ($subtitle)
                <p class="mx-auto mt-2.5 max-w-2xl text-[13px] leading-relaxed text-[#2d343d] sm:mt-3.5 sm:text-[14.5px]">
                    {{ html_entity_decode($subtitle, ENT_QUOTES, 'UTF-8') }}
                </p>
            @endif

            @if (trim($slot))
                <div class="mt-4 sm:mt-6">
                    {{ $slot }}
                </div>
            @endif
        </div>
    </section>
</div>
