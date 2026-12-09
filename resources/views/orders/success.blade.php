@extends('layouts.app')

@section('title', 'Voucher & QR Code Pesanan - FoodShare')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">
    <div class="text-center mb-8">
        <div class="w-16 h-16 rounded-full bg-emerald-100 dark:bg-emerald-950/70 text-emerald-600 flex items-center justify-center text-3xl mx-auto mb-4 shadow-inner">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <h1 class="text-3xl font-black text-brandDark dark:text-white font-heading mb-2">
            Pesanan Berhasil Dibuat!
        </h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 max-w-xl mx-auto">
            @if($orders->count() > 1)
                Pesanan Anda dari <strong>{{ $orders->count() }} restoran</strong> telah otomatis dipisah <strong>1 per 1 QR Code</strong>. Tunjukkan voucher ke restoran yang sesuai saat mengambil pesanan.
            @else
                Tunjukkan QR/voucher di bawah saat mengambil makanan. Untuk Cash, lakukan pembayaran sebelum pesanan diserahkan.
            @endif
        </p>
    </div>

    <div class="grid grid-cols-1 {{ $orders->count() > 1 ? 'md:grid-cols-2' : 'max-w-md mx-auto' }} gap-6 mb-8">
        @foreach($orders as $idx => $order)
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-7 border border-orange-100 dark:border-slate-800 shadow-lg flex flex-col justify-between text-center">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-4 pb-3 border-b border-slate-100 dark:border-slate-800">
                        <span class="text-xs font-black bg-brandPrimary text-white px-3 py-1 rounded-full">
                            Pesanan #{{ $order->id }}
                        </span>
                        <span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ ($order->payment?->status === 'paid') ? 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' : 'bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300' }}">
                            {{ $order->payment_method }} &bull; {{ $order->payment_label }}
                        </span>
                    </div>

                    <h2 class="text-xl font-black text-brandDark dark:text-white font-heading mb-0.5">{{ $order->restaurant->nama }}</h2>
                    <p class="text-xs text-slate-400 mb-4"><i class="fa-solid fa-location-dot text-brandPrimary mr-1"></i>{{ $order->restaurant->lokasi }}</p>

                    @if($order->payment?->status !== 'paid')
                        <p class="text-xs text-amber-700 dark:text-amber-300 mb-4 leading-relaxed">
                            @if($order->payment_method === 'Cash')
                                Pesanan sudah tercatat. Simpan QR/voucher ini dan tunjukkan saat pengambilan. Bayar Cash terlebih dahulu; restoran akan mengonfirmasi uang diterima sebelum menyelesaikan pesanan.
                            @else
                                Simulasi QRIS: voucher langsung tersedia tanpa transaksi uang melalui sistem. Pembayaran menjadi lunas dan pesanan selesai setelah diverifikasi restoran. QR ini adalah voucher pengambilan, bukan kode QR pembayaran.
                            @endif
                        </p>
                    @endif

                    <div class="bg-brandCream dark:bg-slate-800/70 rounded-2xl p-5 border border-orange-100 dark:border-slate-700 mb-4">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400 block mb-1">Kode Voucher Khusus Resto Ini</span>
                        <div class="text-2xl font-mono font-black text-brandPrimary tracking-wider mb-3 tabular-nums">{{ $order->voucher_code }}</div>
                        <div class="bg-white p-3 rounded-2xl inline-block shadow-sm border border-slate-200">
                            {!! $order->qr_svg !!}
                        </div>
                        <div class="mt-3 flex justify-center gap-2">
                            <a href="{{ route('orders.qr', ['order' => $order->id, 'download' => 1]) }}" class="text-xs font-bold text-slate-600 dark:text-slate-300 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 px-3 py-1.5 rounded-full hover:border-brandPrimary transition">
                                <i class="fa-solid fa-download mr-1"></i> Unduh QR
                            </a>
                            <a href="{{ $order->restaurant->google_maps_direct_url }}" target="_blank" rel="noopener" class="text-xs font-bold text-brandPrimary bg-red-50 dark:bg-red-950/50 px-3 py-1.5 rounded-full hover:bg-brandPrimary hover:text-white transition">
                                <i class="fa-solid fa-map-location-dot mr-1"></i> Rute Maps
                            </a>
                        </div>
                    </div>

                    <div class="text-left space-y-1.5 text-xs bg-slate-50 dark:bg-slate-800/50 rounded-2xl p-3.5 mb-4">
                        @foreach($order->items as $item)
                            <div class="flex justify-between gap-2">
                                <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $item->nama_menu }} ({{ $item->jumlah }}x)</span>
                                <span class="font-bold tabular-nums">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                        <div class="flex justify-between pt-2 border-t border-slate-200/70 dark:border-slate-700/70 text-slate-500 dark:text-slate-400">
                            <span>Subtotal</span>
                            <span class="font-semibold tabular-nums">Rp {{ number_format($order->subtotal_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-slate-500 dark:text-slate-400">
                            <span>Biaya Tambahan</span>
                            <span class="font-semibold text-brandAccent tabular-nums">Rp {{ number_format($order->biaya_tambahan ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-slate-200 dark:border-slate-700 font-black text-sm text-brandDark dark:text-white">
                            <span>Total Pembayaran</span>
                            <span class="text-brandPrimary tabular-nums">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <p class="text-[11px] text-slate-400">
                    <i class="fa-solid fa-shield-halved text-emerald-500 mr-1"></i> QR ini hanya dapat diverifikasi oleh <strong>{{ $order->restaurant->nama }}</strong>.
                </p>
            </div>
        @endforeach
    </div>

    <div class="flex justify-center gap-3">
        <a href="{{ route('orders.index') }}" class="btn-sarab px-7 py-3.5 text-sm">
            <i class="fa-solid fa-receipt mr-2"></i> Lihat di Pesananku
        </a>
        <a href="{{ route('home') }}" class="px-6 py-3.5 rounded-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm font-bold hover:border-brandPrimary transition">
            Kembali ke Katalog
        </a>
    </div>
</div>
@endsection
