<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FoodShare - Marketplace Penyelamat Makanan Sisa')</title>
    <meta name="description" content="Marketplace makanan sisa harian berkualitas untuk mencegah food waste dengan harga diskon hemat.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=foodshare2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=foodshare2">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700;900&family=Poppins:wght@300;400;500;600;700;800&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">

    <!-- Font Awesome & Leaflet Maps -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brandPrimary: '#e8281a',
                        brandAccent: '#f6a623',
                        brandDark: '#171717',
                        brandCream: '#fff8f0'
                    },
                    fontFamily: {
                        heading: ['"Playfair Display"', 'serif'],
                        sans: ['"Poppins"', 'sans-serif'],
                        script: ['"Dancing Script"', 'cursive']
                    }
                }
            }
        };
    </script>
    <script>
        if (localStorage.getItem('fs_tema') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-heading { font-family: 'Playfair Display', serif; }
        .font-script { font-family: 'Dancing Script', cursive; }
        .tabular-nums { font-variant-numeric: tabular-nums; }

        .btn-sarab {
            background: linear-gradient(135deg, #e8281a, #c01e12);
            color: #fff;
            border: none;
            border-radius: 9999px;
            font-weight: 600;
            box-shadow: 0 8px 22px rgba(232, 40, 26, 0.30);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .btn-sarab:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(232, 40, 26, 0.40);
        }

        .fctrl {
            width: 100%;
            border: 1.5px solid #e2e8f0;
            border-radius: 16px;
            padding: 11px 16px;
            font-size: 0.875rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            background: #ffffff;
            color: #0f172a;
        }
        .dark .fctrl {
            background: #1e293b;
            border-color: #334155;
            color: #f8fafc;
        }
        .fctrl:focus {
            border-color: #e8281a;
            box-shadow: 0 0 0 3px rgba(232, 40, 26, 0.12);
        }

        .card-hover {
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.28s ease;
        }
        .card-hover:hover {
            transform: translateY(-6px);
        }

        .animate-float-1 { animation: fltc 4s ease-in-out infinite; }
        .animate-float-2 { animation: fltc 4s ease-in-out infinite 1.5s; }
        @keyframes fltc {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .leaflet-container { z-index: 10 !important; font-family: 'Poppins', sans-serif; }
        .star-picker i { cursor: pointer; transition: transform 0.15s ease, color 0.15s ease; }
        .star-picker i:hover { transform: scale(1.18); }

        ::-webkit-scrollbar { width: 7px; height: 7px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(232, 40, 26, 0.45); border-radius: 9999px; }
    </style>
    @stack('styles')
</head>
<body class="bg-brandCream dark:bg-[#0f1115] text-slate-800 dark:text-slate-100 min-h-screen flex flex-col antialiased selection:bg-brandPrimary selection:text-white transition-colors duration-300">

    <!-- Toast Container -->
    <div id="toastContainer" class="fixed top-24 right-4 sm:right-6 z-[99999] flex flex-col gap-2.5 pointer-events-none max-w-sm w-full" aria-live="polite"></div>

    <!-- NAVBAR -->
    <nav class="bg-white/95 dark:bg-slate-900/95 backdrop-blur-md sticky top-0 z-50 border-b border-orange-100/80 dark:border-slate-800 shadow-sm transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center gap-4">
                <!-- Brand -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-brandPrimary to-brandAccent text-white flex items-center justify-center shadow-lg shadow-brandPrimary/25 group-hover:scale-105 transition">
                        <i class="fa-solid fa-utensils text-lg"></i>
                    </div>
                    <div>
                        <span class="text-2xl font-black text-brandDark dark:text-white tracking-tight flex items-center font-heading leading-none">
                            Food<span class="text-brandPrimary">Share</span>
                        </span>
                        <span class="text-[10px] text-slate-400 dark:text-slate-400 block mt-0.5 font-semibold tracking-[0.15em] uppercase">Penyelamat Makanan</span>
                    </div>
                </a>

                <!-- Actions -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Nav Links -->
                    <div class="hidden md:flex items-center gap-1 mr-1 pr-3 border-r border-slate-200 dark:border-slate-700">
                        <a href="{{ route('home') }}" class="px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('home') ? 'bg-red-50 text-brandPrimary dark:bg-red-950/50' : 'text-slate-600 dark:text-slate-300 hover:text-brandPrimary' }} transition">
                            <i class="fa-solid fa-compass mr-1"></i> Katalog
                        </a>
                        @auth
                            @if(auth()->user()->role === 'Konsumen')
                                <a href="{{ route('orders.index') }}" class="px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('orders.*') ? 'bg-red-50 text-brandPrimary dark:bg-red-950/50' : 'text-slate-600 dark:text-slate-300 hover:text-brandPrimary' }} transition">
                                    <i class="fa-solid fa-receipt mr-1"></i> Pesananku
                                </a>
                            @elseif(auth()->user()->role === 'Restoran')
                                <a href="{{ route('mitra.dashboard') }}" class="px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('mitra.*') ? 'bg-red-50 text-brandPrimary dark:bg-red-950/50' : 'text-slate-600 dark:text-slate-300 hover:text-brandPrimary' }} transition">
                                    <i class="fa-solid fa-store mr-1"></i> Panel Mitra
                                </a>
                            @elseif(auth()->user()->role === 'Admin')
                                <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.*') ? 'bg-red-50 text-brandPrimary dark:bg-red-950/50' : 'text-slate-600 dark:text-slate-300 hover:text-brandPrimary' }} transition">
                                    <i class="fa-solid fa-shield-halved mr-1"></i> Panel Admin
                                </a>
                            @endif
                        @endauth
                    </div>

                    <!-- Theme Toggle -->
                    <button type="button" onclick="toggleTema()" title="Ganti Tema Gelap/Terang" class="w-10 h-10 rounded-xl text-slate-600 dark:text-amber-400 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition">
                        <i id="ikonTema" class="fa-solid fa-moon text-lg"></i>
                    </button>

                    <!-- Cart Button (Public & Konsumen) -->
                    @if(!auth()->check() || auth()->user()->role === 'Konsumen')
                        <a href="{{ route('cart.index') }}" class="relative w-10 h-10 rounded-xl text-slate-600 dark:text-slate-300 hover:text-brandPrimary hover:bg-red-50 dark:hover:bg-slate-800 flex items-center justify-center transition" title="Keranjang Belanja">
                            <i class="fa-solid fa-cart-shopping text-lg"></i>
                            <span id="navCartBadge" class="absolute -top-1 -right-1 bg-brandPrimary text-white text-[11px] font-black min-w-[20px] h-5 px-1 rounded-full flex items-center justify-center tabular-nums shadow ring-2 ring-white dark:ring-slate-900">{{ $navCartCount ?? 0 }}</span>
                        </a>
                    @endif

                    <!-- Bantuan CS -->
                    <button type="button" onclick="openModal('modalCS')" class="hidden sm:inline-flex items-center gap-1.5 text-slate-600 dark:text-slate-300 hover:text-brandPrimary text-xs font-bold px-3 py-2 rounded-xl hover:bg-red-50 dark:hover:bg-slate-800 transition">
                        <i class="fa-solid fa-headset"></i> CS
                    </button>

                    @auth
                        <div class="flex items-center gap-2 bg-red-50/90 dark:bg-slate-800 px-3 py-1.5 rounded-full border border-red-100 dark:border-slate-700">
                            <span class="w-7 h-7 rounded-full bg-brandPrimary text-white flex items-center justify-center text-xs font-bold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden sm:inline text-xs font-bold text-slate-800 dark:text-slate-100 max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                            <span class="bg-brandDark dark:bg-slate-700 text-white text-[10px] font-bold px-2 py-0.5 rounded-md">{{ auth()->user()->role }}</span>
                        </div>

                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" title="Keluar" class="w-10 h-10 rounded-xl text-slate-400 hover:text-brandPrimary hover:bg-red-50 dark:hover:bg-slate-800 flex items-center justify-center transition">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            </button>
                        </form>
                    @else
                        <button type="button" onclick="openModal('modalLogin')" class="btn-sarab text-xs sm:text-sm px-4 sm:px-5 py-2.5">
                            <i class="fa-solid fa-user-circle mr-1.5"></i> Masuk / Daftar
                        </button>
                    @endauth
                </div>
            </div>

            <!-- Mobile quick nav -->
            @auth
                <div class="flex md:hidden items-center gap-2 pb-3 overflow-x-auto text-xs">
                    <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-full font-semibold {{ request()->routeIs('home') ? 'bg-brandPrimary text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">Katalog</a>
                    @if(auth()->user()->role === 'Konsumen')
                        <a href="{{ route('orders.index') }}" class="px-3 py-1.5 rounded-full font-semibold {{ request()->routeIs('orders.*') ? 'bg-brandPrimary text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">Pesananku</a>
                    @elseif(auth()->user()->role === 'Restoran')
                        <a href="{{ route('mitra.dashboard') }}" class="px-3 py-1.5 rounded-full font-semibold {{ request()->routeIs('mitra.*') ? 'bg-brandPrimary text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">Panel Mitra</a>
                    @elseif(auth()->user()->role === 'Admin')
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-full font-semibold {{ request()->routeIs('admin.*') ? 'bg-brandPrimary text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">Panel Admin</a>
                    @endif
                </div>
            @endauth
        </div>
    </nav>

    <!-- Flash Alerts -->
    @if(session('success') || session('error') || $errors->any())
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-5">
            @if(session('success'))
                <div class="bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 px-5 py-3.5 rounded-2xl flex items-center justify-between gap-3 shadow-sm">
                    <div class="flex items-center gap-3 text-sm font-semibold">
                        <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 px-5 py-3.5 rounded-2xl flex items-center justify-between gap-3 shadow-sm">
                    <div class="flex items-center gap-3 text-sm font-semibold">
                        <i class="fa-solid fa-triangle-exclamation text-rose-500 text-lg"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif
            @if($errors->any())
                <div class="bg-amber-50 dark:bg-amber-950/60 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-200 px-5 py-3.5 rounded-2xl shadow-sm">
                    <ul class="list-disc list-inside text-xs font-semibold space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <!-- MAIN -->
    <main class="flex-grow w-full pb-20">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-brandDark text-slate-300 pt-14 pb-8 mt-auto border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 border-b border-white/10 pb-10 mb-6">
                <div>
                    <div class="text-2xl font-black text-white font-heading mb-3">Food<span class="text-brandPrimary">Share</span></div>
                    <p class="text-sm text-slate-400 leading-relaxed mb-5">Platform penyelamat makanan sisa berkualitas berbasis Laravel untuk lingkungan lebih hijau dan dompet lebih hemat.</p>
                    <div class="flex gap-3">
                        <a href="https://www.instagram.com/nielsurya_/" target="_blank" rel="noopener" class="w-9 h-9 rounded-xl bg-white/5 flex items-center justify-center text-slate-400 hover:bg-brandPrimary hover:text-white transition"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.facebook.com" target="_blank" rel="noopener" class="w-9 h-9 rounded-xl bg-white/5 flex items-center justify-center text-slate-400 hover:bg-brandPrimary hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
                    </div>
                </div>
                <div>
                    <div class="text-white font-bold mb-4 font-heading text-lg">Navigasi Cepat</div>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li><a href="{{ route('home') }}" class="hover:text-brandAccent transition flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[10px] text-brandPrimary"></i> Katalog Menu & Peta</a></li>
                        <li><button type="button" onclick="openModal('modalInfoAudit')" class="hover:text-brandAccent transition flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[10px] text-brandPrimary"></i> Alur Audit &amp; FAQ Mitra</button></li>
                        <li><button type="button" onclick="openModal('modalCS')" class="hover:text-brandAccent transition flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[10px] text-brandPrimary"></i> Hubungi CS</button></li>
                        <li><a href="{{ route('admin.login') }}" class="hover:text-brandAccent transition flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[10px] text-brandPrimary"></i> Portal Admin</a></li>
                    </ul>
                </div>
                <div>
                    <div class="text-white font-bold mb-4 font-heading text-lg">Kantor Pusat</div>
                    <div class="flex items-start gap-3 text-sm text-slate-400 mb-3">
                        <div class="w-8 h-8 rounded-lg bg-brandPrimary/15 text-brandPrimary flex items-center justify-center shrink-0"><i class="fa-solid fa-map-marker-alt"></i></div>
                        <div><strong class="text-white block">Alamat</strong>Universitas Multimedia Nusantara, Tangerang</div>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-slate-400">
                        <div class="w-8 h-8 rounded-lg bg-brandPrimary/15 text-brandPrimary flex items-center justify-center shrink-0"><i class="fa-solid fa-envelope"></i></div>
                        <div><strong class="text-white block">Email</strong>niel.ajah06@gmail.com</div>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-2">
                <p>&copy; {{ date('Y') }} <span class="text-white font-semibold">FoodShare Indonesia</span>. Powered by Laravel.</p>
                <p class="text-[11px] text-slate-500">1 Restoran = 1 Pesanan = 1 QR Code Terpisah</p>
            </div>
        </div>
    </footer>

    <!-- MODAL LOGIN -->
    <div id="modalLogin" class="fixed inset-0 bg-black/75 hidden items-center justify-center z-[9999] p-4 backdrop-blur-sm overflow-y-auto">
        <div class="bg-white dark:bg-slate-900 rounded-3xl max-w-sm w-full p-8 relative shadow-2xl border border-slate-100 dark:border-slate-800">
            <button type="button" onclick="closeModal('modalLogin')" class="absolute top-5 right-5 text-slate-400 hover:text-brandPrimary bg-slate-100 dark:bg-slate-800 w-9 h-9 rounded-full flex items-center justify-center transition"><i class="fa-solid fa-xmark"></i></button>
            <div class="text-center mb-6">
                <h3 class="text-2xl font-black text-brandDark dark:text-white font-heading mb-1">Masuk Akun</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Selamat datang kembali di FoodShare</p>
            </div>
            @php
                $hasLoginError = session('open_modal') === 'login' && (session('error') || $errors->any());
            @endphp
            <div id="loginErrorBox" class="{{ $hasLoginError ? '' : 'hidden' }} mb-4 bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-200 px-4 py-3 rounded-2xl text-xs font-semibold flex items-start gap-2.5">
                <i class="fa-solid fa-triangle-exclamation text-rose-500 text-sm mt-0.5 shrink-0"></i>
                <div id="loginErrorContent">
                    @if($hasLoginError)
                        @if(session('error'))
                            <p>{{ session('error') }}</p>
                        @endif
                        @if($errors->any())
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        @endif
                    @endif
                </div>
            </div>
            <form id="formLogin" action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="text-xs font-semibold text-slate-500 mb-1 block">Username</label>
                    <input type="text" name="username" required class="fctrl" placeholder="Masukkan username">
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-500 mb-1 block">Password</label>
                    <input type="password" name="password" required class="fctrl" placeholder="Masukkan password">
                </div>
                <button id="btnLoginSubmit" type="submit" class="btn-sarab w-full py-3.5 text-sm">Masuk Sekarang</button>
            </form>

            <div class="text-center mt-5 pt-4 border-t border-slate-100 dark:border-slate-800">
                <p class="text-xs text-slate-500">Belum punya akun? <button type="button" onclick="switchModal('modalLogin', 'modalRegister')" class="text-brandPrimary font-bold hover:underline">Daftar Akun Baru</button></p>
            </div>
        </div>
    </div>

    <!-- MODAL REGISTER -->
    <div id="modalRegister" class="fixed inset-0 bg-black/75 hidden items-center justify-center z-[9999] p-4 backdrop-blur-sm overflow-y-auto">
        <div class="bg-white dark:bg-slate-900 rounded-3xl max-w-xl w-full p-6 sm:p-8 relative shadow-2xl my-8 max-h-[90vh] overflow-y-auto border border-slate-100 dark:border-slate-800">
            <button type="button" onclick="closeModal('modalRegister')" class="absolute top-5 right-5 text-slate-400 hover:text-brandPrimary bg-slate-100 dark:bg-slate-800 w-9 h-9 rounded-full flex items-center justify-center transition"><i class="fa-solid fa-xmark"></i></button>
            <h3 class="text-2xl font-black text-brandDark dark:text-white font-heading mb-1">Buat Akun Baru</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-5">Bergabung menyelamatkan makanan lezat dari terbuang sia-sia.</p>

            <form action="{{ route('register.post') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input type="text" name="name" required class="fctrl" placeholder="Nama Lengkap">
                    <input type="text" name="username" required class="fctrl" placeholder="Username (tanpa spasi)">
                </div>
                <input type="password" name="password" required class="fctrl" placeholder="Password">

                <div>
                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">Daftar Sebagai:</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="border-2 border-slate-200 dark:border-slate-700 has-[:checked]:border-brandPrimary has-[:checked]:bg-red-50 dark:has-[:checked]:bg-red-950/30 rounded-2xl p-3.5 cursor-pointer flex items-center gap-3 transition">
                            <input type="radio" name="role" value="Konsumen" checked class="accent-brandPrimary" onchange="toggleRegResto(false)">
                            <span class="text-sm font-bold">Pembeli</span>
                        </label>
                        <label class="border-2 border-slate-200 dark:border-slate-700 has-[:checked]:border-brandPrimary has-[:checked]:bg-red-50 dark:has-[:checked]:bg-red-950/30 rounded-2xl p-3.5 cursor-pointer flex items-center gap-3 transition">
                            <input type="radio" name="role" value="Restoran" class="accent-brandPrimary" onchange="toggleRegResto(true)">
                            <span class="text-sm font-bold">Mitra Restoran</span>
                        </label>
                    </div>
                </div>

                <div id="regRestoFields" class="hidden space-y-3 bg-brandCream dark:bg-slate-800/70 border border-orange-100 dark:border-slate-700 p-5 rounded-2xl">
                    <span class="text-[11px] font-bold text-brandAccent uppercase tracking-wider block">Informasi & Lokasi Peta Restoran</span>
                    <input type="text" name="resto_nama" id="regRestoNama" class="fctrl" placeholder="Nama Restoran">
                    <div class="flex gap-2">
                        <input type="text" name="resto_lokasi" id="regRestoLokasi" class="fctrl" placeholder="Alamat lengkap restoran">
                        <button type="button" onclick="searchAddressOnMap('regRestoLokasi', 'regMap', 'regLat', 'regLng')" class="px-4 py-2 rounded-2xl bg-brandDark text-white text-xs font-bold shrink-0 hover:bg-brandPrimary transition">
                            <i class="fa-solid fa-magnifying-glass-location"></i> Cari
                        </button>
                    </div>

                    <div class="rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700">
                        <div class="flex items-center justify-between bg-white dark:bg-slate-900 px-3 py-2 text-[11px] border-b border-slate-100 dark:border-slate-800">
                            <span class="font-semibold text-slate-600 dark:text-slate-300"><i class="fa-solid fa-map-pin text-brandPrimary mr-1"></i> Klik peta atau geser pin untuk akurasi lokasi</span>
                            <button type="button" onclick="useMyLocationForPicker('regMap', 'regLat', 'regLng')" class="text-brandPrimary font-bold hover:underline">Lokasi Saya</button>
                        </div>
                        <div id="regMap" class="h-44 w-full"></div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <input type="text" name="resto_latitude" id="regLat" value="-6.257560" class="fctrl text-xs font-mono" placeholder="Latitude">
                        <input type="text" name="resto_longitude" id="regLng" value="106.616374" class="fctrl text-xs font-mono" placeholder="Longitude">
                    </div>
                    <input type="text" name="resto_gmaps" class="fctrl text-xs" placeholder="Opsional: Tempel Link Google Maps (otomatis ekstrak koordinat)">

                    <div class="grid grid-cols-2 gap-3">
                        <select name="resto_kategori" class="fctrl">
                            <option value="Makanan Berat">Makanan Berat</option>
                            <option value="Roti & Kue">Roti & Kue</option>
                            <option value="Minuman/Dessert">Minuman/Dessert</option>
                        </select>
                        <input type="time" name="resto_jam_tutup" value="22:00" class="fctrl">
                    </div>

                    <div>
                        <label class="block text-xs font-bold mb-1">Foto Restoran (Opsional, maks 2MB)</label>
                        <input type="file" name="resto_foto" accept="image/*" class="fctrl text-xs" onchange="previewUploadImage(this, 'previewRegFoto')">
                        <img id="previewRegFoto" src="" alt="Preview" class="hidden w-full h-36 object-cover rounded-xl mt-2">
                    </div>

                    <div class="bg-white dark:bg-slate-900 border border-amber-200 dark:border-amber-800/70 rounded-2xl p-3.5 flex items-start gap-2.5 text-[11px] text-slate-600 dark:text-slate-300">
                        <i class="fa-solid fa-clipboard-check text-brandAccent text-sm mt-0.5 shrink-0"></i>
                        <p class="leading-relaxed">
                            <strong class="text-brandDark dark:text-white">Catatan Audit:</strong> Apabila restoran menerima banyak laporan dari pembeli/CS, <strong>tim operasional dari pihak developer (pengelola platform FoodShare)</strong> akan melakukan audit langsung ke lapangan.
                        </p>
                    </div>
                </div>

                <button type="submit" class="btn-sarab w-full py-3.5 text-sm">Daftar & Mulai</button>
            </form>
        </div>
    </div>

    <!-- MODAL BANTUAN CS -->
    <div id="modalCS" class="fixed inset-0 bg-black/75 hidden items-center justify-center z-[9999] p-4 backdrop-blur-sm">
        <div class="bg-white dark:bg-slate-900 rounded-3xl max-w-md w-full p-8 relative shadow-2xl border border-slate-100 dark:border-slate-800">
            <button type="button" onclick="closeModal('modalCS')" class="absolute top-5 right-5 text-slate-400 hover:text-brandPrimary bg-slate-100 dark:bg-slate-800 w-9 h-9 rounded-full flex items-center justify-center transition"><i class="fa-solid fa-xmark"></i></button>
            <h3 class="text-2xl font-black text-brandDark dark:text-white font-heading mb-1 flex items-center gap-2"><i class="fa-solid fa-headset text-brandAccent"></i> Hubungi CS</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-5">Laporkan kendala transaksi, kualitas makanan, atau saran.</p>
            <form action="{{ route('cs.store') }}" method="POST" class="space-y-4">
                @csrf
                <textarea name="pesan" rows="4" required class="fctrl" placeholder="Tuliskan laporan Anda secara jelas..."></textarea>
                <button type="submit" class="btn-sarab w-full py-3.5 text-sm">Kirim Laporan</button>
            </form>
        </div>
    </div>

    <!-- MODAL INFO AUDIT & FAQ MITRA -->
    <div id="modalInfoAudit" class="fixed inset-0 bg-black/75 hidden items-center justify-center z-[9999] p-4 backdrop-blur-sm overflow-y-auto">
        <div class="bg-white dark:bg-slate-900 rounded-3xl max-w-lg w-full p-7 sm:p-8 relative shadow-2xl my-8 border border-slate-100 dark:border-slate-800">
            <button type="button" onclick="closeModal('modalInfoAudit')" class="absolute top-5 right-5 text-slate-400 hover:text-brandPrimary bg-slate-100 dark:bg-slate-800 w-9 h-9 rounded-full flex items-center justify-center transition"><i class="fa-solid fa-xmark"></i></button>
            <span class="font-script text-2xl text-brandPrimary block">Transparansi Platform</span>
            <h3 class="text-2xl font-black text-brandDark dark:text-white font-heading mb-4">Alur Kerja &amp; Audit Mitra</h3>

            <div class="space-y-4 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                <div class="bg-brandCream dark:bg-slate-800/70 border border-orange-100 dark:border-slate-700 rounded-2xl p-4">
                    <h4 class="font-bold text-brandDark dark:text-white mb-1 flex items-center gap-2">
                        <i class="fa-solid fa-user-shield text-brandPrimary"></i> Siapa yang Melakukan Audit Lapangan?
                    </h4>
                    <p>
                        Apabila suatu restoran menerima banyak laporan keluhan dari pembeli/CS, <strong>tim/pihak operasional dari pihak developer (pengelola platform FoodShare)</strong> akan turun langsung ke lapangan untuk melakukan audit kelayakan dan keamanan pangan.
                    </p>
                </div>

                <div class="bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl p-4 space-y-1.5">
                    <h4 class="font-bold text-brandDark dark:text-white flex items-center gap-2">
                        <i class="fa-solid fa-receipt text-brandAccent"></i> Tentang Biaya Tambahan (10%)
                    </h4>
                    <p>
                        Setiap transaksi dikenakan <strong>Biaya Tambahan sebesar 10%</strong> dari subtotal pesanan sebagai biaya layanan operasional platform dan pemeliharaan sistem FoodShare. Mitra tetap menerima 100% pendapatan bersih dari harga jual menu.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <dialog id="confirmationDialog" aria-labelledby="confirmationTitle" aria-describedby="confirmationMessage" class="m-auto w-full max-w-sm rounded-3xl p-6 sm:p-8 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 border border-orange-100 dark:border-slate-700 shadow-2xl backdrop:bg-black/70">
        <div class="w-12 h-12 rounded-2xl bg-red-50 dark:bg-red-950/50 text-brandPrimary flex items-center justify-center text-xl mb-4"><i class="fa-solid fa-circle-question"></i></div>
        <h3 id="confirmationTitle" class="text-xl font-black font-heading mb-2">Konfirmasi Tindakan</h3>
        <p id="confirmationMessage" class="text-sm text-slate-500 dark:text-slate-300 mb-6"></p>
        <div class="flex justify-end gap-3">
            <button type="button" id="confirmationCancel" autofocus class="px-5 py-2.5 rounded-full border border-slate-200 dark:border-slate-700 text-sm font-bold">Batal</button>
            <button type="button" id="confirmationAccept" class="btn-sarab px-5 py-2.5 text-sm">Ya, Hapus</button>
        </div>
    </dialog>

    <!-- Background Music (Manual Toggle) -->
    <audio id="bgMusic" src="{{ asset('source/bg-music.mp3') }}" loop preload="none"></audio>
    <button id="btnMusic" type="button" onclick="toggleMusik()" aria-label="Putar/Jeda musik" aria-pressed="false" title="Putar musik latar"
        class="fixed bottom-5 left-5 z-[999] w-11 h-11 rounded-full bg-white dark:bg-slate-800 text-brandPrimary border border-slate-200 dark:border-slate-700 shadow-lg flex items-center justify-center hover:scale-110 transition cursor-pointer">
        <i class="fa-solid fa-volume-xmark" id="iconMusic"></i>
    </button>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        (() => {
            const dialog = document.getElementById('confirmationDialog');
            let pendingForm = null;
            let pendingSubmitter = null;
            let approvedForm = null;

            document.addEventListener('submit', event => {
                const form = event.target;
                if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) return;
                if (approvedForm === form) {
                    approvedForm = null;
                    return;
                }
                event.preventDefault();
                pendingForm = form;
                pendingSubmitter = event.submitter;
                document.getElementById('confirmationMessage').textContent = form.dataset.confirm;
                document.getElementById('confirmationAccept').textContent = form.dataset.confirmLabel || 'Ya, Hapus';
                if (!dialog.open) dialog.showModal();
            });

            document.getElementById('confirmationCancel').addEventListener('click', () => dialog.close());
            dialog.addEventListener('click', event => {
                if (event.target !== dialog) return;
                const bounds = dialog.getBoundingClientRect();
                if (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom) dialog.close();
            });
            dialog.addEventListener('close', () => {
                pendingForm = null;
                pendingSubmitter = null;
            });
            document.getElementById('confirmationAccept').addEventListener('click', () => {
                const form = pendingForm;
                const submitter = pendingSubmitter;
                if (!form) return;
                pendingForm = null;
                pendingSubmitter = null;
                dialog.close();
                approvedForm = form;
                if (submitter) form.requestSubmit(submitter);
                else form.requestSubmit();
                approvedForm = null;
            });
        })();

        function terapkanIkonTema() {
            const ikon = document.getElementById('ikonTema');
            if (!ikon) return;
            const dark = document.documentElement.classList.contains('dark');
            ikon.className = (dark ? 'fa-solid fa-sun' : 'fa-solid fa-moon') + ' text-lg';
        }
        function toggleTema() {
            const dark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('fs_tema', dark ? 'dark' : 'light');
            terapkanIkonTema();
        }
        terapkanIkonTema();

        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            if (!container) return;
            const el = document.createElement('div');
            const bg = type === 'error' ? 'bg-rose-600' : (type === 'info' ? 'bg-slate-800' : 'bg-emerald-600');
            const icon = type === 'error' ? 'fa-circle-xmark' : (type === 'info' ? 'fa-circle-info' : 'fa-circle-check');
            el.className = `pointer-events-auto flex items-center gap-3 text-white px-5 py-3.5 rounded-2xl shadow-xl font-semibold text-sm ${bg}`;
            el.innerHTML = `<i class="fa-solid ${icon} text-base shrink-0"></i><span></span>`;
            el.querySelector('span').textContent = message;
            container.appendChild(el);
            setTimeout(() => el.remove(), 3200);
        }

        function openModal(id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.remove('hidden');
            el.classList.add('flex');
        }
        function closeModal(id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.add('hidden');
            el.classList.remove('flex');
        }
        function switchModal(fromId, toId) {
            closeModal(fromId);
            openModal(toId);
        }

        function previewUploadImage(input, previewId) {
            const img = document.getElementById(previewId);
            if (!img) return;
            const file = input.files && input.files[0];
            if (!file) { img.classList.add('hidden'); return; }
            img.src = URL.createObjectURL(file);
            img.classList.remove('hidden');
        }

        const pickers = {};
        function initMapPicker(mapId, latInputId, lngInputId, defaultLat = -6.257560, defaultLng = 106.616374) {
            if (typeof L === 'undefined') return;
            const el = document.getElementById(mapId);
            if (!el) return;
            if (pickers[mapId]) {
                setTimeout(() => pickers[mapId].map.invalidateSize(), 120);
                return;
            }
            const latInput = document.getElementById(latInputId);
            const lngInput = document.getElementById(lngInputId);
            const startLat = parseFloat(latInput?.value) || defaultLat;
            const startLng = parseFloat(lngInput?.value) || defaultLng;

            const map = L.map(mapId).setView([startLat, startLng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            const marker = L.marker([startLat, startLng], { draggable: true }).addTo(map);
            const sync = (lat, lng) => {
                if (latInput) latInput.value = lat.toFixed(6);
                if (lngInput) lngInput.value = lng.toFixed(6);
            };
            marker.on('dragend', () => {
                const pos = marker.getLatLng();
                sync(pos.lat, pos.lng);
            });
            map.on('click', (e) => {
                marker.setLatLng(e.latlng);
                sync(e.latlng.lat, e.latlng.lng);
            });

            pickers[mapId] = { map, marker, sync };
            setTimeout(() => map.invalidateSize(), 150);
        }

        async function searchAddressOnMap(addressInputId, mapId, latId, lngId) {
            const query = document.getElementById(addressInputId)?.value?.trim();
            if (!query) return showToast('Masukkan nama jalan/area terlebih dahulu.', 'error');
            try {
                const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(query)}`);
                const data = await res.json();
                if (!data.length) return showToast('Alamat tidak ditemukan di peta. Silakan geser pin manual.', 'info');
                const lat = parseFloat(data[0].lat);
                const lng = parseFloat(data[0].lon);
                const p = pickers[mapId];
                if (p) {
                    p.map.setView([lat, lng], 16);
                    p.marker.setLatLng([lat, lng]);
                    p.sync(lat, lng);
                }
                showToast('Lokasi ditemukan di peta!');
            } catch (e) {
                showToast('Gagal mencari alamat.', 'error');
            }
        }

        function useMyLocationForPicker(mapId, latId, lngId) {
            if (!navigator.geolocation) return showToast('Browser tidak mendukung GPS.', 'error');
            navigator.geolocation.getCurrentPosition((pos) => {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                const p = pickers[mapId];
                if (p) {
                    p.map.setView([lat, lng], 16);
                    p.marker.setLatLng([lat, lng]);
                    p.sync(lat, lng);
                }
                showToast('Pin diarahkan ke lokasi Anda!');
            }, () => showToast('Izin lokasi ditolak.', 'error'));
        }

        function toggleRegResto(isResto) {
            const box = document.getElementById('regRestoFields');
            const nama = document.getElementById('regRestoNama');
            const lokasi = document.getElementById('regRestoLokasi');
            box?.classList.toggle('hidden', !isResto);
            if (nama) nama.required = isResto;
            if (lokasi) lokasi.required = isResto;
            if (isResto) {
                setTimeout(() => initMapPicker('regMap', 'regLat', 'regLng'), 80);
            }
        }

        function toggleMusik() {
            const m = document.getElementById('bgMusic');
            const btn = document.getElementById('btnMusic');
            const icon = document.getElementById('iconMusic');
            if (!m || !icon || !btn) return;
            if (m.paused) {
                m.play().then(() => {
                    icon.className = 'fa-solid fa-volume-high';
                    btn.setAttribute('aria-pressed', 'true');
                    btn.title = 'Matikan musik latar';
                }).catch(() => {});
            } else {
                m.pause();
                icon.className = 'fa-solid fa-volume-xmark';
                btn.setAttribute('aria-pressed', 'false');
                btn.title = 'Putar musik latar';
            }
        }

        (function initAjaxLogin() {
            const form = document.getElementById('formLogin');
            if (!form) return;
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const errorBox = document.getElementById('loginErrorBox');
                const errorContent = document.getElementById('loginErrorContent');
                const btn = document.getElementById('btnLoginSubmit');
                const originalText = btn ? btn.textContent : '';

                if (errorBox) errorBox.classList.add('hidden');
                if (btn) {
                    btn.disabled = true;
                    btn.textContent = 'Memproses...';
                }

                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: new FormData(form),
                    });
                    const data = await res.json().catch(() => ({}));

                    if (res.ok && data.redirect) {
                        window.location.href = data.redirect;
                        return;
                    }

                    let msg = data.message || 'Username atau password salah.';
                    if (res.status === 419) {
                        msg = 'Sesi halaman kedaluwarsa, silakan muat ulang halaman.';
                    } else if (data.errors) {
                        const firstError = Object.values(data.errors).flat()[0];
                        if (firstError) msg = firstError;
                    }

                    if (errorContent && errorBox) {
                        errorContent.textContent = msg;
                        errorBox.classList.remove('hidden');
                    }
                    showToast(msg, 'error');
                } catch (err) {
                    const msg = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
                    if (errorContent && errorBox) {
                        errorContent.textContent = msg;
                        errorBox.classList.remove('hidden');
                    }
                    showToast(msg, 'error');
                } finally {
                    if (btn) {
                        btn.disabled = false;
                        btn.textContent = originalText;
                    }
                }
            });
        })();

        @if(session('open_modal') === 'login')
            document.addEventListener('DOMContentLoaded', () => {
                openModal('modalLogin');
                @if(session('error'))
                    showToast(@json(session('error')), 'error');
                @endif
            });
        @endif
    </script>
    @stack('scripts')
</body>
</html>
