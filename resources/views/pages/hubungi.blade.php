<x-layouts.app title="Hubungi Kami" description="Alamat kantor, peta lokasi Kasongan Lama, nomor WhatsApp, email resmi, jam operasional, dan formulir pesan DISKOMINFOSANTIK Kabupaten Katingan.">
    <x-banner eyebrow="KONTAK RESMI · KASONGAN LAMA"
              title="Hubungi Kami"
              subtitle="Kirim pertanyaan, masukan, atau kunjungi Kantor DISKOMINFOSANTIK Kabupaten Katingan pada jam pelayanan kerja."
              :breadcrumbs="[['label' => 'Hubungi Kami']]" />

    <div class="mx-auto mt-4 max-w-[1440px] px-2.5 min-[380px]:px-3.5 sm:mt-6 sm:px-4">
        @if (session('success'))
            <div role="status" class="mb-5 flex items-center gap-3 rounded-2xl border border-[#cfe0c2] bg-[#fbfdfb] px-5 py-4 text-[14px] text-[#354c24]">
                <x-icon name="check" class="h-5 w-5 shrink-0 text-[#627e4a]" />
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid gap-4 sm:gap-5 lg:grid-cols-12">
            {{-- Contact Form --}}
            <section class="bento-panel p-5 min-[380px]:p-6 sm:p-10 lg:col-span-6" aria-labelledby="kirim-pesan-heading">
                <span class="font-mono-tech text-[11px] uppercase tracking-wider text-[#627e4a]">Formulir Pesan</span>
                <h2 id="kirim-pesan-heading" class="font-editorial mt-1.5 text-[34px] leading-none text-[#111]">Kirim Pesan Langsung</h2>
                <p class="mt-2 text-[13.5px] text-[#5c5c5c]">Untuk permohonan layanan teknis berbasis SLA, Anda juga dapat langsung menggunakan menu <a href="{{ route('pengajuan') }}" class="underline hover:text-[#111]">Help Desk Pengajuan</a>.</p>

                <form action="{{ route('hubungi.store') }}" method="POST" data-enhance-validation class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="c_name" class="mb-1.5 block text-[13.5px] font-medium">Nama Lengkap <span class="text-[#9b4a4a]" aria-hidden="true">*</span></label>
                        <input id="c_name" name="name" type="text" required autocomplete="name" value="{{ old('name') }}" class="field-input" placeholder="Nama lengkap Anda">
                        @error('name') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="c_contact" class="mb-1.5 block text-[13.5px] font-medium">Email atau Nomor WhatsApp <span class="text-[#9b4a4a]" aria-hidden="true">*</span></label>
                        <input id="c_contact" name="contact" type="text" required value="{{ old('contact') }}" class="field-input" placeholder="nama@email.com atau 08xxxxxxxxxx">
                        @error('contact') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="c_subject" class="mb-1.5 block text-[13.5px] font-medium">Subjek Pesan <span class="text-[#9b4a4a]" aria-hidden="true">*</span></label>
                        <input id="c_subject" name="subject" type="text" required value="{{ old('subject') }}" class="field-input" placeholder="Topik pertanyaan atau masukan">
                        @error('subject') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="c_message" class="mb-1.5 block text-[13.5px] font-medium">Isi Pesan <span class="text-[#9b4a4a]" aria-hidden="true">*</span></label>
                        <textarea id="c_message" name="message" rows="5" required minlength="10" class="field-input" placeholder="Tuliskan pesan Anda secara jelas...">{{ old('message') }}</textarea>
                        @error('message') <p class="mt-1 text-[12px] text-[#9b4a4a]">{{ $message }}</p> @enderror
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="btn-obsidian inline-flex h-12 items-center gap-2 px-7 text-[14px] font-medium">
                            <span>Kirim Pesan</span>
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </button>
                    </div>
                </form>
            </section>

            {{-- Map & Office Details --}}
            <div class="flex flex-col gap-5 lg:col-span-6">
                <section class="bento-panel overflow-hidden p-3">
                    <iframe title="Peta Lokasi Kantor DISKOMINFOSANTIK Kabupaten Katingan"
                            src="https://maps.google.com/maps?q={{ $agency['coordinates']['lat'] }},{{ $agency['coordinates']['lng'] }}&z=16&output=embed"
                            class="h-72 w-full rounded-[24px] border-0 sm:h-80"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                </section>

                <section class="bento-panel flex-1 p-5 min-[380px]:p-6 sm:p-8">
                    <span class="font-mono-tech text-[11px] uppercase tracking-wider text-[#627e4a]">Informasi Kantor</span>
                    <h2 class="font-editorial mt-1.5 break-words text-[26px] leading-none text-[#111] sm:text-[30px]">{{ $agency['short_name'] }} {{ $agency['regency'] }}</h2>

                    <dl class="mt-5 space-y-3.5 text-[14px]">
                        <div class="flex items-start gap-3">
                            <x-icon name="map-pin" class="mt-0.5 h-4.5 w-4.5 shrink-0 text-[#627e4a]" />
                            <div>
                                <dt class="font-mono-tech text-[10.5px] uppercase text-[#8d8d8d]">Alamat</dt>
                                <dd class="mt-0.5 text-[#262626]">{{ $agency['address'] }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <x-icon name="phone" class="mt-0.5 h-4.5 w-4.5 shrink-0 text-[#627e4a]" />
                            <div>
                                <dt class="font-mono-tech text-[10.5px] uppercase text-[#8d8d8d]">Telepon / WhatsApp</dt>
                                <dd class="mt-0.5">
                                    <a href="{{ $agency['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="font-medium text-[#141414] hover:text-[#627e4a]">{{ $agency['phone'] }}</a>
                                </dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <x-icon name="mail" class="mt-0.5 h-4.5 w-4.5 shrink-0 text-[#627e4a]" />
                            <div>
                                <dt class="font-mono-tech text-[10.5px] uppercase text-[#8d8d8d]">Email Resmi</dt>
                                <dd class="mt-0.5">
                                    <a href="mailto:{{ $agency['email'] }}" class="break-all font-mono-tech text-[12px] text-[#141414] hover:text-[#627e4a] sm:text-[13px]">{{ $agency['email'] }}</a>
                                </dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <x-icon name="clock" class="mt-0.5 h-4.5 w-4.5 shrink-0 text-[#627e4a]" />
                            <div>
                                <dt class="font-mono-tech text-[10.5px] uppercase text-[#8d8d8d]">Jam Operasional</dt>
                                <dd class="mt-0.5 text-[#262626]">
                                    {{ $agency['hours'][0] }}<br>{{ $agency['hours'][1] }}
                                </dd>
                            </div>
                        </div>
                    </dl>
                </section>
            </div>
        </div>
    </div>
</x-layouts.app>
