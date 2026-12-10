@extends('layouts.app')

@section('title', 'Lacak Pesanan — TechStore')

@section('content')
    @php
        $statusLabels = [
            'PENDING' => ['label' => 'Menunggu Konfirmasi', 'class' => 'bg-amber-50 text-amber-800 border-amber-200'],
            'PAID' => ['label' => 'Sudah Dibayar', 'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200'],
            'SHIPPED' => ['label' => 'Dalam Pengiriman', 'class' => 'bg-blue-50 text-blue-800 border-blue-200'],
            'CANCELLED' => ['label' => 'Dibatalkan', 'class' => 'bg-red-50 text-red-800 border-red-200'],
        ];
    @endphp

    <!-- Compact Header Banner -->
    <section class="bg-slate-900 text-white border-b border-slate-800">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
            <p class="font-mono text-xs font-medium uppercase tracking-widest text-blue-400">
                Status &amp; Bukti Pemesanan
            </p>
            <h1 class="mt-2 font-display text-2xl sm:text-3xl font-bold tracking-tight text-white">
                Lacak Pesanan Anda
            </h1>
            <p class="mt-2 text-sm text-slate-300 max-w-2xl leading-relaxed">
                Masukkan <strong class="text-white">kode pesanan</strong> (contoh: <span class="font-mono text-blue-300">#ORD-0004</span>) atau <strong class="text-white">alamat email</strong> yang Anda gunakan saat checkout untuk melihat status terbaru dan membuka kembali tautan konfirmasi WhatsApp.
            </p>
        </div>
    </section>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-8">
        <!-- Search Form Card -->
        <section class="bg-white rounded-xl border border-slate-200 p-5 sm:p-7">
            <form action="{{ route('store.track') }}" method="GET" class="space-y-4">
                <div>
                    <label for="track-query" class="block text-sm font-semibold text-slate-800 mb-1.5">
                        Kode Pesanan atau Alamat Email
                    </label>
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <div class="relative flex-1">
                            <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z" />
                            </svg>
                            <input
                                id="track-query"
                                type="text"
                                name="q"
                                value="{{ $query }}"
                                required
                                placeholder="Contoh: #ORD-0004 atau nama@email.com"
                                class="w-full h-11 pl-10 pr-4 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50 border border-slate-300 rounded-lg focus:bg-white focus:border-blue-600 transition-colors"
                            >
                        </div>
                        <button
                            type="submit"
                            class="h-11 px-6 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors shrink-0"
                        >
                            Cari Pesanan
                        </button>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">
                        Tip: Pencarian dengan kode pesanan langsung membuka halaman bukti &amp; status pesanan Anda.
                    </p>
                </div>
            </form>

            @if($notFoundMessage)
                <div role="alert" class="mt-5 p-4 rounded-lg bg-amber-50 border border-amber-200 border-l-4 border-l-amber-500 text-amber-900 text-sm">
                    <p class="font-medium">{{ $notFoundMessage }}</p>
                </div>
            @endif
        </section>

        <!-- Email Search Results -->
        @if($searchedByEmail && $orders->isNotEmpty())
            <section class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="font-display text-lg font-bold text-slate-900">
                            Hasil Pencarian ({{ $orders->count() }} pesanan)
                        </h2>
                        <p class="text-xs text-slate-600 mt-0.5">
                            Riwayat pesanan untuk <span class="font-mono font-medium text-slate-800">{{ $query }}</span>
                        </p>
                    </div>
                    <a
                        href="{{ route('store.track', ['q' => $query]) }}"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 rounded-lg transition-colors"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Perbarui Status</span>
                    </a>
                </div>

                <div class="space-y-3">
                    @foreach($orders as $order)
                        @php
                            $statusMeta = $statusLabels[$order->status] ?? ['label' => $order->status, 'class' => 'bg-slate-100 text-slate-800 border-slate-200'];
                        @endphp
                        <article class="bg-white rounded-xl border border-slate-200 p-5 hover:border-slate-300 transition-colors">
                            <div class="flex flex-wrap items-center justify-between gap-2 pb-3.5 border-b border-slate-100">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="font-mono text-sm font-bold text-slate-900">{{ $order->order_code }}</span>
                                    <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold border {{ $statusMeta['class'] }}">
                                        {{ $order->status }} · {{ $statusMeta['label'] }}
                                    </span>
                                </div>
                                <span class="font-mono text-xs text-slate-500">{{ $order->created_at->format('d M Y, H:i') }}</span>
                            </div>

                            <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-start gap-3.5 min-w-0">
                                    @if($order->product)
                                        <div class="w-16 h-16 rounded-lg product-stage border border-slate-200 p-1.5 flex items-center justify-center shrink-0">
                                            <img
                                                src="{{ $order->product->image_url }}"
                                                alt="{{ $order->product->product_name }}"
                                                class="max-h-full max-w-full object-contain"
                                                onerror="this.onerror=null;this.src='{{ asset('images/products/placeholder.svg') }}';"
                                            >
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-slate-900 leading-snug break-words">
                                            {{ $order->product->product_name ?? 'Produk Dihapus' }}
                                        </p>
                                        <p class="text-xs text-slate-600 mt-1 tabular-nums">
                                            {{ $order->quantity }} unit · Total <strong class="font-mono text-slate-900">{{ $order->formatted_total }}</strong>
                                        </p>
                                        <p class="text-xs text-slate-500 mt-0.5 truncate">
                                            Penerima: {{ $order->user->name ?? '-' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                    <a
                                        href="{{ route('store.success', $order->id) }}"
                                        class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition-colors"
                                    >
                                        Lihat Bukti &amp; Status
                                    </a>
                                    @if($order->status === 'PENDING' && $order->payment_url)
                                        <a
                                            href="{{ $order->payment_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center justify-center px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg transition-colors"
                                        >
                                            Konfirmasi WhatsApp
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Recent Orders from Current Browser Session -->
        @if($recentOrders->isNotEmpty())
            <section class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="font-display text-lg font-bold text-slate-900">
                            Pesanan Terakhir di Perangkat Ini
                        </h2>
                        <p class="text-xs text-slate-600 mt-0.5">
                            Pesanan yang baru saja Anda buat dari browser ini. Klik untuk melihat status atau melanjutkan konfirmasi WhatsApp.
                        </p>
                    </div>
                </div>

                <div class="space-y-3">
                    @foreach($recentOrders as $order)
                        @php
                            $statusMeta = $statusLabels[$order->status] ?? ['label' => $order->status, 'class' => 'bg-slate-100 text-slate-800 border-slate-200'];
                        @endphp
                        <article class="bg-white rounded-xl border border-slate-200 p-5 hover:border-slate-300 transition-colors">
                            <div class="flex flex-wrap items-center justify-between gap-2 pb-3.5 border-b border-slate-100">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="font-mono text-sm font-bold text-slate-900">{{ $order->order_code }}</span>
                                    <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold border {{ $statusMeta['class'] }}">
                                        {{ $order->status }} · {{ $statusMeta['label'] }}
                                    </span>
                                </div>
                                <span class="font-mono text-xs text-slate-500">{{ $order->created_at->format('d M Y, H:i') }}</span>
                            </div>

                            <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-start gap-3.5 min-w-0">
                                    @if($order->product)
                                        <div class="w-16 h-16 rounded-lg product-stage border border-slate-200 p-1.5 flex items-center justify-center shrink-0">
                                            <img
                                                src="{{ $order->product->image_url }}"
                                                alt="{{ $order->product->product_name }}"
                                                class="max-h-full max-w-full object-contain"
                                                onerror="this.onerror=null;this.src='{{ asset('images/products/placeholder.svg') }}';"
                                            >
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-slate-900 leading-snug break-words">
                                            {{ $order->product->product_name ?? 'Produk Dihapus' }}
                                        </p>
                                        <p class="text-xs text-slate-600 mt-1 tabular-nums">
                                            {{ $order->quantity }} unit · Total <strong class="font-mono text-slate-900">{{ $order->formatted_total }}</strong>
                                        </p>
                                        <p class="text-xs text-slate-500 mt-0.5 truncate">
                                            {{ $order->user->email ?? '-' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                    <a
                                        href="{{ route('store.success', $order->id) }}"
                                        class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition-colors"
                                    >
                                        Buka Bukti Pesanan
                                    </a>
                                    @if($order->status === 'PENDING' && $order->payment_url)
                                        <a
                                            href="{{ $order->payment_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center justify-center px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg transition-colors"
                                        >
                                            Konfirmasi WhatsApp
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
