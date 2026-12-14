<x-layouts.app title="Help Desk Keluhan" description="Laporkan gangguan jaringan intranet/internet atau error aplikasi khusus Kabupaten Katingan secara cepat dan terpantau.">
    <x-banner eyebrow="HELP DESK · PENANGANAN GANGGUAN"
              title="Laporan Keluhan TIK"
              subtitle="Kanal resmi pelaporan gangguan jaringan internet/intranet dan kendala aplikasi yang dikelola DISKOMINFOSANTIK Kabupaten Katingan."
              :breadcrumbs="[['label' => 'Layanan', 'url' => route('katalog')], ['label' => 'Help Desk Keluhan']]">
        <div class="mx-auto grid w-full max-w-md grid-cols-1 gap-1 rounded-[13px] bg-white p-1 shadow-xs min-[380px]:grid-cols-3 sm:inline-flex sm:w-auto sm:max-w-none">
            <a href="{{ route('keluhan', ['tab' => 'baru']) }}"
               class="rounded-[10px] px-3 py-2 text-center text-[12px] font-medium transition-colors sm:px-4 sm:py-2.5 sm:text-[13px] {{ $activeTab === 'baru' ? 'bg-[#1b1b1b] text-white' : 'text-[#3c3c3c] hover:bg-[#f6f6f1]' }}">
                Ajukan Keluhan
            </a>
            <a href="{{ route('keluhan', ['tab' => 'lacak']) }}"
               class="rounded-[10px] px-3 py-2 text-center text-[12px] font-medium transition-colors sm:px-4 sm:py-2.5 sm:text-[13px] {{ $activeTab === 'lacak' ? 'bg-[#1b1b1b] text-white' : 'text-[#3c3c3c] hover:bg-[#f6f6f1]' }}">
                Lacak Tiket
            </a>
            <a href="{{ route('keluhan', ['tab' => 'daftar']) }}"
               class="rounded-[10px] px-3 py-2 text-center text-[12px] font-medium transition-colors sm:px-4 sm:py-2.5 sm:text-[13px] {{ $activeTab === 'daftar' ? 'bg-[#1b1b1b] text-white' : 'text-[#3c3c3c] hover:bg-[#f6f6f1]' }}">
                Daftar
            </a>
        </div>
    </x-banner>

    <div class="mx-auto mt-4 max-w-[1440px] px-2.5 min-[380px]:px-3.5 sm:mt-6 sm:px-4">
        @if (session('success'))
            <div role="status" class="mb-5 flex items-start gap-3 rounded-2xl border border-[#cfe0c2] bg-[#fbfdfb] px-5 py-4 text-[14px] text-[#354c24]">
                <x-icon name="check" class="mt-0.5 h-5 w-5 shrink-0 text-[#627e4a]" />
                <div>{{ session('success') }}</div>
            </div>
        @endif

        <div class="grid gap-5 lg:grid-cols-12">
            <div class="lg:col-span-8">
                @if ($activeTab === 'baru')
                    <section class="bento-panel p-4 min-[380px]:p-6 sm:p-10" aria-labelledby="form-keluhan-title">
                        <div class="border-b border-[#ececec] pb-4 sm:pb-5">
                            <h2 id="form-keluhan-title" class="font-editorial text-[26px] leading-none text-[#111] sm:text-[32px]">Formulir Laporan Gangguan</h2>
                            <p class="mt-2 text-[13.5px] text-[#5c5c5c]">Standar waktu penanganan maksimal 3 hari kerja. Lampirkan tangkapan layar galat (opsional, maks. 5 MB) untuk mempercepat diagnosa.</p>
                        </div>

                        <form action="{{ route('keluhan.store') }}" method="POST" enctype="multipart/form-data" data-enhance-validation class="mt-6 space-y-6">
                            @csrf

                            <fieldset class="space-y-4">
                                <legend class="font-mono-tech text-[11px] uppercase tracking-wider text-[#627e4a]">1. Data Pelapor</legend>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="k_name" class="mb-1.5 block text-[13.5px] font-medium">Nama Pelapor <span class="text-[#9b4a4a]" aria-hidden="true">*</span></label>
                                        <input id="k_name" name="applicant_name" type="text" required autocomplete="name" value="{{ old('applicant_name') }}" class="field-input">
                                        @error('applicant_name') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="k_unit" class="mb-1.5 block text-[13.5px] font-medium">Perangkat Daerah / Lokasi <span class="text-[#9b4a4a]" aria-hidden="true">*</span></label>
                                        <input id="k_unit" name="agency_unit" type="text" required autocomplete="organization" value="{{ old('agency_unit') }}" class="field-input">
                                        @error('agency_unit') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="k_email" class="mb-1.5 block text-[13.5px] font-medium">Email <span class="text-[#9b4a4a]" aria-hidden="true">*</span></label>
                                        <input id="k_email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}" class="field-input">
                                        @error('email') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="k_phone" class="mb-1.5 block text-[13.5px] font-medium">Nomor WhatsApp <span class="text-[#9b4a4a]" aria-hidden="true">*</span></label>
                                        <input id="k_phone" name="phone" type="tel" required autocomplete="tel" value="{{ old('phone') }}" class="field-input">
                                        @error('phone') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="space-y-4 border-t border-[#ececec] pt-6">
                                <legend class="font-mono-tech text-[11px] uppercase tracking-wider text-[#627e4a]">2. Detail Gangguan</legend>
                                <div class="space-y-2.5">
                                    @foreach ($categoryStats as $idx => $cat)
                                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-[#e3e4df] bg-white px-4 py-3.5 hover:border-[#627e4a]">
                                            <input type="radio" name="category" value="{{ $cat['name'] }}" required @checked(old('category', $idx === 0 ? $cat['name'] : '') === $cat['name']) class="h-4 w-4 accent-[#627e4a]">
                                            <span class="text-[14px] font-medium text-[#141414]">{{ $cat['name'] }}</span>
                                        </label>
                                    @endforeach
                                </div>

                                <div>
                                    <label for="k_subject" class="mb-1.5 block text-[13.5px] font-medium">Ringkasan Kendala <span class="text-[#9b4a4a]" aria-hidden="true">*</span></label>
                                    <input id="k_subject" name="subject" type="text" required value="{{ old('subject') }}" class="field-input" placeholder="Contoh: Koneksi intranet lantai 2 terputus sejak pukul 09.00 WIB">
                                    @error('subject') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="k_desc" class="mb-1.5 block text-[13.5px] font-medium">Kronologi &amp; Detail Gangguan <span class="text-[#9b4a4a]" aria-hidden="true">*</span></label>
                                    <textarea id="k_desc" name="description" rows="4" required minlength="15" class="field-input" placeholder="Jelaskan waktu kejadian, perangkat terdampak, dan pesan galat yang muncul...">{{ old('description') }}</textarea>
                                    @error('description') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="k_file" class="mb-1.5 block text-[13.5px] font-medium">Bukti Foto / Tangkapan Layar (Opsional · maks. 5 MB)</label>
                                    <input id="k_file" name="attachment" type="file" accept=".pdf,.jpg,.jpeg,.png" class="field-input file:mr-4 file:rounded-lg file:border-0 file:bg-[#1e1e1e] file:px-3.5 file:py-1.5 file:text-[12px] file:text-white">
                                </div>
                            </fieldset>

                            <div class="flex justify-end border-t border-[#ececec] pt-5">
                                <button type="submit" class="btn-obsidian inline-flex h-12 items-center gap-2 px-7 text-[14px] font-medium">
                                    <span>Kirim Laporan Keluhan</span>
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </button>
                            </div>
                        </form>
                    </section>
                @elseif ($activeTab === 'lacak')
                    <section class="bento-panel p-4 min-[380px]:p-6 sm:p-10">
                        <h2 class="font-editorial text-[26px] leading-none text-[#111] sm:text-[32px]">Lacak Tiket Keluhan</h2>
                        <p class="mt-2 text-[13.5px] text-[#5c5c5c]">Masukkan kode tiket keluhan (contoh: <code class="font-mono-tech text-[#141414]">KTG-KLH-2026-0027</code>) atau email pelapor.</p>

                        <search class="mt-5">
                            <form action="{{ route('keluhan') }}" method="GET" class="flex flex-col gap-2.5 sm:flex-row">
                                <input type="hidden" name="tab" value="lacak">
                                <label for="keluhan-kode" class="visually-hidden">Kode tiket keluhan</label>
                                <input id="keluhan-kode" name="kode" type="search" value="{{ $trackQuery }}" placeholder="Masukkan kode tiket..." class="field-input">
                                <button type="submit" class="btn-obsidian h-[46px] shrink-0 px-6 text-[13.5px] font-medium">Lacak</button>
                            </form>
                        </search>

                        @if ($trackQuery !== '')
                            @if ($trackedTicket)
                                <div class="mt-6 rounded-2xl border border-[#ecece8] bg-white p-6">
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <div>
                                            <div class="font-mono-tech text-[12px] text-[#627e4a]">{{ $trackedTicket->ticket_code }}</div>
                                            <h3 class="mt-1 text-[18px] font-semibold text-[#141414]">{{ $trackedTicket->subject }}</h3>
                                            <p class="mt-1 text-[13px] text-[#6e6e6e]">{{ $trackedTicket->category }} · {{ $trackedTicket->agency_unit }}</p>
                                        </div>
                                        <span class="rounded-full bg-[#e7f0fc] px-3 py-1 font-mono-tech text-[11px] uppercase text-[#3b55f0]">{{ $trackedTicket->status }}</span>
                                    </div>
                                    <div class="mt-4 rounded-xl bg-[#fafafa] p-4 text-[13.5px] text-[#3c3c3c]">
                                        <div class="font-mono-tech text-[10.5px] uppercase text-[#8d8d8d]">Tindak Lanjut Teknis</div>
                                        <p class="mt-1">{{ $trackedTicket->admin_note }}</p>
                                    </div>
                                </div>
                            @else
                                <div class="mt-6 rounded-2xl border border-dashed border-[#d9dad7] bg-white p-8 text-center text-[14px] text-[#5c5c5c]">
                                    Tiket keluhan tidak ditemukan untuk kata kunci <strong>"{{ $trackQuery }}"</strong>.
                                </div>
                            @endif
                        @else
                            <div class="mt-6 flex flex-wrap gap-2">
                                @foreach ($tickets->take(3) as $sample)
                                    <a href="{{ route('keluhan', ['tab' => 'lacak', 'kode' => $sample->ticket_code]) }}"
                                       class="rounded-lg bg-white px-3 py-1.5 font-mono-tech text-[11.5px] text-[#141414] border border-[#ececec] hover:bg-[#1e1e1e] hover:text-white">
                                        {{ $sample->ticket_code }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </section>
                @else
                    <section class="bento-panel p-4 min-[380px]:p-6 sm:p-10">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 class="font-editorial text-[26px] leading-none text-[#111] sm:text-[32px]">Daftar Keluhan Terkini</h2>
                            <a href="{{ route('keluhan', ['tab' => 'baru']) }}" class="btn-obsidian inline-flex h-10 items-center px-4 text-[12.5px] font-medium">+ Lapor Baru</a>
                        </div>
                        <div class="mt-6 divide-y divide-[#ececec] rounded-2xl border border-[#f0f0ed] bg-white px-5">
                            @foreach ($tickets as $t)
                                <div class="flex flex-col justify-between gap-3 py-4 sm:flex-row sm:items-center">
                                    <div>
                                        <a href="{{ route('keluhan', ['tab' => 'lacak', 'kode' => $t->ticket_code]) }}" class="font-mono-tech text-[11px] font-medium text-[#627e4a] hover:underline">{{ $t->ticket_code }}</a>
                                        <div class="mt-1 text-[14.5px] font-medium text-[#141414]">{{ $t->subject }}</div>
                                        <div class="mt-0.5 text-[12.5px] text-[#6e6e6e]">{{ $t->agency_unit }} · {{ $t->category }}</div>
                                    </div>
                                    <span class="w-fit rounded-full bg-[#f6f6f1] px-3 py-1 font-mono-tech text-[10.5px] uppercase text-[#3c3c3c]">{{ $t->status }}</span>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            <aside class="space-y-4 lg:col-span-4">
                <div class="bento-panel p-6">
                    <h2 class="text-[14px] font-semibold text-[#141414]">Kategori Keluhan</h2>
                    <div class="mt-3.5 space-y-2">
                        @foreach ($categoryStats as $cat)
                            <a href="{{ route('keluhan', ['tab' => 'daftar', 'filter' => $cat['name']]) }}"
                               class="flex items-center justify-between gap-3 rounded-xl bg-white px-3.5 py-2.5 text-[12.5px] text-[#262626] hover:bg-[#f6f6f1]">
                                <span>{{ $cat['name'] }}</span>
                                <span class="font-mono-tech text-[11px] text-[#8d8d8d]">{{ $cat['count'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="bento-panel p-6">
                    <div class="font-mono-tech text-[10.5px] uppercase text-[#627e4a]">Informasi Penting</div>
                    <ul class="mt-3 space-y-2 text-[13px] leading-relaxed text-[#4a4a4a]">
                        <li>• SLA penanganan gangguan TIK maksimal <strong>3 hari kerja</strong>.</li>
                        <li>• Untuk pengaduan layanan publik umum nasional, tersedia pula kanal <a href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer" class="underline hover:text-[#111]">SP4N-LAPOR!</a>.</li>
                    </ul>
                    <a href="{{ $agency['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer"
                       class="mt-4 inline-flex h-10 w-full items-center justify-center gap-2 rounded-lg bg-[#627e4a] text-[13px] font-medium text-white hover:bg-[#536c3e]">
                        <x-icon name="phone" class="h-3.5 w-3.5" />
                        <span>Eskalasi via WhatsApp</span>
                    </a>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.app>
