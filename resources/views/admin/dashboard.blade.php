@extends('layouts.admin')

@section('title', 'Dashboard Admin — TechStore')
@section('page_title', 'Dashboard Ringkas')
@section('page_subtitle', 'Ringkasan pendapatan, pesanan yang perlu diproses, dan kondisi stok.')

@section('header_actions')
    <a
        href="{{ route('admin.products') }}"
        class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition-colors"
    >
        <span>Kelola Produk</span>
    </a>
@endsection

@section('content')
    @php
        $badgeClasses = [
            'PENDING' => 'bg-amber-50 text-amber-800 border-amber-200',
            'PAID' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'SHIPPED' => 'bg-blue-50 text-blue-800 border-blue-200',
            'CANCELLED' => 'bg-red-50 text-red-800 border-red-200',
        ];
    @endphp

    <!-- Asymmetric Operational Summary (Clear Primary -> Actionable -> Context Hierarchy) -->
    <section aria-label="Ringkasan operasional" class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-7">
        <!-- Primary Focus: Revenue -->
        <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 p-6 flex flex-col justify-between">
            <div>
                <p class="font-mono text-xs font-semibold uppercase tracking-wider text-slate-600">Total Pendapatan</p>
                <p class="font-mono text-3xl sm:text-[34px] font-bold text-emerald-700 mt-2 tabular-nums leading-none">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </p>
            </div>
            <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                <span class="tabular-nums">{{ $paidOrdersCount }} dibayar &middot; {{ $shippedOrdersCount }} dikirim</span>
                <span class="font-mono text-slate-500">PAID + SHIPPED</span>
            </div>
        </div>

        <!-- Actionable Focus: Pending Orders -->
        <div class="lg:col-span-4 rounded-xl border p-6 flex flex-col justify-between {{ $pendingOrdersCount > 0 ? 'bg-amber-50/70 border-amber-300' : 'bg-white border-slate-200' }}">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <p class="font-mono text-xs font-semibold uppercase tracking-wider {{ $pendingOrdersCount > 0 ? 'text-amber-900' : 'text-slate-600' }}">
                        Perlu Konfirmasi
                    </p>
                    <span class="font-mono text-xs text-slate-600 tabular-nums">{{ $totalOrders }} total order</span>
                </div>
                <p class="font-mono text-3xl font-bold mt-2 tabular-nums leading-none {{ $pendingOrdersCount > 0 ? 'text-amber-800' : 'text-slate-900' }}">
                    {{ $pendingOrdersCount }}
                    <span class="font-sans text-sm font-medium text-slate-600">pesanan PENDING</span>
                </p>
            </div>
            <div class="mt-5 pt-4 border-t {{ $pendingOrdersCount > 0 ? 'border-amber-200' : 'border-slate-100' }}">
                <a
                    href="{{ route('admin.orders', $pendingOrdersCount > 0 ? ['status' => 'PENDING'] : []) }}"
                    class="inline-flex items-center gap-1 text-xs font-semibold {{ $pendingOrdersCount > 0 ? 'text-amber-900 hover:text-amber-950' : 'text-blue-600 hover:text-blue-700' }}"
                >
                    <span>{{ $pendingOrdersCount > 0 ? 'Tindak lanjuti pesanan pending' : 'Lihat semua pesanan' }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>

        <!-- Secondary Context: Catalog Stock Snapshot -->
        <div class="lg:col-span-3 bg-white rounded-xl border border-slate-200 p-6 flex flex-col justify-between">
            <div>
                <p class="font-mono text-xs font-semibold uppercase tracking-wider text-slate-600">Katalog Aktif</p>
                <p class="font-mono text-3xl font-bold text-slate-900 mt-2 tabular-nums leading-none">
                    {{ $totalProducts }}
                    <span class="font-sans text-sm font-medium text-slate-600">produk</span>
                </p>
            </div>
            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                @if($outOfStockCount > 0)
                    <a href="{{ route('admin.products', ['stock' => 'out']) }}" class="font-semibold text-red-700 hover:text-red-800 tabular-nums">
                        {{ $outOfStockCount }} stok habis &rarr;
                    </a>
                @elseif($lowStockProducts->isNotEmpty())
                    <a href="{{ route('admin.products', ['stock' => 'low']) }}" class="font-semibold text-amber-800 hover:text-amber-900 tabular-nums">
                        {{ $lowStockProducts->count() }} stok menipis &rarr;
                    </a>
                @else
                    <span class="text-emerald-700 font-medium">Semua stok aman</span>
                @endif
            </div>
        </div>
    </section>

    <!-- Actionable Low Stock Strip -->
    @if($lowStockProducts->isNotEmpty())
        <section aria-label="Peringatan stok menipis" class="mb-7 bg-white border border-amber-300 border-l-4 border-l-amber-500 rounded-xl p-4 sm:p-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                <h2 class="text-sm font-bold text-slate-900">Stok perlu diisi ulang (&le; 5 unit)</h2>
                <a href="{{ route('admin.products', ['stock' => 'low']) }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                    Buka daftar stok menipis &rarr;
                </a>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach($lowStockProducts as $low)
                    <a
                        href="{{ route('admin.products', ['search' => $low->product_name]) }}"
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200 text-xs text-slate-800 transition-colors"
                    >
                        <span class="truncate max-w-[220px] font-medium">{{ $low->product_name }}</span>
                        <span class="font-mono font-bold {{ $low->stock <= 0 ? 'text-red-700' : 'text-amber-800' }} tabular-nums">
                            {{ $low->stock <= 0 ? 'Habis' : "Sisa {$low->stock}" }}
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Recent Orders -->
    <section class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-4">
            <div>
                <h2 class="font-display text-base font-bold text-slate-900">Pesanan Terbaru</h2>
                <p class="text-xs text-slate-600 mt-0.5">8 transaksi terakhir dari storefront, urut paling baru.</p>
            </div>
            <a href="{{ route('admin.orders') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 shrink-0">
                Semua Pesanan &rarr;
            </a>
        </div>

        @if($recentOrders->isEmpty())
            <div class="p-10 text-center">
                <p class="text-sm font-semibold text-slate-900">Belum ada pesanan masuk</p>
                <p class="text-xs text-slate-600 mt-1">Transaksi yang dibuat pelanggan melalui storefront akan langsung muncul di sini.</p>
                <a href="{{ route('store.index') }}" class="mt-4 inline-flex items-center px-3.5 py-2 text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors">
                    Buka Storefront
                </a>
            </div>
        @else
            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 font-mono text-[11px] font-semibold text-slate-600 uppercase tracking-wider">
                            <th class="px-5 py-3">Order ID</th>
                            <th class="px-5 py-3">Pemesan</th>
                            <th class="px-5 py-3">Produk</th>
                            <th class="px-5 py-3 text-center">Qty</th>
                            <th class="px-5 py-3 text-right">Total</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Ubah Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($recentOrders as $order)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="font-mono font-semibold text-slate-900">{{ $order->order_code }}</span>
                                    <span class="block text-[11px] text-slate-600 mt-0.5 tabular-nums">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-slate-900">{{ $order->user->name ?? '-' }}</p>
                                    <p class="text-xs text-slate-600">{{ $order->user->phone_number ?? '-' }} &middot; {{ $order->user->city ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-3.5 max-w-[260px]">
                                    <p class="font-medium text-slate-800 truncate" title="{{ $order->product->product_name ?? 'Produk Dihapus' }}">
                                        {{ $order->product->product_name ?? 'Produk Dihapus' }}
                                    </p>
                                </td>
                                <td class="px-5 py-3.5 text-center font-mono font-semibold text-slate-800 tabular-nums">{{ $order->quantity }}</td>
                                <td class="px-5 py-3.5 text-right font-mono font-semibold text-slate-900 whitespace-nowrap tabular-nums">{{ $order->formatted_total }}</td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-md font-mono text-[11px] font-semibold border {{ $badgeClasses[$order->status] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <label for="dash-status-{{ $order->id }}" class="sr-only">Ubah status {{ $order->order_code }}</label>
                                        <select
                                            id="dash-status-{{ $order->id }}"
                                            name="status"
                                            onchange="this.form.submit()"
                                            class="h-9 text-xs font-medium rounded-lg border border-slate-300 bg-white px-2.5 text-slate-800 focus:border-blue-600 cursor-pointer"
                                        >
                                            @foreach(\App\Models\Order::STATUSES as $st)
                                                <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile Stacked Cards -->
            <div class="md:hidden divide-y divide-slate-200">
                @foreach($recentOrders as $order)
                    <div class="p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="font-mono text-sm font-bold text-slate-900">{{ $order->order_code }}</p>
                                <p class="text-xs text-slate-600">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-md font-mono text-[11px] font-semibold border {{ $badgeClasses[$order->status] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ $order->status }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-700 space-y-0.5">
                            <p class="font-semibold text-slate-900">{{ $order->user->name ?? '-' }} ({{ $order->user->city ?? '-' }})</p>
                            <p class="break-words">{{ $order->product->product_name ?? 'Produk Dihapus' }} &times; {{ $order->quantity }}</p>
                            <p class="font-mono font-bold text-slate-900 pt-1">{{ $order->formatted_total }}</p>
                        </div>
                        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <label for="m-dash-status-{{ $order->id }}" class="sr-only">Status pesanan</label>
                            <select
                                id="m-dash-status-{{ $order->id }}"
                                name="status"
                                onchange="this.form.submit()"
                                class="flex-1 h-10 text-xs font-medium rounded-lg border border-slate-300 bg-white px-3 text-slate-800"
                            >
                                @foreach(\App\Models\Order::STATUSES as $st)
                                    <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>Ubah ke: {{ $st }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
