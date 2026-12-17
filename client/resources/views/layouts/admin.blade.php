<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin — TechStore')</title>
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
<body class="bg-slate-50 text-slate-900 font-sans antialiased min-h-screen flex">
    <a href="#admin-main" class="skip-link">Langsung ke konten admin</a>

    <!-- Desktop Sidebar -->
    <aside class="w-64 bg-slate-900 text-slate-200 hidden md:flex flex-col shrink-0 border-r border-slate-800">
        <!-- Brand -->
        <div class="h-16 px-5 flex items-center gap-2.5 border-b border-slate-800">
            <span class="w-8 h-8 rounded-lg bg-blue-600 text-white flex items-center justify-center shrink-0" aria-hidden="true">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="12" rx="2" />
                    <path d="M8 20h8M12 16v4" stroke-linecap="round" />
                </svg>
            </span>
            <div class="leading-none">
                <span class="block font-display text-base font-bold text-white tracking-tight">Tech<span class="text-blue-400">Store</span></span>
                <span class="block font-mono text-[10px] text-slate-400 uppercase tracking-widest mt-0.5">Admin Console</span>
            </div>
        </div>

        <!-- Sidebar Navigation -->
        <nav aria-label="Menu Admin" class="flex-1 p-3.5 space-y-1">
            <a
                href="{{ route('admin.dashboard') }}"
                @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Dashboard</span>
            </a>

            <a
                href="{{ route('admin.products') }}"
                @if(request()->routeIs('admin.products')) aria-current="page" @endif
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.products') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <span>Manajemen Produk</span>
            </a>

            <a
                href="{{ route('admin.orders') }}"
                @if(request()->routeIs('admin.orders')) aria-current="page" @endif
                class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.orders') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
            >
                <span class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <span>Manajemen Pesanan</span>
                </span>
                @if(($sidebarPendingCount ?? 0) > 0)
                    <span class="px-2 py-0.5 rounded-md font-mono text-xs font-semibold {{ request()->routeIs('admin.orders') ? 'bg-white text-blue-700' : 'bg-amber-400 text-slate-950' }}" title="Pesanan menunggu konfirmasi">
                        {{ $sidebarPendingCount }}
                    </span>
                @endif
            </a>

            <a
                href="{{ route('admin.users') }}"
                @if(request()->routeIs('admin.users')) aria-current="page" @endif
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.users') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>Manajemen Pengguna</span>
            </a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-3.5 border-t border-slate-800 space-y-2.5">
            @if($authUser)
                <div class="px-2.5 py-2 rounded-lg bg-slate-800/70 border border-slate-700/70">
                    <p class="text-xs font-semibold text-white truncate">{{ $authUser['name'] ?? 'Admin' }}</p>
                    <p class="text-[11px] text-slate-400 truncate">{{ $authUser['email'] ?? '' }}</p>
                </div>
            @endif
            <a
                href="{{ route('store.index') }}"
                class="flex items-center justify-center gap-2 w-full px-3.5 py-2.5 rounded-lg text-xs font-semibold text-white bg-slate-800 hover:bg-slate-700 border border-slate-700 transition-colors"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                <span>Buka Storefront</span>
            </a>
            <form action="{{ route('auth.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full px-3.5 py-2 rounded-lg text-xs font-semibold text-red-300 hover:text-white bg-red-950/40 hover:bg-red-700 border border-red-900/50 transition-colors">
                    Keluar (Logout API)
                </button>
            </form>
            <div class="px-2 py-1 text-[10px] text-slate-400">
                <span class="block uppercase tracking-wider text-slate-500">Server API</span>
                <span class="font-mono text-blue-400 break-all">{{ $apiBaseUrl ?? '/api/v1' }}</span>
            </div>
        </div>
    </aside>

    <!-- Main Column -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
            <div class="h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <a href="{{ route('admin.dashboard') }}" class="md:hidden w-8 h-8 rounded-lg bg-slate-900 text-white flex items-center justify-center shrink-0" aria-label="TechStore Admin">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="12" rx="2" />
                            <path d="M8 20h8M12 16v4" stroke-linecap="round" />
                        </svg>
                    </a>
                    <div class="min-w-0">
                        <h1 class="font-display text-lg sm:text-xl font-bold text-slate-900 truncate">@yield('page_title', 'Dashboard Admin')</h1>
                        @hasSection('page_subtitle')
                            <p class="hidden sm:block text-xs text-slate-600 truncate">@yield('page_subtitle')</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    @yield('header_actions')
                    <a
                        href="{{ route('store.index') }}"
                        class="md:hidden inline-flex items-center px-3 py-2 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg"
                    >
                        Toko
                    </a>
                </div>
            </div>

            <!-- Mobile Sub-navigation -->
            <nav aria-label="Navigasi Admin Mobile" class="md:hidden px-4 pb-2.5 flex items-center gap-1.5 overflow-x-auto no-scrollbar border-t border-slate-100 pt-2">
                <a
                    href="{{ route('admin.dashboard') }}"
                    @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif
                    class="px-3.5 py-2 rounded-lg text-xs font-semibold whitespace-nowrap {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-700' }}"
                >
                    Dashboard
                </a>
                <a
                    href="{{ route('admin.products') }}"
                    @if(request()->routeIs('admin.products')) aria-current="page" @endif
                    class="px-3.5 py-2 rounded-lg text-xs font-semibold whitespace-nowrap {{ request()->routeIs('admin.products') ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-700' }}"
                >
                    Produk
                </a>
                <a
                    href="{{ route('admin.orders') }}"
                    @if(request()->routeIs('admin.orders')) aria-current="page" @endif
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold whitespace-nowrap {{ request()->routeIs('admin.orders') ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-700' }}"
                >
                    <span>Pesanan</span>
                    @if(($sidebarPendingCount ?? 0) > 0)
                        <span class="px-1.5 py-0.5 rounded font-mono text-[10px] {{ request()->routeIs('admin.orders') ? 'bg-white text-blue-700' : 'bg-amber-400 text-slate-950' }}">
                            {{ $sidebarPendingCount }}
                        </span>
                    @endif
                </a>
                <a
                    href="{{ route('admin.users') }}"
                    @if(request()->routeIs('admin.users')) aria-current="page" @endif
                    class="px-3.5 py-2 rounded-lg text-xs font-semibold whitespace-nowrap {{ request()->routeIs('admin.users') ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-700' }}"
                >
                    Pengguna
                </a>
            </nav>
        </header>

        <!-- Page Body -->
        <main id="admin-main" class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div role="status" class="mb-6 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 border-l-4 border-l-emerald-600 text-emerald-900 text-sm flex items-center justify-between gap-3">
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

            @if($errors->any())
                <div role="alert" class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 border-l-4 border-l-red-600 text-red-900 text-sm">
                    <p class="font-semibold mb-1">Periksa kembali data yang dimasukkan:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-red-800">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
