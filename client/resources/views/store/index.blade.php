@extends('layouts.app')

@section('title', $selectedCategory ? "{$selectedCategory} — TechStore" : 'TechStore — Perangkat Kerja & Aksesoris Komputer Original')

@section('content')
    @if(!empty($apiError))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div role="alert" class="p-4 rounded-lg bg-red-50 border border-red-200 border-l-4 border-l-red-600 text-red-900 text-sm">
                <p class="font-semibold">Koneksi ke Backend REST API terputus</p>
                <p class="text-xs text-red-800 mt-0.5">{{ $apiError }}</p>
            </div>
        </div>
    @endif

    @if(!$hasActiveFilter)
        <!-- Editorial Hardware Spotlight Hero (Dark Slate + Blue Accent) -->
        <section class="hero-grid-surface text-white border-b border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                    <!-- Left Copy -->
                    <div class="lg:col-span-6 space-y-5">
                        <p class="font-mono text-xs font-medium uppercase tracking-widest text-blue-400">
                            Katalog Hardware &amp; Periferal Original
                        </p>
                        <h1 class="font-display text-3xl sm:text-4xl lg:text-[42px] font-bold tracking-tight leading-[1.12] text-white">
                            Perangkat kerja yang nyaman dipakai seharian, siap kirim hari ini.
                        </h1>
                        <p class="text-slate-300 text-base leading-relaxed max-w-xl">
                            Keyboard mekanikal, mouse ergonomis, charger GaN, hingga audio dari Keychron, Logitech, Sony, Anker, dan UGREEN. Daftar atau masuk untuk memesan langsung via REST API dan selesaikan konfirmasi melalui WhatsApp.
                        </p>

                        <div class="flex flex-wrap items-center gap-4 pt-1">
                            <a
                                href="#katalog"
                                class="inline-flex items-center gap-2 px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors"
                            >
                                <span>Lihat Katalog</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </a>
                            <a
                                href="#cara-pesan"
                                class="inline-flex items-center gap-1.5 px-3 py-3 text-sm font-medium text-slate-200 hover:text-white transition-colors"
                            >
                                <span>Pelajari cara pesan</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>

                        <!-- Live Store Facts Strip -->
                        <dl class="grid grid-cols-3 gap-4 pt-6 border-t border-slate-800 max-w-lg">
                            <div>
                                <dt class="text-xs text-slate-400">Ready Stock</dt>
                                <dd class="font-mono text-lg font-semibold text-white mt-0.5 tabular-nums">{{ $readyStockCount }} produk</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-400">Kategori</dt>
                                <dd class="font-mono text-lg font-semibold text-white mt-0.5 tabular-nums">{{ $categories->count() }} lini</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-400">Integrasi</dt>
                                <dd class="font-mono text-lg font-semibold text-blue-400 mt-0.5">REST API</dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Right Real Product Spotlight -->
                    @if($featuredProducts->isNotEmpty())
                        @php
                            $heroItems = $featuredProducts->map(fn ($p) => [
                                'id' => $p->id,
                                'name' => $p->product_name,
                                'category' => $p->category ?: 'Perangkat',
                                'price' => $p->formatted_price,
                                'stock' => $p->stock,
                                'image' => $p->image_url,
                                'spec' => $p->specifications_list[0] ?? \Illuminate\Support\Str::limit($p->description ?? '', 75),
                                'show_url' => route('store.show', $p->id),
                                'checkout_url' => route('store.checkout', $p->id),
                            ])->values();
                            $firstHero = $heroItems->first();
                        @endphp
                        <div class="lg:col-span-6">
                            <div class="bg-white text-slate-900 rounded-xl border border-slate-200 overflow-hidden">
                                <!-- Active Featured Product Stage -->
                                <div class="grid grid-cols-1 sm:grid-cols-12">
                                    <a
                                        id="hero-stage-link"
                                        href="{{ $firstHero['show_url'] }}"
                                        class="sm:col-span-6 product-stage p-6 flex items-center justify-center aspect-[4/3] sm:aspect-auto sm:min-h-[250px] border-b sm:border-b-0 sm:border-r border-slate-100"
                                    >
                                        <img
                                            id="hero-stage-img"
                                            src="{{ $firstHero['image'] }}"
                                            alt="{{ $firstHero['name'] }}"
                                            class="max-h-52 max-w-full object-contain"
                                            onerror="this.onerror=null;this.src='{{ asset('images/products/placeholder.svg') }}';"
                                        >
                                    </a>
                                    <div class="sm:col-span-6 p-5 sm:p-6 flex flex-col justify-between">
                                        <div>
                                            <div class="flex items-center justify-between gap-2">
                                                <span id="hero-stage-category" class="font-mono text-[11px] font-semibold uppercase tracking-wider text-blue-700 bg-blue-50 px-2 py-0.5 rounded">
                                                    {{ $firstHero['category'] }}
                                                </span>
                                                <span id="hero-stage-stock" class="text-xs font-medium text-emerald-700 tabular-nums">
                                                    Stok {{ $firstHero['stock'] }} unit
                                                </span>
                                            </div>
                                            <h2 class="mt-3 font-display text-lg font-bold text-slate-900 leading-snug">
                                                <a id="hero-stage-title" href="{{ $firstHero['show_url'] }}" class="hover:text-blue-600 transition-colors">
                                                    {{ $firstHero['name'] }}
                                                </a>
                                            </h2>
                                            <p id="hero-stage-spec" class="mt-2 text-xs text-slate-600 leading-relaxed line-clamp-2">
                                                {{ $firstHero['spec'] }}
                                            </p>
                                        </div>

                                        <div class="mt-5 pt-4 border-t border-slate-100">
                                            <p id="hero-stage-price" class="font-mono text-xl font-bold text-slate-900 tabular-nums">
                                                {{ $firstHero['price'] }}
                                            </p>
                                            <div class="mt-3 flex items-center gap-2">
                                                <a
                                                    id="hero-stage-buy"
                                                    href="{{ $firstHero['checkout_url'] }}"
                                                    class="flex-1 text-center px-3.5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition-colors"
                                                >
                                                    Pesan Sekarang
                                                </a>
                                                <a
                                                    id="hero-stage-detail"
                                                    href="{{ $firstHero['show_url'] }}"
                                                    class="px-3.5 py-2.5 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors"
                                                >
                                                    Detail
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Interactive Product Switcher -->
                                @if($heroItems->count() > 1)
                                    <div class="bg-slate-50 border-t border-slate-200 px-3 py-2.5 grid grid-cols-1 {{ $heroItems->count() === 2 ? 'sm:grid-cols-2' : 'sm:grid-cols-3' }} gap-2" role="tablist" aria-label="Produk sorotan">
                                        @foreach($heroItems as $idx => $hItem)
                                            <button
                                                type="button"
                                                role="tab"
                                                aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                                                data-hero-index="{{ $idx }}"
                                                class="hero-thumb flex items-center gap-2.5 p-2 rounded-lg text-left border transition-colors {{ $idx === 0 ? 'bg-white border-blue-600 text-slate-900' : 'bg-transparent border-transparent text-slate-600 hover:bg-white hover:border-slate-200' }}"
                                            >
                                                <span class="w-10 h-10 rounded bg-white border border-slate-200 p-1 flex items-center justify-center shrink-0">
                                                    <img
                                                        src="{{ $hItem['image'] }}"
                                                        alt=""
                                                        class="max-h-full max-w-full object-contain"
                                                        onerror="this.onerror=null;this.src='{{ asset('images/products/placeholder.svg') }}';"
                                                    >
                                                </span>
                                                <span class="min-w-0">
                                                    <span class="block text-[11px] font-semibold truncate">{{ $hItem['category'] }}</span>
                                                    <span class="block text-[11px] text-slate-600 truncate">{{ \Illuminate\Support\Str::words($hItem['name'], 3, '') }}</span>
                                                </span>
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @else
        <!-- Compact Active-Filter Header (jumps shoppers straight into results) -->
        <section class="bg-slate-900 text-white border-b border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="font-mono text-[11px] uppercase tracking-widest text-blue-400">Hasil Katalog</p>
                    <h1 class="font-display text-xl sm:text-2xl font-bold text-white mt-0.5 truncate">
                        @if($search && $selectedCategory)
                            "{{ $search }}" di kategori {{ $selectedCategory }}
                        @elseif($search)
                            Pencarian: "{{ $search }}"
                        @elseif($selectedCategory)
                            Kategori {{ $selectedCategory }}
                        @else
                            Katalog Produk
                        @endif
                    </h1>
                </div>
                <a
                    href="{{ route('store.index') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-200 hover:text-white bg-slate-800 hover:bg-slate-700 border border-slate-700 px-3.5 py-2 rounded-lg self-start sm:self-auto transition-colors"
                >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Reset Semua Filter</span>
                </a>
            </div>
        </section>
    @endif

    <!-- Catalog Section -->
    <section id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-10">
        <!-- Section Header & Sort Controls -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pb-5 border-b border-slate-200">
            <div>
                <h2 class="font-display text-2xl font-bold text-slate-900 tracking-tight">Katalog Produk</h2>
                <p class="text-sm text-slate-600 mt-1">
                    Menampilkan <span class="font-semibold text-slate-900 tabular-nums">{{ $products->count() }}</span> dari <span class="tabular-nums">{{ $totalCatalogCount }}</span> produk
                    @if($selectedCategory)
                        pada <span class="font-semibold text-blue-700">{{ $selectedCategory }}</span>
                    @endif
                    @if($search)
                        untuk "<span class="font-semibold text-slate-900">{{ $search }}</span>"
                    @endif
                </p>
            </div>

            <!-- Working Stock Toggle & Sort Control -->
            <form action="{{ route('store.index') }}#katalog" method="GET" class="flex flex-wrap items-center gap-3">
                @if($selectedCategory)
                    <input type="hidden" name="category" value="{{ $selectedCategory }}">
                @endif
                @if($search)
                    <input type="hidden" name="search" value="{{ $search }}">
                @endif

                <label class="inline-flex items-center gap-2 px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-700 cursor-pointer hover:border-slate-400 transition-colors min-h-[40px]">
                    <input
                        type="checkbox"
                        name="in_stock"
                        value="1"
                        {{ $inStockOnly ? 'checked' : '' }}
                        onchange="this.form.submit()"
                        class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-600"
                    >
                    <span>Hanya stok tersedia</span>
                </label>

                <div class="flex items-center gap-2">
                    <label for="catalog-sort" class="text-xs font-medium text-slate-600 whitespace-nowrap">Urutkan:</label>
                    <select
                        id="catalog-sort"
                        name="sort"
                        onchange="this.form.submit()"
                        class="h-10 pl-3 pr-8 text-xs font-medium text-slate-800 bg-white border border-slate-300 rounded-lg focus:border-blue-600 cursor-pointer"
                    >
                        <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Harga: Rendah ke Tinggi</option>
                        <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Harga: Tinggi ke Rendah</option>
                        <option value="name_asc" {{ $sort === 'name_asc' ? 'selected' : '' }}>Nama: A – Z</option>
                    </select>
                </div>
            </form>
        </div>

        <!-- Category Tabs with Live Product Counts -->
        <nav aria-label="Filter kategori produk" class="flex items-center gap-2 py-4 overflow-x-auto no-scrollbar">
            <a
                href="{{ route('store.index', array_filter(['search' => $search, 'sort' => $sort !== 'latest' ? $sort : null, 'in_stock' => $inStockOnly ? 1 : null])) }}#katalog"
                @if($selectedCategory === '') aria-current="true" @endif
                class="inline-flex items-center gap-1.5 px-3.5 py-2 min-h-[40px] rounded-lg text-xs sm:text-sm font-medium border whitespace-nowrap transition-colors {{ $selectedCategory === '' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-400 hover:text-slate-900' }}"
            >
                <span>Semua</span>
                <span class="font-mono text-[11px] {{ $selectedCategory === '' ? 'text-blue-100' : 'text-slate-500' }} tabular-nums">{{ $totalCatalogCount }}</span>
            </a>

            @foreach($categories as $category)
                <a
                    href="{{ route('store.index', array_filter(['category' => $category, 'search' => $search, 'sort' => $sort !== 'latest' ? $sort : null, 'in_stock' => $inStockOnly ? 1 : null])) }}#katalog"
                    @if($selectedCategory === $category) aria-current="true" @endif
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 min-h-[40px] rounded-lg text-xs sm:text-sm font-medium border whitespace-nowrap transition-colors {{ $selectedCategory === $category ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-400 hover:text-slate-900' }}"
                >
                    <span>{{ $category }}</span>
                    <span class="font-mono text-[11px] {{ $selectedCategory === $category ? 'text-blue-100' : 'text-slate-500' }} tabular-nums">{{ $categoryCounts[$category] ?? 0 }}</span>
                </a>
            @endforeach
        </nav>

        <!-- Product Grid or Empty States -->
        @if($products->isEmpty())
            <div class="mt-4 bg-white border border-slate-200 rounded-xl p-10 sm:p-14 text-center">
                @if($totalCatalogCount === 0)
                    <h3 class="font-display text-lg font-bold text-slate-900">Katalog belum memiliki produk</h3>
                    <p class="text-sm text-slate-600 mt-1.5 max-w-md mx-auto">
                        Produk sedang disiapkan oleh tim toko. Silakan cek kembali beberapa saat lagi.
                    </p>
                @else
                    <h3 class="font-display text-lg font-bold text-slate-900">Tidak ada produk yang cocok</h3>
                    <p class="text-sm text-slate-600 mt-1.5 max-w-md mx-auto">
                        @if($search)
                            Pencarian "<strong class="text-slate-800">{{ $search }}</strong>" tidak ditemukan{{ $selectedCategory ? " di kategori {$selectedCategory}" : '' }}.
                        @else
                            Belum ada produk yang memenuhi filter kategori atau ketersediaan stok saat ini.
                        @endif
                    </p>
                    <div class="mt-5 flex flex-wrap items-center justify-center gap-2.5">
                        <a href="{{ route('store.index') }}#katalog" class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors">
                            Tampilkan Semua Produk
                        </a>
                        @if($search && $selectedCategory)
                            <a href="{{ route('store.index', ['search' => $search]) }}#katalog" class="inline-flex items-center px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-800 text-sm font-medium rounded-lg transition-colors">
                                Cari "{{ $search }}" di semua kategori
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        @else
            <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @foreach($products as $product)
                    @php
                        $leadSpec = $product->specifications_list[0] ?? null;
                        if ($leadSpec && str_contains($leadSpec, ':')) {
                            $leadSpec = trim(explode(':', $leadSpec, 2)[1]);
                        }
                    @endphp
                    <article class="group bg-white rounded-xl border border-slate-200 hover:border-slate-300 transition-colors flex flex-col overflow-hidden">
                        <!-- Real Studio Product Photo -->
                        <a
                            href="{{ route('store.show', $product->id) }}"
                            class="relative block aspect-[4/3] product-stage p-5 border-b border-slate-100 flex items-center justify-center overflow-hidden"
                        >
                            <img
                                src="{{ $product->image_url }}"
                                alt="{{ $product->product_name }}"
                                class="max-h-full max-w-full object-contain"
                                loading="lazy"
                                onerror="this.onerror=null;this.src='{{ asset('images/products/placeholder.svg') }}';"
                            >
                            @if($product->stock <= 0)
                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-md text-[11px] font-semibold bg-red-600 text-white">
                                    Habis
                                </span>
                            @elseif($product->stock <= 5)
                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                    Sisa {{ $product->stock }}
                                </span>
                            @endif
                        </a>

                        <!-- Card Content -->
                        <div class="p-4 flex-1 flex flex-col">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-medium text-slate-600 truncate">{{ $product->category ?: 'Perangkat' }}</span>
                                <span class="font-mono text-[11px] shrink-0 tabular-nums {{ $product->stock > 5 ? 'text-emerald-700' : ($product->stock > 0 ? 'text-amber-700' : 'text-red-700') }}">
                                    {{ $product->stock > 0 ? "Stok {$product->stock}" : 'Habis' }}
                                </span>
                            </div>

                            <h3 class="mt-1.5 text-[15px] font-semibold text-slate-900 leading-snug min-h-[2.6rem] line-clamp-2" title="{{ $product->product_name }}">
                                <a href="{{ route('store.show', $product->id) }}" class="hover:text-blue-600 transition-colors">
                                    {{ $product->product_name }}
                                </a>
                            </h3>

                            @if($leadSpec)
                                <p class="mt-1.5 text-xs text-slate-600 line-clamp-1" title="{{ $leadSpec }}">
                                    {{ $leadSpec }}
                                </p>
                            @endif

                            <!-- Price & Single Clear Primary CTA -->
                            <div class="mt-auto pt-4">
                                <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="font-mono text-base font-semibold text-slate-900 tabular-nums truncate">
                                            {{ $product->formatted_price }}
                                        </p>
                                    </div>

                                    @if($product->stock > 0)
                                        <a
                                            href="{{ route('store.checkout', $product->id) }}"
                                            class="shrink-0 inline-flex items-center justify-center px-3.5 py-2 min-h-[38px] bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition-colors"
                                        >
                                            Pesan
                                        </a>
                                    @else
                                        <a
                                            href="{{ route('store.show', $product->id) }}"
                                            class="shrink-0 inline-flex items-center justify-center px-3.5 py-2 min-h-[38px] bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition-colors"
                                        >
                                            Detail
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Concise Honest 3-Step Ordering Guide -->
    <section id="cara-pesan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
        <div class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-5 border-b border-slate-200">
                <div>
                    <p class="font-mono text-xs uppercase tracking-widest text-blue-600 font-medium">Alur Pemesanan</p>
                    <h2 class="font-display text-xl font-bold text-slate-900 mt-0.5">Cara belanja di TechStore</h2>
                </div>
                <p class="text-xs text-slate-600">Login akun pelanggan — stok dipotong otomatis via API saat pesanan dibuat.</p>
            </div>

            <ol class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-6">
                <li class="space-y-1.5">
                    <span class="font-mono text-xs font-semibold text-blue-600">01 / PILIH PERANGKAT</span>
                    <h3 class="text-sm font-bold text-slate-900">Cek spesifikasi &amp; stok real-time</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Bandingkan spesifikasi teknis di halaman produk dan pastikan jumlah unit tersedia sebelum lanjut ke checkout.
                    </p>
                </li>
                <li class="space-y-1.5 md:border-l md:border-slate-200 md:pl-6">
                    <span class="font-mono text-xs font-semibold text-blue-600">02 / ISI DATA PENGIRIMAN</span>
                    <h3 class="text-sm font-bold text-slate-900">Masukkan kontak &amp; alamat tujuan</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Lengkapi nama, nomor WhatsApp, email, dan alamat pengiriman. Sistem langsung menerbitkan kode pesanan Anda.
                    </p>
                </li>
                <li class="space-y-1.5 md:border-l md:border-slate-200 md:pl-6">
                    <span class="font-mono text-xs font-semibold text-blue-600">03 / KONFIRMASI WHATSAPP</span>
                    <h3 class="text-sm font-bold text-slate-900">Kirim rincian &amp; selesaikan pembayaran</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Klik tombol WhatsApp di halaman konfirmasi. Admin mengirimkan ongkir serta nomor rekening resmi untuk proses kirim.
                    </p>
                </li>
            </ol>
        </div>
    </section>
@endsection

@push('scripts')
@if(!$hasActiveFilter && isset($heroItems) && $heroItems->count() > 1)
<script>
    (function () {
        const items = @json($heroItems);
        const placeholder = "{{ asset('images/products/placeholder.svg') }}";
        const buttons = document.querySelectorAll('.hero-thumb');

        const stageImg = document.getElementById('hero-stage-img');
        const stageLink = document.getElementById('hero-stage-link');
        const stageCategory = document.getElementById('hero-stage-category');
        const stageStock = document.getElementById('hero-stage-stock');
        const stageTitle = document.getElementById('hero-stage-title');
        const stageSpec = document.getElementById('hero-stage-spec');
        const stagePrice = document.getElementById('hero-stage-price');
        const stageBuy = document.getElementById('hero-stage-buy');
        const stageDetail = document.getElementById('hero-stage-detail');

        function selectItem(idx) {
            const item = items[idx];
            if (!item) return;

            stageImg.src = item.image || placeholder;
            stageImg.alt = item.name;
            stageLink.href = item.show_url;
            stageCategory.textContent = item.category;
            stageStock.textContent = 'Stok ' + item.stock + ' unit';
            stageTitle.textContent = item.name;
            stageTitle.href = item.show_url;
            stageSpec.textContent = item.spec || '';
            stagePrice.textContent = item.price;
            stageBuy.href = item.checkout_url;
            stageDetail.href = item.show_url;

            buttons.forEach(function (btn, bIdx) {
                const active = bIdx === idx;
                btn.setAttribute('aria-selected', active ? 'true' : 'false');
                btn.classList.toggle('bg-white', active);
                btn.classList.toggle('border-blue-600', active);
                btn.classList.toggle('text-slate-900', active);
                btn.classList.toggle('bg-transparent', !active);
                btn.classList.toggle('border-transparent', !active);
                btn.classList.toggle('text-slate-600', !active);
            });
        }

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                selectItem(parseInt(btn.dataset.heroIndex, 10));
            });
        });
    })();
</script>
@endif
@endpush
