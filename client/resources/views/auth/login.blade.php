@extends('layouts.app')

@section('title', 'Masuk — TechStore')

@section('content')
    <div class="max-w-md mx-auto px-4 sm:px-6 pt-10 sm:pt-14 pb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8">
            <div class="mb-6">
                <p class="font-mono text-xs uppercase tracking-widest text-blue-600 font-semibold">Autentikasi API</p>
                <h1 class="font-display text-2xl font-bold text-slate-900 mt-1">Masuk ke TechStore</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Masuk dengan akun Pelanggan atau Admin untuk memesan produk, melacak transaksi, atau mengelola toko.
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

            <form action="{{ route('auth.login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-800 mb-1.5">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="nama@email.com"
                        class="w-full h-11 px-3.5 text-sm text-slate-900 placeholder:text-slate-400 bg-white border border-slate-300 rounded-lg focus:border-blue-600"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-800 mb-1.5">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        class="w-full h-11 px-3.5 text-sm text-slate-900 placeholder:text-slate-400 bg-white border border-slate-300 rounded-lg focus:border-blue-600"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full h-11 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors"
                >
                    Masuk Sekarang
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-slate-600">
                Belum punya akun?
                <a href="{{ route('auth.register') }}" class="font-semibold text-blue-600 hover:text-blue-700">Daftar di sini</a>
            </p>

            <!-- Demo Account Reference Box -->
            <div class="mt-6 pt-5 border-t border-slate-200">
                <p class="font-mono text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-2.5">Akun Pengujian Cepat</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                    <button
                        type="button"
                        onclick="fillLogin('admin@techstore.test', 'admin123')"
                        class="p-2.5 text-left rounded-lg bg-slate-50 hover:bg-blue-50 border border-slate-200 hover:border-blue-300 transition-colors"
                    >
                        <span class="block font-mono font-bold text-slate-900">ADMIN</span>
                        <span class="block text-slate-600 truncate">admin@techstore.test</span>
                    </button>
                    <button
                        type="button"
                        onclick="fillLogin('dimas.pratama@example.com', 'password123')"
                        class="p-2.5 text-left rounded-lg bg-slate-50 hover:bg-blue-50 border border-slate-200 hover:border-blue-300 transition-colors"
                    >
                        <span class="block font-mono font-bold text-slate-900">USER</span>
                        <span class="block text-slate-600 truncate">dimas.pratama@example.com</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function fillLogin(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endpush
