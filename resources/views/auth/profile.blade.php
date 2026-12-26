@extends('layouts.app')

@section('title', __('ui.nav_profile'))
@section('header', __('ui.nav_profile'))

@php $isEn = app()->getLocale() === 'en'; @endphp

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Kad Pengesahan Digital & Kod QR -->
    <div class="lg:col-span-7 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="ft-sidebar text-white p-6 border-b-4 border-amber-500 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-amber-300">
                        {{ $isEn ? 'Verified FinTrack Account Card' : 'Kad Pengesahan Akaun FinTrack' }}
                    </span>
                    <h2 class="text-xl font-bold mt-1">{{ $user->name }}</h2>
                    <p class="text-xs text-slate-300 mt-0.5">{{ $user->email }} &bull; {{ $user->phone ?? '-' }}</p>
                </div>
                <a href="{{ route('profile.card-pdf') }}" class="inline-flex items-center justify-center px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold shadow transition">
                    {{ $isEn ? 'Download QR Card (PDF)' : 'Muat Turun Kad QR (PDF)' }}
                </a>
            </div>

            <div class="p-6 grid grid-cols-1 sm:grid-cols-12 gap-6 items-center">
                <div class="sm:col-span-8 space-y-3 text-sm">
                    <div>
                        <p class="text-xs font-semibold uppercase text-slate-400">{{ $isEn ? 'Account Role & Status' : 'Peranan & Status Akaun' }}</p>
                        <div class="mt-1 flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-900 uppercase">{{ $user->role }}</span>
                            <x-status-badge :status="$user->status" />
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase text-slate-400">{{ $isEn ? 'Registered Address' : 'Alamat Berdaftar' }}</p>
                        <p class="text-slate-700 mt-0.5">{{ $user->address ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase text-slate-400">{{ $isEn ? 'Last Sign-In Timestamp' : 'Log Masuk Terakhir' }}</p>
                        <p class="text-slate-700 mt-0.5">{{ $user->last_login_at ? $user->last_login_at->format('d/m/Y h:i A') : '-' }}</p>
                    </div>
                </div>

                <div class="sm:col-span-4 flex flex-col items-center justify-center p-3 bg-slate-50 rounded-xl border border-slate-200">
                    @if($qrCode)
                        <img src="{{ $qrCode }}" alt="Account QR Code" class="w-32 h-32 object-contain bg-white p-1.5 rounded-lg border border-slate-200">
                    @endif
                    <span class="mt-2 text-[11px] font-semibold text-slate-500">ID #{{ str_pad((string) $user->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>
        </div>

        @if($user->students->isNotEmpty())
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-800">{{ $isEn ? 'Registered Children Under Your Account' : 'Senarai Anak / Murid Di Bawah Jagaan' }}</h3>
                    <span class="text-xs font-semibold text-blue-900">{{ $user->students->count() }} {{ $isEn ? 'Student(s)' : 'Murid' }}</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-2.5">{{ $isEn ? 'Code' : 'Kod' }}</th>
                                <th class="px-4 py-2.5">{{ $isEn ? 'Student Name' : 'Nama Murid' }}</th>
                                <th class="px-4 py-2.5">{{ $isEn ? 'Package' : 'Pakej' }}</th>
                                <th class="px-4 py-2.5">{{ $isEn ? 'Status' : 'Status' }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($user->students as $st)
                                <tr>
                                    <td class="px-4 py-2.5 font-mono text-xs font-bold text-blue-900">{{ $st->student_code }}</td>
                                    <td class="px-4 py-2.5 font-medium text-slate-900">{{ $st->full_name }}</td>
                                    <td class="px-4 py-2.5 text-xs text-slate-600">{{ $st->program?->name ?? '-' }}</td>
                                    <td class="px-4 py-2.5"><x-status-badge :status="$st->status" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    <!-- Tukar Kata Laluan & Aktiviti Terkini -->
    <div class="lg:col-span-5 space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <h3 class="text-sm font-bold text-slate-900">{{ $isEn ? 'Update Account Password' : 'Tukar Kata Laluan Akaun' }}</h3>
            <form method="POST" action="{{ route('profile.password') }}" data-loading class="mt-4 space-y-3.5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Current Password' : 'Kata Laluan Semasa' }}</label>
                    <input type="password" name="current_password" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'New Password' : 'Kata Laluan Baharu' }}</label>
                    <input type="password" name="password" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Confirm New Password' : 'Sahkan Kata Laluan Baharu' }}</label>
                    <input type="password" name="password_confirmation" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="w-full py-2 px-4 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold transition">
                    {{ $isEn ? 'Save New Password' : 'Simpan Kata Laluan Baharu' }}
                </button>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <h3 class="text-sm font-bold text-slate-900 mb-3">{{ $isEn ? 'Recent Account Activity' : 'Aktiviti Terkini Akaun' }}</h3>
            <div class="space-y-2.5">
                @forelse($recentActivities as $act)
                    <div class="text-xs border-l-2 border-blue-800 pl-3 py-0.5">
                        <p class="text-slate-800 font-medium">{{ $act->description }}</p>
                        <p class="text-[11px] text-slate-400">{{ $act->created_at?->format('d/m/Y h:i A') }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">{{ $isEn ? 'No recent activities recorded.' : 'Tiada rekod aktiviti terkini.' }}</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
