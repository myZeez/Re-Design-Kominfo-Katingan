<x-layouts.app title="Katalog Layanan" description="Daftar 8 layanan TIK & SPBE gratis DISKOMINFOSANTIK Kabupaten Katingan beserta SLA, persyaratan, dan 10 FAQ resmi.">
    <x-banner eyebrow="KATALOG LAYANAN · GRATIS (RP 0)"
              title="Katalog Layanan Digital"
              subtitle="Seluruh layanan teknologi informasi, jaringan, subdomain, email kedinasan, dan SPBE bagi perangkat daerah serta masyarakat Kabupaten Katingan."
              :breadcrumbs="[['label' => 'Katalog Layanan']]">
        <search class="mx-auto max-w-xl">
            <form action="{{ route('katalog') }}" method="GET" class="nav-pill flex items-center gap-1.5 p-1 sm:gap-2 sm:p-1.5">
                <label for="katalog-search" class="visually-hidden">Cari layanan TIK</label>
                <x-icon name="search" class="ml-2.5 h-4 w-4 shrink-0 text-[#6e6e6e] sm:ml-3" />
                <input id="katalog-search"
                       type="search"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari layanan (email, hosting, SPBE)..."
                       class="h-10 min-w-0 w-full bg-transparent text-[13.5px] text-[#141414] placeholder:text-[#8d8d8d] focus:outline-none sm:text-[14px]">
                <button type="submit" class="btn-obsidian h-9 shrink-0 px-3.5 text-[12.5px] font-medium sm:h-10 sm:px-5 sm:text-[13px]">Cari</button>
            </form>
        </search>

        <div class="mt-4 flex flex-wrap items-center justify-center gap-2 font-mono-tech text-[11px] text-[#3d4450]">
            <span class="rounded-full bg-white/90 px-3 py-1 shadow-2xs">{{ $totalServices }} Layanan Aktif</span>
            <span class="rounded-full bg-white/90 px-3 py-1 shadow-2xs text-[#627e4a]">Biaya Rp 0 (Gratis)</span>
            <span class="rounded-full bg-white/90 px-3 py-1 shadow-2xs">{{ count($faqs) }} FAQ Tersedia</span>
        </div>
    </x-banner>

    <div class="mx-auto mt-4 max-w-[1440px] space-y-4 px-2.5 min-[380px]:px-3.5 sm:mt-6 sm:space-y-6 sm:px-4">
        {{-- Service Grid --}}
        @if (count($services))
            <section aria-label="Daftar Layanan" class="grid gap-3.5 sm:gap-4 md:grid-cols-2">
                @foreach ($services as $svc)
                    @php
                        $isComplaint = !empty($svc['is_complaint']);
                        $applyUrl = $isComplaint
                            ? route('keluhan')
                            : route('pengajuan', ['kategori' => $svc['helpdesk_category']]);
                    @endphp
                    <article id="{{ $svc['slug'] }}" class="bento-panel flex flex-col justify-between p-4 transition-colors hover:border-[#dcdcd6] min-[380px]:p-5 sm:p-8">
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#e7f0fc] text-[#6d8fd8] sm:h-12 sm:w-12">
                                    <x-icon :name="$svc['icon']" class="h-5 w-5" />
                                </span>
                                <div class="flex items-center gap-2">
                                    <span class="rounded-full bg-[#fbfdfb] px-2.5 py-0.5 font-mono-tech text-[10px] text-[#627e4a] ring-1 ring-[#e7eee0] sm:text-[10.5px]">
                                        {{ $svc['fee'] }}
                                    </span>
                                    <span class="font-mono-tech text-[11.5px] text-[#8d8d8d] sm:text-[12px]">{{ $svc['number'] }}</span>
                                </div>
                            </div>

                            <h2 class="font-editorial mt-4 text-[23px] leading-[1.12] text-[#111] min-[360px]:text-[25px] sm:mt-5 sm:text-[28px]">{{ $svc['title'] }}</h2>
                            <p class="mt-2 text-[13.5px] leading-relaxed text-[#4a4a4a] sm:mt-2.5 sm:text-[14px]">{{ $svc['short_desc'] }}</p>

                            <div class="mt-3.5 inline-flex max-w-full items-start gap-1.5 rounded-lg border border-[#f0f0ed] bg-white px-2.5 py-1.5 font-mono-tech text-[10.5px] text-[#4a4a4a] sm:mt-4 sm:items-center sm:px-3 sm:text-[11px]">
                                <x-icon name="clock" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#627e4a] sm:mt-0" />
                                <span>{{ $svc['sla'] }}</span>
                            </div>
                        </div>

                        <div class="mt-5 flex flex-col gap-2 border-t border-[#ececec] pt-4 min-[380px]:flex-row min-[380px]:flex-wrap min-[380px]:items-center min-[380px]:justify-between sm:mt-6 sm:pt-5">
                            <button type="button"
                                    data-dialog-open="svc-modal-{{ $svc['slug'] }}"
                                    class="inline-flex h-10 w-full items-center justify-center gap-1.5 rounded-lg border border-[#dcdcd6] bg-white px-4 text-[12.5px] font-medium text-[#141414] hover:bg-[#f6f6f1] min-[380px]:w-auto sm:text-[13px]">
                                <span>Lihat Detail &amp; Syarat</span>
                            </button>
                            <a href="{{ $applyUrl }}" class="btn-obsidian inline-flex h-10 w-full items-center justify-center gap-1.5 px-4 text-[12.5px] font-medium min-[380px]:w-auto sm:text-[13px]">
                                <span>{{ $isComplaint ? 'Lapor Gangguan' : 'Ajukan Layanan' }}</span>
                                <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                            </a>
                        </div>
                    </article>

                    {{-- Native <dialog> Detail per Service --}}
                    <dialog id="svc-modal-{{ $svc['slug'] }}" closedby="any" aria-labelledby="svc-title-{{ $svc['slug'] }}" class="w-[min(94vw,640px)]">
                        <div class="flex items-start justify-between gap-4 border-b border-[#ececec] px-6 py-5">
                            <div>
                                <div class="font-mono-tech text-[10.5px] uppercase tracking-wider text-[#627e4a]">Layanan {{ $svc['number'] }} · {{ $svc['fee'] }}</div>
                                <h1 id="svc-title-{{ $svc['slug'] }}" class="font-editorial mt-1 text-[28px] leading-tight text-[#111]">{{ $svc['title'] }}</h1>
                            </div>
                            <button type="button" data-dialog-close aria-label="Tutup Detail" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg hover:bg-[#f6f6f1]">
                                <x-icon name="x" class="h-4.5 w-4.5" />
                            </button>
                        </div>

                        <div class="max-h-[68dvh] space-y-5 overflow-y-auto px-6 py-5 text-[14px]">
                            <p class="leading-relaxed text-[#3c3c3c]">{{ $svc['short_desc'] }}</p>

                            <div class="rounded-xl bg-[#fafafa] p-4 border border-[#f0f0ed]">
                                <div class="font-mono-tech text-[10.5px] uppercase tracking-wider text-[#8d8d8d]">Estimasi Waktu Layanan (SLA)</div>
                                <div class="mt-1 font-medium text-[#141414]">{{ $svc['sla'] }}</div>
                            </div>

                            <div>
                                <h2 class="text-[13px] font-semibold uppercase tracking-wider text-[#6e6e6e]">Persyaratan</h2>
                                <ul class="mt-2.5 space-y-2 text-[#3c3c3c]">
                                    @foreach ($svc['requirements'] as $req)
                                        <li class="flex items-start gap-2.5">
                                            <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-[#627e4a]" />
                                            <span>{{ $req }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div>
                                <h2 class="text-[13px] font-semibold uppercase tracking-wider text-[#6e6e6e]">Alur Pengajuan</h2>
                                <ol class="mt-2.5 space-y-2 text-[#3c3c3c]">
                                    @foreach ($svc['steps'] as $i => $step)
                                        <li class="flex items-start gap-2.5">
                                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#e7f0fc] font-mono-tech text-[10.5px] font-medium text-[#3b55f0]">{{ $i + 1 }}</span>
                                            <span>{{ $step }}</span>
                                        </li>
                                    @endforeach
                                </ol>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#ececec] bg-[#fafafa] px-6 py-4">
                            <a href="{{ route('unduhan', ['search' => 'SOP']) }}" class="text-[12.5px] font-medium text-[#4a4a4a] hover:text-[#111]">Lihat Dokumen SOP →</a>
                            <a href="{{ $applyUrl }}" class="btn-obsidian inline-flex h-11 items-center gap-2 px-5 text-[13px] font-medium">
                                <span>{{ $isComplaint ? 'Buat Tiket Keluhan' : 'Ajukan Layanan Ini' }}</span>
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        </div>
                    </dialog>
                @endforeach
            </section>
        @else
            <div class="bento-panel p-12 text-center">
                <p class="text-[15px] text-[#4a4a4a]">Tidak ada layanan yang cocok dengan pencarian <strong>"{{ $search }}"</strong>.</p>
                <a href="{{ route('katalog') }}" class="btn-obsidian mt-4 inline-flex h-10 items-center px-5 text-[13px] font-medium">Tampilkan Semua Layanan</a>
            </div>
        @endif

        {{-- 10-Item FAQ Native <details> Accordion --}}
        <section class="bento-panel p-5 min-[380px]:p-6 sm:p-10 lg:p-12" aria-labelledby="faq-heading">
            <div class="grid gap-6 sm:gap-8 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <span class="font-mono-tech text-[10.5px] uppercase tracking-wider text-[#627e4a] sm:text-[11px]">FAQ · Pertanyaan Umum</span>
                    <h2 id="faq-heading" class="font-editorial mt-2 text-[28px] leading-[1.08] text-[#111] sm:text-[36px]">
                        Pertanyaan yang Sering Diajukan
                    </h2>
                    <p class="mt-3 text-[14px] leading-relaxed text-[#4a4a4a]">
                        Jawaban cepat seputar email resmi @katingankab.go.id, TTE, subdomain, biaya layanan, hingga pelacakan tiket Help Desk.
                    </p>
                    <a href="{{ route('hubungi') }}" class="btn-obsidian mt-6 inline-flex h-11 items-center gap-2 px-5 text-[13px] font-medium">
                        <span>Masih Ada Pertanyaan?</span>
                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>
                </div>

                <div class="editorial-accordion lg:col-span-8">
                    @foreach ($faqs as $idx => $faq)
                        <details @if($idx === 0) open @endif>
                            <summary class="text-[15px] leading-snug">{{ $faq['q'] }}</summary>
                            <div class="pb-5 pl-7 text-[14px] leading-relaxed text-[#4a4a4a]">
                                {{ $faq['a'] }}
                            </div>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
