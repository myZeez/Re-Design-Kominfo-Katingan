@props([
    'title' => 'Beranda',
    'description' => 'Portal resmi Dinas Komunikasi, Informatika, Persandian, dan Statistik (DISKOMINFOSANTIK) Kabupaten Katingan — Layanan TIK, Help Desk, Smart City CCTV, dan Informasi Publik.',
    'hideNavbar' => false,
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — DISKOMINFOSANTIK Kabupaten Katingan</title>
    <meta name="description" content="{{ $description }}">
    <meta property="og:title" content="{{ $title }} — DISKOMINFOSANTIK Kabupaten Katingan">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:image" content="{{ url('/images/katingan-office.jpg') }}">
    <meta property="og:type" content="website">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&family=Newsreader:opsz,wght@6..72,400..500&display=swap" rel="stylesheet">

    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#fdfdfd] text-[#141414] antialiased selection:bg-[#e7f0fc] selection:text-[#111]">
    <a href="#konten-utama" class="skip-link visually-hidden">Lewati ke konten utama</a>

    @unless($hideNavbar)
        {{-- Internal pages embed navbar inside their Atmospheric Banner; layout keeps slot clean --}}
    @endunless

    <main>
        {{ $slot }}
    </main>

    <x-footer />

    {{-- Global Command Search Native <dialog> --}}
    <dialog id="global-search-dialog" closedby="any" aria-labelledby="global-search-title" class="w-[min(92vw,600px)]">
        <div class="border-b border-[#ececec] px-5 py-4">
            <h1 id="global-search-title" class="visually-hidden">Pencarian Portal DISKOMINFOSANTIK</h1>
            <search>
                <div class="flex items-center gap-3">
                    <x-icon name="search" class="h-4.5 w-4.5 text-[#6e6e6e]" />
                    <label for="global-search-input" class="visually-hidden">Cari layanan, berita, bidang, dokumen, atau CCTV</label>
                    <input id="global-search-input"
                           type="search"
                           autocomplete="off"
                           autocorrect="off"
                           spellcheck="false"
                           placeholder="Cari layanan, berita, bidang, dokumen, atau CCTV..."
                           class="w-full bg-transparent text-[15px] text-[#141414] placeholder:text-[#8d8d8d] focus:outline-none">
                    <button type="button" data-dialog-close aria-label="Tutup Pencarian"
                            class="rounded-md border border-[#ececec] px-2 py-1 font-mono-tech text-[10.5px] text-[#6e6e6e] hover:bg-[#f6f6f1]">
                        ESC
                    </button>
                </div>
            </search>
        </div>
        <div id="global-search-results" class="max-h-[58dvh] overflow-y-auto p-2.5"></div>
        <div class="flex items-center justify-between border-t border-[#f0f0ed] bg-[#fafafa] px-5 py-2.5 font-mono-tech text-[10.5px] text-[#8d8d8d]">
            <span>Pencarian cepat lintas layanan & publikasi</span>
            <span>DISKOMINFOSANTIK Kab. Katingan</span>
        </div>
    </dialog>

    <script id="global-search-data" type="application/json">{!! json_encode(\App\Services\KominfoData::searchIndex(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

    @stack('scripts')
</body>
</html>
