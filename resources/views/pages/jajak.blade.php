<x-layouts.app title="Jajak Pendapat" description="Survei kepuasan masyarakat terhadap kualitas informasi publik dan layanan digital DISKOMINFOSANTIK Kabupaten Katingan.">
    <x-banner eyebrow="PARTISIPASI PUBLIK · SURVEI 2026"
              title="Jajak Pendapat Layanan"
              subtitle="Suara Anda membantu kami menyempurnakan keterbukaan informasi dan kecepatan pelayanan digital di Kabupaten Katingan."
              :breadcrumbs="[['label' => 'Publikasi'], ['label' => 'Jajak Pendapat']]" />

    <div class="mx-auto mt-4 max-w-[920px] px-2.5 min-[380px]:px-3.5 sm:mt-6 sm:px-4">
        @if (session('success'))
            <div role="status" class="mb-5 flex items-center gap-3 rounded-2xl border border-[#cfe0c2] bg-[#fbfdfb] px-5 py-4 text-[14px] text-[#354c24]">
                <x-icon name="check" class="h-5 w-5 shrink-0 text-[#627e4a]" />
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <section class="bento-panel p-5 min-[380px]:p-6 sm:p-10">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#ececec] pb-5">
                <div>
                    <span class="font-mono-tech text-[11px] uppercase tracking-wider text-[#627e4a]">Pertanyaan Survei</span>
                    <h2 class="font-editorial mt-1.5 text-[30px] leading-tight text-[#111] sm:text-[34px]">
                        Bagaimana penilaian Anda terhadap layanan informasi &amp; portal digital DISKOMINFOSANTIK Katingan?
                    </h2>
                </div>
                <span class="rounded-full bg-white px-3.5 py-1.5 font-mono-tech text-[12px] text-[#141414] border border-[#ececec]">
                    {{ number_format($totalVotes, 0, ',', '.') }} suara
                </span>
            </div>

            @unless ($hasVoted)
                <form action="{{ route('jajak.store') }}" method="POST" class="mt-6 space-y-3">
                    @csrf
                    @foreach ($options as $opt)
                        <label class="flex cursor-pointer items-start gap-3.5 rounded-2xl border border-[#e3e4df] bg-white p-4 transition-colors hover:border-[#627e4a]">
                            <input type="radio" name="option_id" value="{{ $opt->id }}" required class="mt-1 h-4.5 w-4.5 accent-[#627e4a]">
                            <div>
                                <div class="text-[15px] font-semibold text-[#141414]">{{ $opt->label }}</div>
                                <div class="mt-0.5 text-[13px] text-[#5c5c5c]">{{ $opt->description }}</div>
                            </div>
                        </label>
                    @endforeach
                    @error('option_id') <p class="text-[12.5px] text-[#9b4a4a]">{{ $message }}</p> @enderror

                    <div class="pt-2">
                        <button type="submit" class="btn-obsidian inline-flex h-12 items-center gap-2 px-7 text-[14px] font-medium">
                            <span>Kirim Penilaian</span>
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </button>
                    </div>
                </form>
            @else
                <div class="mt-5 rounded-xl bg-[#fbfdfb] px-4 py-3 text-[13px] text-[#4f6d37] ring-1 ring-[#e2edd8]">
                    Anda telah memberikan suara pada sesi ini. Berikut hasil akumulasi suara secara transparan:
                </div>
            @endunless

            {{-- Live Olive Progress Bar Results --}}
            <div class="mt-8 border-t border-[#ececec] pt-7">
                <div class="flex items-center justify-between">
                    <h3 class="font-mono-tech text-[11px] uppercase tracking-wider text-[#8d8d8d]">Hasil Polling Saat Ini</h3>
                    <span class="font-mono-tech text-[11px] text-[#627e4a]">Total 100% terverifikasi</span>
                </div>

                <div class="mt-5 space-y-5">
                    @foreach ($options as $opt)
                        @php
                            $pct = $totalVotes > 0 ? round(($opt->votes / $totalVotes) * 100, 1) : 0;
                        @endphp
                        <div>
                            <div class="flex items-baseline justify-between gap-2 text-[14px]">
                                <span class="font-medium text-[#141414]">{{ $opt->label }}</span>
                                <span class="font-mono-tech text-[12px] text-[#5c5c5c]">
                                    {{ number_format($opt->votes, 0, ',', '.') }} suara ({{ $pct }}%)
                                </span>
                            </div>
                            <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-[#ecece8]">
                                <div class="h-full rounded-full bg-[#627e4a]" style="width: {{ $pct }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
