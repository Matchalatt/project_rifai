<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TechStore — Perangkat Kerja & Aksesoris Komputer Original')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"IBM Plex Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                        display: ['"Space Grotesk"', 'system-ui', 'sans-serif'],
                        mono: ['"IBM Plex Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
                    },
                },
            },
        };
    </script>
    <link rel="stylesheet" href="{{ asset('css/techstore.css') }}">
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased min-h-screen flex flex-col">
    <a href="#main-content" class="skip-link">Langsung ke konten utama</a>

    <!-- Header -->
    <header class="sticky top-0 z-40 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-4 h-16">
                <!-- Brand Wordmark -->
                <a href="{{ route('store.index') }}" class="flex items-center gap-2.5 shrink-0 group">
                    <span class="w-9 h-9 rounded-lg bg-slate-900 text-white flex items-center justify-center relative group-hover:bg-slate-800 transition-colors" aria-hidden="true">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="12" rx="2" />
                            <path d="M8 20h8M12 16v4" stroke-linecap="round" />
                        </svg>
                        <span class="w-2 h-2 rounded-full bg-blue-500 absolute -top-0.5 -right-0.5 ring-2 ring-white"></span>
                    </span>
                    <span class="leading-none">
                        <span class="block font-display text-lg font-bold tracking-tight text-slate-900">Tech<span class="text-blue-600">Store</span></span>
                        <span class="hidden sm:block text-[11px] font-medium text-slate-600 mt-0.5">Hardware &amp; Peripherals</span>
                    </span>
                </a>

                <!-- Desktop Search -->
                <form action="{{ route('store.index') }}" method="GET" role="search" class="flex-1 max-w-lg hidden md:block">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif
                    @if(request('in_stock'))
                        <input type="hidden" name="in_stock" value="1">
                    @endif
                    <div class="relative flex items-center">
                        <label for="desktop-search" class="sr-only">Cari produk</label>
                        <svg class="w-4 h-4 text-slate-500 absolute left-3.5 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z" />
                        </svg>
                        <input
                            id="desktop-search"
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari Keychron, MX Master, GaN 100W, TWS..."
                            class="w-full h-10 pl-10 {{ request('search') ? 'pr-24' : 'pr-16' }} text-sm text-slate-900 placeholder:text-slate-500 bg-slate-50 border border-slate-300 rounded-lg focus:bg-white focus:border-blue-600 transition-colors"
                        >
                        @if(request('search'))
                            <a
                                href="{{ route('store.index', array_filter(['category' => request('category'), 'sort' => request('sort'), 'in_stock' => request('in_stock')])) }}"
                                class="absolute right-14 p-1.5 text-slate-500 hover:text-slate-800 rounded"
                                aria-label="Hapus kata kunci pencarian"
                                title="Hapus pencarian"
                            >
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </a>
                        @else
                            <kbd class="hidden lg:inline-flex items-center px-1.5 py-0.5 text-[11px] font-mono text-slate-500 bg-white border border-slate-300 rounded absolute right-14 pointer-events-none">/</kbd>
                        @endif
                        <button type="submit" class="absolute right-1.5 h-7 px-3 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-md transition-colors">
                            Cari
                        </button>
                    </div>
                </form>

                <!-- Primary Navigation -->
                <nav aria-label="Navigasi utama" class="flex items-center gap-1 sm:gap-2 shrink-0">
                    <a
                        href="{{ route('store.index') }}"
                        @if(request()->routeIs('store.index') && !request('category')) aria-current="page" @endif
                        class="px-2.5 sm:px-3 py-2 text-xs sm:text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('store.index') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:text-slate-900 hover:bg-slate-100' }}"
                    >
                        Katalog
                    </a>

                    @if($authUser)
                        <a
                            href="{{ route('store.track') }}"
                            @if(request()->routeIs('store.track') || request()->routeIs('store.success')) aria-current="page" @endif
                            class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-2 text-xs sm:text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('store.track') || request()->routeIs('store.success') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:text-slate-900 hover:bg-slate-100' }}"
                        >
                            <span>Pesanan</span>
                        </a>

                        @if($isAdminUser)
                            <a
                                href="{{ route('admin.dashboard') }}"
                                class="inline-flex items-center gap-1 px-2.5 sm:px-3 py-2 text-xs sm:text-sm font-semibold rounded-lg bg-slate-900 text-white hover:bg-slate-800 transition-colors"
                            >
                                Admin
                            </a>
                        @endif

                        <a
                            href="{{ route('auth.profile') }}"
                            class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-2 text-xs font-semibold rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-800 transition-colors max-w-[140px]"
                            title="Profil {{ $authUser['name'] ?? '' }}"
                        >
                            <span class="truncate">{{ $authUser['name'] ?? 'Profil' }}</span>
                        </a>

                        <form action="{{ route('auth.logout') }}" method="POST" class="inline">
                            @csrf
                            <button
                                type="submit"
                                class="px-2.5 py-2 text-xs font-semibold text-red-700 hover:bg-red-50 rounded-lg transition-colors"
                            >
                                Keluar
                            </button>
                        </form>
                    @else
                        <a
                            href="{{ route('auth.login') }}"
                            class="px-3 py-2 text-xs sm:text-sm font-semibold text-slate-700 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-colors"
                        >
                            Masuk
                        </a>
                        <a
                            href="{{ route('auth.register') }}"
                            class="px-3 py-2 text-xs sm:text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors"
                        >
                            Daftar
                        </a>
                    @endif
                </nav>
            </div>

            <!-- Mobile Search -->
            <form action="{{ route('store.index') }}" method="GET" role="search" class="pb-3 md:hidden">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                @if(request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif
                @if(request('in_stock'))
                    <input type="hidden" name="in_stock" value="1">
                @endif
                <div class="relative flex items-center">
                    <label for="mobile-search" class="sr-only">Cari produk</label>
                    <svg class="w-4 h-4 text-slate-500 absolute left-3 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z" />
                    </svg>
                    <input
                        id="mobile-search"
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari keyboard, mouse, charger..."
                        class="w-full h-11 pl-9 pr-16 text-sm text-slate-900 placeholder:text-slate-500 bg-slate-50 border border-slate-300 rounded-lg focus:bg-white focus:border-blue-600"
                    >
                    <button type="submit" class="absolute right-1.5 h-8 px-3 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-md">
                        Cari
                    </button>
                </div>
            </form>
        </div>
    </header>

    <!-- Flash Alerts -->
    @if(session('success') || session('error'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-4 no-print">
            @if(session('success'))
                <div role="status" class="p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 border-l-4 border-l-emerald-600 text-emerald-900 text-sm flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="p-1 text-emerald-700 hover:text-emerald-900 rounded" aria-label="Tutup notifikasi">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif
            @if(session('error'))
                <div role="alert" class="p-3.5 rounded-lg bg-red-50 border border-red-200 border-l-4 border-l-red-600 text-red-900 text-sm flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="font-medium">{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="p-1 text-red-700 hover:text-red-900 rounded" aria-label="Tutup pesan kesalahan">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif
        </div>
    @endif

    <!-- Main Content -->
    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 border-t border-slate-800 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10 border-b border-slate-800">
                <div class="md:col-span-5 space-y-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-blue-600 text-white flex items-center justify-center" aria-hidden="true">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="4" width="18" height="12" rx="2" />
                                <path d="M8 20h8M12 16v4" stroke-linecap="round" />
                            </svg>
                        </span>
                        <span class="font-display text-lg font-bold text-white tracking-tight">Tech<span class="text-blue-400">Store</span></span>
                    </div>
                    <p class="text-sm text-slate-300 leading-relaxed max-w-md">
                        Toko spesialis aksesoris komputer dan perangkat kerja original berbasis arsitektur Client–Server REST API (Laravel + Sanctum Bearer Token) dengan konfirmasi pesanan via WhatsApp.
                    </p>
                </div>

                <div class="md:col-span-3">
                    <h2 class="text-xs font-mono uppercase tracking-widest text-slate-400 font-semibold mb-3">Kategori</h2>
                    <ul class="space-y-2 text-sm text-slate-300">
                        <li><a href="{{ route('store.index', ['category' => 'Keyboard']) }}" class="hover:text-white transition-colors">Keyboard</a></li>
                        <li><a href="{{ route('store.index', ['category' => 'Mouse']) }}" class="hover:text-white transition-colors">Mouse</a></li>
                        <li><a href="{{ route('store.index', ['category' => 'Charger']) }}" class="hover:text-white transition-colors">Charger GaN</a></li>
                        <li><a href="{{ route('store.index', ['category' => 'TWS']) }}" class="hover:text-white transition-colors">TWS &amp; Audio</a></li>
                        <li><a href="{{ route('store.index', ['category' => 'USB Hub']) }}" class="hover:text-white transition-colors">USB Hub &amp; Webcam</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4">
                    <h2 class="text-xs font-mono uppercase tracking-widest text-slate-400 font-semibold mb-3">Operasional &amp; Layanan</h2>
                    <ul class="space-y-2 text-sm text-slate-300">
                        <li>Konfirmasi pesanan: WhatsApp resmi TechStore</li>
                        <li>Pengiriman: Senin – Sabtu, pengemasan bubble wrap</li>
                        <li class="pt-1">
                            <a href="{{ route('store.track') }}" class="text-blue-400 hover:text-blue-300 font-medium transition-colors">
                                Lacak Status Pesanan &rarr;
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} TechStore. Seluruh merek dagang milik pemegang merek masing-masing.</p>
                <p class="font-mono text-slate-400">Semarang, Indonesia</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('keydown', function (event) {
            if (event.key !== '/' || event.ctrlKey || event.metaKey || event.altKey) return;
            const tag = document.activeElement?.tagName;
            if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || document.activeElement?.isContentEditable) return;
            const searchInput = document.getElementById('desktop-search');
            if (searchInput && window.getComputedStyle(searchInput).display !== 'none') {
                event.preventDefault();
                searchInput.focus();
                searchInput.select();
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
