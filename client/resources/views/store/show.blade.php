@extends('layouts.app')

@section('title', $product->product_name . ' — TechStore')

@section('content')
    @php
        $skuCode = 'TS-' . str_pad((string) $product->id, 4, '0', STR_PAD_LEFT);
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-8">
        <!-- Accessible Breadcrumb (safe on long product names) -->
        <nav aria-label="Breadcrumb" class="mb-6">
            <ol class="flex items-center gap-2 text-xs font-medium text-slate-600 min-w-0">
                <li class="shrink-0">
                    <a href="{{ route('store.index') }}" class="hover:text-blue-600 transition-colors">Katalog</a>
                </li>
                <li aria-hidden="true" class="text-slate-400 shrink-0">/</li>
                @if($product->category)
                    <li class="shrink-0">
                        <a href="{{ route('store.index', ['category' => $product->category]) }}" class="hover:text-blue-600 transition-colors">{{ $product->category }}</a>
                    </li>
                    <li aria-hidden="true" class="text-slate-400 shrink-0">/</li>
                @endif
                <li class="text-slate-900 font-semibold truncate min-w-0" aria-current="page">{{ $product->product_name }}</li>
            </ol>
        </nav>

        <!-- Primary Product Layout (Asymmetric 7 / 5) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 items-start">
            <!-- Left: Studio Product Stage -->
            <div class="lg:col-span-7 lg:sticky lg:top-24">
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <div class="product-stage aspect-[4/3] p-6 sm:p-10 flex items-center justify-center">
                        <img
                            src="{{ $product->image_url }}"
                            alt="{{ $product->product_name }}"
                            class="max-h-full max-w-full object-contain"
                            onerror="this.onerror=null;this.src='{{ asset('images/products/placeholder.svg') }}';"
                        >
                    </div>
                    <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                        <span class="font-mono">SKU: {{ $skuCode }}</span>
                        <span>{{ $product->category ?: 'Aksesoris Komputer' }}</span>
                    </div>
                </div>
            </div>

            <!-- Right: Product Info & Purchase Box -->
            <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 p-6 sm:p-7 space-y-6">
                <!-- Category & Stock Status -->
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if($product->category)
                            <a
                                href="{{ route('store.index', ['category' => $product->category]) }}"
                                class="px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold hover:bg-blue-100 transition-colors"
                            >
                                {{ $product->category }}
                            </a>
                        @endif

                        @if($product->stock > 5)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-semibold tabular-nums">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600" aria-hidden="true"></span>
                                Tersedia ({{ $product->stock }} unit)
                            </span>
                        @elseif($product->stock > 0)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-amber-50 text-amber-800 border border-amber-200 text-xs font-semibold tabular-nums">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-600" aria-hidden="true"></span>
                                Stok menipis (sisa {{ $product->stock }} unit)
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-red-50 text-red-800 border border-red-200 text-xs font-semibold">
                                Stok Habis
                            </span>
                        @endif
                    </div>

                    <h1 class="mt-3 font-display text-2xl sm:text-[28px] font-bold text-slate-900 leading-tight break-words">
                        {{ $product->product_name }}
                    </h1>
                </div>

                <!-- Pricing Block -->
                <div class="pb-5 border-b border-slate-200">
                    <p class="text-xs font-medium text-slate-600">Harga satuan</p>
                    <p class="font-mono text-3xl font-bold text-blue-600 mt-1 tabular-nums">
                        {{ $product->formatted_price }}
                    </p>
                    <p class="text-xs text-slate-600 mt-1.5">
                        Ongkos kirim dihitung berdasarkan alamat saat konfirmasi WhatsApp.
                    </p>
                </div>

                <!-- Interactive Quantity Picker + Primary CTA -->
                @if($product->stock > 0)
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <label for="detail-qty" class="block text-sm font-semibold text-slate-800">Jumlah unit</label>
                                <p class="text-xs text-slate-600 tabular-nums">Maksimal {{ $product->stock }} unit</p>
                            </div>
                            <div class="inline-flex items-center rounded-lg border border-slate-300 bg-white overflow-hidden">
                                <button
                                    type="button"
                                    id="detail-qty-minus"
                                    aria-label="Kurangi jumlah"
                                    class="w-10 h-10 flex items-center justify-center text-slate-700 hover:bg-slate-100 font-semibold transition-colors"
                                >&minus;</button>
                                <input
                                    type="number"
                                    id="detail-qty"
                                    value="1"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    inputmode="numeric"
                                    class="no-spin w-14 h-10 text-center font-mono text-sm font-semibold text-slate-900 border-x border-slate-200"
                                >
                                <button
                                    type="button"
                                    id="detail-qty-plus"
                                    aria-label="Tambah jumlah"
                                    class="w-10 h-10 flex items-center justify-center text-slate-700 hover:bg-slate-100 font-semibold transition-colors"
                                >+</button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between py-2.5 px-3.5 bg-slate-50 border border-slate-200 rounded-lg text-sm">
                            <span class="text-slate-600">Estimasi subtotal</span>
                            <span id="detail-subtotal" class="font-mono font-bold text-slate-900 tabular-nums">{{ $product->formatted_price }}</span>
                        </div>

                        <div class="space-y-2.5">
                            <a
                                id="detail-checkout-btn"
                                href="{{ route('store.checkout', ['id' => $product->id, 'qty' => 1]) }}"
                                class="w-full min-h-[48px] inline-flex items-center justify-center gap-2 px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors"
                            >
                                <span>Pesan Sekarang</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                            <a
                                href="{{ route('store.index', array_filter(['category' => $product->category])) }}"
                                class="w-full min-h-[42px] inline-flex items-center justify-center px-4 py-2 text-xs font-semibold text-slate-700 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-colors"
                            >
                                &larr; Kembali ke katalog{{ $product->category ? " {$product->category}" : '' }}
                            </a>
                        </div>
                    </div>
                @else
                    <div class="space-y-3">
                        <div class="p-3.5 rounded-lg bg-red-50 border border-red-200 text-xs text-red-800 leading-relaxed">
                            Produk ini sedang kosong. Silakan pilih produk lain pada kategori yang sama atau cek kembali nanti.
                        </div>
                        <a
                            href="{{ route('store.index', array_filter(['category' => $product->category])) }}"
                            class="w-full min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-lg transition-colors"
                        >
                            Lihat Produk Lainnya
                        </a>
                    </div>
                @endif

                <!-- Concise Ordering Facts -->
                <dl class="pt-4 border-t border-slate-200 divide-y divide-slate-100 text-xs">
                    <div class="py-2 flex justify-between gap-4">
                        <dt class="text-slate-600">Alur checkout</dt>
                        <dd class="font-medium text-slate-900 text-right">Akun terautentikasi (REST API)</dd>
                    </div>
                    <div class="py-2 flex justify-between gap-4">
                        <dt class="text-slate-600">Konfirmasi pembayaran</dt>
                        <dd class="font-medium text-slate-900 text-right">WhatsApp resmi TechStore</dd>
                    </div>
                    <div class="py-2 flex justify-between gap-4">
                        <dt class="text-slate-600">Pembaruan stok</dt>
                        <dd class="font-medium text-slate-900 text-right">Otomatis per transaksi</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Asymmetric Editorial Description (5 cols) + Technical Spec Sheet (7 cols) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 mt-10">
            <section class="lg:col-span-5 bg-white rounded-xl border border-slate-200 p-6 sm:p-7">
                <h2 class="font-display text-lg font-bold text-slate-900 pb-3 border-b border-slate-200">Deskripsi Produk</h2>
                <div class="mt-4 text-sm text-slate-700 leading-7 whitespace-pre-line break-words">
                    {{ $product->description ?: 'Deskripsi rinci untuk produk ini belum tersedia.' }}
                </div>
            </section>

            <section class="lg:col-span-7 bg-white rounded-xl border border-slate-200 p-6 sm:p-7">
                <h2 class="font-display text-lg font-bold text-slate-900 pb-3 border-b border-slate-200">Spesifikasi Teknis</h2>

                @if(count($product->specifications_list) > 0)
                    <dl class="mt-3 divide-y divide-slate-100 text-sm">
                        @foreach($product->specifications_list as $idx => $line)
                            @php
                                $parts = explode(':', $line, 2);
                            @endphp
                            <div class="py-3 px-3 rounded-md {{ $idx % 2 === 0 ? 'bg-slate-50/70' : 'bg-white' }} grid grid-cols-1 sm:grid-cols-12 gap-1 sm:gap-4">
                                @if(count($parts) === 2)
                                    <dt class="sm:col-span-4 font-semibold text-slate-700">{{ trim($parts[0]) }}</dt>
                                    <dd class="sm:col-span-8 text-slate-900 break-words">{{ trim($parts[1]) }}</dd>
                                @else
                                    <dd class="sm:col-span-12 text-slate-800 break-words">{{ $line }}</dd>
                                @endif
                            </div>
                        @endforeach
                    </dl>
                @else
                    <p class="mt-4 text-sm text-slate-600">Spesifikasi teknis belum ditambahkan oleh admin.</p>
                @endif
            </section>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->isNotEmpty())
            <section class="mt-12 pt-8 border-t border-slate-200">
                <div class="flex items-center justify-between gap-4 mb-5">
                    <h2 class="font-display text-xl font-bold text-slate-900">Produk Terkait</h2>
                    <a href="{{ route('store.index') }}#katalog" class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                        Lihat semua katalog &rarr;
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($relatedProducts as $item)
                        <a
                            href="{{ route('store.show', $item->id) }}"
                            class="group bg-white rounded-xl border border-slate-200 hover:border-slate-300 overflow-hidden transition-colors flex flex-col"
                        >
                            <div class="aspect-[4/3] product-stage p-4 border-b border-slate-100 flex items-center justify-center overflow-hidden">
                                <img
                                    src="{{ $item->image_url }}"
                                    alt="{{ $item->product_name }}"
                                    class="max-h-full max-w-full object-contain"
                                    loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ asset('images/products/placeholder.svg') }}';"
                                >
                            </div>
                            <div class="p-4 flex-1 flex flex-col">
                                <span class="text-xs font-medium text-slate-600">{{ $item->category ?: 'Perangkat' }}</span>
                                <h3 class="mt-1 text-sm font-semibold text-slate-900 group-hover:text-blue-600 transition-colors line-clamp-2 min-h-[2.5rem]">
                                    {{ $item->product_name }}
                                </h3>
                                <p class="mt-auto pt-3 font-mono text-sm font-semibold text-slate-900 tabular-nums">
                                    {{ $item->formatted_price }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection

@push('scripts')
@if($product->stock > 0)
<script>
    (function () {
        const unitPrice = {{ (int) $product->price }};
        const maxStock = {{ (int) $product->stock }};
        const baseCheckoutUrl = "{{ route('store.checkout', $product->id) }}";
        const qtyInput = document.getElementById('detail-qty');
        const btnMinus = document.getElementById('detail-qty-minus');
        const btnPlus = document.getElementById('detail-qty-plus');
        const subtotalEl = document.getElementById('detail-subtotal');
        const checkoutBtn = document.getElementById('detail-checkout-btn');

        function formatRupiah(amount) {
            return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function sync() {
            let val = parseInt(qtyInput.value, 10);
            if (isNaN(val) || val < 1) val = 1;
            if (val > maxStock) val = maxStock;
            qtyInput.value = val;
            subtotalEl.textContent = formatRupiah(unitPrice * val);
            checkoutBtn.href = baseCheckoutUrl + '?qty=' + val;
            btnMinus.disabled = val <= 1;
            btnPlus.disabled = val >= maxStock;
            btnMinus.classList.toggle('opacity-40', val <= 1);
            btnPlus.classList.toggle('opacity-40', val >= maxStock);
        }

        btnMinus.addEventListener('click', function () {
            qtyInput.value = Math.max(1, (parseInt(qtyInput.value, 10) || 1) - 1);
            sync();
        });

        btnPlus.addEventListener('click', function () {
            qtyInput.value = Math.min(maxStock, (parseInt(qtyInput.value, 10) || 1) + 1);
            sync();
        });

        qtyInput.addEventListener('change', sync);
        qtyInput.addEventListener('input', function () {
            const raw = parseInt(qtyInput.value, 10);
            if (!isNaN(raw) && raw >= 1 && raw <= maxStock) {
                subtotalEl.textContent = formatRupiah(unitPrice * raw);
                checkoutBtn.href = baseCheckoutUrl + '?qty=' + raw;
            }
        });

        sync();
    })();
</script>
@endif
@endpush
