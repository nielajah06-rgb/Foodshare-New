@extends('layouts.app')

@section('title', $restaurant->nama . ' - FoodShare')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-brandPrimary mb-6 transition">
        <span class="w-8 h-8 rounded-full bg-white dark:bg-slate-800 shadow-sm flex items-center justify-center"><i class="fa-solid fa-arrow-left"></i></span>
        Kembali ke Katalog
    </a>

    <!-- HEADER RESTO + INTERACTIVE MAP -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-8 shadow-lg border border-slate-100 dark:border-slate-800 mb-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-3">
            <img src="{{ $restaurant->image_url }}" alt="{{ $restaurant->nama }}" class="w-full h-48 object-cover rounded-2xl shadow-md">
        </div>

        <div class="lg:col-span-5 space-y-3 text-center lg:text-left">
            <span class="inline-block bg-red-50 dark:bg-red-950/60 text-brandPrimary text-xs font-bold px-3 py-1 rounded-lg">{{ $restaurant->kategori }}</span>
            <h1 class="text-3xl sm:text-4xl font-black text-brandDark dark:text-white font-heading">{{ $restaurant->nama }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">
                <i class="fa-solid fa-location-dot text-brandPrimary mr-1"></i> {{ $restaurant->lokasi }}
            </p>
            <div class="flex flex-wrap justify-center lg:justify-start items-center gap-3 pt-1">
                <span class="inline-flex items-center gap-1.5 bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 font-bold text-xs px-3 py-1.5 rounded-xl">
                    <i class="fa-solid fa-star"></i>
                    {{ $restaurant->average_rating > 0 ? number_format($restaurant->average_rating, 1) . ' / 5.0' : 'Belum Ada Rating' }}
                    <span class="text-slate-400 font-normal">({{ $totalReviews }} ulasan)</span>
                </span>
                <span class="inline-flex items-center gap-1.5 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold text-xs px-3 py-1.5 rounded-xl">
                    <i class="fa-regular fa-clock text-brandAccent"></i> {{ $restaurant->is_closed ? 'Sudah Tutup' : 'Buka' }} &bull; Tutup {{ $restaurant->jam_tutup }} WIB
                </span>
            </div>
        </div>

        <!-- Accurate Interactive Map + Google Maps Direct Route -->
        <div class="lg:col-span-4 space-y-2.5">
            <div class="rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700 shadow-sm">
                <div id="restoDetailMap" class="w-full h-44"></div>
            </div>
            <a href="{{ $restaurant->google_maps_direct_url }}" target="_blank" rel="noopener"
               class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-brandPrimary hover:text-white text-xs font-bold text-slate-700 dark:text-slate-200 transition">
                <i class="fa-solid fa-diamond-turn-right"></i> Buka Rute di Google Maps
            </a>
        </div>
    </div>

    <!-- MENU LIST -->
    <div class="mb-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-6 gap-2">
            <div>
                <span class="font-script text-2xl text-brandPrimary block">Menu Penyelamat</span>
                <h2 class="text-2xl sm:text-3xl font-black text-brandDark dark:text-white font-heading">Makanan Sisa <span class="text-brandPrimary">Tersedia</span></h2>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400">
                <i class="fa-solid fa-circle-info text-brandAccent mr-1"></i> Boleh campur banyak resto di keranjang — QR Code otomatis dipisah 1 per resto!
            </p>
        </div>

        @if($restaurant->menuItems->isEmpty())
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-12 text-center border border-slate-100 dark:border-slate-800">
                <p class="text-slate-400 italic">Menu sisa belum tersedia hari ini.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($restaurant->menuItems as $item)
                    @php
                        $habis = $item->stok <= 0;
                        $tidakBisaDipesan = $habis || $restaurant->is_closed;
                    @endphp
                    <div class="bg-white dark:bg-slate-900 rounded-3xl overflow-hidden shadow-md border border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row {{ $habis ? 'opacity-60 grayscale' : '' }}">
                        <div class="w-full sm:w-44 h-48 sm:h-auto relative shrink-0 bg-slate-100 dark:bg-slate-800">
                            <img src="{{ $item->image_url }}" alt="{{ $item->nama }}" class="w-full h-full object-cover">
                            @if($item->discount_percent > 0)
                                <span class="absolute top-3 left-3 bg-brandPrimary text-white text-[11px] font-black px-2.5 py-1 rounded-full shadow">-{{ $item->discount_percent }}%</span>
                            @endif
                            @if($habis)
                                <span class="absolute bottom-3 left-3 bg-slate-900 text-white text-[10px] font-bold px-2.5 py-1 rounded-full">Habis</span>
                            @elseif($item->stok === 1)
                                <span class="absolute bottom-3 left-3 bg-brandAccent text-brandDark text-[10px] font-black px-2.5 py-1 rounded-full">Sisa 1 Porsi!</span>
                            @else
                                <span class="absolute bottom-3 left-3 bg-emerald-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-full">Stok {{ $item->stok }}</span>
                            @endif
                        </div>

                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-black text-lg text-brandDark dark:text-white font-heading mb-1">{{ $item->nama }}</h3>
                                <p class="text-[11px] text-brandAccent font-bold mb-2">
                                    <i class="fa-regular fa-calendar mr-1"></i>{{ $item->tanggal?->format('d M Y') ?? 'Hari ini' }}
                                    @if($item->jam_masak) &bull; Dimasak {{ $item->jam_masak }} @endif
                                </p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">{{ $item->kelayakan }}</p>
                            </div>

                            <div>
                                <div class="flex items-baseline gap-2 mb-4">
                                    <span class="text-2xl font-black text-brandPrimary font-heading tabular-nums">Rp {{ number_format($item->harga_diskon, 0, ',', '.') }}</span>
                                    <span class="text-xs text-slate-400 line-through tabular-nums">Rp {{ number_format($item->harga_asli, 0, ',', '.') }}</span>
                                </div>

                                <div class="flex items-end gap-2">
                                    <button type="button" onclick="addToCart({{ $item->id }})" @disabled($tidakBisaDipesan)
                                        class="w-11 h-11 rounded-full bg-orange-50 dark:bg-slate-800 text-brandAccent hover:bg-brandAccent hover:text-white disabled:opacity-40 transition flex items-center justify-center text-base shrink-0" title="Tambah ke Keranjang">
                                        <i class="fa-solid fa-cart-plus"></i>
                                    </button>
                                    <button type="button" onclick="openBuyNow(this)" data-menu-id="{{ $item->id }}" data-menu-name="{{ $item->nama }}" data-price="{{ $item->harga_diskon }}" data-stock="{{ $item->stok }}" @disabled($tidakBisaDipesan) class="btn-sarab flex-1 py-2.5 text-sm disabled:opacity-40">
                                        {{ $restaurant->is_closed ? 'Restoran Tutup' : ($habis ? 'Stok Habis' : 'Beli Sekarang') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- REVIEWS & RATING BREAKDOWN -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-10 border border-slate-100 dark:border-slate-800 shadow-lg">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Summary -->
            <div class="lg:col-span-4 border-b lg:border-b-0 lg:border-r border-slate-100 dark:border-slate-800 pb-6 lg:pb-0 lg:pr-8">
                <span class="font-script text-xl text-brandPrimary block">Apa Kata Pembeli</span>
                <h2 class="text-2xl font-black text-brandDark dark:text-white font-heading mb-4">Rating &amp; Ulasan</h2>

                <div class="flex items-center gap-4 mb-5">
                    <div class="text-5xl font-black text-brandDark dark:text-white font-heading tabular-nums">
                        {{ $totalReviews > 0 ? number_format($restaurant->average_rating, 1) : '0.0' }}
                    </div>
                    <div>
                        <div class="flex text-amber-400 text-sm gap-0.5 mb-1">
                            @for($s = 1; $s <= 5; $s++)
                                <i class="fa-solid fa-star {{ $s <= round($restaurant->average_rating) ? 'text-amber-400' : 'text-slate-200 dark:text-slate-700' }}"></i>
                            @endfor
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Berdasarkan {{ $totalReviews }} ulasan terverifikasi</p>
                    </div>
                </div>

                <!-- 5 to 1 Distribution -->
                <div class="space-y-2">
                    @foreach([5,4,3,2,1] as $star)
                        @php
                            $cnt = $ratingCounts[$star];
                            $pct = $totalReviews > 0 ? round(($cnt / $totalReviews) * 100) : 0;
                        @endphp
                        <div class="flex items-center gap-2 text-xs">
                            <span class="w-8 font-bold text-slate-600 dark:text-slate-300">{{ $star }} <i class="fa-solid fa-star text-amber-400 text-[10px]"></i></span>
                            <div class="flex-1 h-2 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-amber-400 rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                            <span class="w-7 text-right text-slate-400 tabular-nums">{{ $cnt }}</span>
                        </div>
                    @endforeach
                </div>

                <p class="text-[11px] text-slate-400 mt-5">
                    <i class="fa-solid fa-shield-check text-emerald-500 mr-1"></i> Ulasan dapat diberikan di halaman <a href="{{ route('orders.index') }}" class="text-brandPrimary font-semibold hover:underline">Pesananku</a> setelah pesanan diambil.
                </p>
            </div>

            <!-- Reviews List -->
            <div class="lg:col-span-8 space-y-4">
                @if($restaurant->reviews->isEmpty())
                    <div class="text-center py-10 text-slate-400 italic text-sm">Belum ada ulasan untuk restoran ini.</div>
                @else
                    @foreach($restaurant->reviews as $rev)
                        <div class="bg-brandCream/70 dark:bg-slate-800/70 p-5 rounded-2xl border border-orange-100/80 dark:border-slate-700">
                            <div class="flex justify-between items-start gap-3 mb-2">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-8 h-8 rounded-full bg-brandPrimary text-white text-xs font-bold flex items-center justify-center">
                                        {{ strtoupper(substr($rev->nama_pengulas, 0, 1)) }}
                                    </span>
                                    <div>
                                        <span class="font-bold text-sm text-brandDark dark:text-white block leading-tight">{{ $rev->nama_pengulas }}</span>
                                        <span class="text-[10px] text-slate-400">{{ $rev->created_at?->diffForHumans() ?? 'Terverifikasi' }}</span>
                                    </div>
                                </div>
                                <div class="text-xs flex gap-0.5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa-solid fa-star {{ $i <= $rev->rating ? 'text-amber-400' : 'text-slate-200 dark:text-slate-600' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">"{{ $rev->teks }}"</p>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
<div id="modalBuyNow" role="dialog" aria-modal="true" aria-labelledby="buyNowTitle" class="fixed inset-0 bg-black/75 hidden items-center justify-center z-[9999] p-4 backdrop-blur-sm overflow-y-auto">
    <div class="bg-white dark:bg-slate-900 rounded-3xl max-w-md w-full p-6 sm:p-8 relative shadow-2xl my-6">
        <button type="button" onclick="closeModal('modalBuyNow')" aria-label="Tutup" class="absolute top-4 right-4 text-slate-400 w-8 h-8"><i class="fa-solid fa-xmark"></i></button>
        <h2 id="buyNowTitle" class="text-2xl font-black text-brandDark dark:text-white font-heading mb-2">Beli Sekarang</h2>
        <p id="buyNowName" class="text-sm font-bold mb-5"></p>
        <form action="{{ route('checkout.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="mode" value="buy_now">
            <input type="hidden" name="menu_item_id" id="buyNowMenuId">
            <div>
                <label for="buyNowQuantity" class="block text-xs font-bold mb-2">Jumlah Porsi</label>
                <input id="buyNowQuantity" name="quantity" type="number" min="1" max="20" value="1" required oninput="updateBuyNowTotal()" class="fctrl">
            </div>
            <div>
                <label for="buyNowPayment" class="block text-xs font-bold mb-2">Metode Pembayaran</label>
                <select id="buyNowPayment" name="payment_method" required onchange="updateBuyNowTotal()" class="fctrl">
                    <option value="QRIS">QRIS</option>
                    <option value="Cash">Cash</option>
                </select>
            </div>
            <div class="text-sm space-y-2 bg-brandCream dark:bg-slate-800 rounded-2xl p-4">
                <div class="flex justify-between"><span>Subtotal</span><strong id="buyNowSubtotal"></strong></div>
                <div class="flex justify-between"><span>Biaya Tambahan (10%)</span><strong id="buyNowFee"></strong></div>
                <div class="flex justify-between font-black border-t border-slate-200 dark:border-slate-700 pt-2"><span>Total</span><strong id="buyNowTotal" class="text-brandPrimary"></strong></div>
            </div>
            <p id="buyNowPaymentNote" class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed"></p>
            <button type="submit" class="btn-sarab w-full py-3 text-sm">Konfirmasi &amp; Beli</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let buyNowPrice = 0;

    function openBuyNow(button) {
        @if(!auth()->check())
            openModal('modalLogin');
            return;
        @endif
        document.getElementById('buyNowMenuId').value = button.dataset.menuId;
        document.getElementById('buyNowName').textContent = button.dataset.menuName;
        buyNowPrice = Number(button.dataset.price);
        const quantity = document.getElementById('buyNowQuantity');
        quantity.max = Math.min(20, Number(button.dataset.stock));
        quantity.value = 1;
        document.getElementById('buyNowPayment').value = 'QRIS';
        updateBuyNowTotal();
        openModal('modalBuyNow');
    }

    function updateBuyNowTotal() {
        const input = document.getElementById('buyNowQuantity');
        const quantity = Math.min(Number(input.max), Math.max(1, Number(input.value) || 1));
        const subtotal = buyNowPrice * quantity;
        const fee = Math.round(subtotal * {{ \App\Models\Order::PLATFORM_FEE_RATE }});
        const rupiah = value => 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
        document.getElementById('buyNowSubtotal').textContent = rupiah(subtotal);
        document.getElementById('buyNowFee').textContent = rupiah(fee);
        document.getElementById('buyNowTotal').textContent = rupiah(subtotal + fee);
        document.getElementById('buyNowPaymentNote').textContent = document.getElementById('buyNowPayment').value === 'Cash'
            ? 'QR/voucher langsung tersedia sebagai bukti pesanan. Bayar Cash saat pengambilan; restoran mengonfirmasi uang diterima sebelum pesanan diserahkan.'
            : 'Simulasi QRIS: voucher langsung tersedia dan menunggu verifikasi restoran. Tidak ada penarikan uang melalui sistem.';
    }

    async function addToCart(menuItemId) {
        try {
            const res = await fetch('{{ route('cart.add') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ menu_item_id: menuItemId, quantity: 1 })
            });
            const data = await res.json();
            if (!res.ok || !data.ok) {
                showToast(data.message || 'Gagal menambahkan item.', 'error');
                return;
            }
            const badge = document.getElementById('navCartBadge');
            if (badge && data.cart_count !== undefined) badge.textContent = data.cart_count;
            showToast(data.message, 'success');
        } catch (e) {
            showToast('Terjadi kesalahan jaringan.', 'error');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (typeof L === 'undefined') return;
        const lat = {{ $restaurant->latitude ?? -6.257560 }};
        const lng = {{ $restaurant->longitude ?? 106.616374 }};
        const map = L.map('restoDetailMap').setView([lat, lng], 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);
        L.marker([lat, lng]).addTo(map)
            .bindPopup('<strong>{{ addslashes($restaurant->nama) }}</strong><br><span style="font-size:11px;">{{ addslashes($restaurant->lokasi) }}</span>')
            .openPopup();
    });
</script>
@endpush
