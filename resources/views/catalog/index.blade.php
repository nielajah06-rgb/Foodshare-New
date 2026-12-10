@extends('layouts.app')

@section('title', 'FoodShare - Penyelamat Makanan Sisa Berkualitas')

@push('styles')
<style>
    .hero-slide-fade {
        transition: opacity 0.32s cubic-bezier(0.4, 0, 0.2, 1), transform 0.32s cubic-bezier(0.4, 0, 0.2, 1);
        will-change: opacity, transform;
    }
    .hero-slide-hidden {
        opacity: 0;
        transform: translateY(12px);
    }
    .hero-slide-visible {
        opacity: 1;
        transform: translateY(0);
    }
    .hero-img-fade {
        transition: opacity 0.42s ease, transform 0.45s cubic-bezier(0.16, 1, 0.3, 1);
        will-change: opacity, transform;
    }
    .hero-img-hidden {
        opacity: 0.15;
        transform: scale(0.96) rotate(-1.5deg);
    }
    .hero-img-visible {
        opacity: 1;
        transform: scale(1) rotate(0deg);
    }
</style>
@endpush

@section('content')
    <!-- HERO SECTION (INTERACTIVE SLIDER) -->
    <section id="heroSection" class="relative overflow-hidden bg-gradient-to-b from-brandCream via-orange-50/40 to-brandCream dark:from-[#0f1115] dark:via-slate-900/60 dark:to-[#0f1115] py-14 lg:py-20 px-4 select-none">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-center relative z-10">
            <div class="lg:col-span-6 space-y-6">
                <!-- Slide Animated Content -->
                <div id="heroTextWrap" class="space-y-6 hero-slide-fade hero-slide-visible">
                    <div class="inline-flex items-center gap-2.5 bg-white dark:bg-slate-800 rounded-full p-1.5 pr-4 shadow-sm border border-orange-100 dark:border-slate-700 transition-all duration-300">
                        <span id="heroTagIconWrap" class="w-7 h-7 rounded-full bg-gradient-to-br from-brandPrimary to-brandAccent flex items-center justify-center text-white text-xs transition-all duration-300">
                            <i id="heroTagIcon" class="fa-solid fa-leaf"></i>
                        </span>
                        <span id="heroTag" class="text-xs font-bold text-brandDark dark:text-slate-100 transition-all duration-300">#1 Gerakan Penyelamat Makanan Sisa</span>
                    </div>

                    <h1 id="heroTitle" class="text-4xl sm:text-5xl lg:text-6xl font-black font-heading leading-[1.12] text-brandDark dark:text-white tracking-tight min-h-[96px] sm:min-h-[120px] lg:min-h-[148px] flex items-center">
                        <span>Selamatkan <span class="text-brandPrimary">Makanan</span>,<br>Hemat Hingga <span class="text-brandAccent">70%</span></span>
                    </h1>

                    <p id="heroDesc" class="text-slate-600 dark:text-slate-300 text-sm sm:text-base leading-relaxed max-w-xl min-h-[64px] sm:min-h-[50px] flex items-center">
                        Nikmati hidangan berkualitas dari restoran favorit menjelang jam tutup. Satu langkah kecil untuk dompet lebih hemat dan bumi bebas limbah pangan.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="#katalogArea" class="btn-sarab px-6 py-3.5 text-sm">
                        <i class="fa-solid fa-utensils mr-2"></i> Jelajahi Menu
                    </a>
                    <button type="button" onclick="toggleCatalogMap(true)" class="px-5 py-3.5 rounded-full bg-white dark:bg-slate-800 text-brandDark dark:text-white font-bold text-sm border border-slate-200 dark:border-slate-700 hover:border-brandPrimary transition shadow-sm flex items-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-map-location-dot text-brandPrimary"></i> Lihat Peta Restoran
                    </button>
                </div>

                <!-- Slide Navigation Dots & Arrows -->
                <div class="flex items-center gap-3 pt-1">
                    <button type="button" onclick="prevHeroSlide()" aria-label="Slide sebelumnya" class="w-8 h-8 rounded-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:text-brandPrimary hover:border-brandPrimary flex items-center justify-center transition shadow-xs text-xs cursor-pointer">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    
                    <div id="heroDots" class="flex items-center gap-1.5">
                        <!-- Rendered by JS -->
                    </div>

                    <button type="button" onclick="nextHeroSlide()" aria-label="Slide berikutnya" class="w-8 h-8 rounded-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:text-brandPrimary hover:border-brandPrimary flex items-center justify-center transition shadow-xs text-xs cursor-pointer">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>

                    <span id="heroSlideCounter" class="text-xs text-slate-400 font-semibold ml-1 tabular-nums">01 / 04</span>
                </div>

                <!-- Live Stats Strip -->
                <div class="grid grid-cols-3 gap-3 pt-2 max-w-md">
                    <div class="bg-white/80 dark:bg-slate-800/80 backdrop-blur rounded-2xl p-3.5 border border-orange-100 dark:border-slate-700">
                        <span class="text-xl font-black text-brandPrimary font-heading tabular-nums">{{ $stats['restos'] }}</span>
                        <span class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400">Restoran Mitra</span>
                    </div>
                    <div class="bg-white/80 dark:bg-slate-800/80 backdrop-blur rounded-2xl p-3.5 border border-orange-100 dark:border-slate-700">
                        <span class="text-xl font-black text-brandAccent font-heading tabular-nums">{{ $stats['portions'] }}+</span>
                        <span class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400">Porsi Tersedia</span>
                    </div>
                    <div class="bg-white/80 dark:bg-slate-800/80 backdrop-blur rounded-2xl p-3.5 border border-orange-100 dark:border-slate-700">
                        <span class="text-xl font-black text-emerald-600 dark:text-emerald-400 font-heading tabular-nums">1:1 QR</span>
                        <span class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400">Terpisah/Resto</span>
                    </div>
                </div>
            </div>

            <!-- Hero Visual -->
            <div class="lg:col-span-6 hidden lg:flex justify-center">
                <div class="relative w-[420px] h-[420px] rounded-full bg-gradient-to-br from-orange-100 to-red-50 dark:from-slate-800 dark:to-slate-900 flex items-center justify-center shadow-2xl border border-orange-200/60 dark:border-slate-700">
                    <img id="heroImage" src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=700&auto=format&fit=crop" alt="Makanan Berkualitas FoodShare" class="w-[88%] h-[88%] object-cover rounded-full shadow-lg hero-img-fade hero-img-visible">
                    
                    <div id="heroBadge1" class="absolute top-12 -left-6 bg-white dark:bg-slate-800 rounded-2xl p-3.5 shadow-xl border border-slate-100 dark:border-slate-700 flex items-center gap-3 animate-float-1 transition-all duration-300">
                        <div id="heroBadge1Icon" class="w-10 h-10 rounded-xl bg-red-50 dark:bg-red-950/60 text-brandPrimary flex items-center justify-center text-sm transition-colors duration-300"><i class="fa-solid fa-fire"></i></div>
                        <div>
                            <span id="heroBadge1Title" class="block font-bold text-sm text-brandDark dark:text-white leading-tight">Diskon s/d 70%</span>
                            <span id="heroBadge1Sub" class="text-[11px] text-slate-400">Harga Akhir Hari</span>
                        </div>
                    </div>
                    <div id="heroBadge2" class="absolute bottom-14 -right-6 bg-white dark:bg-slate-800 rounded-2xl p-3.5 shadow-xl border border-slate-100 dark:border-slate-700 flex items-center gap-3 animate-float-2 transition-all duration-300">
                        <div id="heroBadge2Icon" class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-brandAccent flex items-center justify-center text-sm transition-colors duration-300"><i class="fa-solid fa-qrcode"></i></div>
                        <div>
                            <span id="heroBadge2Title" class="block font-bold text-sm text-brandDark dark:text-white leading-tight">Multi-Resto Aman</span>
                            <span id="heroBadge2Sub" class="text-[11px] text-slate-400">1 QR per Restoran</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- INTERACTIVE MAPS PANEL -->
    <section id="mapSection" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-10">
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-lg overflow-hidden">
            <div class="px-6 py-4 flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 dark:border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-red-50 dark:bg-red-950/60 text-brandPrimary flex items-center justify-center">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-sm sm:text-base text-brandDark dark:text-white">Peta Lokasi Restoran Mitra</h2>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Klik pin restoran untuk melihat rating, jam tutup, dan menu tersedia.</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="deteksiLokasiSaya()" class="px-3.5 py-2 rounded-full bg-brandCream dark:bg-slate-800 text-brandPrimary font-bold text-xs border border-orange-200 dark:border-slate-700 hover:bg-brandPrimary hover:text-white transition flex items-center gap-1.5">
                        <i class="fa-solid fa-location-crosshairs"></i> Gunakan Lokasi Saya
                    </button>
                    <button type="button" id="btnToggleMap" onclick="toggleCatalogMap()" class="px-3.5 py-2 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-bold text-xs hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                        Sembunyikan Peta
                    </button>
                </div>
            </div>
            <div id="catalogMapWrap" class="transition-all">
                <div id="catalogMap" class="w-full h-72 sm:h-80"></div>
            </div>
        </div>
    </section>

    <!-- SEARCH & FILTER -->
    <section id="katalogArea" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-10">
        <div class="text-center mb-8">
            <span class="font-script text-2xl text-brandPrimary block">Pilihan Hari Ini</span>
            <h2 class="text-3xl md:text-4xl font-black text-brandDark dark:text-white font-heading">Jelajahi <span class="text-brandPrimary">Katalog</span> Restoran</h2>
        </div>

        <form method="GET" action="{{ route('home') }}" id="filterForm" class="bg-white dark:bg-slate-900 p-3 sm:p-4 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-lg flex flex-col md:flex-row gap-3 items-center max-w-5xl mx-auto">
            @if($userLat !== null && $userLng !== null)
                <input type="hidden" name="lat" value="{{ $userLat }}">
                <input type="hidden" name="lng" value="{{ $userLng }}">
            @endif
            <div class="relative w-full md:flex-1">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama restoran, lokasi, atau menu..." class="w-full pl-11 pr-4 py-3 bg-slate-50 dark:bg-slate-800 rounded-2xl text-sm focus:outline-none text-slate-800 dark:text-slate-100">
            </div>
            <div class="flex flex-wrap sm:flex-nowrap w-full md:w-auto gap-2">
                <select name="kategori" class="w-full sm:w-auto bg-slate-50 dark:bg-slate-800 rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-200 outline-none cursor-pointer">
                    <option value="Semua" @selected($kategori === 'Semua')>Semua Kategori</option>
                    <option value="Makanan Berat" @selected($kategori === 'Makanan Berat')>Makanan Berat</option>
                    <option value="Roti & Kue" @selected($kategori === 'Roti & Kue')>Roti & Kue</option>
                    <option value="Minuman/Dessert" @selected($kategori === 'Minuman/Dessert')>Minuman & Dessert</option>
                </select>
                <select name="urutan" class="w-full sm:w-auto bg-slate-50 dark:bg-slate-800 rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-200 outline-none cursor-pointer">
                    <option value="rating" @selected($urutan === 'rating')>Rating Tertinggi</option>
                    <option value="tutup" @selected($urutan === 'tutup')>Jam Tutup Terdekat</option>
                    <option value="menu" @selected($urutan === 'menu')>Menu Terbanyak</option>
                    <option value="terdekat" @selected($urutan === 'terdekat')>Lokasi Terdekat</option>
                </select>
                <button type="submit" class="btn-sarab px-5 py-3 text-sm shrink-0">Cari</button>
            </div>
        </form>
        <p id="catalogFilterStatus" role="status" aria-live="polite" class="text-xs text-center text-slate-500 dark:text-slate-400 mt-3 min-h-4"></p>
    </section>

    <!-- RESTAURANT GRID -->
    <section id="catalogResults" aria-busy="false" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <script type="application/json" id="catalogMapData">@json($mapMarkers)</script>
        <div class="flex justify-between items-center mb-6">
            <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">
                Menampilkan <span class="font-bold text-brandPrimary">{{ $restaurants->count() }} Resto</span> tersedia
                @if($userLat !== null)
                    <span class="ml-2 text-xs bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 px-2.5 py-1 rounded-full font-semibold">
                        <i class="fa-solid fa-location-dot mr-1"></i> Jarak dihitung dari lokasi Anda
                    </span>
                @endif
            </p>
            @if($search || $kategori !== 'Semua')
                <a href="{{ route('home') }}" data-reset-filter class="text-xs font-bold text-brandPrimary hover:underline">Reset Filter</a>
            @endif
        </div>

        @if($restaurants->isEmpty())
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-14 text-center border border-slate-100 dark:border-slate-800 shadow-sm">
                <div class="w-16 h-16 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center text-2xl mx-auto mb-3">
                    <i class="fa-solid fa-store-slash"></i>
                </div>
                <h3 class="font-bold text-lg text-slate-800 dark:text-white">Restoran tidak ditemukan</h3>
                <p class="text-xs text-slate-500 mt-1">Coba kata kunci atau kategori lain.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($restaurants as $resto)
                    @php
                        $avg = $resto->average_rating;
                        $availCount = $resto->menuItems->where('stok', '>', 0)->count();
                        $lowStock = $resto->menuItems->contains(fn ($m) => $m->stok === 1);
                    @endphp
                    <a href="{{ route('resto.show', $resto->slug) }}" class="card-hover group bg-white dark:bg-slate-900 rounded-3xl overflow-hidden shadow-md hover:shadow-xl border border-slate-100 dark:border-slate-800 flex flex-col justify-between">
                        <div>
                            <div class="relative h-52 overflow-hidden bg-slate-100 dark:bg-slate-800">
                                <img src="{{ $resto->image_url }}" alt="{{ $resto->nama }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                                <span class="absolute top-4 left-4 bg-brandPrimary text-white text-xs font-bold px-3 py-1.5 rounded-xl shadow">{{ $resto->kategori }}</span>
                                @if($lowStock)
                                    <span class="absolute top-4 right-4 bg-brandAccent text-brandDark text-[11px] font-black px-3 py-1 rounded-full shadow">Sisa 1 Porsi!</span>
                                @endif
                                @if($resto->distance_km !== null)
                                    <span class="absolute bottom-3 left-4 bg-black/70 backdrop-blur text-white text-[11px] font-bold px-2.5 py-1 rounded-lg">
                                        <i class="fa-solid fa-route text-brandAccent mr-1"></i> {{ $resto->distance_km }} km
                                    </span>
                                @endif
                            </div>

                            <div class="p-6">
                                <div class="flex justify-between items-start gap-2 mb-2">
                                    <h3 class="font-black text-xl text-brandDark dark:text-white font-heading group-hover:text-brandPrimary transition">{{ $resto->nama }}</h3>
                                    <span class="shrink-0 text-amber-600 dark:text-amber-400 text-xs font-bold flex items-center gap-1 bg-amber-50 dark:bg-amber-950/60 px-2.5 py-1 rounded-xl tabular-nums">
                                        <i class="fa-solid fa-star text-[11px]"></i> {{ $avg > 0 ? number_format($avg, 1) : 'Baru' }}
                                        <span class="text-slate-400 font-medium">({{ $resto->reviews->count() }})</span>
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium flex items-start gap-1.5">
                                    <i class="fa-solid fa-location-dot text-brandPrimary mt-0.5 shrink-0"></i>
                                    <span>{{ $resto->lokasi }}</span>
                                </p>
                            </div>
                        </div>

                        <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex justify-between items-center text-xs font-bold">
                            <span class="text-slate-500 dark:text-slate-400"><i class="fa-regular fa-clock text-brandAccent mr-1"></i> {{ $resto->is_closed ? 'Sudah Tutup' : 'Buka' }} &bull; Tutup {{ $resto->jam_tutup }} WIB</span>
                            <span class="bg-brandCream dark:bg-slate-800 text-brandDark dark:text-slate-200 px-3 py-1.5 rounded-xl border border-orange-100 dark:border-slate-700">
                                {{ $availCount }} Menu Aktif
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endsection

@push('scripts')
<script>
    let mapMarkers = @json($mapMarkers);
    let catalogMapInstance = null;
    let catalogMarkerLayer = null;
    let mapVisible = true;

    function renderCatalogMap() {
        const mapEl = document.getElementById('catalogMap');
        if (!mapEl || typeof L === 'undefined') return;

        const defaultCenter = mapMarkers.length ? [mapMarkers[0].lat, mapMarkers[0].lng] : [-6.257560, 106.616374];
        catalogMapInstance = L.map('catalogMap').setView(defaultCenter, 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(catalogMapInstance);

        catalogMarkerLayer = L.layerGroup().addTo(catalogMapInstance);
        updateCatalogMarkers();
    }

    function updateCatalogMarkers() {
        if (!catalogMapInstance || !catalogMarkerLayer) return;
        catalogMarkerLayer.clearLayers();
        const escapeHtml = value => {
            const element = document.createElement('span');
            element.textContent = String(value ?? '');
            return element.innerHTML.replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        };
        const bounds = [];
        mapMarkers.forEach(r => {
            const distText = r.distance_km !== null ? `<div style="font-size:11px;color:#059669;font-weight:700;margin-bottom:4px;">📍 ${r.distance_km} km dari Anda</div>` : '';
            const popupHtml = `
                <div style="min-width:200px;font-family:Poppins,sans-serif;">
                    <img src="${escapeHtml(r.gambar)}" style="width:100%;height:90px;object-fit:cover;border-radius:10px;margin-bottom:8px;" />
                    <div style="font-weight:800;font-size:14px;color:#171717;">${escapeHtml(r.nama)}</div>
                    <div style="font-size:11px;color:#64748b;margin:2px 0 6px;">${escapeHtml(r.lokasi)}</div>
                    ${distText}
                    <div style="display:flex;justify-content:space-between;font-size:11px;font-weight:700;margin-bottom:8px;">
                        <span style="color:#d97706;">★ ${r.rating > 0 ? r.rating : 'Baru'} (${r.review_count})</span>
                        <span>${r.menu_count} Menu &bull; Tutup ${escapeHtml(r.jam_tutup)}</span>
                    </div>
                    <a href="${escapeHtml(r.url)}" style="display:block;text-align:center;background:#e8281a;color:#fff;padding:6px 10px;border-radius:999px;font-weight:700;font-size:12px;text-decoration:none;">Lihat Menu →</a>
                </div>
            `;
            L.marker([r.lat, r.lng]).addTo(catalogMarkerLayer).bindPopup(popupHtml);
            bounds.push([r.lat, r.lng]);
        });

        const form = document.getElementById('filterForm');
        const latValue = form.elements.namedItem('lat')?.value;
        const lngValue = form.elements.namedItem('lng')?.value;
        if (latValue && lngValue && Number.isFinite(Number(latValue)) && Number.isFinite(Number(lngValue))) {
            const userIcon = L.divIcon({
                className: 'user-pin',
                html: '<div style="width:16px;height:16px;background:#2563eb;border:3px solid #fff;border-radius:50%;box-shadow:0 2px 8px rgba(0,0,0,0.4);"></div>',
                iconSize: [16, 16]
            });
            L.marker([Number(latValue), Number(lngValue)], { icon: userIcon }).addTo(catalogMarkerLayer).bindPopup('<strong>Lokasi Anda</strong>');
            bounds.push([Number(latValue), Number(lngValue)]);
        }

        if (bounds.length > 1) {
            catalogMapInstance.fitBounds(bounds, { padding: [35, 35] });
        } else if (bounds.length === 1) {
            catalogMapInstance.setView(bounds[0], 14);
        }
    }

    function toggleCatalogMap(forceShow = null) {
        const wrap = document.getElementById('catalogMapWrap');
        const btn = document.getElementById('btnToggleMap');
        mapVisible = forceShow !== null ? forceShow : !mapVisible;
        wrap.classList.toggle('hidden', !mapVisible);
        if (btn) btn.textContent = mapVisible ? 'Sembunyikan Peta' : 'Tampilkan Peta';
        if (mapVisible) {
            if (!catalogMapInstance) renderCatalogMap();
            setTimeout(() => catalogMapInstance?.invalidateSize(), 150);
            if (forceShow) document.getElementById('mapSection')?.scrollIntoView({ behavior: 'smooth' });
        }
    }

    function deteksiLokasiSaya() {
        if (!navigator.geolocation) return showToast('Browser tidak mendukung geolokasi.', 'error');
        navigator.geolocation.getCurrentPosition((pos) => {
            setCatalogLocation('lat', pos.coords.latitude.toFixed(6));
            setCatalogLocation('lng', pos.coords.longitude.toFixed(6));
            document.getElementById('filterForm').elements.urutan.value = 'terdekat';
            refreshCatalog();
        }, () => showToast('Izin lokasi ditolak oleh browser.', 'error'));
    }

    const filterForm = document.getElementById('filterForm');
    const filterStatus = document.getElementById('catalogFilterStatus');
    let searchTimer = null;
    let filterRequest = null;
    let filterVersion = 0;

    function setCatalogLocation(name, value) {
        let input = filterForm.elements.namedItem(name);
        if (value === null) {
            input?.remove();
            return;
        }
        if (!input) {
            input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            filterForm.appendChild(input);
        }
        input.value = value;
    }

    function syncCatalogForm(url) {
        filterForm.elements.q.value = url.searchParams.get('q') || '';
        filterForm.elements.kategori.value = url.searchParams.get('kategori') || 'Semua';
        filterForm.elements.urutan.value = url.searchParams.get('urutan') || 'rating';
        setCatalogLocation('lat', url.searchParams.get('lat'));
        setCatalogLocation('lng', url.searchParams.get('lng'));
    }

    async function refreshCatalog(url = null, updateHistory = true) {
        clearTimeout(searchTimer);
        filterRequest?.abort();
        filterRequest = new AbortController();
        const version = ++filterVersion;
        const target = url || new URL(filterForm.action);
        if (!url) {
            target.search = new URLSearchParams(new FormData(filterForm)).toString();
        }
        const results = document.getElementById('catalogResults');
        results.setAttribute('aria-busy', 'true');
        filterStatus.textContent = 'Mencari restoran...';

        try {
            const response = await fetch(target, {
                headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
                signal: filterRequest.signal,
            });
            if (!response.ok) throw new Error('Gagal memuat katalog.');
            const html = await response.text();
            if (version !== filterVersion) return;
            const documentResult = new DOMParser().parseFromString(html, 'text/html');
            const nextResults = documentResult.getElementById('catalogResults');
            const data = documentResult.getElementById('catalogMapData');
            if (!nextResults || !data) throw new Error('Hasil katalog tidak tersedia.');
            const markers = JSON.parse(data.textContent);
            const count = nextResults.querySelectorAll('a.card-hover').length;
            results.replaceChildren(...nextResults.childNodes);
            mapMarkers = markers;
            if (updateHistory && target.href !== window.location.href) {
                history.pushState(null, '', target);
            }
            updateCatalogMarkers();
            filterStatus.textContent = `${count} restoran ditemukan.`;
        } catch (error) {
            if (error.name === 'AbortError' || version !== filterVersion) return;
            filterStatus.textContent = 'Katalog gagal dimuat. Klik Cari untuk mencoba lagi.';
            showToast('Gagal memuat hasil pencarian. Silakan coba lagi.', 'error');
        } finally {
            if (version === filterVersion) results.setAttribute('aria-busy', 'false');
        }
    }

    filterForm.addEventListener('submit', event => {
        event.preventDefault();
        refreshCatalog();
    });
    filterForm.elements.q.addEventListener('input', () => {
        clearTimeout(searchTimer);
        filterRequest?.abort();
        ++filterVersion;
        document.getElementById('catalogResults').setAttribute('aria-busy', 'false');
        filterStatus.textContent = '';
        searchTimer = setTimeout(() => refreshCatalog(), 400);
    });
    filterForm.querySelectorAll('select').forEach(select => select.addEventListener('change', () => refreshCatalog()));
    document.getElementById('catalogResults').addEventListener('click', event => {
        const reset = event.target.closest('[data-reset-filter]');
        if (!reset || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0) return;
        event.preventDefault();
        const target = new URL(reset.href);
        syncCatalogForm(target);
        refreshCatalog(target);
    });
    window.addEventListener('popstate', () => {
        const target = new URL(window.location.href);
        syncCatalogForm(target);
        refreshCatalog(target, false);
    });

    // HERO INTERACTIVE SLIDER
    const heroSlides = [
        {
            tag: "#1 Gerakan Penyelamat Makanan Sisa",
            tagIcon: "fa-solid fa-leaf",
            tagIconGradient: "from-brandPrimary to-brandAccent",
            title: "Selamatkan <span class=\"text-brandPrimary\">Makanan</span>,<br>Hemat Hingga <span class=\"text-brandAccent\">70%</span>",
            desc: "Nikmati hidangan berkualitas dari restoran favorit menjelang jam tutup. Satu langkah kecil untuk dompet lebih hemat dan bumi bebas limbah pangan.",
            img: "https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=700&auto=format&fit=crop",
            badge1: {
                icon: "fa-solid fa-fire",
                iconClass: "text-brandPrimary",
                bgClass: "bg-red-50 dark:bg-red-950/60",
                title: "Diskon s/d 70%",
                sub: "Harga Akhir Hari"
            },
            badge2: {
                icon: "fa-solid fa-qrcode",
                iconClass: "text-brandAccent",
                bgClass: "bg-amber-50 dark:bg-amber-950/60",
                title: "Multi-Resto Aman",
                sub: "1 QR per Restoran"
            }
        },
        {
            tag: "Bumi Lestari Bebas Limbah Pangan",
            tagIcon: "fa-solid fa-earth-asia",
            tagIconGradient: "from-emerald-500 to-teal-400",
            title: "Makan <span class=\"text-brandPrimary\">Lezat</span>,<br>Bumi Bebas <span class=\"text-emerald-500\">Limbah</span>",
            desc: "Setiap porsi makanan surplus yang kamu beli menyelamatkan ribuan gram emisi gas rumah kaca. Wujudkan gaya hidup berkelanjutan dengan santap hemat.",
            img: "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&auto=format&fit=crop",
            badge1: {
                icon: "fa-solid fa-seedling",
                iconClass: "text-emerald-500",
                bgClass: "bg-emerald-50 dark:bg-emerald-950/60",
                title: "Zero Food Waste",
                sub: "Kurangi Emisi Karbon"
            },
            badge2: {
                icon: "fa-solid fa-shield-halved",
                iconClass: "text-emerald-600",
                bgClass: "bg-emerald-50 dark:bg-emerald-950/60",
                title: "100% Higienis",
                sub: "Standar Restoran"
            }
        },
        {
            tag: "Flash Deal Menjelang Jam Tutup",
            tagIcon: "fa-solid fa-bolt",
            tagIconGradient: "from-amber-500 to-orange-500",
            title: "Resto <span class=\"text-brandPrimary\">Favorit</span>,<br>Harga Super <span class=\"text-brandAccent\">Irit</span>",
            desc: "Surplus harian dari aneka resto, kafe, dan bakery terdekat siap diambil mulai sore hingga malam. Segera amankan porsi terbatas favoritmu!",
            img: "https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=700&auto=format&fit=crop",
            badge1: {
                icon: "fa-solid fa-clock",
                iconClass: "text-amber-500",
                bgClass: "bg-amber-50 dark:bg-amber-950/60",
                title: "Porsi Terbatas",
                sub: "Siap Ambil Hari Ini"
            },
            badge2: {
                icon: "fa-solid fa-wallet",
                iconClass: "text-brandPrimary",
                bgClass: "bg-red-50 dark:bg-red-950/60",
                title: "Hemat Maksimal",
                sub: "Makan Enak Dompet Aman"
            }
        },
        {
            tag: "Dukung Ekosistem Kuliner Lokal",
            tagIcon: "fa-solid fa-handshake",
            tagIconGradient: "from-blue-500 to-indigo-500",
            title: "Bantu <span class=\"text-brandPrimary\">Restoran</span>,<br>Raih Penuh <span class=\"text-brandAccent\">Berkah</span>",
            desc: "Bantu pelaku usaha dan UMKM kuliner sekitar mengoptimalkan penjualan makanan berkualitas tinggi tanpa ada yang terbuang sia-sia.",
            img: "https://images.unsplash.com/photo-1552611052-33e04de081de?w=700&auto=format&fit=crop",
            badge1: {
                icon: "fa-solid fa-store",
                iconClass: "text-blue-500",
                bgClass: "bg-blue-50 dark:bg-blue-950/60",
                title: "Dukung UMKM",
                sub: "Mitra Resto Terpercaya"
            },
            badge2: {
                icon: "fa-solid fa-heart",
                iconClass: "text-rose-500",
                bgClass: "bg-rose-50 dark:bg-rose-950/60",
                title: "Berbagi Berkah",
                sub: "Tanpa Sisa Terbuang"
            }
        }
    ];

    let currentHeroSlide = 0;
    let heroSlideTimer = null;
    let isHeroSliding = false;

    // Preload gambar slide
    heroSlides.forEach(slide => {
        const im = new Image();
        im.src = slide.img;
    });

    function renderHeroDots() {
        const dotsWrap = document.getElementById('heroDots');
        if (!dotsWrap) return;
        dotsWrap.innerHTML = heroSlides.map((_, i) => `
            <button type="button" onclick="goToHeroSlide(${i})" aria-label="Ke slide ${i + 1}"
                class="${i === currentHeroSlide 
                    ? 'w-7 h-2.5 rounded-full bg-gradient-to-r from-brandPrimary to-brandAccent shadow-sm' 
                    : 'w-2.5 h-2.5 rounded-full bg-slate-300 dark:bg-slate-600 hover:bg-slate-400'} transition-all duration-300 cursor-pointer">
            </button>
        `).join('');

        const counter = document.getElementById('heroSlideCounter');
        if (counter) {
            counter.textContent = `0${currentHeroSlide + 1} / 0${heroSlides.length}`;
        }
    }

    function goToHeroSlide(index) {
        if (isHeroSliding || index === currentHeroSlide) return;
        isHeroSliding = true;

        const textWrap = document.getElementById('heroTextWrap');
        const heroImg = document.getElementById('heroImage');
        const badge1 = document.getElementById('heroBadge1');
        const badge2 = document.getElementById('heroBadge2');

        if (textWrap) {
            textWrap.classList.remove('hero-slide-visible');
            textWrap.classList.add('hero-slide-hidden');
        }
        if (heroImg) {
            heroImg.classList.remove('hero-img-visible');
            heroImg.classList.add('hero-img-hidden');
        }
        if (badge1) badge1.style.opacity = '0.2';
        if (badge2) badge2.style.opacity = '0.2';

        setTimeout(() => {
            currentHeroSlide = (index + heroSlides.length) % heroSlides.length;
            const slide = heroSlides[currentHeroSlide];

            const tagIconWrap = document.getElementById('heroTagIconWrap');
            if (tagIconWrap) {
                tagIconWrap.className = `w-7 h-7 rounded-full bg-gradient-to-br ${slide.tagIconGradient} flex items-center justify-center text-white text-xs transition-all duration-300`;
                tagIconWrap.innerHTML = `<i class="${slide.tagIcon}"></i>`;
            }
            const tagEl = document.getElementById('heroTag');
            if (tagEl) tagEl.textContent = slide.tag;

            const titleEl = document.getElementById('heroTitle');
            if (titleEl) titleEl.innerHTML = `<span>${slide.title}</span>`;

            const descEl = document.getElementById('heroDesc');
            if (descEl) descEl.textContent = slide.desc;

            if (heroImg) heroImg.src = slide.img;

            const b1Icon = document.getElementById('heroBadge1Icon');
            if (b1Icon) {
                b1Icon.className = `w-10 h-10 rounded-xl ${slide.badge1.bgClass} ${slide.badge1.iconClass} flex items-center justify-center text-sm transition-colors duration-300`;
                b1Icon.innerHTML = `<i class="${slide.badge1.icon}"></i>`;
            }
            const b1Title = document.getElementById('heroBadge1Title');
            if (b1Title) b1Title.textContent = slide.badge1.title;
            const b1Sub = document.getElementById('heroBadge1Sub');
            if (b1Sub) b1Sub.textContent = slide.badge1.sub;

            const b2Icon = document.getElementById('heroBadge2Icon');
            if (b2Icon) {
                b2Icon.className = `w-10 h-10 rounded-xl ${slide.badge2.bgClass} ${slide.badge2.iconClass} flex items-center justify-center text-sm transition-colors duration-300`;
                b2Icon.innerHTML = `<i class="${slide.badge2.icon}"></i>`;
            }
            const b2Title = document.getElementById('heroBadge2Title');
            if (b2Title) b2Title.textContent = slide.badge2.title;
            const b2Sub = document.getElementById('heroBadge2Sub');
            if (b2Sub) b2Sub.textContent = slide.badge2.sub;

            renderHeroDots();

            if (textWrap) {
                textWrap.classList.remove('hero-slide-hidden');
                textWrap.classList.add('hero-slide-visible');
            }
            if (heroImg) {
                heroImg.classList.remove('hero-img-hidden');
                heroImg.classList.add('hero-img-visible');
            }
            if (badge1) badge1.style.opacity = '1';
            if (badge2) badge2.style.opacity = '1';

            setTimeout(() => {
                isHeroSliding = false;
            }, 350);
        }, 280);

        resetHeroAutoPlay();
    }

    function nextHeroSlide() {
        goToHeroSlide(currentHeroSlide + 1);
    }

    function prevHeroSlide() {
        goToHeroSlide(currentHeroSlide - 1);
    }

    function startHeroAutoPlay() {
        stopHeroAutoPlay();
        heroSlideTimer = setInterval(() => {
            nextHeroSlide();
        }, 5000);
    }

    function stopHeroAutoPlay() {
        if (heroSlideTimer) {
            clearInterval(heroSlideTimer);
            heroSlideTimer = null;
        }
    }

    function resetHeroAutoPlay() {
        startHeroAutoPlay();
    }

    window.goToHeroSlide = goToHeroSlide;
    window.nextHeroSlide = nextHeroSlide;
    window.prevHeroSlide = prevHeroSlide;

    document.addEventListener('DOMContentLoaded', () => {
        renderCatalogMap();
        renderHeroDots();
        startHeroAutoPlay();

        const heroSec = document.getElementById('heroSection');
        if (heroSec) {
            heroSec.addEventListener('mouseenter', stopHeroAutoPlay);
            heroSec.addEventListener('mouseleave', startHeroAutoPlay);

            let touchStartX = 0;
            let touchEndX = 0;
            heroSec.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });
            heroSec.addEventListener('touchend', (e) => {
                touchEndX = e.changedTouches[0].screenX;
                if (touchEndX < touchStartX - 50) {
                    nextHeroSlide();
                } else if (touchEndX > touchStartX + 50) {
                    prevHeroSlide();
                }
            }, { passive: true });
        }
    });
</script>
@endpush
