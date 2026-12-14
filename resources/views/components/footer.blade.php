@php
    $agency = \App\Services\KominfoData::agency();
@endphp

<footer class="mx-auto mt-6 max-w-[1440px] px-2.5 pb-4 min-[380px]:px-3.5 sm:mt-10 sm:px-4 sm:pb-6">
    <div class="bento-panel px-4 py-8 min-[380px]:px-5 sm:px-10 sm:py-12 lg:px-14">
        <div class="grid gap-8 lg:grid-cols-12 lg:gap-10">
            {{-- Column 1: Agency Identity & Socials --}}
            <div class="lg:col-span-5 space-y-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-[9px] bg-[#0b0b0f] text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M4 15c2.5-3 5.5-4.5 8-4.5s5.5 1.5 8 4.5" />
                            <path d="M7 11c1.8-2 3.5-3 5-3s3.2 1 5 3" />
                            <circle cx="12" cy="16.5" r="1.75" fill="currentColor" stroke="none" />
                        </svg>
                    </span>
                    <div>
                        <div class="text-[15px] font-semibold tracking-[-0.03em] text-[#111]">{{ $agency['short_name'] }}</div>
                        <div class="font-mono-tech text-[10.5px] text-[#6e6e6e]">{{ $agency['regency'] }} · {{ $agency['province'] }}</div>
                    </div>
                </div>
                <p class="max-w-md text-[13.5px] leading-relaxed text-[#4a4a4a]">
                    {{ $agency['full_name'] }}. {{ $agency['tagline'] }}
                </p>
                <p class="flex items-start gap-2 text-[13px] text-[#5c5c5c]">
                    <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-[#627e4a]" />
                    <span>{{ $agency['address'] }}</span>
                </p>
                <div class="flex flex-wrap items-center gap-2 pt-1">
                    @foreach ($agency['socials'] as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 rounded-lg border border-[#e7e7e3] bg-white px-3 py-1.5 text-[12px] font-medium text-[#262626] transition-colors hover:bg-[#f6f6f1]">
                            <span>{{ $social['name'] }}</span>
                            <x-icon name="arrow-up-right" class="h-3.5 w-3.5 text-[#8d8d8d]" />
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Column 2: Ecosystem & Quick Links --}}
            <div class="grid grid-cols-1 gap-6 min-[360px]:grid-cols-2 lg:col-span-4">
                <div>
                    <h2 class="font-mono-tech text-[11px] uppercase tracking-wider text-[#8d8d8d]">Navigasi Portal</h2>
                    <ul class="mt-3 space-y-2 text-[13px] text-[#3c3c3c]">
                        <li><a href="{{ route('katalog') }}" class="hover:text-[#111]">Katalog Layanan</a></li>
                        <li><a href="{{ route('pengajuan') }}" class="hover:text-[#111]">Help Desk Pengajuan</a></li>
                        <li><a href="{{ route('keluhan') }}" class="hover:text-[#111]">Help Desk Keluhan</a></li>
                        <li><a href="{{ route('cctv') }}" class="hover:text-[#111]">Smart City CCTV</a></li>
                        <li><a href="{{ route('unduhan') }}" class="hover:text-[#111]">Unduhan Dokumen</a></li>
                        <li><a href="{{ route('struktur') }}" class="hover:text-[#111]">Struktur Organisasi</a></li>
                    </ul>
                </div>
                <div>
                    <h2 class="font-mono-tech text-[11px] uppercase tracking-wider text-[#8d8d8d]">Ekosistem Daerah</h2>
                    <ul class="mt-3 space-y-2 text-[13px] text-[#3c3c3c]">
                        @foreach ($agency['ecosystem'] as $eco)
                            <li>
                                <a href="{{ $eco['url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1 hover:text-[#111]">
                                    <span>{{ $eco['name'] }}</span>
                                    <x-icon name="arrow-up-right" class="h-3 w-3 text-[#9a9a9a]" />
                                </a>
                            </li>
                        @endforeach
                        <li>
                            <a href="{{ $agency['pandu_apk_url'] }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1 hover:text-[#111]">
                                <span>Aplikasi Pandu (APK)</span>
                                <x-icon name="download" class="h-3 w-3 text-[#627e4a]" />
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Column 3: Contact CTA & Visitor Stats --}}
            <div class="lg:col-span-3 flex flex-col justify-between gap-5">
                <div class="rounded-2xl border border-[#ecece8] bg-white p-5">
                    <div class="text-[13px] font-medium text-[#141414]">Butuh Bantuan Layanan?</div>
                    <p class="mt-1 text-[12px] leading-relaxed text-[#6e6e6e]">
                        {{ $agency['hours'][0] }}<br>{{ $agency['hours'][1] }}
                    </p>
                    <a href="{{ $agency['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer"
                       class="btn-obsidian mt-4 inline-flex w-full items-center justify-center gap-2 px-4 py-2.5 text-[12.5px] font-medium">
                        <x-icon name="phone" class="h-3.5 w-3.5" />
                        <span>Chat Via WhatsApp</span>
                    </a>
                </div>

                <div class="grid grid-cols-2 gap-3 rounded-2xl border border-[#ecece8] bg-white px-4 py-3.5">
                    <div>
                        <div class="font-mono-tech text-[10px] text-[#8d8d8d]">Hari Ini</div>
                        <div class="mt-0.5 text-[18px] font-medium tracking-[-0.03em] text-[#7d8954]">{{ number_format($agency['visitors']['today'], 0, ',', '.') }}</div>
                    </div>
                    <div class="border-l border-[#f0f0ed] pl-3">
                        <div class="font-mono-tech text-[10px] text-[#8d8d8d]">Total Pengunjung</div>
                        <div class="mt-0.5 text-[18px] font-medium tracking-[-0.03em] text-[#141414]">{{ number_format($agency['visitors']['total'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 flex flex-col items-start justify-between gap-3 border-t border-[#ececec] pt-5 text-[11.5px] text-[#6e6e6e] sm:mt-10 sm:flex-row sm:items-center sm:pt-6 sm:text-[12px]">
            <p>Copyright &copy; {{ date('Y') }} DISKOMINFOSANTIK Kabupaten Katingan. Seluruh hak cipta dilindungi.</p>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5">
                <a href="{{ route('jajak') }}" class="hover:text-[#111]">Jajak Pendapat</a>
                <a href="{{ route('hubungi') }}" class="hover:text-[#111]">Kontak &amp; Peta</a>
                <a href="mailto:{{ $agency['email'] }}" class="break-all font-mono-tech text-[10.5px] hover:text-[#111] sm:text-[11px]">{{ $agency['email'] }}</a>
            </div>
        </div>
    </div>
</footer>
