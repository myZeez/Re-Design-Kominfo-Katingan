<x-layouts.app :title="$bidang['name']" :description="$bidang['description']">
    <x-banner :eyebrow="'BIDANG KANTOR · ' . $bidang['code']"
              :title="$bidang['name']"
              :subtitle="$bidang['description']"
              :breadcrumbs="[['label' => 'Struktur Organisasi', 'url' => route('struktur')], ['label' => $bidang['name']]]">
        <div class="mx-auto flex flex-wrap items-center justify-center gap-1.5">
            @foreach ($bidangs as $b)
                <a href="{{ route('bidang', $b['id']) }}"
                   class="rounded-full px-3.5 py-1.5 text-[12px] font-medium transition-colors {{ $b['id'] === $bidang['id'] ? 'bg-[#1b1b1b] text-white' : 'bg-white/90 text-[#262626] hover:bg-white' }}">
                    {{ $b['short'] }}
                </a>
            @endforeach
        </div>
    </x-banner>

    <div class="mx-auto mt-4 max-w-[1440px] px-2.5 min-[380px]:px-3.5 sm:mt-6 sm:px-4">
        <div class="grid gap-4 sm:gap-5 lg:grid-cols-12">
            <section class="bento-panel p-5 min-[380px]:p-6 sm:p-10 lg:col-span-7">
                <span class="font-mono-tech text-[11px] uppercase tracking-wider text-[#627e4a]">Tentang Bidang</span>
                <h2 class="font-editorial mt-2 text-[34px] leading-none text-[#111]">Tugas Pokok &amp; Fungsi</h2>
                <p class="mt-4 text-[14.5px] leading-relaxed text-[#3c3c3c]">{{ $bidang['description'] }}</p>

                <ul class="mt-6 space-y-3">
                    @foreach ($bidang['duties'] as $duty)
                        <li class="flex items-start gap-3 rounded-2xl border border-[#f0f0ed] bg-white p-4 text-[14px] leading-relaxed text-[#2b2b2b]">
                            <x-icon name="check" class="mt-0.5 h-4.5 w-4.5 shrink-0 text-[#627e4a]" />
                            <span>{{ $duty }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="bento-panel p-7 sm:p-10 lg:col-span-5">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="font-mono-tech text-[11px] uppercase tracking-wider text-[#627e4a]">Kepegawaian</span>
                        <h2 class="font-editorial mt-1 text-[32px] leading-none text-[#111]">Daftar Pegawai</h2>
                    </div>
                    <span class="rounded-full bg-white px-3 py-1 font-mono-tech text-[11px] text-[#3c3c3c] border border-[#ececec]">
                        {{ count($bidang['staff']) }} Pegawai
                    </span>
                </div>

                @if (count($bidang['staff']))
                    <div class="mt-6 space-y-3">
                        @foreach ($bidang['staff'] as $person)
                            <div class="flex items-center gap-4 rounded-2xl border border-[#f0f0ed] bg-white p-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#1b1b1b] font-editorial text-[20px] text-white">
                                    {{ $person['initials'] }}
                                </div>
                                <div>
                                    <div class="text-[15px] font-semibold text-[#141414]">{{ $person['name'] }}</div>
                                    <div class="text-[12.5px] text-[#627e4a]">{{ $person['role'] }}</div>
                                    <div class="font-mono-tech text-[10.5px] text-[#8d8d8d]">NIP. {{ $person['nip'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="mt-6 rounded-2xl border border-dashed border-[#dcdcd6] bg-white p-6 text-[13.5px] leading-relaxed text-[#5c5c5c]">
                        Data profil pegawai pada <strong>{{ $bidang['name'] }}</strong> sedang dalam proses pemutakhiran oleh Sub Bagian Umum &amp; Kepegawaian. Untuk koordinasi layanan bidang ini, gunakan kanal Help Desk atau Hubungi Kami.
                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="{{ route('pengajuan') }}" class="btn-obsidian inline-flex h-9 items-center px-4 text-[12.5px] font-medium">Help Desk</a>
                            <a href="{{ route('hubungi') }}" class="inline-flex h-9 items-center rounded-lg border border-[#dcdcd6] px-4 text-[12.5px] font-medium text-[#141414] hover:bg-[#f6f6f1]">Hubungi Kami</a>
                        </div>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-layouts.app>
