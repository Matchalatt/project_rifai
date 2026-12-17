@extends('layouts.app')

@section('title', '403 Akses Ditolak — TechStore')

@section('content')
    <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20">
        <div class="bg-white border border-slate-200 rounded-xl p-8 sm:p-10 text-center">
            <span class="w-12 h-12 mx-auto rounded-xl bg-red-50 border border-red-200 text-red-600 flex items-center justify-center" aria-hidden="true">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </span>

            <p class="mt-4 font-mono text-xs font-semibold uppercase tracking-widest text-red-600">
                403 · Forbidden
            </p>
            <h1 class="mt-2 font-display text-2xl font-bold text-slate-900">
                Akses Halaman Diblokir
            </h1>
            <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                {{ ($exception?->getMessage() ?: ($message ?? '')) ?: 'Anda tidak memiliki hak akses (otorisasi role) untuk membuka halaman ini.' }}
            </p>

            <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                <a
                    href="{{ route('store.index') }}"
                    class="inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors"
                >
                    Kembali ke Katalog Toko
                </a>
                <a
                    href="{{ route('store.track') }}"
                    class="inline-flex items-center justify-center px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-800 text-sm font-semibold rounded-lg transition-colors"
                >
                    Lacak Pesanan
                </a>
            </div>
        </div>
    </div>
@endsection
