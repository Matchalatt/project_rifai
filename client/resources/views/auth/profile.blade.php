@extends('layouts.app')

@section('title', 'Profil Saya — TechStore')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-10">
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-5 sm:px-8 bg-slate-900 text-white flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="font-mono text-xs uppercase tracking-widest text-blue-400">Akun Terautentikasi</p>
                    <h1 class="font-display text-2xl font-bold mt-1">{{ $profile->name ?? '-' }}</h1>
                    <p class="text-xs text-slate-300 mt-0.5">{{ $profile->email ?? '-' }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-md font-mono text-xs font-bold {{ ($profile->roles ?? 'USER') === 'ADMIN' ? 'bg-blue-600 text-white' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30' }}">
                        ROLE: {{ $profile->roles ?? 'USER' }}
                    </span>
                    @if(($profile->roles ?? 'USER') === 'ADMIN')
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg bg-white text-slate-900 text-xs font-semibold hover:bg-slate-100 transition-colors">
                            Buka Panel Admin &rarr;
                        </a>
                    @endif
                </div>
            </div>

            <form action="{{ route('auth.profile.update') }}" method="POST" class="p-6 sm:p-8 space-y-5">
                @csrf
                @method('PUT')

                @if($errors->any())
                    <div role="alert" class="p-3.5 rounded-lg bg-red-50 border border-red-200 border-l-4 border-l-red-600 text-red-900 text-xs">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="name" class="block text-sm font-medium text-slate-800 mb-1.5">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $profile->name ?? '') }}" required class="w-full h-11 px-3.5 text-sm border border-slate-300 rounded-lg focus:border-blue-600">
                    </div>

                    <div>
                        <label for="phone_number" class="block text-sm font-medium text-slate-800 mb-1.5">Nomor WhatsApp</label>
                        <input type="tel" id="phone_number" name="phone_number" value="{{ old('phone_number', $profile->phone_number ?? '') }}" class="w-full h-11 px-3.5 text-sm border border-slate-300 rounded-lg focus:border-blue-600">
                    </div>

                    <div>
                        <label for="city" class="block text-sm font-medium text-slate-800 mb-1.5">Kota / Kabupaten</label>
                        <input type="text" id="city" name="city" value="{{ old('city', $profile->city ?? '') }}" class="w-full h-11 px-3.5 text-sm border border-slate-300 rounded-lg focus:border-blue-600">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="address" class="block text-sm font-medium text-slate-800 mb-1.5">Alamat Lengkap</label>
                        <textarea id="address" name="address" rows="3" class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg focus:border-blue-600">{{ old('address', $profile->address ?? '') }}</textarea>
                    </div>

                    <div>
                        <label for="house_number" class="block text-sm font-medium text-slate-800 mb-1.5">Nomor Rumah / Unit</label>
                        <input type="text" id="house_number" name="house_number" value="{{ old('house_number', $profile->house_number ?? '') }}" class="w-full h-11 px-3.5 text-sm border border-slate-300 rounded-lg focus:border-blue-600">
                    </div>

                    <div></div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-800 mb-1.5">Password Baru <span class="text-xs font-normal text-slate-500">(opsional)</span></label>
                        <input type="password" id="password" name="password" minlength="6" placeholder="Kosongkan jika tidak diganti" class="w-full h-11 px-3.5 text-sm border border-slate-300 rounded-lg focus:border-blue-600">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-800 mb-1.5">Konfirmasi Password Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" minlength="6" class="w-full h-11 px-3.5 text-sm border border-slate-300 rounded-lg focus:border-blue-600">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3">
                    <a href="{{ route('store.track') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                        Lihat Riwayat Pesanan Saya &rarr;
                    </a>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
