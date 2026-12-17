@extends('layouts.admin')

@section('title', 'Manajemen Pesanan — Admin TechStore')
@section('page_title', 'Manajemen Pesanan')
@section('page_subtitle', 'Pantau transaksi masuk, ubah status pembayaran, dan buka chat konfirmasi WhatsApp.')

@section('content')
    @php
        $badgeClasses = [
            'PENDING' => 'bg-amber-50 text-amber-800 border-amber-200',
            'PAID' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'SHIPPED' => 'bg-blue-50 text-blue-800 border-blue-200',
            'CANCELLED' => 'bg-red-50 text-red-800 border-red-200',
        ];
        $statusText = [
            'PENDING' => 'Menunggu',
            'PAID' => 'Dibayar',
            'SHIPPED' => 'Dikirim',
            'CANCELLED' => 'Dibatalkan',
        ];
    @endphp

    <!-- Filter Bar: Status Tabs + Search -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
        <nav aria-label="Filter status pesanan" class="flex items-center gap-1.5 overflow-x-auto no-scrollbar pb-1 lg:pb-0">
            <a
                href="{{ route('admin.orders', array_filter(['search' => $search])) }}"
                @if($statusFilter === '') aria-current="true" @endif
                class="inline-flex items-center gap-1.5 px-3.5 py-2 min-h-[38px] rounded-lg text-xs font-semibold border whitespace-nowrap transition-colors {{ $statusFilter === '' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-400' }}"
            >
                <span>Semua</span>
                <span class="font-mono text-[11px] {{ $statusFilter === '' ? 'text-blue-100' : 'text-slate-500' }} tabular-nums">{{ $statusCounts['ALL'] }}</span>
            </a>
            @foreach($orderStatuses as $st)
                <a
                    href="{{ route('admin.orders', array_filter(['status' => $st, 'search' => $search])) }}"
                    @if($statusFilter === $st) aria-current="true" @endif
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 min-h-[38px] rounded-lg text-xs font-semibold border whitespace-nowrap transition-colors {{ $statusFilter === $st ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-400' }}"
                >
                    <span>{{ $st }}</span>
                    <span class="font-mono text-[11px] {{ $statusFilter === $st ? 'text-blue-100' : 'text-slate-500' }} tabular-nums">{{ $statusCounts[$st] }}</span>
                </a>
            @endforeach
        </nav>

        <form action="{{ route('admin.orders') }}" method="GET" class="flex items-center gap-2 w-full lg:w-auto lg:min-w-[320px]">
            @if($statusFilter)
                <input type="hidden" name="status" value="{{ $statusFilter }}">
            @endif
            <label for="order-search" class="sr-only">Cari pesanan</label>
            <input
                id="order-search"
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Cari Order ID, nama, nomor WA, produk..."
                class="flex-1 h-10 px-3.5 text-sm text-slate-900 placeholder:text-slate-500 bg-white border border-slate-300 rounded-lg focus:border-blue-600"
            >
            <button type="submit" class="h-10 px-4 text-xs font-semibold text-white bg-slate-900 hover:bg-slate-800 rounded-lg transition-colors">
                Cari
            </button>
            @if($search || $statusFilter)
                <a href="{{ route('admin.orders') }}" class="h-10 px-3 inline-flex items-center text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Orders Container -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        @if($orders->isEmpty())
            <div class="p-12 text-center">
                <p class="font-display text-base font-bold text-slate-900">Tidak ada pesanan ditemukan</p>
                <p class="text-sm text-slate-600 mt-1">
                    @if($search)
                        Tidak ada transaksi yang cocok dengan kata kunci "<strong class="text-slate-800">{{ $search }}</strong>"{{ $statusFilter ? " pada status {$statusFilter}" : '' }}.
                    @elseif($statusFilter)
                        Belum ada pesanan dengan status <strong>{{ $statusFilter }}</strong> saat ini.
                    @else
                        Pesanan baru dari storefront akan muncul otomatis di halaman ini.
                    @endif
                </p>
                @if($statusFilter || $search)
                    <a href="{{ route('admin.orders') }}" class="mt-4 inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition-colors">
                        Tampilkan Semua Pesanan
                    </a>
                @endif
            </div>
        @else
            <!-- Desktop Table -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 font-mono text-[11px] font-semibold text-slate-600 uppercase tracking-wider">
                            <th class="px-5 py-3.5">Order ID</th>
                            <th class="px-5 py-3.5">Pelanggan &amp; Alamat</th>
                            <th class="px-5 py-3.5">Produk</th>
                            <th class="px-5 py-3.5 text-center">Qty</th>
                            <th class="px-5 py-3.5 text-right">Total</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($orders as $order)
                            <tr class="hover:bg-slate-50/70 transition-colors align-top">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="font-mono font-bold text-slate-900">{{ $order->order_code }}</p>
                                    <p class="text-xs text-slate-600 mt-0.5 tabular-nums">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                                </td>

                                <td class="px-5 py-4 max-w-xs">
                                    <p class="font-semibold text-slate-900 break-words">{{ $order->user->name ?? '-' }}</p>
                                    <p class="text-xs text-slate-700 mt-0.5 break-all">
                                        <span class="font-mono">{{ $order->user->phone_number ?? '-' }}</span> &middot; {{ $order->user->email ?? '-' }}
                                    </p>
                                    <p class="text-xs text-slate-600 mt-1 leading-relaxed break-words">
                                        {{ $order->user->full_address ?: ($order->user->address ?? '-') }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 max-w-[240px]">
                                    <p class="font-medium text-slate-900 break-words">{{ $order->product->product_name ?? 'Produk Dihapus' }}</p>
                                    @if($order->product)
                                        <p class="font-mono text-xs text-slate-600 mt-0.5 tabular-nums">{{ $order->product->formatted_price }} / unit</p>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-center font-mono font-semibold text-slate-800 tabular-nums">
                                    {{ $order->quantity }}
                                </td>

                                <td class="px-5 py-4 text-right font-mono font-bold text-blue-600 whitespace-nowrap tabular-nums">
                                    {{ $order->formatted_total }}
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md font-mono text-[11px] font-semibold border {{ $badgeClasses[$order->status] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                        <span>{{ $order->status }}</span>
                                    </span>
                                    <span class="block text-[11px] text-slate-600 mt-1">{{ $statusText[$order->status] ?? '' }}</span>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="flex flex-col gap-2">
                                        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="flex items-center gap-1.5">
                                            @csrf
                                            @method('PATCH')
                                            <label for="order-status-{{ $order->id }}" class="sr-only">Status {{ $order->order_code }}</label>
                                            <select
                                                id="order-status-{{ $order->id }}"
                                                name="status"
                                                class="h-9 text-xs font-medium rounded-lg border border-slate-300 bg-white px-2.5 text-slate-800 focus:border-blue-600"
                                            >
                                                @foreach($orderStatuses as $st)
                                                    <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="h-9 px-3 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors">
                                                Simpan
                                            </button>
                                        </form>

                                        <div class="flex items-center justify-between gap-3">
                                            @if($order->payment_url)
                                                <a
                                                    href="{{ $order->payment_url }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 hover:text-emerald-800"
                                                >
                                                    <span>WhatsApp &rarr;</span>
                                                </a>
                                            @endif
                                            <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Arsipkan pesanan {{ $order->order_code }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-semibold text-red-700 hover:text-red-800">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile / Tablet Card View -->
            <div class="lg:hidden divide-y divide-slate-200">
                @foreach($orders as $order)
                    <div class="p-4 sm:p-5 space-y-3.5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-mono text-sm font-bold text-slate-900">{{ $order->order_code }}</p>
                                <p class="text-xs text-slate-600 tabular-nums">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-md font-mono text-[11px] font-semibold border {{ $badgeClasses[$order->status] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ $order->status }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs bg-slate-50 border border-slate-200 rounded-lg p-3">
                            <div>
                                <p class="font-mono text-[10px] uppercase tracking-wider text-slate-500">Pelanggan</p>
                                <p class="font-semibold text-slate-900 mt-0.5">{{ $order->user->name ?? '-' }}</p>
                                <p class="text-slate-700 break-all">{{ $order->user->phone_number ?? '-' }} &middot; {{ $order->user->email ?? '-' }}</p>
                                <p class="text-slate-600 mt-1 break-words">{{ $order->user->full_address ?: ($order->user->address ?? '-') }}</p>
                            </div>
                            <div>
                                <p class="font-mono text-[10px] uppercase tracking-wider text-slate-500">Barang</p>
                                <p class="font-semibold text-slate-900 mt-0.5 break-words">{{ $order->product->product_name ?? 'Produk Dihapus' }}</p>
                                <p class="text-slate-600 mt-0.5 tabular-nums">{{ $order->quantity }} unit</p>
                                <p class="font-mono text-sm font-bold text-blue-600 mt-1 tabular-nums">{{ $order->formatted_total }}</p>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                            <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="flex items-center gap-2 flex-1">
                                @csrf
                                @method('PATCH')
                                <label for="m-order-status-{{ $order->id }}" class="sr-only">Status pesanan</label>
                                <select
                                    id="m-order-status-{{ $order->id }}"
                                    name="status"
                                    class="flex-1 h-10 text-xs font-medium rounded-lg border border-slate-300 bg-white px-3 text-slate-800"
                                >
                                    @foreach($orderStatuses as $st)
                                        <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ $st }} ({{ $statusText[$st] ?? $st }})</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="h-10 px-4 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg">
                                    Simpan
                                </button>
                            </form>

                            @if($order->payment_url)
                                <a
                                    href="{{ $order->payment_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="h-10 inline-flex items-center justify-center px-3.5 text-xs font-semibold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-lg"
                                >
                                    Buka WhatsApp &rarr;
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
