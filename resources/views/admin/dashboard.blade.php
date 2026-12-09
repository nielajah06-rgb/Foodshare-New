@extends('layouts.app')

@section('title', 'Panel Pengawas Admin - FoodShare')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
    <div class="bg-[#111827] text-slate-100 rounded-3xl p-6 sm:p-10 shadow-2xl border border-slate-800">
        <!-- Header -->
        <div class="border-b border-slate-800 pb-6 mb-7 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-brandPrimary/20 text-brandPrimary flex items-center justify-center text-2xl border border-brandPrimary/30">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-black text-white font-heading">Panel Pengawas Admin</h1>
                    <p class="text-xs text-slate-400">Monitoring sistem, pengguna, restoran, transaksi QR, &amp; laporan CS.</p>
                </div>
            </div>
            <a href="{{ route('home') }}" class="bg-white/10 hover:bg-brandPrimary text-white px-5 py-2.5 rounded-full text-xs font-bold transition flex items-center gap-2 border border-white/10">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Katalog
            </a>
        </div>

        <!-- Tabs -->
        <div class="flex flex-wrap gap-2 border-b border-slate-800 pb-5 mb-8">
            @php
                $tabs = [
                    'ringkasan' => ['Ringkasan', 'fa-chart-pie'],
                    'pengguna' => ['Pengguna', 'fa-users'],
                    'restoran' => ['Restoran', 'fa-store'],
                    'transaksi' => ['Transaksi', 'fa-money-bill-transfer'],
                    'cs' => ['Laporan CS', 'fa-headset'],
                ];
            @endphp
            @foreach($tabs as $key => [$label, $icon])
                <a href="{{ route('admin.dashboard', ['tab' => $key]) }}"
                   class="px-4 py-2.5 rounded-full text-xs sm:text-sm font-bold transition flex items-center gap-2 {{ $tab === $key ? 'bg-brandPrimary text-white shadow-lg shadow-brandPrimary/30' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <i class="fa-solid {{ $icon }}"></i> {{ $label }}
                    @if($key === 'cs' && $csMenunggu > 0)
                        <span class="bg-brandAccent text-brandDark text-[10px] font-black px-2 py-0.5 rounded-full tabular-nums">{{ $csMenunggu }}</span>
                    @endif
                </a>
            @endforeach
        </div>

        <!-- TAB 1: RINGKASAN -->
        @if($tab === 'ringkasan')
            <div class="space-y-8">
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
                    <div class="bg-white/5 p-5 rounded-2xl border border-white/10 text-center">
                        <span class="text-xs text-slate-400 block mb-1">Total Transaksi</span>
                        <span class="text-lg font-black text-brandPrimary font-heading tabular-nums">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</span>
                    </div>
                    <div class="bg-emerald-500/10 p-5 rounded-2xl border border-emerald-500/30 text-center">
                        <span class="text-xs text-emerald-300 block mb-1">Biaya Tambahan (Dev)</span>
                        <span class="text-lg font-black text-emerald-400 font-heading tabular-nums">Rp {{ number_format($totalBiayaTambahan, 0, ',', '.') }}</span>
                    </div>
                    <div class="bg-white/5 p-5 rounded-2xl border border-white/10 text-center">
                        <span class="text-xs text-slate-400 block mb-1">Voucher Aktif</span>
                        <span class="text-xl font-black text-brandAccent font-heading tabular-nums">{{ $voucherAktif }}</span>
                    </div>
                    <div class="bg-white/5 p-5 rounded-2xl border border-white/10 text-center">
                        <span class="text-xs text-slate-400 block mb-1">Pembeli</span>
                        <span class="text-xl font-black text-white font-heading tabular-nums">{{ $totalPembeli }}</span>
                    </div>
                    <div class="bg-white/5 p-5 rounded-2xl border border-white/10 text-center">
                        <span class="text-xs text-slate-400 block mb-1">Resto Aktif</span>
                        <span class="text-xl font-black text-white font-heading tabular-nums">{{ $restoAktif }}</span>
                    </div>
                    <div class="bg-white/5 p-5 rounded-2xl border border-white/10 text-center">
                        <span class="text-xs text-slate-400 block mb-1">Rating Rata²</span>
                        <span class="text-xl font-black text-brandAccent font-heading tabular-nums">{{ number_format($avgRating, 1) }}</span>
                    </div>
                    <div class="bg-white/5 p-5 rounded-2xl border border-white/10 text-center">
                        <span class="text-xs text-slate-400 block mb-1">CS Menunggu</span>
                        <span class="text-xl font-black text-rose-400 font-heading tabular-nums">{{ $csMenunggu }}</span>
                    </div>
                </div>

                <!-- Revenue Chart -->
                <div class="bg-white/5 p-6 sm:p-7 rounded-3xl border border-white/10">
                    <h2 class="font-bold text-lg text-white font-heading mb-5">Grafik Omzet per Restoran</h2>
                    <div class="space-y-4">
                        @foreach($chartOmzet as $row)
                            <div>
                                <div class="flex justify-between text-xs mb-1.5">
                                    <span class="font-bold text-white">{{ $row['nama'] }}</span>
                                    <span class="text-brandPrimary font-mono font-bold">Rp {{ number_format($row['omzet'], 0, ',', '.') }}</span>
                                </div>
                                <div class="w-full h-5 bg-white/5 rounded-lg overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-brandPrimary to-brandAccent rounded-lg" style="width: {{ max(4, round(($row['omzet'] / $maxOmzet) * 100)) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Recent 5 Orders -->
                <div class="bg-white/5 p-6 sm:p-7 rounded-3xl border border-white/10">
                    <h2 class="font-bold text-lg text-white font-heading mb-4">5 Transaksi Terbaru</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs sm:text-sm text-slate-300">
                            <thead class="border-b border-white/10 text-slate-400 uppercase text-[11px]">
                                <tr><th class="p-3">Kode Voucher</th><th class="p-3">Pembeli</th><th class="p-3">Restoran</th><th class="p-3">Biaya Tambahan</th><th class="p-3">Total</th><th class="p-3">Status</th></tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                @forelse($orders->take(5) as $o)
                                    <tr>
                                        <td class="p-3 font-mono font-bold text-brandPrimary">{{ $o->voucher_code }}</td>
                                        <td class="p-3 text-white">{{ $o->user->name ?? '-' }}</td>
                                        <td class="p-3">{{ $o->restaurant->nama ?? '-' }}</td>
                                        <td class="p-3 font-semibold text-emerald-400 tabular-nums">Rp {{ number_format($o->biaya_tambahan ?? 0, 0, ',', '.') }}</td>
                                        <td class="p-3 font-bold text-white tabular-nums">Rp {{ number_format($o->total_amount, 0, ',', '.') }}</td>
                                        <td class="p-3"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $o->status === 'Selesai' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-amber-500/20 text-amber-300' }}">{{ $o->status }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="p-4 text-center text-slate-500 italic">Belum ada transaksi.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        <!-- TAB 2: PENGGUNA -->
        @if($tab === 'pengguna')
            <div class="space-y-5">
                <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-col sm:flex-row gap-3">
                    <input type="hidden" name="tab" value="pengguna">
                    <input type="text" name="uq" value="{{ $userSearch }}" placeholder="Cari nama atau username..." class="flex-1 px-5 py-3 rounded-full bg-white/5 border border-white/10 text-white text-sm outline-none focus:border-brandPrimary">
                    <select name="urole" onchange="this.form.submit()" class="px-5 py-3 rounded-full bg-slate-800 border border-white/10 text-white text-sm outline-none">
                        <option value="Semua" @selected($userRole === 'Semua')>Semua Peran</option>
                        <option value="Konsumen" @selected($userRole === 'Konsumen')>Konsumen</option>
                        <option value="Restoran" @selected($userRole === 'Restoran')>Restoran</option>
                        <option value="Admin" @selected($userRole === 'Admin')>Admin</option>
                    </select>
                    <button type="submit" class="btn-sarab px-6 py-3 text-xs">Filter</button>
                </form>

                <div class="overflow-x-auto bg-white/5 rounded-3xl border border-white/10">
                    <table class="w-full text-left text-xs sm:text-sm text-slate-300">
                        <thead class="border-b border-white/10 text-slate-400 uppercase text-[11px]">
                            <tr><th class="p-4">Nama Lengkap</th><th class="p-4">Username</th><th class="p-4">Peran</th><th class="p-4 text-right">Aksi</th></tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach($filteredUsers as $acc)
                                <tr>
                                    <td class="p-4 font-bold text-white">
                                        {{ $acc->name }}
                                        @if($acc->id === auth()->id())
                                            <span class="text-[10px] bg-brandPrimary/20 text-brandPrimary px-2 py-0.5 rounded ml-1">Anda</span>
                                        @endif
                                    </td>
                                    <td class="p-4 font-mono text-brandAccent">{{ $acc->username }}</td>
                                    <td class="p-4"><span class="bg-white/10 px-3 py-1 rounded-full text-xs font-bold">{{ $acc->role }}</span></td>
                                    <td class="p-4 text-right">
                                        @if($acc->id !== auth()->id())
                                            <form action="{{ route('admin.users.delete', $acc) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus pengguna ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="bg-brandPrimary/20 hover:bg-brandPrimary text-brandPrimary hover:text-white px-4 py-1.5 rounded-full text-xs font-bold transition">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- TAB 3: RESTORAN -->
        @if($tab === 'restoran')
            <div class="overflow-x-auto bg-white/5 rounded-3xl border border-white/10">
                <table class="w-full text-left text-xs sm:text-sm text-slate-300">
                    <thead class="border-b border-white/10 text-slate-400 uppercase text-[11px]">
                        <tr><th class="p-4">Restoran</th><th class="p-4">Kategori &amp; Lokasi</th><th class="p-4">Rating</th><th class="p-4">Menu</th><th class="p-4">Omzet</th><th class="p-4">Status</th><th class="p-4 text-right">Tindakan</th></tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach($restaurants as $r)
                            <tr>
                                <td class="p-4">
                                    <div class="font-bold text-white">{{ $r->nama }}</div>
                                    <div class="text-[11px] text-slate-400">Tutup {{ $r->jam_tutup }}</div>
                                </td>
                                <td class="p-4 text-xs">
                                    <span class="bg-white/10 px-2 py-0.5 rounded inline-block mb-1">{{ $r->kategori }}</span><br>
                                    {{ $r->lokasi }}
                                </td>
                                <td class="p-4 text-brandAccent font-bold"><i class="fa-solid fa-star"></i> {{ $r->average_rating > 0 ? number_format($r->average_rating, 1) : 'Baru' }} ({{ $r->reviews->count() }})</td>
                                <td class="p-4 font-bold text-white">{{ $r->menuItems->count() }}</td>
                                <td class="p-4 font-bold text-brandPrimary tabular-nums">Rp {{ number_format($r->orders->sum('total_amount'), 0, ',', '.') }}</td>
                                <td class="p-4">
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold {{ $r->is_blacklisted ? 'bg-rose-500/20 text-rose-400' : 'bg-emerald-500/20 text-emerald-400' }}">
                                        {{ $r->is_blacklisted ? 'Blokir' : 'Aktif' }}
                                    </span>
                                </td>
                                <td class="p-4 text-right whitespace-nowrap space-x-1">
                                    <button type="button" onclick="openModal('auditModal-{{ $r->id }}')" class="bg-white/10 hover:bg-white/20 text-white px-3 py-1.5 rounded-full text-xs font-bold transition">Audit</button>
                                    <form action="{{ route('admin.restaurants.blacklist', $r) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="{{ $r->is_blacklisted ? 'bg-emerald-600 hover:bg-emerald-500' : 'bg-brandPrimary hover:bg-red-500' }} text-white px-3 py-1.5 rounded-full text-xs font-bold transition">
                                            {{ $r->is_blacklisted ? 'Aktifkan' : 'Blokir' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @foreach($restaurants as $r)
                <div id="auditModal-{{ $r->id }}" class="fixed inset-0 bg-black/80 hidden items-center justify-center z-[9999] p-4 backdrop-blur-sm">
                    <div class="bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 rounded-3xl max-w-2xl w-full p-7 relative shadow-2xl max-h-[88vh] overflow-y-auto">
                        <button type="button" onclick="closeModal('auditModal-{{ $r->id }}')" class="absolute top-5 right-5 text-slate-400 hover:text-brandPrimary bg-slate-100 dark:bg-slate-800 w-9 h-9 rounded-full flex items-center justify-center"><i class="fa-solid fa-xmark"></i></button>
                        <h3 class="text-2xl font-black font-heading mb-1">{{ $r->nama }}</h3>
                        <p class="text-xs text-slate-500 mb-5">{{ $r->lokasi }}</p>

                        <h4 class="font-bold text-sm mb-2">Menu Sisa ({{ $r->menuItems->count() }})</h4>
                        <div class="space-y-2 mb-6">
                            @forelse($r->menuItems as $m)
                                <div class="bg-brandCream dark:bg-slate-800 p-3 rounded-xl flex justify-between text-xs">
                                    <span class="font-bold">{{ $m->nama }}</span>
                                    <span>Stok {{ $m->stok }} &bull; Rp {{ number_format($m->harga_diskon, 0, ',', '.') }}</span>
                                </div>
                            @empty
                                <p class="text-xs italic text-slate-400">Tidak ada menu.</p>
                            @endforelse
                        </div>

                        <h4 class="font-bold text-sm mb-2">Ulasan Pembeli ({{ $r->reviews->count() }})</h4>
                        <div class="space-y-2">
                            @forelse($r->reviews as $rev)
                                <div class="bg-slate-50 dark:bg-slate-800 p-3 rounded-xl flex justify-between items-start gap-3 text-xs">
                                    <div>
                                        <strong>{{ $rev->nama_pengulas }}</strong> (★ {{ $rev->rating }})
                                        <p class="text-slate-600 dark:text-slate-300 mt-0.5">"{{ $rev->teks }}"</p>
                                    </div>
                                    <form action="{{ route('admin.reviews.delete', $rev) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-brandPrimary bg-red-50 dark:bg-red-950/50 px-2.5 py-1 rounded font-bold text-[11px]">Hapus</button>
                                    </form>
                                </div>
                            @empty
                                <p class="text-xs italic text-slate-400">Belum ada ulasan.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

        <!-- TAB 4: TRANSAKSI -->
        @if($tab === 'transaksi')
            <div class="space-y-5">
                <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-col sm:flex-row gap-3">
                    <input type="hidden" name="tab" value="transaksi">
                    <input type="text" name="tq" value="{{ $trxSearch }}" placeholder="Cari kode voucher, pembeli, atau restoran..." class="flex-1 px-5 py-3 rounded-full bg-white/5 border border-white/10 text-white text-sm outline-none focus:border-brandPrimary">
                    <select name="tstatus" onchange="this.form.submit()" class="px-5 py-3 rounded-full bg-slate-800 border border-white/10 text-white text-sm outline-none">
                        <option value="Semua" @selected($trxStatus === 'Semua')>Semua Status</option>
                        <option value="Aktif" @selected($trxStatus === 'Aktif')>Aktif</option>
                        <option value="Selesai" @selected($trxStatus === 'Selesai')>Selesai</option>
                    </select>
                    <button type="submit" class="btn-sarab px-6 py-3 text-xs">Filter</button>
                </form>

                <div class="overflow-x-auto bg-white/5 rounded-3xl border border-white/10">
                    <table class="w-full text-left text-xs sm:text-sm text-slate-300">
                        <thead class="border-b border-white/10 text-slate-400 uppercase text-[11px]">
                            <tr><th class="p-4">Voucher</th><th class="p-4">Pembeli</th><th class="p-4">Restoran &amp; Item</th><th class="p-4">Biaya Tambahan</th><th class="p-4">Total</th><th class="p-4">Status</th></tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($filteredOrders as $o)
                                <tr>
                                    <td class="p-4 font-mono font-bold text-brandPrimary">{{ $o->voucher_code }}</td>
                                    <td class="p-4 text-white">{{ $o->user->name ?? '-' }}</td>
                                    <td class="p-4 text-xs">
                                        <strong class="text-white">{{ $o->restaurant->nama ?? '-' }}</strong><br>
                                        <span class="text-slate-400">{{ $o->items->map(fn($i) => "{$i->nama_menu} ({$i->jumlah}x)")->implode(', ') }}</span>
                                    </td>
                                    <td class="p-4 font-semibold text-emerald-400 tabular-nums">Rp {{ number_format($o->biaya_tambahan ?? 0, 0, ',', '.') }}</td>
                                    <td class="p-4 font-bold text-white tabular-nums">Rp {{ number_format($o->total_amount, 0, ',', '.') }}</td>
                                    <td class="p-4"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $o->status === 'Selesai' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-amber-500/20 text-amber-300' }}">{{ $o->status }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="p-6 text-center text-slate-500 italic">Tidak ada transaksi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- TAB 5: CS -->
        @if($tab === 'cs')
            <div class="space-y-4">
                @forelse($csReports as $rep)
                    <div class="bg-white/5 p-5 rounded-2xl border border-white/10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div>
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="text-xs font-bold {{ $rep->status === 'selesai' ? 'text-slate-400' : 'text-brandAccent' }}">
                                    <i class="fa-solid fa-user-circle mr-1"></i> {{ $rep->pengirim }}
                                </span>
                                <span class="text-[10px] font-black px-2 py-0.5 rounded {{ $rep->status === 'selesai' ? 'bg-slate-800 text-slate-400' : 'bg-amber-500/20 text-amber-300' }}">
                                    {{ $rep->status }}
                                </span>
                                <span class="text-[11px] text-slate-500">{{ $rep->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-white">"{{ $rep->pesan }}"</p>
                        </div>
                        <div class="flex gap-2 shrink-0">
                            <form action="{{ route('admin.cs.toggle', $rep) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-white/10 hover:bg-white/20 text-white px-3 py-1.5 rounded-full text-xs font-bold transition">
                                    {{ $rep->status === 'selesai' ? 'Buka Lagi' : 'Tandai Selesai' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.cs.delete', $rep) }}" method="POST" onsubmit="return confirm('Hapus laporan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-brandPrimary/20 hover:bg-brandPrimary text-brandPrimary hover:text-white px-3 py-1.5 rounded-full text-xs font-bold transition">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400 italic">Kotak masuk CS kosong.</p>
                @endforelse
            </div>
        @endif
    </div>
</div>
@endsection
