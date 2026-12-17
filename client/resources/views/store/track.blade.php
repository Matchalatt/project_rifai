@extends('layouts.app')

@section('title', 'Pesanan Saya — TechStore')

@section('content')
    @php
        $statusLabels = [
            'PENDING' => ['label' => 'Menunggu Konfirmasi', 'class' => 'bg-amber-50 text-amber-800 border-amber-200'],
            'PAID' => ['label' => 'Sudah Dibayar', 'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200'],
            'SHIPPED' => ['label' => 'Dalam Pengiriman', 'class' => 'bg-blue-50 text-blue-800 border-blue-200'],
            'CANCELLED' => ['label' => 'Dibatalkan', 'class' => 'bg-red-50 text-red-800 border-red-200'],
        ];
    @endphp

    <section class="bg-slate-900 text-white border-b border-slate-800">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
            <p class="font-mono text-xs font-medium uppercase tracking-widest text-blue-400">Riwayat Transaksi API</p>
            <h1 class="mt-2 font-display text-2xl sm:text-3xl font-bold tracking-tight text-white">Pesanan Saya</h1>
            <p class="mt-2 text-sm text-slate-300 max-w-2xl leading-relaxed">
                Daftar seluruh pesanan yang tercatat pada akun <strong class="text-white">{{ $authUser['email'] ?? '' }}</strong> melalui REST API Server.
            </p>
        </div>
    </section>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
        <!-- Search & Status Filter -->
        <section class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
            <form action="{{ route('store.track') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5">
                @if($statusFilter)
                    <input type="hidden" name="status" value="{{ $statusFilter }}">
                @endif
                <input
                    type="text"
                    name="q"
                    value="{{ $query }}"
                    placeholder="Cari kode pesanan (contoh: #ORD-0005) atau nama produk..."
                    class="flex-1 h-11 px-4 text-sm text-slate-900 bg-slate-50 border border-slate-300 rounded-lg focus:bg-white focus:border-blue-600"
                >
                <button type="submit" class="h-11 px-6 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors shrink-0">
                    Cari
                </button>
                @if($query !== '' || $statusFilter !== '')
                    <a href="{{ route('store.track') }}" class="h-11 px-4 inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg">
                        Reset
                    </a>
                @endif
            </form>

            <div class="flex flex-wrap items-center gap-1.5">
                <a
                    href="{{ route('store.track', array_filter(['q' => $query])) }}"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold border {{ $statusFilter === '' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-400' }}"
                >
                    Semua ({{ $statusCounts['ALL'] ?? 0 }})
                </a>
                @foreach(['PENDING', 'PAID', 'SHIPPED', 'CANCELLED'] as $st)
                    <a
                        href="{{ route('store.track', array_filter(['status' => $st, 'q' => $query])) }}"
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold border {{ $statusFilter === $st ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-400' }}"
                    >
                        {{ $st }} ({{ $statusCounts[$st] ?? 0 }})
                    </a>
                @endforeach
            </div>
        </section>

        @if($orders->isEmpty())
            <div class="bg-white rounded-xl border border-slate-200 p-10 text-center">
                <p class="font-display text-base font-bold text-slate-900">
                    {{ $notFoundMessage ?: 'Belum ada pesanan pada akun Anda' }}
                </p>
                <p class="text-sm text-slate-600 mt-1">Mulai belanja perangkat komputer &amp; aksesoris original di katalog TechStore.</p>
                <a href="{{ route('store.index') }}" class="mt-4 inline-flex items-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg">
                    Jelajahi Katalog
                </a>
            </div>
        @else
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
                            <span class="font-mono text-xs text-slate-500">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                        </div>

                        <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-start gap-3.5 min-w-0">
                                @if($order->product)
                                    <div class="w-16 h-16 rounded-lg product-stage border border-slate-200 p-1.5 flex items-center justify-center shrink-0">
                                        <img src="{{ $order->product->image_url }}" alt="{{ $order->product->product_name }}" class="max-h-full max-w-full object-contain">
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 leading-snug break-words">{{ $order->product->product_name ?? 'Produk Dihapus' }}</p>
                                    <p class="text-xs text-slate-600 mt-1 tabular-nums">
                                        {{ $order->quantity }} unit · Total <strong class="font-mono text-slate-900">{{ $order->formatted_total }}</strong>
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <a href="{{ route('store.success', $order->id) }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg">
                                    Lihat Bukti &amp; Status
                                </a>
                                @if($order->status === 'PENDING' && $order->payment_url)
                                    <a href="{{ $order->payment_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg">
                                        Konfirmasi WhatsApp
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection
