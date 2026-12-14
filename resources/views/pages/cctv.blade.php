<x-layouts.app title="Smart City CCTV" description="Pemantauan kamera Smart City CCTV secara interaktif melalui peta wilayah dan tampilan multi-kamera Kota Kasongan, Kabupaten Katingan.">
    @push('head')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    @endpush

    <x-banner eyebrow="SMART CITY · PEMANTAUAN RUANG PUBLIK"
              title="Smart City CCTV Katingan"
              subtitle="Pantau kondisi arus lalu lintas, jembatan, dan ruang publik strategis di Kota Kasongan melalui peta interaktif atau tampilan seluruh kamera."
              :breadcrumbs="[['label' => 'Smart City CCTV']]">
        <div role="tablist" aria-label="Mode Tampilan CCTV" class="mx-auto grid w-full max-w-sm grid-cols-1 gap-1 rounded-[13px] bg-white p-1 shadow-xs min-[360px]:grid-cols-2 sm:inline-flex sm:w-auto sm:max-w-none">
            <button type="button" data-cctv-mode="map" aria-selected="true"
                    class="rounded-[10px] bg-[#1b1b1b] px-3 py-2 text-[12px] font-medium text-white transition-colors sm:px-4 sm:py-2.5 sm:text-[13px]">
                Tampilan Peta
            </button>
            <button type="button" data-cctv-mode="grid" aria-selected="false"
                    class="rounded-[10px] bg-transparent px-3 py-2 text-[12px] font-medium text-[#3c3c3c] transition-colors hover:bg-[#f6f6f1] sm:px-4 sm:py-2.5 sm:text-[13px]">
                Semua Kamera
            </button>
        </div>
    </x-banner>

    <div class="mx-auto mt-4 max-w-[1440px] px-2.5 min-[380px]:px-3.5 sm:mt-6 sm:px-4">
        {{-- MAP VIEW --}}
        <div id="cctv-map-view" class="grid gap-3.5 sm:gap-4 lg:grid-cols-12">
            <div class="bento-panel overflow-hidden p-2 sm:p-3 lg:col-span-8">
                <div id="katingan-cctv-map" class="h-[320px] w-full rounded-[18px] bg-[#e7f0fc] sm:h-[540px] sm:rounded-[26px]" aria-label="Peta sebaran CCTV Kabupaten Katingan"></div>
            </div>

            <aside class="bento-panel flex flex-col justify-between p-4 min-[380px]:p-5 sm:p-6 lg:col-span-4">
                <div>
                    <div class="flex items-center justify-between">
                        <h2 class="font-editorial text-[26px] leading-none text-[#111]">Titik Kamera</h2>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#fbfdfb] px-2.5 py-0.5 font-mono-tech text-[10.5px] text-[#5b7338] ring-1 ring-[#e7eee0]">
                            <span class="h-2 w-2 rounded-full bg-[#7cc36a]"></span>
                            {{ collect($cameras)->where('status', 'online')->count() }}/{{ count($cameras) }} Online
                        </span>
                    </div>

                    <div class="mt-4 space-y-2">
                        @foreach ($cameras as $cam)
                            <button type="button"
                                    data-focus-cam="{{ $cam['id'] }}"
                                    class="flex w-full items-start justify-between gap-3 rounded-xl border border-[#f0f0ed] bg-white p-3.5 text-left transition-colors hover:border-[#627e4a]">
                                <div class="min-w-0">
                                    <div class="text-[13.5px] font-medium text-[#141414]">{{ $cam['name'] }}</div>
                                    <div class="mt-0.5 font-mono-tech text-[10.5px] text-[#8d8d8d]">{{ $cam['area'] }} · {{ $cam['resolution'] }}</div>
                                </div>
                                <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full {{ $cam['status'] === 'online' ? 'bg-[#7cc36a]' : 'bg-[#9b4a4a]' }}"
                                      title="{{ $cam['status'] }}"></span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="mt-5 rounded-xl bg-white p-4 text-[12.5px] leading-relaxed text-[#5c5c5c] border border-[#f0f0ed]">
                    Membutuhkan arsip rekaman CCTV untuk keperluan resmi? Ajukan melalui
                    <a href="{{ route('pengajuan', ['kategori' => 'Data Rekaman CCTV']) }}" class="font-medium text-[#141414] underline hover:text-[#627e4a]">Help Desk Data Rekaman CCTV</a>.
                </div>
            </aside>
        </div>

        {{-- GRID ALL CAMERAS VIEW --}}
        <div id="cctv-grid-view" class="hidden grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($cameras as $cam)
                <article id="{{ $cam['id'] }}" class="bento-panel overflow-hidden p-4">
                    <div class="relative overflow-hidden rounded-[20px] bg-[#141414]">
                        <img src="{{ $cam['preview'] }}" alt="Tangkapan kamera {{ $cam['name'] }}" class="h-52 w-full object-cover opacity-95">
                        <div class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-black/65 px-2.5 py-1 font-mono-tech text-[10px] text-white backdrop-blur-sm">
                            <span class="h-2 w-2 rounded-full {{ $cam['status'] === 'online' ? 'bg-[#7cc36a]' : 'bg-[#d97757]' }}"></span>
                            <span>{{ $cam['status'] === 'online' ? 'LIVE FEED' : 'MAINTENANCE' }}</span>
                        </div>
                        <div class="absolute bottom-3 right-3 rounded-md bg-black/60 px-2 py-0.5 font-mono-tech text-[10px] text-white/90">
                            {{ $cam['resolution'] }}
                        </div>
                    </div>
                    <div class="mt-4 px-1">
                        <div class="font-mono-tech text-[10.5px] text-[#627e4a]">{{ $cam['area'] }}</div>
                        <h2 class="mt-1 text-[16px] font-semibold text-[#141414]">{{ $cam['name'] }}</h2>
                        <p class="mt-1 text-[13px] leading-relaxed text-[#5c5c5c]">{{ $cam['description'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>

    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin="" defer></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const cameras = @json($cameras);
                const mapView = document.getElementById('cctv-map-view');
                const gridView = document.getElementById('cctv-grid-view');
                const modeBtns = document.querySelectorAll('[data-cctv-mode]');

                modeBtns.forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const mode = btn.dataset.cctvMode;
                        modeBtns.forEach((b) => {
                            const active = b.dataset.cctvMode === mode;
                            b.setAttribute('aria-selected', active ? 'true' : 'false');
                            b.classList.toggle('bg-[#1b1b1b]', active);
                            b.classList.toggle('text-white', active);
                            b.classList.toggle('bg-transparent', !active);
                            b.classList.toggle('text-[#3c3c3c]', !active);
                            b.classList.toggle('hover:bg-[#f6f6f1]', !active);
                        });
                        mapView.classList.toggle('hidden', mode !== 'map');
                        gridView.classList.toggle('hidden', mode !== 'grid');
                        if (mode === 'map' && window._katinganMap) {
                            setTimeout(() => window._katinganMap.invalidateSize(), 60);
                        }
                    });
                });

                const initMap = () => {
                    if (typeof L === 'undefined') return;
                    const map = L.map('katingan-cctv-map', { scrollWheelZoom: false }).setView([-1.886, 113.395], 13);
                    window._katinganMap = map;

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors',
                        maxZoom: 18,
                    }).addTo(map);

                    const markers = {};
                    cameras.forEach((cam) => {
                        const color = cam.status === 'online' ? '#627e4a' : '#9b4a4a';
                        const marker = L.circleMarker([cam.lat, cam.lng], {
                            radius: 9,
                            color: '#ffffff',
                            weight: 2.5,
                            fillColor: color,
                            fillOpacity: 0.95,
                        }).addTo(map);

                        marker.bindPopup(`
                            <div style="min-width:210px;font-family:Inter,sans-serif">
                                <img src="${cam.preview}" alt="${cam.name}" style="width:100%;height:105px;object-fit:cover;border-radius:10px;margin-bottom:8px">
                                <div style="font-size:13px;font-weight:600;color:#141414">${cam.name}</div>
                                <div style="font-size:11px;color:#627e4a;margin-top:2px">${cam.area} · ${cam.resolution}</div>
                                <p style="font-size:11.5px;color:#4a4a4a;margin:6px 0 0">${cam.description}</p>
                            </div>
                        `);
                        markers[cam.id] = marker;
                    });

                    document.querySelectorAll('[data-focus-cam]').forEach((btn) => {
                        btn.addEventListener('click', () => {
                            const cam = cameras.find((c) => c.id === btn.dataset.focusCam);
                            if (cam && markers[cam.id]) {
                                map.flyTo([cam.lat, cam.lng], 15, { duration: 0.6 });
                                markers[cam.id].openPopup();
                            }
                        });
                    });
                };

                // Wait briefly for deferred Leaflet script
                let tries = 0;
                const timer = setInterval(() => {
                    if (typeof L !== 'undefined') {
                        clearInterval(timer);
                        initMap();
                    } else if (++tries > 25) {
                        clearInterval(timer);
                    }
                }, 150);
            });
        </script>
    @endpush
</x-layouts.app>
