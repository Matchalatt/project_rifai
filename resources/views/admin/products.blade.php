@extends('layouts.admin')

@section('title', 'Manajemen Produk — Admin TechStore')
@section('page_title', 'Manajemen Produk')
@section('page_subtitle', 'Tambah, perbarui stok & harga, atau arsipkan produk di katalog storefront.')

@section('header_actions')
    <button
        type="button"
        id="open-create-product-btn"
        onclick="openCreateModal(this)"
        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 min-h-[38px] bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-semibold rounded-lg transition-colors"
    >
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        <span>Tambah Produk</span>
    </button>
@endsection

@section('content')
    @php
        $isFiltered = $search !== '' || $selectedCategory !== '' || $stockFilter !== '';
    @endphp

    <!-- Filter & Search Toolbar -->
    <form action="{{ route('admin.products') }}" method="GET" class="bg-white border border-slate-200 rounded-xl p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            <div class="md:col-span-5">
                <label for="prod-search" class="sr-only">Cari nama produk</label>
                <input
                    id="prod-search"
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama produk, merek, atau deskripsi..."
                    class="w-full h-10 px-3.5 text-sm text-slate-900 placeholder:text-slate-500 bg-slate-50 border border-slate-300 rounded-lg focus:bg-white focus:border-blue-600"
                >
            </div>

            <div class="md:col-span-3">
                <label for="prod-category" class="sr-only">Filter kategori</label>
                <select
                    id="prod-category"
                    name="category"
                    onchange="this.form.submit()"
                    class="w-full h-10 px-3 text-sm text-slate-800 bg-white border border-slate-300 rounded-lg focus:border-blue-600"
                >
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ $selectedCategory === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="prod-stock" class="sr-only">Filter status stok</label>
                <select
                    id="prod-stock"
                    name="stock"
                    onchange="this.form.submit()"
                    class="w-full h-10 px-3 text-sm text-slate-800 bg-white border border-slate-300 rounded-lg focus:border-blue-600"
                >
                    <option value="">Semua Stok</option>
                    <option value="ready" {{ $stockFilter === 'ready' ? 'selected' : '' }}>Tersedia (&gt; 0)</option>
                    <option value="low" {{ $stockFilter === 'low' ? 'selected' : '' }}>Menipis (&le; 5)</option>
                    <option value="out" {{ $stockFilter === 'out' ? 'selected' : '' }}>Habis (0)</option>
                </select>
            </div>

            <div class="md:col-span-2 flex items-center gap-2">
                <button type="submit" class="flex-1 h-10 px-4 text-xs font-semibold text-white bg-slate-900 hover:bg-slate-800 rounded-lg transition-colors">
                    Terapkan
                </button>
                @if($isFiltered)
                    <a
                        href="{{ route('admin.products') }}"
                        class="h-10 px-3 inline-flex items-center justify-center text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors"
                        title="Reset filter"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- Results Count -->
    <div class="flex items-center justify-between text-xs text-slate-600 mb-3 px-1">
        <p>
            Menampilkan <strong class="text-slate-900 tabular-nums">{{ $products->count() }}</strong> dari <span class="tabular-nums">{{ $totalProductsCount }}</span> produk
        </p>
    </div>

    <!-- Products Table / Empty States -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        @if($products->isEmpty())
            <div class="p-12 text-center">
                @if($totalProductsCount === 0)
                    <p class="font-display text-base font-bold text-slate-900">Katalog masih kosong</p>
                    <p class="text-sm text-slate-600 mt-1">Tambahkan produk pertama agar tampil di halaman storefront pelanggan.</p>
                    <button
                        type="button"
                        onclick="openCreateModal(this)"
                        class="mt-4 inline-flex items-center gap-1.5 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition-colors"
                    >
                        Tambah Produk Pertama
                    </button>
                @else
                    <p class="font-display text-base font-bold text-slate-900">Tidak ada produk sesuai filter</p>
                    <p class="text-sm text-slate-600 mt-1">Ubah kata kunci pencarian atau hapus filter kategori dan stok.</p>
                    <a href="{{ route('admin.products') }}" class="mt-4 inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition-colors">
                        Reset Semua Filter
                    </a>
                @endif
            </div>
        @else
            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 font-mono text-[11px] font-semibold text-slate-600 uppercase tracking-wider">
                            <th class="px-5 py-3.5">Produk</th>
                            <th class="px-5 py-3.5">Kategori</th>
                            <th class="px-5 py-3.5 text-right">Harga</th>
                            <th class="px-5 py-3.5 text-center">Stok</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($products as $product)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3.5">
                                        <div class="w-12 h-12 rounded-lg product-stage border border-slate-200 p-1 flex items-center justify-center shrink-0">
                                            <img
                                                src="{{ $product->image_url }}"
                                                alt="{{ $product->product_name }}"
                                                class="max-h-full max-w-full object-contain"
                                                onerror="this.onerror=null;this.src='{{ asset('images/products/placeholder.svg') }}';"
                                            >
                                        </div>
                                        <div class="min-w-0 max-w-md">
                                            <a
                                                href="{{ route('store.show', $product->id) }}"
                                                target="_blank"
                                                class="font-semibold text-slate-900 hover:text-blue-600 transition-colors block truncate"
                                                title="{{ $product->product_name }}"
                                            >
                                                {{ $product->product_name }}
                                            </a>
                                            <p class="text-xs text-slate-600 truncate">{{ $product->description ?: 'Tanpa deskripsi' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-800 border border-slate-200">
                                        {{ $product->category ?: 'Umum' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right font-mono font-semibold text-slate-900 whitespace-nowrap tabular-nums">
                                    {{ $product->formatted_price }}
                                </td>
                                <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                    @if($product->stock <= 0)
                                        <span class="px-2.5 py-1 rounded-md font-mono text-xs font-semibold bg-red-50 text-red-700 border border-red-200">Habis (0)</span>
                                    @elseif($product->stock <= 5)
                                        <span class="px-2.5 py-1 rounded-md font-mono text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200 tabular-nums">{{ $product->stock }} unit</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-md font-mono text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 tabular-nums">{{ $product->stock }} unit</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    @php
                                        $editPayload = [
                                            'id' => $product->id,
                                            'product_name' => $product->product_name,
                                            'category' => $product->category,
                                            'price' => $product->price,
                                            'stock' => $product->stock,
                                            'description' => $product->description,
                                            'specifications' => $product->specifications,
                                            'image_url' => $product->image_url,
                                        ];
                                    @endphp
                                    <div class="inline-flex items-center gap-2">
                                        <button
                                            type="button"
                                            onclick='openEditModal(@json($editPayload), this)'
                                            class="px-3 py-1.5 min-h-[34px] text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg transition-colors"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            type="button"
                                            onclick='openDeleteModal({{ $product->id }}, @json($product->product_name), this)'
                                            class="px-3 py-1.5 min-h-[34px] text-xs font-semibold text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 rounded-lg transition-colors"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div class="md:hidden divide-y divide-slate-200">
                @foreach($products as $product)
                    @php
                        $editPayload = [
                            'id' => $product->id,
                            'product_name' => $product->product_name,
                            'category' => $product->category,
                            'price' => $product->price,
                            'stock' => $product->stock,
                            'description' => $product->description,
                            'specifications' => $product->specifications,
                            'image_url' => $product->image_url,
                        ];
                    @endphp
                    <div class="p-4 space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="w-14 h-14 rounded-lg product-stage border border-slate-200 p-1.5 flex items-center justify-center shrink-0">
                                <img
                                    src="{{ $product->image_url }}"
                                    alt="{{ $product->product_name }}"
                                    class="max-h-full max-w-full object-contain"
                                    onerror="this.onerror=null;this.src='{{ asset('images/products/placeholder.svg') }}';"
                                >
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs text-slate-600">{{ $product->category ?: 'Umum' }}</p>
                                <p class="text-sm font-semibold text-slate-900 break-words">{{ $product->product_name }}</p>
                                <div class="mt-1 flex items-center justify-between gap-2">
                                    <span class="font-mono text-sm font-bold text-slate-900 tabular-nums">{{ $product->formatted_price }}</span>
                                    <span class="font-mono text-xs font-semibold {{ $product->stock <= 0 ? 'text-red-700' : ($product->stock <= 5 ? 'text-amber-800' : 'text-emerald-700') }}">
                                        Stok {{ $product->stock }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <button
                                type="button"
                                onclick='openEditModal(@json($editPayload), this)'
                                class="min-h-[40px] text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg"
                            >
                                Edit Produk
                            </button>
                            <button
                                type="button"
                                onclick='openDeleteModal({{ $product->id }}, @json($product->product_name), this)'
                                class="min-h-[40px] text-xs font-semibold text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 rounded-lg"
                            >
                                Hapus
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Accessible Create / Edit Product Modal -->
    <div
        id="product-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modal-title"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/65 p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-2xl my-8 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 id="modal-title" class="font-display text-lg font-bold text-slate-900">Tambah Produk Baru</h2>
                <button
                    type="button"
                    onclick="closeProductModal()"
                    aria-label="Tutup jendela formulir"
                    class="w-9 h-9 flex items-center justify-center text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-colors"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="product-form" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">

                <!-- Live Image Preview Row -->
                <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-3.5 bg-slate-50 border border-slate-200 rounded-lg">
                    <div class="w-24 h-20 rounded-lg product-stage border border-slate-200 p-2 flex items-center justify-center shrink-0">
                        <img
                            id="f-image-preview"
                            src="{{ asset('images/products/placeholder.svg') }}"
                            alt="Pratinjau foto produk"
                            class="max-h-full max-w-full object-contain"
                        >
                    </div>
                    <div class="min-w-0 flex-1">
                        <label for="f-picture" class="block text-sm font-semibold text-slate-800 mb-1">Foto Produk</label>
                        <input
                            type="file"
                            id="f-picture"
                            name="picture"
                            accept=".jpg,.jpeg,.png,.webp,.svg"
                            class="w-full text-xs text-slate-700 file:mr-3 file:py-2 file:px-3 file:rounded-md file:border file:border-blue-200 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                        >
                        <p class="text-[11px] text-slate-600 mt-1">Format JPG, PNG, atau WEBP (maks. 4 MB). Foto produk studio latar terang disarankan.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="f-product-name" class="block text-sm font-medium text-slate-800 mb-1">Nama Produk <span class="text-red-600">*</span></label>
                        <input type="text" id="f-product-name" name="product_name" required placeholder="Contoh: Keychron K2 Pro QMK/VIA Wireless Mechanical Keyboard" class="w-full h-10 px-3.5 text-sm rounded-lg border border-slate-300 focus:border-blue-600">
                    </div>

                    <div>
                        <label for="f-category" class="block text-sm font-medium text-slate-800 mb-1">Kategori</label>
                        <input type="text" id="f-category" name="category" list="category-suggestions" placeholder="Keyboard, Mouse, Charger..." class="w-full h-10 px-3.5 text-sm rounded-lg border border-slate-300 focus:border-blue-600">
                        <datalist id="category-suggestions">
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}">
                            @endforeach
                        </datalist>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="f-price" class="block text-sm font-medium text-slate-800 mb-1">Harga (Rp) <span class="text-red-600">*</span></label>
                            <input type="number" id="f-price" name="price" min="0" required class="w-full h-10 px-3 font-mono text-sm rounded-lg border border-slate-300 focus:border-blue-600">
                        </div>
                        <div>
                            <label for="f-stock" class="block text-sm font-medium text-slate-800 mb-1">Stok <span class="text-red-600">*</span></label>
                            <input type="number" id="f-stock" name="stock" min="0" required class="w-full h-10 px-3 font-mono text-sm rounded-lg border border-slate-300 focus:border-blue-600">
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="f-description" class="block text-sm font-medium text-slate-800 mb-1">Deskripsi Produk</label>
                        <textarea id="f-description" name="description" rows="3" placeholder="Jelaskan fungsi utama, material, dan keunggulan teknis produk secara ringkas." class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:border-blue-600"></textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="f-specifications" class="block text-sm font-medium text-slate-800 mb-1">Spesifikasi Teknis <span class="text-xs font-normal text-slate-500">(1 baris per poin, format Label: Nilai)</span></label>
                        <textarea id="f-specifications" name="specifications" rows="4" placeholder="Konektivitas: Bluetooth 5.1 &amp; USB-C&#10;Baterai: 4000 mAh" class="w-full px-3.5 py-2 font-mono text-xs rounded-lg border border-slate-300 focus:border-blue-600"></textarea>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-2.5">
                    <button type="button" onclick="closeProductModal()" class="px-4 py-2.5 text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">
                        Batal
                    </button>
                    <button type="submit" id="modal-submit-btn" class="px-5 py-2.5 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 disabled:bg-blue-400 rounded-lg transition-colors">
                        Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Accessible Delete Confirmation Modal -->
    <div
        id="delete-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="delete-modal-title"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/65 p-4"
    >
        <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-md p-6">
            <h2 id="delete-modal-title" class="font-display text-lg font-bold text-slate-900">Arsipkan Produk?</h2>
            <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                Produk <strong id="delete-product-name" class="text-slate-900"></strong> akan dihapus dari katalog storefront (soft delete). Riwayat pesanan sebelumnya tetap tersimpan.
            </p>
            <form id="delete-form" method="POST" class="mt-6 flex items-center justify-end gap-2.5">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2.5 text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">
                    Batal
                </button>
                <button type="submit" id="delete-confirm-btn" class="px-4 py-2.5 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors">
                    Ya, Hapus Produk
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const productModal = document.getElementById('product-modal');
    const deleteModal = document.getElementById('delete-modal');
    const productForm = document.getElementById('product-form');
    const deleteForm = document.getElementById('delete-form');
    const formMethod = document.getElementById('form-method');
    const modalTitle = document.getElementById('modal-title');
    const modalSubmitBtn = document.getElementById('modal-submit-btn');
    const previewImg = document.getElementById('f-image-preview');
    const fileInput = document.getElementById('f-picture');

    const storeAction = "{{ route('admin.products.store') }}";
    const baseProductsUrl = "{{ url('/admin/products') }}";
    const placeholderUrl = "{{ asset('images/products/placeholder.svg') }}";

    let lastFocusedEl = null;
    let currentImageUrl = placeholderUrl;

    function openCreateModal(triggerEl) {
        lastFocusedEl = triggerEl || document.activeElement;
        productForm.action = storeAction;
        formMethod.value = 'POST';
        modalTitle.textContent = 'Tambah Produk Baru';
        modalSubmitBtn.textContent = 'Simpan Produk';
        modalSubmitBtn.disabled = false;

        document.getElementById('f-product-name').value = '';
        document.getElementById('f-category').value = '';
        document.getElementById('f-price').value = '';
        document.getElementById('f-stock').value = '10';
        document.getElementById('f-description').value = '';
        document.getElementById('f-specifications').value = '';
        fileInput.value = '';
        currentImageUrl = placeholderUrl;
        previewImg.src = placeholderUrl;

        productModal.classList.remove('hidden');
        productModal.classList.add('flex');
        document.getElementById('f-product-name').focus();
    }

    function openEditModal(product, triggerEl) {
        lastFocusedEl = triggerEl || document.activeElement;
        productForm.action = baseProductsUrl + '/' + product.id;
        formMethod.value = 'PUT';
        modalTitle.textContent = 'Edit Produk #' + product.id;
        modalSubmitBtn.textContent = 'Simpan Perubahan';
        modalSubmitBtn.disabled = false;

        document.getElementById('f-product-name').value = product.product_name || '';
        document.getElementById('f-category').value = product.category || '';
        document.getElementById('f-price').value = product.price ?? 0;
        document.getElementById('f-stock').value = product.stock ?? 0;
        document.getElementById('f-description').value = product.description || '';
        document.getElementById('f-specifications').value = product.specifications || '';
        fileInput.value = '';
        currentImageUrl = product.image_url || placeholderUrl;
        previewImg.src = currentImageUrl;

        productModal.classList.remove('hidden');
        productModal.classList.add('flex');
        document.getElementById('f-product-name').focus();
    }

    function closeProductModal() {
        productModal.classList.add('hidden');
        productModal.classList.remove('flex');
        if (lastFocusedEl && typeof lastFocusedEl.focus === 'function') {
            lastFocusedEl.focus();
        }
    }

    function openDeleteModal(productId, productName, triggerEl) {
        lastFocusedEl = triggerEl || document.activeElement;
        deleteForm.action = baseProductsUrl + '/' + productId;
        document.getElementById('delete-product-name').textContent = productName;
        deleteModal.classList.remove('hidden');
        deleteModal.classList.add('flex');
        document.getElementById('delete-confirm-btn').focus();
    }

    function closeDeleteModal() {
        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');
        if (lastFocusedEl && typeof lastFocusedEl.focus === 'function') {
            lastFocusedEl.focus();
        }
    }

    fileInput.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) {
            previewImg.src = currentImageUrl;
            return;
        }
        previewImg.src = URL.createObjectURL(file);
    });

    productForm.addEventListener('submit', function () {
        modalSubmitBtn.disabled = true;
        modalSubmitBtn.textContent = 'Menyimpan...';
    });

    productModal.addEventListener('click', function (e) {
        if (e.target === productModal) closeProductModal();
    });

    deleteModal.addEventListener('click', function (e) {
        if (e.target === deleteModal) closeDeleteModal();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        if (!productModal.classList.contains('hidden')) closeProductModal();
        if (!deleteModal.classList.contains('hidden')) closeDeleteModal();
    });
</script>
@endpush
