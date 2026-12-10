@extends('layouts.app')

@section('title', 'Checkout — ' . $product->product_name . ' | TechStore')

@section('content')
    @php
        $currentQty = (int) old('quantity', $initialQty ?? 1);
        $currentQty = max(1, min($product->stock, $currentQty));
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-8">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="mb-5">
            <ol class="flex items-center gap-2 text-xs font-medium text-slate-600 min-w-0">
                <li class="shrink-0"><a href="{{ route('store.index') }}" class="hover:text-blue-600 transition-colors">Katalog</a></li>
                <li aria-hidden="true" class="text-slate-400 shrink-0">/</li>
                <li class="truncate min-w-0"><a href="{{ route('store.show', $product->id) }}" class="hover:text-blue-600 transition-colors">{{ $product->product_name }}</a></li>
                <li aria-hidden="true" class="text-slate-400 shrink-0">/</li>
                <li class="text-slate-900 font-semibold shrink-0" aria-current="page">Checkout</li>
            </ol>
        </nav>

        <!-- Page Heading & 2-Step Indicator -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-6 border-b border-slate-200 mb-6">
            <div>
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Checkout Pemesanan</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Lengkapi kontak dan alamat tujuan pengiriman. Pembayaran dikonfirmasi langsung melalui WhatsApp resmi TechStore.
                </p>
            </div>

            <ol aria-label="Tahapan pemesanan" class="flex items-center gap-2 text-xs font-semibold shrink-0">
                <li class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-600 text-white">
                    <span class="font-mono">1</span>
                    <span>Data Pengiriman</span>
                </li>
                <li aria-hidden="true" class="text-slate-400">&rarr;</li>
                <li class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-600">
                    <span class="font-mono">2</span>
                    <span>Konfirmasi WhatsApp</span>
                </li>
            </ol>
        </div>

        @if($errors->any())
            <div role="alert" class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 border-l-4 border-l-red-600 text-red-900 text-sm">
                <p class="font-semibold mb-1">Beberapa data masih perlu diperbaiki:</p>
                <ul class="list-disc list-inside space-y-0.5 text-red-800">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="checkout-form" action="{{ route('store.order') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">

            <!-- Left Column: Grouped Buyer Form -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Fieldset 1: Contact Details -->
                <fieldset class="bg-white rounded-xl border border-slate-200 p-5 sm:p-7">
                    <legend class="font-display text-base font-bold text-slate-900 float-left w-full pb-3 mb-5 border-b border-slate-200">
                        1. Kontak Pemesan
                    </legend>
                    <div class="clear-both grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="name" class="block text-sm font-medium text-slate-800 mb-1.5">
                                Nama Lengkap <span class="text-red-600" aria-hidden="true">*</span>
                            </label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autocomplete="name"
                                placeholder="Nama penerima pesanan"
                                aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                                @error('name') aria-describedby="name-error" @enderror
                                class="w-full h-11 px-3.5 text-sm text-slate-900 placeholder:text-slate-400 rounded-lg border {{ $errors->has('name') ? 'border-red-500 bg-red-50/30' : 'border-slate-300 bg-white' }} focus:border-blue-600 transition-colors"
                            >
                            @error('name')
                                <p id="name-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone_number" class="block text-sm font-medium text-slate-800 mb-1.5">
                                Nomor WhatsApp <span class="text-red-600" aria-hidden="true">*</span>
                            </label>
                            <input
                                type="tel"
                                id="phone_number"
                                name="phone_number"
                                value="{{ old('phone_number') }}"
                                required
                                inputmode="tel"
                                autocomplete="tel"
                                placeholder="08xxxxxxxxxx"
                                aria-invalid="{{ $errors->has('phone_number') ? 'true' : 'false' }}"
                                @error('phone_number') aria-describedby="phone-error" @enderror
                                class="w-full h-11 px-3.5 text-sm text-slate-900 placeholder:text-slate-400 rounded-lg border {{ $errors->has('phone_number') ? 'border-red-500 bg-red-50/30' : 'border-slate-300 bg-white' }} focus:border-blue-600 transition-colors"
                            >
                            @error('phone_number')
                                <p id="phone-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                            @else
                                <p class="mt-1 text-xs text-slate-500">Nomor aktif untuk konfirmasi resi &amp; pengiriman.</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-800 mb-1.5">
                                Alamat Email <span class="text-red-600" aria-hidden="true">*</span>
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                placeholder="nama@email.com"
                                aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                @error('email') aria-describedby="email-error" @enderror
                                class="w-full h-11 px-3.5 text-sm text-slate-900 placeholder:text-slate-400 rounded-lg border {{ $errors->has('email') ? 'border-red-500 bg-red-50/30' : 'border-slate-300 bg-white' }} focus:border-blue-600 transition-colors"
                            >
                            @error('email')
                                <p id="email-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </fieldset>

                <!-- Fieldset 2: Shipping Address -->
                <fieldset class="bg-white rounded-xl border border-slate-200 p-5 sm:p-7">
                    <legend class="font-display text-base font-bold text-slate-900 float-left w-full pb-3 mb-5 border-b border-slate-200">
                        2. Alamat Pengiriman
                    </legend>
                    <div class="clear-both grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="address" class="block text-sm font-medium text-slate-800 mb-1.5">
                                Alamat Lengkap <span class="text-red-600" aria-hidden="true">*</span>
                            </label>
                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                required
                                autocomplete="street-address"
                                placeholder="Nama jalan, RT/RW, kelurahan, kecamatan, patokan"
                                aria-invalid="{{ $errors->has('address') ? 'true' : 'false' }}"
                                @error('address') aria-describedby="address-error" @enderror
                                class="w-full px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 rounded-lg border {{ $errors->has('address') ? 'border-red-500 bg-red-50/30' : 'border-slate-300 bg-white' }} focus:border-blue-600 transition-colors"
                            >{{ old('address') }}</textarea>
                            @error('address')
                                <p id="address-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="house_number" class="block text-sm font-medium text-slate-800 mb-1.5">
                                Nomor Rumah / Unit <span class="text-xs font-normal text-slate-500">(opsional)</span>
                            </label>
                            <input
                                type="text"
                                id="house_number"
                                name="house_number"
                                value="{{ old('house_number') }}"
                                placeholder="Contoh: 12A / Blok C3"
                                class="w-full h-11 px-3.5 text-sm text-slate-900 placeholder:text-slate-400 rounded-lg border border-slate-300 bg-white focus:border-blue-600 transition-colors"
                            >
                        </div>

                        <div>
                            <label for="city" class="block text-sm font-medium text-slate-800 mb-1.5">
                                Kota / Kabupaten <span class="text-red-600" aria-hidden="true">*</span>
                            </label>
                            <input
                                type="text"
                                id="city"
                                name="city"
                                value="{{ old('city') }}"
                                required
                                autocomplete="address-level2"
                                placeholder="Contoh: Semarang"
                                aria-invalid="{{ $errors->has('city') ? 'true' : 'false' }}"
                                @error('city') aria-describedby="city-error" @enderror
                                class="w-full h-11 px-3.5 text-sm text-slate-900 placeholder:text-slate-400 rounded-lg border {{ $errors->has('city') ? 'border-red-500 bg-red-50/30' : 'border-slate-300 bg-white' }} focus:border-blue-600 transition-colors"
                            >
                            @error('city')
                                <p id="city-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </fieldset>

                <!-- Fieldset 3: Quantity -->
                <fieldset class="bg-white rounded-xl border border-slate-200 p-5 sm:p-7">
                    <legend class="font-display text-base font-bold text-slate-900 float-left w-full pb-3 mb-4 border-b border-slate-200">
                        3. Jumlah Pembelian
                    </legend>
                    <div class="clear-both flex flex-wrap items-center justify-between gap-4">
                        <div class="inline-flex items-center rounded-lg border border-slate-300 bg-white overflow-hidden">
                            <button
                                type="button"
                                id="qty-minus"
                                aria-label="Kurangi jumlah pembelian"
                                class="w-11 h-11 flex items-center justify-center text-slate-700 hover:bg-slate-100 font-semibold transition-colors"
                            >&minus;</button>
                            <input
                                type="number"
                                id="quantity"
                                name="quantity"
                                value="{{ $currentQty }}"
                                min="1"
                                max="{{ $product->stock }}"
                                inputmode="numeric"
                                required
                                aria-label="Jumlah unit"
                                class="no-spin w-16 h-11 text-center font-mono text-sm font-semibold text-slate-900 border-x border-slate-200"
                            >
                            <button
                                type="button"
                                id="qty-plus"
                                aria-label="Tambah jumlah pembelian"
                                class="w-11 h-11 flex items-center justify-center text-slate-700 hover:bg-slate-100 font-semibold transition-colors"
                            >+</button>
                        </div>
                        <p class="text-xs text-slate-600 tabular-nums">
                            Stok tersedia saat ini: <strong class="text-slate-900">{{ $product->stock }} unit</strong>
                        </p>
                    </div>
                    @error('quantity')
                        <p class="mt-2 text-xs font-medium text-red-700">{{ $message }}</p>
                    @enderror
                </fieldset>
            </div>

            <!-- Right Column: Sticky Order Summary -->
            <aside class="lg:col-span-5 bg-white rounded-xl border border-slate-200 p-5 sm:p-7 lg:sticky lg:top-24">
                <h2 class="font-display text-base font-bold text-slate-900 pb-3 border-b border-slate-200">Ringkasan Pesanan</h2>

                <div class="flex items-start gap-4 py-4 border-b border-slate-100">
                    <div class="w-20 h-20 rounded-lg product-stage border border-slate-200 p-2 flex items-center justify-center shrink-0">
                        <img
                            src="{{ $product->image_url }}"
                            alt="{{ $product->product_name }}"
                            class="max-h-full max-w-full object-contain"
                            onerror="this.onerror=null;this.src='{{ asset('images/products/placeholder.svg') }}';"
                        >
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-blue-700">{{ $product->category ?: 'Perangkat' }}</p>
                        <h3 class="text-sm font-semibold text-slate-900 leading-snug mt-0.5 break-words">{{ $product->product_name }}</h3>
                        <p class="font-mono text-xs text-slate-600 mt-1 tabular-nums">{{ $product->formatted_price }} / unit</p>
                    </div>
                </div>

                <dl class="py-4 space-y-2.5 text-sm border-b border-slate-200">
                    <div class="flex justify-between gap-4 text-slate-600">
                        <dt>Harga satuan</dt>
                        <dd class="font-mono font-medium text-slate-900 tabular-nums">{{ $product->formatted_price }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 text-slate-600">
                        <dt>Jumlah</dt>
                        <dd class="font-mono font-medium text-slate-900 tabular-nums"><span id="summary-qty">{{ $currentQty }}</span> unit</dd>
                    </div>
                    <div class="flex justify-between gap-4 text-slate-600">
                        <dt>Ongkos kirim</dt>
                        <dd class="text-slate-700 text-right">Dikonfirmasi via WhatsApp</dd>
                    </div>
                </dl>

                <div class="py-4 flex items-baseline justify-between gap-4">
                    <span class="text-sm font-semibold text-slate-900">Total Barang</span>
                    <span id="summary-total" class="font-mono text-2xl font-bold text-blue-600 tabular-nums">
                        Rp {{ number_format($product->price * $currentQty, 0, ',', '.') }}
                    </span>
                </div>

                <button
                    type="submit"
                    id="checkout-submit-btn"
                    class="w-full min-h-[48px] mt-1 inline-flex items-center justify-center gap-2.5 px-5 py-3 bg-blue-600 hover:bg-blue-700 disabled:bg-blue-400 text-white text-sm font-semibold rounded-lg transition-colors"
                >
                    <svg id="checkout-submit-icon" class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.49 0 .14 5.35.14 11.92c0 2.1.55 4.15 1.59 5.96L0 24l6.29-1.65a11.88 11.88 0 005.77 1.47h.01c6.57 0 11.92-5.35 11.92-11.92 0-3.18-1.24-6.17-3.47-8.42zm-8.46 18.33h-.01a9.89 9.89 0 01-5.04-1.38l-.36-.21-3.73.98 1-3.64-.24-.37a9.87 9.87 0 01-1.52-5.27c0-5.46 4.44-9.9 9.91-9.9 2.65 0 5.13 1.03 7 2.9a9.84 9.84 0 012.9 7c0 5.46-4.44 9.89-9.91 9.89zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/>
                    </svg>
                    <svg id="checkout-spinner" class="w-5 h-5 animate-spin hidden shrink-0" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span id="checkout-submit-label">Pesan &amp; Konfirmasi via WhatsApp</span>
                </button>

                <p class="text-xs text-slate-600 mt-3 leading-relaxed">
                    Setelah tombol ditekan, kode pesanan langsung dibuat dan Anda diarahkan ke halaman bukti pesanan beserta tautan WhatsApp Admin.
                </p>
            </aside>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const unitPrice = {{ (int) $product->price }};
        const maxStock = {{ (int) $product->stock }};
        const qtyInput = document.getElementById('quantity');
        const qtyMinus = document.getElementById('qty-minus');
        const qtyPlus = document.getElementById('qty-plus');
        const summaryQty = document.getElementById('summary-qty');
        const summaryTotal = document.getElementById('summary-total');
        const form = document.getElementById('checkout-form');
        const submitBtn = document.getElementById('checkout-submit-btn');
        const submitIcon = document.getElementById('checkout-submit-icon');
        const submitSpinner = document.getElementById('checkout-spinner');
        const submitLabel = document.getElementById('checkout-submit-label');

        function formatRupiah(amount) {
            return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function updateTotal(normalizeInput) {
            let val = parseInt(qtyInput.value, 10);
            if (isNaN(val) || val < 1) val = 1;
            if (val > maxStock) val = maxStock;
            if (normalizeInput) qtyInput.value = val;
            summaryQty.textContent = val;
            summaryTotal.textContent = formatRupiah(unitPrice * val);
            qtyMinus.disabled = val <= 1;
            qtyPlus.disabled = val >= maxStock;
            qtyMinus.classList.toggle('opacity-40', val <= 1);
            qtyPlus.classList.toggle('opacity-40', val >= maxStock);
        }

        qtyMinus.addEventListener('click', function () {
            qtyInput.value = Math.max(1, (parseInt(qtyInput.value, 10) || 1) - 1);
            updateTotal(true);
        });

        qtyPlus.addEventListener('click', function () {
            qtyInput.value = Math.min(maxStock, (parseInt(qtyInput.value, 10) || 1) + 1);
            updateTotal(true);
        });

        qtyInput.addEventListener('input', function () {
            updateTotal(false);
        });

        qtyInput.addEventListener('change', function () {
            updateTotal(true);
        });

        form.addEventListener('submit', function () {
            updateTotal(true);
            submitBtn.disabled = true;
            submitIcon.classList.add('hidden');
            submitSpinner.classList.remove('hidden');
            submitLabel.textContent = 'Memproses pesanan...';
        });

        updateTotal(true);
    })();
</script>
@endpush
