@extends('layouts.app')

@section('title', 'Daftar Akun — TechStore')

@section('content')
    <div class="max-w-xl mx-auto px-4 sm:px-6 pt-8 sm:pt-12 pb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8">
            <div class="mb-6">
                <p class="font-mono text-xs uppercase tracking-widest text-blue-600 font-semibold">Registrasi Pelanggan</p>
                <h1 class="font-display text-2xl font-bold text-slate-900 mt-1">Buat Akun TechStore</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Data akun akan disimpan melalui REST API Server untuk memudahkan checkout dan pelacakan pesanan.
                </p>
            </div>

            @if($errors->any())
                <div role="alert" class="mb-5 p-3.5 rounded-lg bg-red-50 border border-red-200 border-l-4 border-l-red-600 text-red-900 text-xs">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('auth.register.submit') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="name" class="block text-sm font-medium text-slate-800 mb-1.5">Nama Lengkap <span class="text-red-600">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap Anda" class="w-full h-11 px-3.5 text-sm bg-white border border-slate-300 rounded-lg focus:border-blue-600">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-800 mb-1.5">Alamat Email <span class="text-red-600">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="w-full h-11 px-3.5 text-sm bg-white border border-slate-300 rounded-lg focus:border-blue-600">
                    </div>

                    <div>
                        <label for="phone_number" class="block text-sm font-medium text-slate-800 mb-1.5">Nomor WhatsApp</label>
                        <input type="tel" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" placeholder="08xxxxxxxxxx" class="w-full h-11 px-3.5 text-sm bg-white border border-slate-300 rounded-lg focus:border-blue-600">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-800 mb-1.5">Password <span class="text-red-600">*</span></label>
                        <input type="password" id="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full h-11 px-3.5 text-sm bg-white border border-slate-300 rounded-lg focus:border-blue-600">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-800 mb-1.5">Konfirmasi Password <span class="text-red-600">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6" placeholder="Ulangi password" class="w-full h-11 px-3.5 text-sm bg-white border border-slate-300 rounded-lg focus:border-blue-600">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="address" class="block text-sm font-medium text-slate-800 mb-1.5">Alamat Pengiriman</label>
                        <textarea id="address" name="address" rows="2" placeholder="Nama jalan, kelurahan, kecamatan" class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-lg focus:border-blue-600">{{ old('address') }}</textarea>
                    </div>

                    <div>
                        <label for="house_number" class="block text-sm font-medium text-slate-800 mb-1.5">No. Rumah / Unit</label>
                        <input type="text" id="house_number" name="house_number" value="{{ old('house_number') }}" placeholder="Contoh: 12A" class="w-full h-11 px-3.5 text-sm bg-white border border-slate-300 rounded-lg focus:border-blue-600">
                    </div>

                    <div>
                        <label for="city" class="block text-sm font-medium text-slate-800 mb-1.5">Kota / Kabupaten</label>
                        <input type="text" id="city" name="city" value="{{ old('city') }}" placeholder="Contoh: Semarang" class="w-full h-11 px-3.5 text-sm bg-white border border-slate-300 rounded-lg focus:border-blue-600">
                    </div>
                </div>

                <button
                    type="submit"
                    class="w-full h-11 mt-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors"
                >
                    Daftar &amp; Masuk
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-slate-600">
                Sudah memiliki akun?
                <a href="{{ route('auth.login') }}" class="font-semibold text-blue-600 hover:text-blue-700">Masuk di sini</a>
            </p>
        </div>
    </div>
@endsection
