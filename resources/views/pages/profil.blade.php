<x-layouts.app title="Profil, Visi & Misi" description="Profil resmi, video perkenalan, visi, misi, serta tugas pokok dan fungsi DISKOMINFOSANTIK Kabupaten Katingan.">
    <x-banner eyebrow="PROFIL INSTANSI"
              title="Tentang DISKOMINFOSANTIK"
              subtitle="{{ $agency['full_name'] }} — penggerak transformasi digital, keamanan informasi, komunikasi publik, dan statistik daerah."
              :breadcrumbs="[['label' => 'Profil Instansi']]" />

    <div class="mx-auto mt-4 max-w-[1440px] space-y-3.5 px-2.5 min-[380px]:px-3.5 sm:mt-6 sm:space-y-4 sm:px-4">
        {{-- Video + Narrative Bento --}}
        <div class="grid gap-3.5 sm:gap-4 lg:grid-cols-12">
            <section class="bento-panel p-5 min-[380px]:p-6 sm:p-10 lg:col-span-6">
                <span class="font-mono-tech text-[11px] uppercase tracking-wider text-[#627e4a]">Mandat &amp; Peran</span>
                <h2 class="font-editorial mt-2 text-[36px] leading-[1.06] text-[#111]">Melayani dengan Keterbukaan &amp; Teknologi</h2>
                <p class="mt-4 text-[14.5px] leading-relaxed text-[#3c3c3c]">
                    Dinas Komunikasi, Informatika, Persandian, dan Statistik (DISKOMINFOSANTIK) Kabupaten Katingan berperan sebagai pengelola infrastruktur TIK pemerintahan daerah, walidata statistik sektoral, penyelenggara persandian dan keamanan informasi, serta pusat layanan komunikasi dan keterbukaan informasi publik.
                </p>
                <div class="mt-6 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-2xl border border-[#f0f0ed] bg-white p-4">
                        <div class="font-mono-tech text-[10.5px] uppercase text-[#627e4a]">Visi Layanan</div>
                        <p class="mt-1.5 text-[13.5px] leading-relaxed text-[#3c3c3c]">Mewujudkan tata kelola pemerintahan digital Kabupaten Katingan yang terintegrasi, aman, dan transparan.</p>
                    </div>
                    <div class="rounded-2xl border border-[#f0f0ed] bg-white p-4">
                        <div class="font-mono-tech text-[10.5px] uppercase text-[#627e4a]">Misi Utama</div>
                        <p class="mt-1.5 text-[13.5px] leading-relaxed text-[#3c3c3c]">Memperluas konektivitas layanan publik, memperkuat SPBE &amp; Satu Data, serta meningkatkan literasi digital warga.</p>
                    </div>
                </div>
            </section>

            <section class="bento-panel overflow-hidden p-4 lg:col-span-6">
                <div class="aspect-video w-full overflow-hidden rounded-[24px] bg-black">
                    <iframe title="Video Profil DISKOMINFOSANTIK Kabupaten Katingan"
                            src="https://www.youtube.com/embed/{{ $agency['youtube_profile_id'] }}?rel=0"
                            class="h-full w-full"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                </div>
                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 px-2 pb-1">
                    <div>
                        <div class="text-[14px] font-medium text-[#141414]">Video Profil Resmi Instansi</div>
                        <div class="font-mono-tech text-[11px] text-[#8d8d8d]">Kasongan Lama, Kabupaten Katingan</div>
                    </div>
                    <a href="{{ $agency['youtube_profile_url'] }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 rounded-lg border border-[#dcdcd6] bg-white px-3.5 py-2 text-[12.5px] font-medium text-[#141414] hover:bg-[#f6f6f1]">
                        <span>Buka di YouTube</span>
                        <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                    </a>
                </div>
            </section>
        </div>

        {{-- 5 Bidang Overview --}}
        <section class="bento-panel p-7 sm:p-10">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="font-mono-tech text-[11px] uppercase tracking-wider text-[#627e4a]">Unit Kerja</span>
                    <h2 class="font-editorial mt-1.5 text-[36px] leading-none text-[#111]">Sekretariat &amp; 4 Bidang Teknis</h2>
                </div>
                <a href="{{ route('struktur') }}" class="btn-obsidian inline-flex h-10 items-center px-5 text-[13px] font-medium">Struktur Organisasi →</a>
            </div>
            <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($bidangs as $bidang)
                    <a href="{{ route('bidang', $bidang['id']) }}" class="group rounded-2xl border border-[#f0f0ed] bg-white p-5 transition-colors hover:border-[#627e4a]">
                        <div class="font-mono-tech text-[10.5px] text-[#627e4a]">{{ $bidang['code'] }}</div>
                        <h3 class="mt-2 text-[16px] font-semibold text-[#141414] group-hover:text-[#627e4a]">{{ $bidang['name'] }}</h3>
                        <p class="mt-2 text-[13px] leading-relaxed text-[#5c5c5c]">{{ $bidang['description'] }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
</x-layouts.app>
