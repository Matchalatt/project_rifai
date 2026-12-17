@extends('layouts.app')

@section('title', 'Pesanan ' . $order->order_code . ' — TechStore')

@section('content')
    @php
        $statusLabels = [
            'PENDING' => [
                'label' => 'Menunggu Konfirmasi',
                'class' => 'bg-amber-50 text-amber-800 border-amber-200',
                'header_bg' => 'bg-emerald-50 border-emerald-200',
                'divider' => 'border-emerald-200/80',
                'icon_bg' => 'bg-emerald-600',
                'title' => 'Pesanan Berhasil Dicatat',
                'subtitle' => 'Langkah terakhir: kirim rincian pesanan ke WhatsApp Admin agar ongkir dan nomor rekening dapat dikonfirmasi.',
                'step' => 1,
            ],
            'PAID' => [
                'label' => 'Sudah Dibayar',
                'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                'header_bg' => 'bg-emerald-50 border-emerald-200',
                'divider' => 'border-emerald-200/80',
                'icon_bg' => 'bg-emerald-600',
                'title' => 'Pembayaran Telah Dikonfirmasi',
                'subtitle' => 'Terima kasih! Pembayaran Anda telah diverifikasi oleh Admin TechStore dan pesanan sedang disiapkan untuk pengiriman.',
                'step' => 2,
            ],
            'SHIPPED' => [
                'label' => 'Dalam Pengiriman',
                'class' => 'bg-blue-50 text-blue-800 border-blue-200',
                'header_bg' => 'bg-blue-50 border-blue-200',
                'divider' => 'border-blue-200/80',
                'icon_bg' => 'bg-blue-600',
                'title' => 'Pesanan Dalam Pengiriman',
                'subtitle' => 'Pesanan Anda telah dikirim oleh TechStore. Hubungi Admin melalui WhatsApp jika Anda membutuhkan informasi resi.',
                'step' => 3,
            ],
            'CANCELLED' => [
                'label' => 'Dibatalkan',
                'class' => 'bg-red-50 text-red-800 border-red-200',
                'header_bg' => 'bg-red-50 border-red-200',
                'divider' => 'border-red-200/80',
                'icon_bg' => 'bg-red-600',
                'title' => 'Pesanan Dibatalkan',
                'subtitle' => 'Pesanan ini telah dibatalkan dan stok produk telah dikembalikan. Hubungi Admin jika Anda ingin melakukan pemesanan ulang.',
                'step' => 0,
            ],
        ];
        $statusMeta = $statusLabels[$order->status] ?? [
            'label' => $order->status,
            'class' => 'bg-slate-100 text-slate-800 border-slate-200',
            'header_bg' => 'bg-slate-50 border-slate-200',
            'divider' => 'border-slate-200',
            'icon_bg' => 'bg-slate-700',
            'title' => 'Status Pesanan',
            'subtitle' => 'Pantau perkembangan pesanan Anda pada halaman ini.',
            'step' => 1,
        ];
        $waMessage = "Halo Admin TechStore, saya ingin mengonfirmasi pesanan:\n\n"
            . "*Order ID:* {$order->order_code}\n"
            . "*Nama:* " . ($order->user->name ?? '-') . "\n"
            . "*Produk:* " . ($order->product->product_name ?? '-') . "\n"
            . "*Jumlah:* {$order->quantity} unit\n"
            . "*Total Harga:* {$order->formatted_total}\n"
            . "*Alamat:* " . ($order->user->full_address ?: ($order->user->address ?? '-')) . "\n\n"
            . "Mohon informasi rekening untuk pembayaran. Terima kasih!";
    @endphp

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-10">
        <!-- Digital Receipt Container -->
        <article class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <!-- Confirmation / Status Header -->
            <div class="border-b px-6 py-6 sm:px-8 {{ $statusMeta['header_bg'] }}">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <span class="w-10 h-10 rounded-lg {{ $statusMeta['icon_bg'] }} text-white flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                            @if($order->status === 'CANCELLED')
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            @elseif($order->status === 'SHIPPED')
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                </svg>
                            @else
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            @endif
                        </span>
                        <div>
                            <h1 class="font-display text-xl sm:text-2xl font-bold text-slate-900">{{ $statusMeta['title'] }}</h1>
                            <p class="text-sm text-slate-700 mt-1">
                                {{ $statusMeta['subtitle'] }}
                            </p>
                        </div>
                    </div>

                    <a
                        href="{{ route('store.success', $order->id) }}"
                        class="no-print shrink-0 self-start inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 rounded-lg transition-colors"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Perbarui Status</span>
                    </a>
                </div>

                <!-- Order Metadata Bar -->
                <div class="mt-5 pt-4 border-t {{ $statusMeta['divider'] }} flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="text-xs font-medium text-slate-600">Kode Pesanan:</span>
                        <span id="order-code-value" class="font-mono text-sm font-bold text-slate-900 bg-white px-2.5 py-1 rounded border border-slate-200">
                            {{ $order->order_code }}
                        </span>
                        <button
                            type="button"
                            id="copy-order-code"
                            data-copy="{{ $order->order_code }}"
                            class="no-print px-2.5 py-1 text-xs font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 rounded transition-colors"
                        >
                            Salin ID
                        </button>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-md text-xs font-semibold border {{ $statusMeta['class'] }}">
                            {{ $order->status }} · {{ $statusMeta['label'] }}
                        </span>
                        <span class="font-mono text-xs text-slate-600">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                    </div>
                </div>
            </div>

            <!-- Live Order Progress Tracker -->
            @if($order->status !== 'CANCELLED')
                <div class="px-6 py-4 sm:px-8 bg-slate-50 border-b border-slate-200">
                    <ol class="grid grid-cols-3 gap-3 text-xs" aria-label="Progres status pesanan">
                        @php
                            $steps = [
                                1 => ['code' => 'PENDING', 'label' => 'Menunggu Konfirmasi'],
                                2 => ['code' => 'PAID', 'label' => 'Sudah Dibayar'],
                                3 => ['code' => 'SHIPPED', 'label' => 'Dalam Pengiriman'],
                            ];
                        @endphp
                        @foreach($steps as $num => $stepInfo)
                            @php
                                $reached = $statusMeta['step'] >= $num;
                                $isCurrent = $statusMeta['step'] === $num;
                            @endphp
                            <li class="flex items-center gap-2 {{ $reached ? 'text-slate-900 font-semibold' : 'text-slate-400' }}">
                                <span class="w-6 h-6 rounded-full flex items-center justify-center font-mono text-[11px] shrink-0 {{ $reached ? ($isCurrent ? 'bg-blue-600 text-white' : 'bg-emerald-600 text-white') : 'bg-white border border-slate-300 text-slate-400' }}">
                                    @if($statusMeta['step'] > $num)
                                        ✓
                                    @else
                                        {{ $num }}
                                    @endif
                                </span>
                                <span class="leading-tight">{{ $stepInfo['label'] }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif

            <!-- Receipt Details -->
            <div class="p-6 sm:p-8 space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pb-6 border-b border-slate-200">
                    <!-- Recipient -->
                    <div>
                        <h2 class="font-mono text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2.5">Penerima &amp; Alamat</h2>
                        <p class="text-sm font-bold text-slate-900 break-words">{{ $order->user->name ?? '-' }}</p>
                        <p class="font-mono text-xs text-slate-700 mt-1">{{ $order->user->phone_number ?? '-' }}</p>
                        <p class="text-xs text-slate-600 break-all">{{ $order->user->email ?? '-' }}</p>
                        <p class="text-sm text-slate-700 mt-2 leading-relaxed break-words">{{ $order->user->full_address ?: ($order->user->address ?? '-') }}</p>
                    </div>

                    <!-- Item -->
                    <div>
                        <h2 class="font-mono text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2.5">Rincian Produk</h2>
                        <div class="flex items-start gap-3.5">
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
                                <p class="text-sm font-semibold text-slate-900 leading-snug break-words">{{ $order->product->product_name ?? 'Produk Dihapus' }}</p>
                                <p class="text-xs text-slate-600 mt-1 tabular-nums">
                                    {{ $order->quantity }} unit @if($order->product) &times; {{ $order->product->formatted_price }} @endif
                                </p>
                                <p class="font-mono text-lg font-bold text-blue-600 mt-1.5 tabular-nums">{{ $order->formatted_total }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Primary WhatsApp CTA & Utilities -->
                <div class="space-y-3 no-print">
                    <a
                        href="{{ $order->payment_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="w-full min-h-[52px] inline-flex items-center justify-center gap-3 px-6 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white text-base font-semibold rounded-lg transition-colors"
                    >
                        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.49 0 .14 5.35.14 11.92c0 2.1.55 4.15 1.59 5.96L0 24l6.29-1.65a11.88 11.88 0 005.77 1.47h.01c6.57 0 11.92-5.35 11.92-11.92 0-3.18-1.24-6.17-3.47-8.42zm-8.46 18.33h-.01a9.89 9.89 0 01-5.04-1.38l-.36-.21-3.73.98 1-3.64-.24-.37a9.87 9.87 0 01-1.52-5.27c0-5.46 4.44-9.9 9.91-9.9 2.65 0 5.13 1.03 7 2.9a9.84 9.84 0 012.9 7c0 5.46-4.44 9.89-9.91 9.89zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/>
                        </svg>
                        <span>{{ $order->status === 'PENDING' ? 'Buka WhatsApp Sekarang' : 'Hubungi Admin via WhatsApp' }}</span>
                    </a>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        <button
                            type="button"
                            id="copy-wa-message"
                            class="min-h-[42px] px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold rounded-lg transition-colors"
                        >
                            Salin Pesan WhatsApp
                        </button>
                        <button
                            type="button"
                            onclick="window.print()"
                            class="min-h-[42px] px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold rounded-lg transition-colors"
                        >
                            Cetak Bukti Pesanan
                        </button>
                        <a
                            href="{{ route('store.index') }}"
                            class="min-h-[42px] inline-flex items-center justify-center px-4 py-2 bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-semibold rounded-lg transition-colors"
                        >
                            Kembali ke Katalog
                        </a>
                    </div>

                    <p class="text-center text-xs text-slate-500 pt-1">
                        Ingin membuka kembali halaman ini nanti? Gunakan menu
                        <a href="{{ route('store.track') }}" class="text-blue-600 hover:text-blue-700 font-semibold underline underline-offset-2">Lacak Pesanan</a>
                        dengan kode <span class="font-mono font-semibold text-slate-700">{{ $order->order_code }}</span> atau email Anda.
                    </p>
                </div>

                <!-- Message Preview -->
                <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
                    <p class="font-mono text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-2">
                        Pratinjau Pesan Konfirmasi
                    </p>
                    <pre id="wa-message-text" class="text-xs text-slate-800 font-sans whitespace-pre-wrap leading-relaxed break-words">{{ $waMessage }}</pre>
                </div>
            </div>
        </article>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        function bindCopy(buttonId, getText, defaultLabel) {
            const btn = document.getElementById(buttonId);
            if (!btn) return;
            btn.addEventListener('click', function () {
                const text = getText();
                if (!navigator.clipboard) return;
                navigator.clipboard.writeText(text).then(function () {
                    btn.textContent = 'Tersalin';
                    setTimeout(function () {
                        btn.textContent = defaultLabel;
                    }, 1800);
                });
            });
        }

        bindCopy('copy-order-code', function () {
            return document.getElementById('copy-order-code').dataset.copy || '';
        }, 'Salin ID');

        bindCopy('copy-wa-message', function () {
            return document.getElementById('wa-message-text').textContent || '';
        }, 'Salin Pesan WhatsApp');
    })();
</script>
@endpush
