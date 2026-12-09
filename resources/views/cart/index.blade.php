@extends('layouts.app')

@section('title', 'Keranjang Belanja - FoodShare')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-8">
        <div>
            <span class="font-script text-2xl text-brandPrimary block">Pesanan Saya</span>
            <h1 class="text-3xl font-black text-brandDark dark:text-white font-heading">Keranjang <span class="text-brandPrimary">Belanja</span></h1>
        </div>
        <a href="{{ route('home') }}" class="text-sm font-bold text-brandPrimary hover:underline flex items-center gap-1.5">
            <i class="fa-solid fa-plus"></i> Tambah Menu Lain
        </a>
    </div>

    @if($groups->isEmpty())
        <div class="bg-white dark:bg-slate-900 rounded-3xl p-14 text-center border border-slate-100 dark:border-slate-800 shadow-md">
            <div class="w-16 h-16 rounded-full bg-orange-50 dark:bg-slate-800 text-brandAccent flex items-center justify-center text-2xl mx-auto mb-4">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <h2 class="text-xl font-bold text-brandDark dark:text-white mb-1">Keranjang masih kosong</h2>
            <p class="text-sm text-slate-500 mb-6">Yuk selamatkan makanan berkualitas dari restoran sekitar Anda!</p>
            <a href="{{ route('home') }}" class="btn-sarab px-6 py-3 text-sm">Jelajahi Restoran</a>
        </div>
    @else
        @if($groups->count() > 1)
            <div class="mb-6 bg-amber-50 dark:bg-amber-950/50 border-2 border-amber-200 dark:border-amber-800 rounded-2xl p-4 sm:p-5 flex items-start gap-3.5 shadow-sm">
                <div class="w-10 h-10 rounded-xl bg-brandAccent text-white flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-amber-900 dark:text-amber-200">
                        {{ $groups->count() }} Restoran di 1 Keranjang &mdash; Otomatis Dipisah 1 per 1 QR Code!
                    </h3>
                    <p class="text-xs text-amber-800/80 dark:text-amber-300/80 mt-0.5 leading-relaxed">
                        Karena pesanan berasal dari {{ $groups->count() }} restoran berbeda, saat checkout sistem akan membuat <strong>{{ $groups->count() }} voucher &amp; {{ $groups->count() }} QR Code terpisah</strong> (1 QR khusus per kasir restoran).
                    </p>
                </div>
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST" id="checkoutAllForm" class="space-y-6">
            @csrf
            <input type="hidden" name="mode" value="cart">

            @foreach($groups as $idx => $group)
                @php $resto = $group['restaurant']; @endphp
                <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 shadow-md border border-slate-100 dark:border-slate-800">
                    <!-- Resto Header -->
                    <div class="flex flex-wrap justify-between items-center gap-3 pb-4 mb-4 border-b border-slate-100 dark:border-slate-800">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-full bg-brandPrimary text-white text-xs font-black flex items-center justify-center shrink-0">
                                {{ $idx + 1 }}
                            </span>
                            <div>
                                <a href="{{ route('resto.show', $resto->slug) }}" class="font-black text-lg text-brandDark dark:text-white font-heading hover:text-brandPrimary transition">
                                    {{ $resto->nama }}
                                </a>
                                <p class="text-[11px] text-slate-400">
                                    <i class="fa-solid fa-location-dot text-brandPrimary mr-1"></i>{{ $resto->lokasi }} &bull; Tutup {{ $resto->jam_tutup }} WIB
                                </p>
                            </div>
                        </div>
                        <span class="text-[11px] font-bold bg-orange-50 dark:bg-slate-800 text-brandAccent px-3 py-1 rounded-full border border-orange-100 dark:border-slate-700">
                            <i class="fa-solid fa-qrcode mr-1"></i> QR Code #{{ $idx + 1 }} (Terpisah)
                        </span>
                    </div>

                    @if($resto->is_closed)
                        <p class="text-sm font-bold text-brandPrimary mb-4">Restoran sudah tutup. Menu ini tidak dapat dipesan; hapus dari keranjang untuk checkout restoran lain.</p>
                    @endif

                    <!-- Items in this Resto -->
                    <div class="space-y-3 mb-5">
                        @foreach($group['items'] as $row)
                            @php $menu = $row['menu']; @endphp
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-brandCream/60 dark:bg-slate-800/60 p-4 rounded-2xl border border-orange-100/70 dark:border-slate-700">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <img src="{{ $menu->image_url }}" alt="{{ $menu->nama }}" class="w-16 h-16 rounded-xl object-cover shrink-0">
                                    <div class="min-w-0">
                                        <h4 class="font-bold text-sm text-brandDark dark:text-white truncate">{{ $menu->nama }}</h4>
                                        <p class="text-xs text-brandPrimary font-bold tabular-nums mt-0.5">
                                            Rp {{ number_format($menu->harga_diskon, 0, ',', '.') }}
                                            <span class="text-slate-400 font-normal">x {{ $row['quantity'] }}</span>
                                        </p>
                                        <span class="text-[11px] text-slate-400">Stok tersedia: {{ $menu->stok }}</span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between sm:justify-end gap-4 shrink-0">
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" onclick="submitCartUpdate({{ $menu->id }}, {{ $row['quantity'] - 1 }})"
                                            class="w-8 h-8 rounded-xl bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 font-bold text-sm hover:bg-slate-100 transition">-</button>
                                        <span class="w-7 text-center font-black text-sm tabular-nums">{{ $row['quantity'] }}</span>
                                        <button type="button" onclick="submitCartUpdate({{ $menu->id }}, {{ $row['quantity'] + 1 }})" @disabled($row['quantity'] >= $menu->stok)
                                            class="w-8 h-8 rounded-xl bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 font-bold text-sm hover:bg-slate-100 disabled:opacity-40 transition">+</button>
                                    </div>

                                    <span class="font-black text-sm text-brandDark dark:text-white tabular-nums min-w-[90px] text-right">
                                        Rp {{ number_format($row['subtotal'], 0, ',', '.') }}
                                    </span>

                                    <button type="button" onclick="submitCartRemove({{ $menu->id }})" class="text-slate-400 hover:text-brandPrimary p-1.5 transition" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Payment Method per Restaurant + Subtotal -->
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pt-4 border-t border-slate-100 dark:border-slate-800">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-bold text-slate-500 mr-1">Metode Bayar {{ $resto->nama }}:</span>
                            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 has-[:checked]:border-brandPrimary has-[:checked]:bg-red-50 dark:has-[:checked]:bg-red-950/30 cursor-pointer text-xs font-bold">
                                <input type="radio" name="payment_methods[{{ $resto->id }}]" value="QRIS" checked class="accent-brandPrimary">
                                <i class="fa-solid fa-qrcode text-brandPrimary"></i> QRIS
                            </label>
                            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 has-[:checked]:border-brandPrimary has-[:checked]:bg-red-50 dark:has-[:checked]:bg-red-950/30 cursor-pointer text-xs font-bold">
                                <input type="radio" name="payment_methods[{{ $resto->id }}]" value="Cash" class="accent-brandPrimary">
                                <i class="fa-solid fa-money-bill-wave text-emerald-600"></i> Cash
                            </label>
                        </div>

                        <div class="flex items-center justify-between md:justify-end gap-4">
                            <div class="text-right space-y-0.5">
                                <span class="text-[11px] text-slate-400 block">Subtotal: <strong class="text-slate-600 dark:text-slate-300 tabular-nums">Rp {{ number_format($group['subtotal'], 0, ',', '.') }}</strong></span>
                                <span class="text-[11px] text-slate-400 block">Biaya Tambahan (10%): <strong class="text-brandAccent tabular-nums">Rp {{ number_format($group['biaya_tambahan'], 0, ',', '.') }}</strong></span>
                                <span class="text-[11px] text-slate-500 font-bold block pt-0.5">Total {{ $resto->nama }}</span>
                                <span class="text-lg font-black text-brandPrimary font-heading tabular-nums">Rp {{ number_format($group['total_with_fee'], 0, ',', '.') }}</span>
                            </div>
                            @if($groups->count() > 1)
                                <button type="button" onclick="checkoutSingleResto({{ $resto->id }})" @disabled($resto->is_closed) class="px-4 py-2.5 rounded-full bg-slate-900 dark:bg-slate-700 hover:bg-brandPrimary text-white text-xs font-bold transition shrink-0 disabled:opacity-40">
                                    Pesan Resto Ini Saja
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Grand Total & Main Checkout Button -->
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 shadow-lg border border-orange-100 dark:border-slate-800 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="space-y-1 w-full sm:w-auto">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Ringkasan Pembayaran ({{ $groups->count() }} Restoran)</span>
                    <div class="flex items-center justify-between sm:justify-start gap-6 text-xs text-slate-500 dark:text-slate-400">
                        <span>Subtotal Pesanan: <strong class="text-brandDark dark:text-slate-200 tabular-nums">Rp {{ number_format($grandSubtotal, 0, ',', '.') }}</strong></span>
                        <span>Biaya Tambahan (10%): <strong class="text-brandAccent tabular-nums">Rp {{ number_format($grandBiayaTambahan, 0, ',', '.') }}</strong></span>
                    </div>
                    <div class="text-3xl font-black text-brandPrimary font-heading tabular-nums pt-0.5">Rp {{ number_format($grandTotal, 0, ',', '.') }}</div>
                    <p class="text-[11px] text-slate-400">Total Pembayaran sudah termasuk Biaya Tambahan layanan platform &amp; menghasilkan {{ $groups->count() }} QR Code terpisah.</p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">QR/voucher langsung tersedia sebagai bukti pesanan. Cash dibayar saat pengambilan sebelum pesanan diserahkan. QRIS simulasi menunggu verifikasi restoran.</p>
                </div>

                @auth
                    @if(auth()->user()->role === 'Konsumen')
                        <button type="submit" @disabled($groups->contains(fn ($group) => $group['restaurant']->is_closed)) class="btn-sarab px-8 py-4 text-sm w-full sm:w-auto disabled:opacity-40">
                            <i class="fa-solid fa-qrcode mr-2"></i>
                            {{ $groups->count() > 1 ? "Konfirmasi & Buat {$groups->count()} QR Terpisah" : 'Konfirmasi Pesanan & Buat QR' }}
                        </button>
                    @else
                        <span class="text-xs font-bold text-amber-600 bg-amber-50 px-4 py-3 rounded-2xl">Masuk sebagai akun Pembeli untuk melakukan checkout.</span>
                    @endif
                @else
                    <button type="button" onclick="openModal('modalLogin')" class="btn-sarab px-8 py-4 text-sm w-full sm:w-auto">
                        <i class="fa-solid fa-right-to-bracket mr-2"></i> Masuk Pembeli untuk Checkout
                    </button>
                @endauth
            </div>
        </form>

        <!-- Hidden helper forms for single-item quantity / remove / single-resto checkout -->
        <form id="cartUpdateForm" method="POST" class="hidden">@csrf @method('PATCH')<input type="hidden" name="quantity" id="cartUpdateQty"></form>
        <form id="cartRemoveForm" method="POST" class="hidden">@csrf @method('DELETE')</form>
        <form id="checkoutSingleForm" action="{{ route('checkout.store') }}" method="POST" class="hidden">
            @csrf
            <input type="hidden" name="mode" value="single_resto">
            <input type="hidden" name="restaurant_id" id="singleRestoId">
            <input type="hidden" id="singleRestoMethod" value="QRIS">
        </form>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function submitCartUpdate(menuId, qty) {
        const f = document.getElementById('cartUpdateForm');
        f.action = `/keranjang/${menuId}`;
        document.getElementById('cartUpdateQty').value = Math.max(0, qty);
        f.submit();
    }
    function submitCartRemove(menuId) {
        const f = document.getElementById('cartRemoveForm');
        f.action = `/keranjang/${menuId}`;
        f.submit();
    }
    function checkoutSingleResto(restoId) {
        const checked = document.querySelector(`input[name="payment_methods[${restoId}]"]:checked`)?.value || 'QRIS';
        const form = document.getElementById('checkoutSingleForm');
        document.getElementById('singleRestoId').value = restoId;
        const methodInput = document.getElementById('singleRestoMethod');
        methodInput.name = `payment_methods[${restoId}]`;
        methodInput.value = checked;
        form.submit();
    }
</script>
@endpush
