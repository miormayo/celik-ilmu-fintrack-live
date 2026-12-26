@extends('layouts.guest')

@section('title', __('ui.register_title'))

@php $isEn = app()->getLocale() === 'en'; @endphp

@section('content')
<div class="w-full max-w-2xl bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
    <div class="ft-sidebar text-white px-7 py-5 border-b-4 border-amber-500">
        <h1 class="text-lg font-bold">{{ __('ui.register_title') }}</h1>
        <p class="text-xs text-slate-300 mt-0.5">
            {{ $isEn
                ? 'Create a parent account to view monthly tuition invoices and download official receipts.'
                : 'Daftar akaun penjaga untuk menyemak bil bulanan anak, memuat naik resit bayaran dan memuat turun resit rasmi PDF.' }}
        </p>
    </div>

    <form method="POST" action="{{ route('register.submit') }}" data-loading class="p-7 space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Full Name' : 'Nama Penuh Penjaga' }} *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="Puan Faridah Binti Kamarudin"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-800">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Phone Number' : 'No. Telefon Bimbit' }} *</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required
                       placeholder="012-3456789"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-800">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Email Address' : 'Alamat E-mel Aktif' }} *</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   placeholder="nama@gmail.com"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-800">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Home Address' : 'Alamat Kediaman' }}</label>
            <textarea name="address" rows="2" placeholder="Taman Desa Jasmin, 71800 Bandar Baru Nilai, Negeri Sembilan"
                      class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-800">{{ old('address') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Password (Min 6 chars)' : 'Kata Laluan (Min 6 aksara)' }} *</label>
                <input type="password" name="password" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-800">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Confirm Password' : 'Sahkan Kata Laluan' }} *</label>
                <input type="password" name="password_confirmation" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-800">
            </div>
        </div>

        <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-3">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-600 hover:text-blue-900">
                &larr; {{ $isEn ? 'Back to Sign In' : 'Kembali ke Log Masuk' }}
            </a>
            <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-sm font-semibold shadow-sm transition">
                {{ $isEn ? 'Create Guardian Account' : 'Daftar Akaun Sekarang' }}
            </button>
        </div>
    </form>
</div>
@endsection
