@extends('layouts.app')

@section('title', 'Dashboard Mitra Restoran - FoodShare')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="font-script text-2xl text-brandPrimary block">Manajemen Toko</span>
            <h1 class="text-3xl font-black text-brandDark dark:text-white font-heading">Dashboard <span class="text-brandPrimary">Mitra</span></h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('resto.show', $restaurant->slug) }}" class="px-4 py-2.5 rounded-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-bold hover:border-brandPrimary transition">
                <i class="fa-solid fa-eye mr-1"></i> Lihat Halaman Toko
            </a>
            <button type="button" onclick="bukaEditProfilResto()" class="px-4 py-2.5 rounded-full bg-slate-900 dark:bg-slate-700 text-white text-xs font-bold hover:bg-brandPrimary transition">
                <i class="fa-solid fa-map-location-dot mr-1"></i> Edit Profil &amp; Peta
            </button>
        </div>
    </div>

    @if($restaurant->is_blacklisted)
        <div class="bg-rose-50 dark:bg-rose-950/60 border-l-4 border-brandPrimary p-5 rounded-2xl flex items-start gap-4">
            <i class="fa-solid fa-triangle-exclamation text-brandPrimary text-2xl mt-0.5"></i>
            <div>
                <h3 class="font-bold text-base text-brandDark dark:text-white">Restoran Dinonaktifkan oleh Admin</h3>
                <p class="text-xs text-slate-600 dark:text-slate-300 mt-1">Toko dan menu Anda tidak tampil di katalog pembeli. Silakan hubungi CS untuk peninjauan.</p>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Ringkasan Toko -->
        <div class="lg:col-span-5 bg-white dark:bg-slate-900 p-6 sm:p-7 rounded-3xl shadow-md border border-slate-100 dark:border-slate-800 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-4">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-slate-400">Performa Toko</span>
                    <span class="text-xs font-bold px-3 py-1 rounded-full {{ $restaurant->is_blacklisted ? 'bg-rose-100 text-brandPrimary' : 'bg-emerald-100 text-emerald-700' }}">
                        {{ $restaurant->is_blacklisted ? 'Dinonaktifkan' : 'Aktif' }}
                    </span>
                </div>
                <h2 class="text-2xl font-black text-brandDark dark:text-white font-heading mb-1">{{ $restaurant->nama }}</h2>
                <p class="text-xs text-slate-400 mb-3"><i class="fa-solid fa-location-dot text-brandPrimary mr-1"></i>{{ $restaurant->lokasi }} &bull; Tutup {{ $restaurant->jam_tutup }}</p>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 bg-slate-50 dark:bg-slate-800/70 border border-slate-100 dark:border-slate-700/80 rounded-xl px-3 py-2 mb-4 leading-relaxed">
                    <i class="fa-solid fa-clipboard-check text-brandAccent mr-1"></i>
                    <strong>Catatan:</strong> Tim operasional developer (FoodShare) akan melakukan audit lapangan jika restoran menerima banyak laporan.
                </p>

                <div class="grid grid-cols-3 gap-3">
                    <div class="bg-slate-50 dark:bg-slate-800 p-4 rounded-2xl text-center">
                        <span class="text-[11px] text-slate-500 block">Pesanan</span>
                        <span class="text-2xl font-black text-brandDark dark:text-white font-heading tabular-nums">{{ $totalOrders }}</span>
                    </div>
                    <div class="bg-amber-50 dark:bg-amber-950/40 p-4 rounded-2xl text-center">
                        <span class="text-[11px] text-amber-700 dark:text-amber-300 block">Menunggu</span>
                        <span class="text-2xl font-black text-brandAccent font-heading tabular-nums">{{ $activeOrdersCount }}</span>
                    </div>
                    <div class="bg-red-50 dark:bg-red-950/40 p-4 rounded-2xl text-center">
                        <span class="text-[11px] text-brandPrimary block">Omzet Bersih</span>
                        <span class="text-sm font-black text-brandPrimary font-heading tabular-nums mt-1 block">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Verifikasi Voucher -->
        <div class="lg:col-span-7 bg-brandDark text-white p-6 sm:p-8 rounded-3xl shadow-xl relative overflow-hidden">
            <div class="absolute right-0 top-0 w-56 h-56 bg-brandPrimary/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-2">
                    <i class="fa-solid fa-shield-check text-brandAccent text-2xl"></i>
                    <h2 class="text-2xl font-black font-heading">Verifikasi Voucher Pembeli</h2>
                </div>
                <p class="text-xs sm:text-sm text-slate-300 mb-5 max-w-xl">
                    Masukkan kode voucher dari QR pembeli (contoh: <code class="text-brandAccent font-mono bg-white/10 px-2 py-0.5 rounded">FS-441092</code>). Sistem otomatis menolak voucher milik restoran lain.
                    Untuk Cash, konfirmasi penerimaan uang pada daftar pesanan terlebih dahulu. Untuk QRIS simulasi, verifikasi voucher menandai pembayaran lunas dan pesanan selesai.
                </p>

                <form action="{{ route('mitra.verify') }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                    @csrf
                    <div class="relative flex-1">
                        <i class="fa-solid fa-qrcode absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input type="text" name="voucher_code" required placeholder="Ketik kode voucher (FS-XXXXXX)..."
                            class="w-full pl-11 pr-4 py-3.5 bg-white/10 border border-white/20 text-white font-mono font-bold uppercase tracking-wider rounded-full text-sm placeholder:normal-case placeholder:font-sans focus:outline-none focus:border-brandPrimary">
                    </div>
                    <button type="submit" class="btn-sarab px-6 py-3.5 text-sm shrink-0">
                        <i class="fa-solid fa-circle-check mr-2"></i> Verifikasi Voucher
                    </button>
                </form>

                <div class="mt-5 pt-4 border-t border-white/10 text-xs">
                    @if(session('voucher_error'))
                        <div class="bg-rose-500/20 border border-rose-400/40 text-rose-200 p-3.5 rounded-2xl font-semibold">
                            <i class="fa-solid fa-xmark mr-1"></i> {{ session('voucher_error') }}
                        </div>
                    @elseif(session('voucher_warning'))
                        <div class="bg-amber-500/20 border border-amber-400/40 text-amber-200 p-3.5 rounded-2xl font-semibold">
                            <i class="fa-solid fa-circle-info mr-1"></i> {{ session('voucher_warning') }}
                        </div>
                    @elseif(session('voucher_verified_id'))
                        @php $vOrder = $orders->firstWhere('id', session('voucher_verified_id')); @endphp
                        @if($vOrder)
                            <div class="bg-emerald-500/20 border border-emerald-400/40 text-emerald-100 p-4 rounded-2xl space-y-1">
                                <div class="font-bold text-sm"><i class="fa-solid fa-check text-emerald-400 mr-1"></i> Terverifikasi: {{ $vOrder->voucher_code }}</div>
                                <div>Pembeli: <strong>{{ $vOrder->user->name }}</strong> &bull; Pendapatan Bersih: <strong>Rp {{ number_format($vOrder->subtotal_amount, 0, ',', '.') }}</strong> <span class="text-emerald-200/80">(Biaya Tambahan: Rp {{ number_format($vOrder->biaya_tambahan ?? 0, 0, ',', '.') }})</span></div>
                                @foreach($vOrder->items as $it)
                                    <div class="text-slate-300">- {{ $it->nama_menu }} ({{ $it->jumlah }}x)</div>
                                @endforeach
                            </div>
                        @endif
                    @else
                        <span class="text-slate-400 italic">Masukkan kode voucher pembeli untuk menyelesaikan pesanan dan membuka fitur ulasan pembeli.</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Makanan Sisa -->
    <div class="bg-white dark:bg-slate-900 p-6 sm:p-8 rounded-3xl shadow-md border border-slate-100 dark:border-slate-800">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-5 mb-6 border-b border-slate-100 dark:border-slate-800">
            <div>
                <h2 class="text-2xl font-black text-brandDark dark:text-white font-heading">Daftar Makanan Sisa</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Kelola stok dan harga diskon harian restoran Anda.</p>
            </div>
            <button type="button" onclick="openModal('modalTambahMenu')" class="btn-sarab px-5 py-2.5 text-xs">
                <i class="fa-solid fa-plus mr-1.5"></i> Tambah Menu Sisa
            </button>
        </div>

        @if($restaurant->menuItems->isEmpty())
            <p class="text-sm text-slate-400 italic py-6 text-center">Belum ada makanan sisa yang didaftarkan.</p>
        @else
            <div class="space-y-3">
                @foreach($restaurant->menuItems as $menu)
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-brandCream/60 dark:bg-slate-800/60 p-4 rounded-2xl border border-orange-100/70 dark:border-slate-700">
                        <div class="flex items-center gap-4">
                            <img src="{{ $menu->image_url }}" alt="{{ $menu->nama }}" class="w-16 h-16 rounded-xl object-cover shrink-0">
                            <div>
                                <h3 class="font-bold text-brandDark dark:text-white">{{ $menu->nama }}</h3>
                                <p class="text-[11px] text-brandAccent font-bold">{{ $menu->tanggal?->format('d M Y') ?? 'Hari ini' }} &bull; {{ $menu->jam_masak ?? '-' }}</p>
                                <p class="text-xs text-slate-600 dark:text-slate-300 mt-0.5">
                                    Diskon: <strong class="text-brandPrimary">Rp {{ number_format($menu->harga_diskon, 0, ',', '.') }}</strong>
                                    <span class="line-through text-slate-400">Rp {{ number_format($menu->harga_asli, 0, ',', '.') }}</span>
                                    &bull; Stok: <strong>{{ $menu->stok }} porsi</strong>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" onclick='bukaEditMenu(@json($menu))' class="px-4 py-2 rounded-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold hover:border-brandPrimary transition">
                                <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                            </button>
                            <form action="{{ route('mitra.menu.destroy', $menu) }}" method="POST" data-confirm="Yakin hapus menu ini?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 rounded-full bg-rose-50 dark:bg-rose-950/60 text-brandPrimary hover:bg-brandPrimary hover:text-white text-xs font-bold transition">
                                    <i class="fa-solid fa-trash mr-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Pesanan Masuk & Ulasan -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Orders -->
        <div class="bg-white dark:bg-slate-900 p-6 sm:p-7 rounded-3xl shadow-md border border-slate-100 dark:border-slate-800">
            <h2 class="text-xl font-black text-brandDark dark:text-white font-heading mb-4 flex items-center gap-2">
                <i class="fa-solid fa-receipt text-brandPrimary"></i> Daftar Pesanan Masuk
            </h2>
            @if($orders->isEmpty())
                <p class="text-xs text-slate-400 italic">Belum ada pesanan masuk.</p>
            @else
                <div class="space-y-3 max-h-80 overflow-y-auto pr-1">
                    @foreach($orders as $o)
                        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-700 flex justify-between items-center gap-3 text-xs">
                            <div>
                                <div class="font-mono font-black text-brandPrimary">Pesanan #{{ $o->id }} &bull; {{ $o->voucher_code }}</div>
                                <div class="font-bold text-slate-700 dark:text-slate-200">
                                    {{ $o->user->name }} &bull; {{ $o->payment_method }}
                                    @if($o->payment)
                                        <span class="ml-1 px-1.5 py-0.5 rounded text-[10px] {{ $o->payment->status === 'paid' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300' }}">
                                            {{ $o->payment_label }}
                                        </span>
                                    @endif
                                </div>
                                <div class="text-slate-400">{{ $o->items->map(fn($i) => "{$i->nama_menu} ({$i->jumlah}x)")->implode(', ') }}</div>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="font-black text-brandDark dark:text-white tabular-nums">Rp {{ number_format($o->subtotal_amount, 0, ',', '.') }}</div>
                                @if(($o->biaya_tambahan ?? 0) > 0)
                                    <div class="text-[10px] text-slate-400 tabular-nums">Biaya Tambahan: Rp {{ number_format($o->biaya_tambahan, 0, ',', '.') }}</div>
                                @endif
                                <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $o->status === 'Selesai' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $o->status }}
                                </span>
                                @if($o->payment_method === 'Cash' && $o->payment?->status !== 'paid' && !$o->isCompleted())
                                    <div class="text-[11px] font-bold mt-2">Total diterima: Rp {{ number_format($o->total_amount, 0, ',', '.') }}</div>
                                    <form action="{{ route('mitra.orders.confirm-cash', $o) }}" method="POST" class="mt-2" data-confirm="Konfirmasi uang Cash sudah diterima?" data-confirm-label="Ya, Sudah Diterima">
                                        @csrf
                                        <button type="submit" class="btn-sarab px-3 py-2 text-xs">Cash Sudah Diterima</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Customer Reviews -->
        <div class="bg-white dark:bg-slate-900 p-6 sm:p-7 rounded-3xl shadow-md border border-slate-100 dark:border-slate-800">
            <h2 class="text-xl font-black text-brandDark dark:text-white font-heading mb-4 flex items-center gap-2">
                <i class="fa-solid fa-star text-brandAccent"></i> Ulasan Pembeli ({{ $restaurant->average_rating > 0 ? number_format($restaurant->average_rating, 1) : 'Baru' }})
            </h2>
            @if($restaurant->reviews->isEmpty())
                <p class="text-xs text-slate-400 italic">Belum ada ulasan dari pembeli.</p>
            @else
                <div class="space-y-3 max-h-80 overflow-y-auto pr-1">
                    @foreach($restaurant->reviews as $rev)
                        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-700">
                            <div class="flex justify-between items-center mb-1">
                                <span class="font-bold text-xs text-brandDark dark:text-white">{{ $rev->nama_pengulas }}</span>
                                <span class="text-xs text-amber-400">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa-solid fa-star {{ $i <= $rev->rating ? 'text-amber-400' : 'text-slate-300' }}"></i>
                                    @endfor
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 dark:text-slate-300">"{{ $rev->teks }}"</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<!-- MODAL TAMBAH MENU -->
<div id="modalTambahMenu" class="fixed inset-0 bg-black/75 hidden items-center justify-center z-[9999] p-4 backdrop-blur-sm overflow-y-auto">
    <div class="bg-white dark:bg-slate-900 rounded-3xl max-w-lg w-full p-7 relative shadow-2xl my-8 border border-slate-100 dark:border-slate-800">
        <button type="button" onclick="closeModal('modalTambahMenu')" class="absolute top-5 right-5 text-slate-400 hover:text-brandPrimary bg-slate-100 dark:bg-slate-800 w-9 h-9 rounded-full flex items-center justify-center"><i class="fa-solid fa-xmark"></i></button>
        <h3 class="text-2xl font-black font-heading text-brandDark dark:text-white mb-1">Tambah Makanan Sisa</h3>
        <p class="text-xs text-slate-500 mb-5">Jual makanan layak konsumsi dengan harga diskon hemat.</p>

        <form action="{{ route('mitra.menu.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
            @csrf
            <input type="text" name="nama" required class="fctrl" placeholder="Nama Makanan">
            <div class="grid grid-cols-2 gap-3">
                <input type="number" name="harga_asli" required min="1000" class="fctrl" placeholder="Harga Normal (Rp)">
                <input type="number" name="harga_diskon" required min="500" class="fctrl border-amber-300" placeholder="Harga Diskon (Rp)">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <input type="number" name="stok" required min="1" class="fctrl" placeholder="Stok Porsi">
                <input type="date" name="tanggal" value="{{ now()->toDateString() }}" class="fctrl">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <input type="time" name="jam_masak" class="fctrl">
                <input type="text" name="kelayakan" class="fctrl" placeholder="Kondisi (Cth: Hangat & higienis)">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Foto Makanan (Opsional, maks 2MB)</label>
                <input type="file" name="gambar" accept="image/*" class="fctrl text-xs" onchange="previewUploadImage(this, 'previewAddMenu')">
                <p class="text-[11px] text-slate-400 mt-1">Preview mengikuti rasio kartu menu di Katalog Resto (<code class="font-mono">w-44 h-48 object-cover</code>).</p>
                <img id="previewAddMenu" src="" alt="Preview" class="hidden w-44 h-48 object-cover rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 mt-2.5 shadow-sm">
            </div>
            <button type="submit" class="btn-sarab w-full py-3.5 text-sm mt-2">Simpan Menu</button>
        </form>
    </div>
</div>

<!-- MODAL EDIT MENU -->
<div id="modalEditMenu" class="fixed inset-0 bg-black/75 hidden items-center justify-center z-[9999] p-4 backdrop-blur-sm overflow-y-auto">
    <div class="bg-white dark:bg-slate-900 rounded-3xl max-w-lg w-full p-7 relative shadow-2xl my-8 border border-slate-100 dark:border-slate-800">
        <button type="button" onclick="closeModal('modalEditMenu')" class="absolute top-5 right-5 text-slate-400 hover:text-brandPrimary bg-slate-100 dark:bg-slate-800 w-9 h-9 rounded-full flex items-center justify-center"><i class="fa-solid fa-xmark"></i></button>
        <h3 class="text-2xl font-black font-heading text-brandDark dark:text-white mb-5">Edit Makanan Sisa</h3>

        <form id="formEditMenu" method="POST" enctype="multipart/form-data" class="space-y-3.5">
            @csrf
            @method('PUT')
            <input type="text" name="nama" id="editMenuNama" required class="fctrl" placeholder="Nama Makanan">
            <div class="grid grid-cols-2 gap-3">
                <input type="number" name="harga_asli" id="editMenuHargaAsli" required min="1000" class="fctrl" placeholder="Harga Normal">
                <input type="number" name="harga_diskon" id="editMenuHargaDiskon" required min="500" class="fctrl" placeholder="Harga Diskon">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <input type="number" name="stok" id="editMenuStok" required min="0" class="fctrl" placeholder="Stok">
                <input type="date" name="tanggal" id="editMenuTanggal" class="fctrl">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <input type="time" name="jam_masak" id="editMenuJamMasak" class="fctrl">
                <input type="text" name="kelayakan" id="editMenuKelayakan" class="fctrl" placeholder="Kondisi">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Ganti Foto (kosongkan jika tidak diganti)</label>
                <input type="file" name="gambar" accept="image/*" class="fctrl text-xs" onchange="previewUploadImage(this, 'previewEditMenu')">
                <p class="text-[11px] text-slate-400 mt-1">Preview mengikuti rasio kartu menu di Katalog Resto (<code class="font-mono">w-44 h-48 object-cover</code>).</p>
                <img id="previewEditMenu" src="" alt="Preview" class="hidden w-44 h-48 object-cover rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 mt-2.5 shadow-sm">
            </div>
            <button type="submit" class="btn-sarab w-full py-3.5 text-sm">Perbarui Menu</button>
        </form>
    </div>
</div>

<!-- MODAL EDIT PROFIL & PETA RESTO -->
<div id="modalEditProfilResto" class="fixed inset-0 bg-black/75 hidden items-center justify-center z-[9999] p-4 backdrop-blur-sm overflow-y-auto">
    <div class="bg-white dark:bg-slate-900 rounded-3xl max-w-xl w-full p-7 relative shadow-2xl my-8 max-h-[92vh] overflow-y-auto border border-slate-100 dark:border-slate-800">
        <button type="button" onclick="closeModal('modalEditProfilResto')" class="absolute top-5 right-5 text-slate-400 hover:text-brandPrimary bg-slate-100 dark:bg-slate-800 w-9 h-9 rounded-full flex items-center justify-center"><i class="fa-solid fa-xmark"></i></button>
        <h3 class="text-2xl font-black font-heading text-brandDark dark:text-white mb-1">Pengaturan Profil &amp; Lokasi Peta</h3>
        <p class="text-xs text-slate-500 mb-5">Geser pin peta atau cari alamat agar lokasi restoran akurat di peta katalog.</p>

        <form action="{{ route('mitra.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold mb-1">Nama Restoran</label>
                <input type="text" name="nama" value="{{ $restaurant->nama }}" required class="fctrl">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Alamat / Lokasi</label>
                <div class="flex gap-2">
                    <input type="text" name="lokasi" id="profilLokasiInput" value="{{ $restaurant->lokasi }}" required class="fctrl">
                    <button type="button" onclick="searchAddressOnMap('profilLokasiInput', 'profilMap', 'profilLat', 'profilLng')" class="px-4 rounded-2xl bg-brandDark text-white text-xs font-bold shrink-0 hover:bg-brandPrimary transition">Cari</button>
                </div>
            </div>

            <div class="rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700">
                <div class="flex items-center justify-between bg-slate-50 dark:bg-slate-800 px-3 py-2 text-[11px]">
                    <span class="font-semibold"><i class="fa-solid fa-map-pin text-brandPrimary mr-1"></i> Klik/geser pin peta</span>
                    <button type="button" onclick="useMyLocationForPicker('profilMap', 'profilLat', 'profilLng')" class="text-brandPrimary font-bold hover:underline">Lokasi Saya</button>
                </div>
                <div id="profilMap" class="h-48 w-full"></div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold mb-1">Latitude</label>
                    <input type="text" name="latitude" id="profilLat" value="{{ $restaurant->latitude ?? -6.257560 }}" class="fctrl text-xs font-mono">
                </div>
                <div>
                    <label class="block text-[11px] font-bold mb-1">Longitude</label>
                    <input type="text" name="longitude" id="profilLng" value="{{ $restaurant->longitude ?? 106.616374 }}" class="fctrl text-xs font-mono">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold mb-1">Link Google Maps (Opsional)</label>
                <input type="text" name="gmaps_url" value="{{ $restaurant->gmaps_url }}" class="fctrl text-xs" placeholder="Tempel link Google Maps (opsional)">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold mb-1">Kategori</label>
                    <select name="kategori" class="fctrl">
                        <option value="Makanan Berat" @selected($restaurant->kategori === 'Makanan Berat')>Makanan Berat</option>
                        <option value="Roti & Kue" @selected($restaurant->kategori === 'Roti & Kue')>Roti &amp; Kue</option>
                        <option value="Minuman/Dessert" @selected($restaurant->kategori === 'Minuman/Dessert')>Minuman &amp; Dessert</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Jam Tutup</label>
                    <input type="time" name="jam_tutup" value="{{ $restaurant->jam_tutup }}" required class="fctrl">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold mb-1">Foto Restoran (Opsional)</label>
                <input type="file" name="gambar" accept="image/*" class="fctrl text-xs" onchange="previewUploadImage(this, 'previewProfilFoto')">
                <img id="previewProfilFoto" src="{{ $restaurant->image_url }}" alt="Foto Resto" class="w-full h-36 object-cover rounded-xl mt-2">
            </div>

            <button type="submit" class="btn-sarab w-full py-3.5 text-sm">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function bukaEditMenu(menu) {
        document.getElementById('formEditMenu').action = `/mitra/menu/${menu.id}`;
        document.getElementById('editMenuNama').value = menu.nama || '';
        document.getElementById('editMenuHargaAsli').value = menu.harga_asli || '';
        document.getElementById('editMenuHargaDiskon').value = menu.harga_diskon || '';
        document.getElementById('editMenuStok').value = menu.stok ?? 0;
        document.getElementById('editMenuTanggal').value = menu.tanggal ? String(menu.tanggal).substring(0, 10) : '';
        document.getElementById('editMenuJamMasak').value = menu.jam_masak || '';
        document.getElementById('editMenuKelayakan').value = menu.kelayakan || '';
        const preview = document.getElementById('previewEditMenu');
        if (preview) {
            if (menu.gambar) {
                preview.src = menu.gambar.startsWith('http') ? menu.gambar : `/${menu.gambar}`;
                preview.classList.remove('hidden');
            } else {
                preview.classList.add('hidden');
            }
        }
        openModal('modalEditMenu');
    }

    function bukaEditProfilResto() {
        openModal('modalEditProfilResto');
        setTimeout(() => initMapPicker('profilMap', 'profilLat', 'profilLng', {{ $restaurant->latitude ?? -6.257560 }}, {{ $restaurant->longitude ?? 106.616374 }}), 100);
    }
</script>
@endpush
