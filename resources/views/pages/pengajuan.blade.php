<x-layouts.app title="Help Desk Pengajuan" description="Ajukan permohonan layanan TIK, lacak status tiket, dan pantau daftar pengajuan resmi DISKOMINFOSANTIK Kabupaten Katingan.">
    <x-banner eyebrow="HELP DESK · 11 KATEGORI LAYANAN"
              title="Pengajuan Layanan TIK"
              subtitle="Formulir pengajuan resmi berbasis tiket transparan bagi Perangkat Daerah, Kecamatan, Desa, dan ASN Kabupaten Katingan."
              :breadcrumbs="[['label' => 'Layanan', 'url' => route('katalog')], ['label' => 'Help Desk Pengajuan']]">
        <div class="mx-auto grid w-full max-w-md grid-cols-1 gap-1 rounded-[13px] bg-white p-1 shadow-xs min-[380px]:grid-cols-3 sm:inline-flex sm:w-auto sm:max-w-none">
            <a href="{{ route('pengajuan', ['tab' => 'baru']) }}"
               class="rounded-[10px] px-3 py-2 text-center text-[12px] font-medium transition-colors sm:px-4 sm:py-2.5 sm:text-[13px] {{ $activeTab === 'baru' ? 'bg-[#1b1b1b] text-white' : 'text-[#3c3c3c] hover:bg-[#f6f6f1]' }}">
                Ajukan Baru
            </a>
            <a href="{{ route('pengajuan', ['tab' => 'lacak']) }}"
               class="rounded-[10px] px-3 py-2 text-center text-[12px] font-medium transition-colors sm:px-4 sm:py-2.5 sm:text-[13px] {{ $activeTab === 'lacak' ? 'bg-[#1b1b1b] text-white' : 'text-[#3c3c3c] hover:bg-[#f6f6f1]' }}">
                Lacak Tiket
            </a>
            <a href="{{ route('pengajuan', ['tab' => 'daftar']) }}"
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
            {{-- MAIN CONTENT (8 cols) --}}
            <div class="lg:col-span-8">
                @if ($activeTab === 'baru')
                    <section class="bento-panel p-4 min-[380px]:p-6 sm:p-10" aria-labelledby="form-pengajuan-title">
                        <div class="border-b border-[#ececec] pb-4 sm:pb-5">
                            <h2 id="form-pengajuan-title" class="font-editorial text-[26px] leading-none text-[#111] sm:text-[32px]">Formulir Pengajuan Baru</h2>
                            <p class="mt-2 text-[13.5px] text-[#5c5c5c]">Lengkapi data pemohon, detail layanan yang diajukan, dan unggah surat pengantar resmi (PDF/JPG/PNG, maks. 5 MB).</p>
                        </div>

                        <form action="{{ route('pengajuan.store') }}" method="POST" enctype="multipart/form-data" data-enhance-validation class="mt-6 space-y-7">
                            @csrf

                            <fieldset class="space-y-4">
                                <legend class="font-mono-tech text-[11px] uppercase tracking-wider text-[#627e4a]">1. Data Pemohon</legend>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="applicant_name" class="mb-1.5 block text-[13.5px] font-medium text-[#141414]">Nama Lengkap <span class="text-[#9b4a4a]" aria-hidden="true">*</span></label>
                                        <input id="applicant_name" name="applicant_name" type="text" required autocomplete="name" value="{{ old('applicant_name') }}" class="field-input" placeholder="Nama lengkap & gelar">
                                        @error('applicant_name') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="agency_unit" class="mb-1.5 block text-[13.5px] font-medium text-[#141414]">Perangkat Daerah / Unit Kerja <span class="text-[#9b4a4a]" aria-hidden="true">*</span></label>
                                        <input id="agency_unit" name="agency_unit" type="text" required autocomplete="organization" value="{{ old('agency_unit') }}" class="field-input" placeholder="Contoh: Kecamatan Katingan Hilir">
                                        @error('agency_unit') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="email" class="mb-1.5 block text-[13.5px] font-medium text-[#141414]">Alamat Email <span class="text-[#9b4a4a]" aria-hidden="true">*</span></label>
                                        <input id="email" name="email" type="email" required autocomplete="email" autocorrect="off" autocapitalize="none" value="{{ old('email') }}" class="field-input" placeholder="nama@katingankab.go.id">
                                        @error('email') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="phone" class="mb-1.5 block text-[13.5px] font-medium text-[#141414]">Nomor WhatsApp Aktif <span class="text-[#9b4a4a]" aria-hidden="true">*</span></label>
                                        <input id="phone" name="phone" type="tel" required autocomplete="tel" inputmode="tel" value="{{ old('phone') }}" class="field-input" placeholder="08xxxxxxxxxx">
                                        @error('phone') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="space-y-4 border-t border-[#ececec] pt-6">
                                <legend class="font-mono-tech text-[11px] uppercase tracking-wider text-[#627e4a]">2. Detail Pengajuan</legend>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="category" class="mb-1.5 block text-[13.5px] font-medium text-[#141414]">Kategori Layanan <span class="text-[#9b4a4a]" aria-hidden="true">*</span></label>
                                        <select id="category" name="category" required class="field-input">
                                            <option value="">— Pilih kategori layanan —</option>
                                            @foreach ($categoryStats as $cat)
                                                <option value="{{ $cat['name'] }}" @selected(old('category', $selectedCategory) === $cat['name'])>
                                                    {{ $cat['name'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="target_date" class="mb-1.5 block text-[13.5px] font-medium text-[#141414]">Target Tanggal Dibutuhkan</label>
                                        <input id="target_date" name="target_date" type="date" value="{{ old('target_date') }}" class="field-input">
                                        @error('target_date') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                <div>
                                    <label for="subject" class="mb-1.5 block text-[13.5px] font-medium text-[#141414]">Perihal / Judul Pengajuan <span class="text-[#9b4a4a]" aria-hidden="true">*</span></label>
                                    <input id="subject" name="subject" type="text" required value="{{ old('subject') }}" class="field-input" placeholder="Ringkasan singkat permohonan Anda">
                                    @error('subject') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="description" class="mb-1.5 block text-[13.5px] font-medium text-[#141414]">Uraian Kebutuhan <span class="text-[#9b4a4a]" aria-hidden="true">*</span></label>
                                    <textarea id="description" name="description" rows="4" required minlength="15" class="field-input" placeholder="Jelaskan spesifikasi, lokasi, jadwal, atau jumlah akun yang dibutuhkan...">{{ old('description') }}</textarea>
                                    @error('description') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                                </div>
                            </fieldset>

                            <fieldset class="space-y-3 border-t border-[#ececec] pt-6">
                                <legend class="font-mono-tech text-[11px] uppercase tracking-wider text-[#627e4a]">3. Lampiran Surat Pengantar</legend>
                                <div>
                                    <label for="attachment" class="mb-1.5 block text-[13.5px] font-medium text-[#141414]">Unggah Surat Pengantar (PDF, JPG, PNG · maks. 5 MB)</label>
                                    <input id="attachment" name="attachment" type="file" accept=".pdf,.jpg,.jpeg,.png" aria-describedby="attachment-help"
                                           class="field-input file:mr-4 file:rounded-lg file:border-0 file:bg-[#1e1e1e] file:px-3.5 file:py-1.5 file:text-[12px] file:font-medium file:text-white">
                                    <p id="attachment-help" class="mt-1.5 text-[12px] text-[#6e6e6e]">Disarankan melampirkan surat pengantar bertanda tangan pimpinan unit kerja untuk mempercepat verifikasi.</p>
                                    @error('attachment') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                                </div>
                            </fieldset>

                            <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#ececec] pt-6">
                                <span class="font-mono-tech text-[11px] text-[#6e6e6e]">Nomor tiket diterbitkan otomatis setelah dikirim.</span>
                                <button type="submit" class="btn-obsidian inline-flex h-12 items-center gap-2 px-7 text-[14px] font-medium">
                                    <span>Kirim Pengajuan</span>
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </button>
                            </div>
                        </form>
                    </section>
                @elseif ($activeTab === 'lacak')
                    <section class="bento-panel p-4 min-[380px]:p-6 sm:p-10" aria-labelledby="lacak-title">
                        <h2 id="lacak-title" class="font-editorial text-[26px] leading-none text-[#111] sm:text-[32px]">Lacak Status Tiket Pengajuan</h2>
                        <p class="mt-2 text-[13.5px] text-[#5c5c5c]">Masukkan kode tiket (contoh: <code class="font-mono-tech text-[#141414]">KTG-PGJ-2026-0247</code>) atau alamat email pemohon.</p>

                        <search class="mt-5">
                            <form action="{{ route('pengajuan') }}" method="GET" class="flex flex-col gap-2.5 sm:flex-row">
                                <input type="hidden" name="tab" value="lacak">
                                <label for="track-kode" class="visually-hidden">Kode tiket atau email</label>
                                <input id="track-kode" name="kode" type="search" value="{{ $trackQuery }}" placeholder="Masukkan kode tiket atau email..." class="field-input">
                                <button type="submit" class="btn-obsidian h-[46px] shrink-0 px-6 text-[13.5px] font-medium">Lacak Tiket</button>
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
                                        @php
                                            $badgeColor = match($trackedTicket->status) {
                                                'selesai' => 'bg-[#fbfdfb] text-[#4f6d37] ring-[#d7e6cb]',
                                                'diproses' => 'bg-[#e7f0fc] text-[#3b55f0] ring-[#cdddf8]',
                                                'ditolak' => 'bg-[#fdf2f2] text-[#9b4a4a] ring-[#f0d0d0]',
                                                default => 'bg-[#f6f6f1] text-[#5c5c5c] ring-[#e4e4dc]',
                                            };
                                        @endphp
                                        <span class="rounded-full px-3 py-1 font-mono-tech text-[11px] uppercase ring-1 {{ $badgeColor }}">
                                            {{ $trackedTicket->status }}
                                        </span>
                                    </div>

                                    {{-- Progress Stepper --}}
                                    @php
                                        $stepIndex = match($trackedTicket->status) {
                                            'menunggu' => 1,
                                            'diproses' => 2,
                                            'selesai' => 3,
                                            default => 1,
                                        };
                                    @endphp
                                    <div class="mt-6 grid grid-cols-3 gap-2">
                                        @foreach ([1 => '1. Diterima', 2 => '2. Diproses Tim', 3 => '3. Selesai'] as $n => $label)
                                            <div>
                                                <div class="h-1.5 rounded-full {{ $stepIndex >= $n ? 'bg-[#627e4a]' : 'bg-[#ececec]' }}"></div>
                                                <div class="mt-2 font-mono-tech text-[11px] {{ $stepIndex >= $n ? 'text-[#141414]' : 'text-[#9a9a9a]' }}">{{ $label }}</div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="mt-5 rounded-xl bg-[#fafafa] p-4 text-[13.5px] leading-relaxed text-[#3c3c3c]">
                                        <div class="font-mono-tech text-[10.5px] uppercase text-[#8d8d8d]">Catatan Petugas</div>
                                        <p class="mt-1">{{ $trackedTicket->admin_note }}</p>
                                    </div>
                                </div>
                            @else
                                <div class="mt-6 rounded-2xl border border-dashed border-[#d9dad7] bg-white p-8 text-center text-[14px] text-[#5c5c5c]">
                                    Tiket dengan kata kunci <strong>"{{ $trackQuery }}"</strong> tidak ditemukan. Periksa kembali penulisan kode tiket Anda.
                                </div>
                            @endif
                        @else
                            <div class="mt-6 rounded-2xl border border-[#f0f0ed] bg-white p-5">
                                <div class="font-mono-tech text-[10.5px] uppercase text-[#8d8d8d]">Contoh Tiket Aktif untuk Dicoba</div>
                                <div class="mt-3 flex flex-wrap gap-2">
                                    @foreach ($tickets->take(3) as $sample)
                                        <a href="{{ route('pengajuan', ['tab' => 'lacak', 'kode' => $sample->ticket_code]) }}"
                                           class="rounded-lg bg-[#f6f6f1] px-3 py-1.5 font-mono-tech text-[11.5px] text-[#141414] hover:bg-[#1e1e1e] hover:text-white">
                                            {{ $sample->ticket_code }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </section>
                @else
                    <section class="bento-panel p-4 min-[380px]:p-6 sm:p-10" aria-labelledby="daftar-title">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 id="daftar-title" class="font-editorial text-[26px] leading-none text-[#111] sm:text-[32px]">Daftar Pengajuan Terbaru</h2>
                                @if ($filterCategory)
                                    <p class="mt-2 text-[13px] text-[#627e4a]">Filter kategori: <strong>{{ $filterCategory }}</strong> · <a href="{{ route('pengajuan', ['tab' => 'daftar']) }}" class="underline">Reset</a></p>
                                @endif
                            </div>
                            <a href="{{ route('pengajuan', ['tab' => 'baru']) }}" class="btn-obsidian inline-flex h-10 items-center px-4 text-[12.5px] font-medium">+ Ajukan Baru</a>
                        </div>

                        <div class="mt-6 divide-y divide-[#ececec] rounded-2xl border border-[#f0f0ed] bg-white px-5">
                            @forelse ($tickets as $t)
                                <div class="flex flex-col justify-between gap-3 py-4 sm:flex-row sm:items-center">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2 font-mono-tech text-[11px]">
                                            <a href="{{ route('pengajuan', ['tab' => 'lacak', 'kode' => $t->ticket_code]) }}" class="font-medium text-[#627e4a] hover:underline">{{ $t->ticket_code }}</a>
                                            <span class="text-[#bdbdbd]">·</span>
                                            <span class="text-[#6e6e6e]">{{ $t->category }}</span>
                                        </div>
                                        <div class="mt-1 text-[14.5px] font-medium text-[#141414]">{{ $t->subject }}</div>
                                        <div class="mt-0.5 text-[12.5px] text-[#6e6e6e]">{{ $t->agency_unit }} · {{ $t->created_at->format('d M Y') }}</div>
                                    </div>
                                    <span class="w-fit shrink-0 rounded-full bg-[#f6f6f1] px-3 py-1 font-mono-tech text-[10.5px] uppercase text-[#3c3c3c]">{{ $t->status }}</span>
                                </div>
                            @empty
                                <p class="py-8 text-center text-[13.5px] text-[#6e6e6e]">Belum ada data pengajuan untuk filter ini.</p>
                            @endforelse
                        </div>
                    </section>
                @endif
            </div>

            {{-- SIDEBAR (4 cols): 11 Kategori + SOP Viewer + WhatsApp --}}
            <aside class="space-y-4 lg:col-span-4">
                <div class="bento-panel p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-[14px] font-semibold text-[#141414]">Kategori Pengajuan</h2>
                        <span class="font-mono-tech text-[11px] text-[#627e4a]">{{ $totalTickets }} tiket</span>
                    </div>
                    <div class="mt-4 space-y-1.5">
                        @foreach ($categoryStats as $cat)
                            <a href="{{ route('pengajuan', ['tab' => 'daftar', 'filter' => $cat['name']]) }}"
                               class="flex items-center justify-between gap-3 rounded-xl px-3 py-2 text-[12.5px] transition-colors {{ $filterCategory === $cat['name'] ? 'bg-[#1b1b1b] text-white' : 'bg-white text-[#262626] hover:bg-[#f6f6f1]' }}">
                                <span class="truncate">{{ $cat['name'] }}</span>
                                <span class="font-mono-tech text-[11px] {{ $filterCategory === $cat['name'] ? 'text-white/80' : 'text-[#8d8d8d]' }}">{{ $cat['count'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="bento-panel p-6">
                    <div class="font-mono-tech text-[10.5px] uppercase tracking-wider text-[#627e4a]">Panduan Resmi</div>
                    <h2 class="mt-1 text-[16px] font-semibold text-[#141414]">Standar Operasional Prosedur</h2>
                    <p class="mt-1.5 text-[13px] leading-relaxed text-[#5c5c5c]">Periksa persyaratan dan janji waktu layanan (SLA) sebelum mengirim permohonan.</p>
                    <div class="mt-4 flex flex-col gap-2">
                        <button type="button" data-dialog-open="sop-viewer-dialog" class="btn-obsidian h-10 w-full text-[13px] font-medium">
                            Buka Ringkasan SOP
                        </button>
                        <a href="{{ route('unduhan', ['search' => 'SOP']) }}" class="btn-white-crisp inline-flex h-10 w-full items-center justify-center border border-[#ececec] text-[12.5px] font-medium">
                            Unduh PDF SOP Lengkap →
                        </a>
                    </div>
                </div>

                <div class="bento-panel p-6">
                    <h2 class="text-[14px] font-semibold text-[#141414]">Butuh Bantuan Langsung?</h2>
                    <p class="mt-1.5 text-[12.5px] leading-relaxed text-[#5c5c5c]">
                        {{ $agency['hours'][0] }}<br>{{ $agency['hours'][1] }}
                    </p>
                    <a href="{{ $agency['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer"
                       class="mt-4 inline-flex h-10 w-full items-center justify-center gap-2 rounded-lg bg-[#627e4a] text-[13px] font-medium text-white hover:bg-[#536c3e]">
                        <x-icon name="phone" class="h-3.5 w-3.5" />
                        <span>WhatsApp Help Desk</span>
                    </a>
                </div>
            </aside>
        </div>
    </div>

    {{-- Native SOP Viewer <dialog> --}}
    <dialog id="sop-viewer-dialog" closedby="any" aria-labelledby="sop-dialog-title" class="w-[min(94vw,660px)]">
        <div class="flex items-center justify-between border-b border-[#ececec] px-6 py-4">
            <h1 id="sop-dialog-title" class="font-editorial text-[26px] text-[#111]">Ringkasan SOP Layanan Help Desk</h1>
            <button type="button" data-dialog-close aria-label="Tutup SOP" class="flex h-9 w-9 items-center justify-center rounded-lg hover:bg-[#f6f6f1]">
                <x-icon name="x" class="h-4.5 w-4.5" />
            </button>
        </div>
        <div class="max-h-[68dvh] divide-y divide-[#ececec] overflow-y-auto px-6 py-2">
            @foreach ($sops as $sop)
                <div class="py-4">
                    <div class="flex items-center justify-between gap-2 font-mono-tech text-[11px]">
                        <span class="text-[#627e4a]">{{ $sop['code'] }}</span>
                        <span class="rounded-md bg-[#f6f6f1] px-2 py-0.5 text-[#3c3c3c]">{{ $sop['sla'] }}</span>
                    </div>
                    <h2 class="mt-1.5 text-[15px] font-semibold text-[#141414]">{{ $sop['title'] }}</h2>
                    <p class="mt-1 text-[13.5px] leading-relaxed text-[#4a4a4a]">{{ $sop['summary'] }}</p>
                </div>
            @endforeach
        </div>
        <div class="flex justify-end border-t border-[#ececec] bg-[#fafafa] px-6 py-4">
            <a href="{{ route('unduhan', ['search' => 'SOP']) }}" class="btn-obsidian inline-flex h-10 items-center px-5 text-[13px] font-medium">Unduh Berkas PDF SOP</a>
        </div>
    </dialog>
</x-layouts.app>
