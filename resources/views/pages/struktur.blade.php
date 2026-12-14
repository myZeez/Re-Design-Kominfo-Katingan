<x-layouts.app title="Struktur Organisasi" description="Struktur pimpinan, Sekretaris Dinas, dan 5 Bidang kerja DISKOMINFOSANTIK Kabupaten Katingan.">
    <x-banner eyebrow="ORGANISASI · DAFTAR PEGAWAI"
              title="Struktur Organisasi"
              subtitle="Susunan pimpinan dan unit kerja pelaksana tugas komunikasi, informatika, persandian, dan statistik di Kabupaten Katingan."
              :breadcrumbs="[['label' => 'Profil', 'url' => route('profil')], ['label' => 'Struktur Organisasi']]" />

    <div class="mx-auto mt-4 max-w-[1440px] space-y-4 px-2.5 min-[380px]:px-3.5 sm:mt-6 sm:space-y-5 sm:px-4">
        {{-- Tier 1 & 2: Kepala Dinas & Sekretaris Dinas --}}
        <section class="bento-panel p-5 min-[380px]:p-6 sm:p-10" aria-labelledby="pimpinan-heading">
            <span class="font-mono-tech text-[11px] uppercase tracking-wider text-[#627e4a]">Pimpinan Dinas</span>
            <h2 id="pimpinan-heading" class="font-editorial mt-1.5 text-[34px] leading-none text-[#111]">Kepala Dinas &amp; Sekretaris</h2>

            <div class="mt-6 grid gap-5 md:grid-cols-2">
                @foreach ($leaders as $leader)
                    <article class="rounded-[24px] border border-[#ecece8] bg-white p-6 sm:p-7">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-[#1b1b1b] font-editorial text-[26px] text-white">
                                {{ $leader['initials'] }}
                            </div>
                            <span class="rounded-full bg-[#fbfdfb] px-3 py-1 font-mono-tech text-[10.5px] uppercase text-[#627e4a] ring-1 ring-[#e7eee0]">
                                {{ $leader['role'] }}
                            </span>
                        </div>
                        <h3 class="mt-5 text-[19px] font-semibold leading-snug text-[#141414]">{{ $leader['name'] }}</h3>
                        <div class="mt-1 font-mono-tech text-[11.5px] text-[#8d8d8d]">NIP. {{ $leader['nip'] }}</div>
                        <p class="mt-3 text-[13.5px] leading-relaxed text-[#4a4a4a]">{{ $leader['summary'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- Tier 3: 5 Bidang Kerja --}}
        <section class="bento-panel p-7 sm:p-10" aria-labelledby="bidang-heading">
            <span class="font-mono-tech text-[11px] uppercase tracking-wider text-[#627e4a]">Unit Pelaksana</span>
            <h2 id="bidang-heading" class="font-editorial mt-1.5 text-[34px] leading-none text-[#111]">Sekretariat &amp; 4 Bidang Teknis</h2>
            <p class="mt-2 max-w-2xl text-[14px] text-[#4a4a4a]">Pilih salah satu bidang untuk melihat tugas pokok, rincian fungsi, serta informasi kepegawaian masing-masing unit.</p>

            <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($bidangs as $bidang)
                    <a href="{{ route('bidang', $bidang['id']) }}" class="group flex flex-col justify-between rounded-[22px] border border-[#ecece8] bg-white p-6 transition-colors hover:border-[#627e4a]">
                        <div>
                            <div class="flex items-center justify-between font-mono-tech text-[10.5px]">
                                <span class="text-[#627e4a]">{{ $bidang['code'] }}</span>
                                <span class="rounded-md bg-[#f6f6f1] px-2 py-0.5 text-[#5c5c5c]">{{ count($bidang['staff']) }} profil tercatat</span>
                            </div>
                            <h3 class="font-editorial mt-3 text-[24px] leading-tight text-[#111] group-hover:text-[#627e4a]">{{ $bidang['name'] }}</h3>
                            <p class="mt-2.5 text-[13.5px] leading-relaxed text-[#4a4a4a]">{{ $bidang['description'] }}</p>
                        </div>
                        <div class="mt-5 inline-flex items-center gap-1.5 text-[12.5px] font-medium text-[#141414] group-hover:text-[#627e4a]">
                            <span>Buka Detail Bidang</span>
                            <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
</x-layouts.app>
