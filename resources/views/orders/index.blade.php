@extends('layouts.app')

@section('title', 'Riwayat Pesananku - FoodShare')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-8">
        <div>
            <span class="font-script text-2xl text-brandPrimary block">Catatan Pribadi</span>
            <h1 class="text-3xl font-black text-brandDark dark:text-white font-heading">Riwayat <span class="text-brandPrimary">Pesananku</span></h1>
        </div>
        <a href="{{ route('home') }}" class="btn-sarab px-5 py-2.5 text-xs">
            <i class="fa-solid fa-plus mr-1.5"></i> Pesan Makanan Lagi
        </a>
    </div>

    @if($groupedOrders->isEmpty())
        <div class="bg-white dark:bg-slate-900 rounded-3xl p-14 text-center border border-slate-100 dark:border-slate-800 shadow-sm">
            <i class="fa-solid fa-receipt text-4xl text-slate-300 dark:text-slate-600 mb-3"></i>
            <h2 class="font-bold text-lg text-slate-700 dark:text-slate-200">Belum ada riwayat pesanan</h2>
            <p class="text-xs text-slate-400 mt-1 mb-5">Mulai selamatkan makanan sisa favorit Anda sekarang.</p>
            <a href="{{ route('home') }}" class="btn-sarab px-6 py-3 text-sm">Jelajahi Katalog</a>
        </div>
    @else
        <div class="space-y-8">
            @foreach($groupedOrders as $groupId => $orders)
                @php $isMulti = $orders->count() > 1; @endphp
                <div class="{{ $isMulti ? 'border-2 border-dashed border-orange-200 dark:border-amber-800/70 rounded-3xl p-4 sm:p-6 bg-orange-50/30 dark:bg-slate-900/40 space-y-5' : '' }}">
                    @if($isMulti)
                        <div class="flex flex-wrap justify-between items-center gap-2 px-1">
                            <span class="text-xs font-black text-brandAccent uppercase tracking-wider flex items-center gap-1.5">
                                <i class="fa-solid fa-layer-group"></i>
                                1 Checkout &bull; {{ $orders->count() }} Restoran &bull; QR Code Terpisah 1 per 1
                            </span>
                            <span class="text-xs font-bold text-slate-500">
                                Total Gabungan: <strong class="text-brandDark dark:text-white tabular-nums">Rp {{ number_format($orders->sum('total_amount'), 0, ',', '.') }}</strong>
                            </span>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 {{ $isMulti ? 'lg:grid-cols-2' : '' }} gap-5">
                        @foreach($orders as $order)
                            @php $aktif = $order->status === 'Aktif (Siap Diambil)'; @endphp
                            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 shadow-md border border-slate-100 dark:border-slate-800 flex flex-col justify-between">
                                <div>
                                    <div class="flex justify-between items-start gap-3 pb-4 mb-4 border-b border-slate-100 dark:border-slate-800">
                                        <div>
                                            <a href="{{ route('resto.show', $order->restaurant->slug) }}" class="font-black text-lg text-brandDark dark:text-white font-heading hover:text-brandPrimary transition">
                                                <i class="fa-solid fa-store text-brandAccent mr-1"></i> {{ $order->restaurant->nama }}
                                            </a>
                                            <div class="flex flex-wrap items-center gap-2 mt-1.5">
                                                <span class="text-xs font-mono font-black bg-brandDark text-white px-2.5 py-0.5 rounded-md">{{ $order->voucher_code }}</span>
                                                <span class="text-[11px] text-slate-400">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                                                <span class="text-[11px] text-slate-500 font-semibold">&bull; {{ $order->payment_method }}</span>
                                                @if($order->payment)
                                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $order->payment->status === 'paid' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' }}">
                                                        {{ $order->payment_label }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <span class="text-[11px] font-bold px-3 py-1 rounded-full shrink-0 {{ $aktif ? 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' }}">
                                            {{ $order->status }}
                                        </span>
                                    </div>

                                    <!-- Items -->
                                    <div class="space-y-1.5 mb-4">
                                        @foreach($order->items as $item)
                                            <div class="flex justify-between text-sm gap-2">
                                                <span class="text-slate-600 dark:text-slate-300">{{ $item->nama_menu }} ({{ $item->jumlah }}x @ Rp {{ number_format($item->harga_saat_beli, 0, ',', '.') }})</span>
                                                <span class="font-bold tabular-nums shrink-0">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="pt-3 pb-4 border-t border-slate-100 dark:border-slate-800 space-y-1.5">
                                        <div class="flex justify-between items-center text-xs text-slate-500 dark:text-slate-400">
                                            <span>Subtotal</span>
                                            <span class="font-semibold tabular-nums">Rp {{ number_format($order->subtotal_amount, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between items-center text-xs text-slate-500 dark:text-slate-400">
                                            <span>Biaya Tambahan</span>
                                            <span class="font-semibold text-brandAccent tabular-nums">Rp {{ number_format($order->biaya_tambahan ?? 0, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between items-center pt-1.5 border-t border-slate-100 dark:border-slate-800">
                                            <span class="text-xs font-bold text-slate-600 dark:text-slate-300">Total Pembayaran</span>
                                            <span class="text-xl font-black text-brandPrimary font-heading tabular-nums">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- QR Voucher OR Review Section -->
                                @if($aktif)
                                    <div class="bg-brandCream dark:bg-slate-800/70 rounded-2xl p-4 border border-orange-100 dark:border-slate-700 flex flex-col sm:flex-row items-center gap-4">
                                        <div class="bg-white p-2 rounded-xl border border-slate-200 shrink-0">
                                            {!! $order->qr_svg !!}
                                        </div>
                                        <div class="text-center sm:text-left space-y-2">
                                            <p class="text-xs font-bold text-brandDark dark:text-white">Tunjukkan QR ini ke kasir {{ $order->restaurant->nama }}</p>
                                            <p class="text-[11px] text-slate-500 dark:text-slate-400">Kode voucher unik per restoran. Setelah diverifikasi kasir, Anda dapat memberikan ulasan.</p>
                                            @if($order->payment_method === 'Cash' && $order->payment?->status !== 'paid')
                                                <p class="text-xs font-bold text-brandPrimary">Bayar Cash saat pengambilan sebelum pesanan diserahkan.</p>
                                            @endif
                                            <div class="flex flex-wrap justify-center sm:justify-start gap-2">
                                                <a href="{{ route('orders.qr', ['order' => $order->id, 'download' => 1]) }}" class="text-[11px] font-bold px-3 py-1.5 rounded-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:border-brandPrimary transition">
                                                    <i class="fa-solid fa-download mr-1"></i> Unduh QR
                                                </a>
                                                <a href="{{ $order->restaurant->google_maps_direct_url }}" target="_blank" rel="noopener" class="text-[11px] font-bold px-3 py-1.5 rounded-full bg-red-50 dark:bg-red-950/50 text-brandPrimary hover:bg-brandPrimary hover:text-white transition">
                                                    <i class="fa-solid fa-location-arrow mr-1"></i> Rute Maps
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @elseif(!$order->review)
                                    <form action="{{ route('orders.review', $order) }}" method="POST" class="bg-emerald-50/60 dark:bg-slate-800/70 rounded-2xl p-4 border border-emerald-100 dark:border-slate-700 space-y-3">
                                        @csrf
                                        <p class="text-xs font-bold text-emerald-700 dark:text-emerald-300">
                                            <i class="fa-solid fa-circle-check mr-1"></i> Pesanan selesai &mdash; beri ulasan untuk {{ $order->restaurant->nama }}
                                        </p>
                                        <div class="star-picker flex items-center gap-1.5 text-xl" data-order="{{ $order->id }}">
                                            <input type="hidden" name="rating" id="ratingInput-{{ $order->id }}" value="5">
                                            @for($s = 1; $s <= 5; $s++)
                                                <i class="fa-solid fa-star text-amber-400" data-star="{{ $s }}" onclick="setOrderRating({{ $order->id }}, {{ $s }})"></i>
                                            @endfor
                                            <span id="ratingLabel-{{ $order->id }}" class="text-xs font-bold text-slate-500 ml-2">5 / 5</span>
                                        </div>
                                        <textarea name="teks" rows="2" required minlength="3" class="fctrl text-xs" placeholder="Bagikan pengalaman rasa, porsi, dan kesegaran makanan..."></textarea>
                                        <button type="submit" class="px-5 py-2 rounded-full bg-brandAccent hover:bg-amber-500 text-white text-xs font-bold shadow transition">
                                            <i class="fa-solid fa-paper-plane mr-1"></i> Kirim Ulasan
                                        </button>
                                    </form>
                                @else
                                    <div class="bg-slate-50 dark:bg-slate-800/70 rounded-2xl p-4 border border-slate-100 dark:border-slate-700">
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400"><i class="fa-solid fa-check-double mr-1"></i> Ulasan Anda Terkirim</span>
                                            <span class="text-xs text-amber-400">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fa-solid fa-star {{ $i <= $order->review->rating ? 'text-amber-400' : 'text-slate-300 dark:text-slate-600' }}"></i>
                                                @endfor
                                            </span>
                                        </div>
                                        <p class="text-xs text-slate-600 dark:text-slate-300 italic">"{{ $order->review->teks }}"</p>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function setOrderRating(orderId, val) {
        const input = document.getElementById(`ratingInput-${orderId}`);
        const label = document.getElementById(`ratingLabel-${orderId}`);
        const picker = document.querySelector(`.star-picker[data-order="${orderId}"]`);
        if (input) input.value = val;
        if (label) label.textContent = `${val} / 5`;
        picker?.querySelectorAll('i[data-star]').forEach(el => {
            const s = parseInt(el.dataset.star, 10);
            el.classList.toggle('text-amber-400', s <= val);
            el.classList.toggle('text-slate-300', s > val);
        });
    }
</script>
@endpush
