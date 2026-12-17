@extends('layouts.admin')

@section('title', 'Manajemen Pengguna — Admin TechStore')
@section('page_title', 'Manajemen Pengguna')
@section('page_subtitle', 'Kelola akun Pelanggan dan Admin (CRUD penuh melalui REST API /api/v1/users).')

@section('header_actions')
    <button
        type="button"
        onclick="openCreateUserModal(this)"
        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 min-h-[38px] bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-semibold rounded-lg transition-colors"
    >
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        <span>Tambah Pengguna</span>
    </button>
@endsection

@section('content')
    <!-- Filter & Search Bar -->
    <form action="{{ route('admin.users') }}" method="GET" class="bg-white border border-slate-200 rounded-xl p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            <div class="md:col-span-6">
                <label for="user-search" class="sr-only">Cari pengguna</label>
                <input
                    id="user-search"
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama, email, nomor WA, atau kota..."
                    class="w-full h-10 px-3.5 text-sm text-slate-900 placeholder:text-slate-500 bg-slate-50 border border-slate-300 rounded-lg focus:bg-white focus:border-blue-600"
                >
            </div>

            <div class="md:col-span-3">
                <label for="user-role" class="sr-only">Filter role</label>
                <select
                    id="user-role"
                    name="role"
                    onchange="this.form.submit()"
                    class="w-full h-10 px-3 text-sm text-slate-800 bg-white border border-slate-300 rounded-lg focus:border-blue-600"
                >
                    <option value="">Semua Role</option>
                    <option value="ADMIN" {{ $roleFilter === 'ADMIN' ? 'selected' : '' }}>ADMIN</option>
                    <option value="USER" {{ $roleFilter === 'USER' ? 'selected' : '' }}>USER</option>
                </select>
            </div>

            <div class="md:col-span-3 flex items-center gap-2">
                <button type="submit" class="flex-1 h-10 px-4 text-xs font-semibold text-white bg-slate-900 hover:bg-slate-800 rounded-lg transition-colors">
                    Terapkan
                </button>
                @if($search !== '' || $roleFilter !== '')
                    <a href="{{ route('admin.users') }}" class="h-10 px-3 inline-flex items-center justify-center text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg">
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- Users Table -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        @if($users->isEmpty())
            <div class="p-12 text-center">
                <p class="font-display text-base font-bold text-slate-900">Tidak ada pengguna ditemukan</p>
                <p class="text-sm text-slate-600 mt-1">Coba ubah filter atau tambahkan pengguna baru.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 font-mono text-[11px] font-semibold text-slate-600 uppercase tracking-wider">
                            <th class="px-5 py-3.5">Pengguna</th>
                            <th class="px-5 py-3.5">Kontak &amp; Alamat</th>
                            <th class="px-5 py-3.5 text-center">Role</th>
                            <th class="px-5 py-3.5 text-center">Total Order</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($users as $u)
                            @php
                                $editPayload = [
                                    'id' => $u->id,
                                    'name' => $u->name,
                                    'email' => $u->email,
                                    'phone_number' => $u->phone_number,
                                    'address' => $u->address,
                                    'house_number' => $u->house_number,
                                    'city' => $u->city,
                                    'roles' => $u->roles,
                                ];
                                $isSelf = (int) ($authUser['id'] ?? 0) === $u->id;
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-slate-900">
                                        {{ $u->name }}
                                        @if($isSelf)
                                            <span class="ml-1 px-1.5 py-0.5 rounded text-[10px] font-mono bg-blue-50 text-blue-700 border border-blue-200">Anda</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-slate-600">{{ $u->email }}</p>
                                </td>
                                <td class="px-5 py-3.5 max-w-xs">
                                    <p class="font-mono text-xs text-slate-800">{{ $u->phone_number ?: '-' }}</p>
                                    <p class="text-xs text-slate-600 truncate">{{ $u->full_address ?: '-' }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md font-mono text-[11px] font-semibold border {{ $u->roles === 'ADMIN' ? 'bg-blue-50 text-blue-800 border-blue-200' : 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                        {{ $u->roles }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-center font-mono text-xs font-semibold text-slate-700 tabular-nums">
                                    {{ $u->orders_count }}
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <button
                                            type="button"
                                            onclick='openEditUserModal(@json($editPayload), this)'
                                            class="px-3 py-1.5 min-h-[34px] text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg transition-colors"
                                        >
                                            Edit
                                        </button>
                                        @if(!$isSelf)
                                            <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus akun {{ addslashes($u->name) }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="px-3 py-1.5 min-h-[34px] text-xs font-semibold text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 rounded-lg transition-colors"
                                                >
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Create / Edit User Modal -->
    <div id="user-modal" role="dialog" aria-modal="true" aria-labelledby="user-modal-title" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/65 p-4 overflow-y-auto">
        <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-xl my-8 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 id="user-modal-title" class="font-display text-lg font-bold text-slate-900">Tambah Pengguna Baru</h2>
                <button type="button" onclick="closeUserModal()" class="w-9 h-9 flex items-center justify-center text-slate-600 hover:bg-slate-100 rounded-lg">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="user-form" action="{{ route('admin.users.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="_method" id="user-form-method" value="POST">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="u-name" class="block text-sm font-medium text-slate-800 mb-1">Nama Lengkap <span class="text-red-600">*</span></label>
                        <input type="text" id="u-name" name="name" required class="w-full h-10 px-3.5 text-sm rounded-lg border border-slate-300 focus:border-blue-600">
                    </div>

                    <div>
                        <label for="u-email" class="block text-sm font-medium text-slate-800 mb-1">Email <span class="text-red-600">*</span></label>
                        <input type="email" id="u-email" name="email" required class="w-full h-10 px-3.5 text-sm rounded-lg border border-slate-300 focus:border-blue-600">
                    </div>

                    <div>
                        <label for="u-roles" class="block text-sm font-medium text-slate-800 mb-1">Role <span class="text-red-600">*</span></label>
                        <select id="u-roles" name="roles" required class="w-full h-10 px-3 text-sm rounded-lg border border-slate-300 focus:border-blue-600 bg-white">
                            <option value="USER">USER (Pelanggan)</option>
                            <option value="ADMIN">ADMIN (Pengelola)</option>
                        </select>
                    </div>

                    <div>
                        <label for="u-password" class="block text-sm font-medium text-slate-800 mb-1">Password <span id="u-password-hint" class="text-xs text-slate-500">(wajib min. 6)</span></label>
                        <input type="password" id="u-password" name="password" minlength="6" class="w-full h-10 px-3.5 text-sm rounded-lg border border-slate-300 focus:border-blue-600">
                    </div>

                    <div>
                        <label for="u-phone" class="block text-sm font-medium text-slate-800 mb-1">No. WhatsApp</label>
                        <input type="tel" id="u-phone" name="phone_number" class="w-full h-10 px-3.5 text-sm rounded-lg border border-slate-300 focus:border-blue-600">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="u-address" class="block text-sm font-medium text-slate-800 mb-1">Alamat</label>
                        <input type="text" id="u-address" name="address" class="w-full h-10 px-3.5 text-sm rounded-lg border border-slate-300 focus:border-blue-600">
                    </div>

                    <div>
                        <label for="u-house" class="block text-sm font-medium text-slate-800 mb-1">No. Rumah</label>
                        <input type="text" id="u-house" name="house_number" class="w-full h-10 px-3.5 text-sm rounded-lg border border-slate-300 focus:border-blue-600">
                    </div>

                    <div>
                        <label for="u-city" class="block text-sm font-medium text-slate-800 mb-1">Kota</label>
                        <input type="text" id="u-city" name="city" class="w-full h-10 px-3.5 text-sm rounded-lg border border-slate-300 focus:border-blue-600">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-2.5">
                    <button type="button" onclick="closeUserModal()" class="px-4 py-2 text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg">Batal</button>
                    <button type="submit" id="user-modal-submit" class="px-5 py-2 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const userModal = document.getElementById('user-modal');
    const userForm = document.getElementById('user-form');
    const userMethod = document.getElementById('user-form-method');
    const userTitle = document.getElementById('user-modal-title');
    const userPass = document.getElementById('u-password');
    const userPassHint = document.getElementById('u-password-hint');
    const storeUserAction = "{{ route('admin.users.store') }}";
    const baseUsersUrl = "{{ url('/admin/users') }}";

    function openCreateUserModal() {
        userForm.action = storeUserAction;
        userMethod.value = 'POST';
        userTitle.textContent = 'Tambah Pengguna Baru';
        userPass.required = true;
        userPassHint.textContent = '(wajib min. 6)';

        document.getElementById('u-name').value = '';
        document.getElementById('u-email').value = '';
        document.getElementById('u-roles').value = 'USER';
        userPass.value = '';
        document.getElementById('u-phone').value = '';
        document.getElementById('u-address').value = '';
        document.getElementById('u-house').value = '';
        document.getElementById('u-city').value = '';

        userModal.classList.remove('hidden');
        userModal.classList.add('flex');
    }

    function openEditUserModal(u) {
        userForm.action = baseUsersUrl + '/' + u.id;
        userMethod.value = 'PUT';
        userTitle.textContent = 'Edit Pengguna #' + u.id;
        userPass.required = false;
        userPassHint.textContent = '(kosongkan jika tidak diganti)';

        document.getElementById('u-name').value = u.name || '';
        document.getElementById('u-email').value = u.email || '';
        document.getElementById('u-roles').value = u.roles || 'USER';
        userPass.value = '';
        document.getElementById('u-phone').value = u.phone_number || '';
        document.getElementById('u-address').value = u.address || '';
        document.getElementById('u-house').value = u.house_number || '';
        document.getElementById('u-city').value = u.city || '';

        userModal.classList.remove('hidden');
        userModal.classList.add('flex');
    }

    function closeUserModal() {
        userModal.classList.add('hidden');
        userModal.classList.remove('flex');
    }

    userModal.addEventListener('click', function (e) {
        if (e.target === userModal) closeUserModal();
    });
</script>
@endpush
