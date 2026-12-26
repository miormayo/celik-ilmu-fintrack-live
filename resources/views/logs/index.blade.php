@extends('layouts.app')

@section('title', __('ui.nav_audit_logs'))
@section('header', __('ui.nav_audit_logs'))

@php $isEn = app()->getLocale() === 'en'; @endphp

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="text-sm font-bold text-slate-900">{{ $isEn ? 'System Security & Financial Audit Trail' : 'Log Jejak Audit Keselamatan & Transaksi Kewangan' }}</h2>
            <p class="text-xs text-slate-500">{{ $isEn ? 'Chronological record of logins, billing, approvals, soft deletes, restores, and exports' : 'Rekod kronologi setiap tindakan log masuk, penjanaan bil, kelulusan resit, arkib dan pemulihan data' }}</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">{{ $isEn ? 'Timestamp' : 'Tarikh & Masa' }}</th>
                        <th class="px-4 py-3">{{ $isEn ? 'Actor' : 'Pengguna' }}</th>
                        <th class="px-4 py-3">{{ $isEn ? 'Module / Action' : 'Modul / Tindakan' }}</th>
                        <th class="px-4 py-3">{{ $isEn ? 'Description' : 'Keterangan Aktiviti' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 whitespace-nowrap text-slate-500">
                                {{ $log->created_at?->format('d/m/Y h:i:s A') }}
                                <span class="block text-[10px] font-mono text-slate-400">{{ $log->ip_address }}</span>
                            </td>
                            <td class="px-4 py-3 font-semibold text-slate-800">
                                {{ $log->user?->name ?? 'System' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold uppercase">{{ $log->module }}</span>
                                <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-900 font-bold uppercase ml-1">{{ $log->action }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $log->description }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-500">{{ $isEn ? 'No audit logs matching your filter.' : 'Tiada rekod jejak audit ditemui.' }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-slate-100">
            {{ $logs->links() }}
        </div>
    </div>

    <!-- Panel Tapisan Jejak Audit -->
    <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200 shadow-sm p-5">
        <h3 class="text-sm font-bold text-slate-900 border-b border-slate-200 pb-2.5">
            {{ $isEn ? 'Filter Audit Trail' : 'Tapisan Jejak Audit' }}
        </h3>
        <form method="GET" action="{{ route('logs.index') }}" class="mt-4 space-y-3.5">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Keyword / User / IP' : 'Kata Kunci / Pengguna / IP' }}</label>
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                       placeholder="Resit / Mior / 127.0.0.1..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Module' : 'Modul' }}</label>
                    <select name="module" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                        <option value="">{{ $isEn ? 'All' : 'Semua' }}</option>
                        @foreach($modules as $mod)
                            <option value="{{ $mod }}" @selected(($filters['module'] ?? '') === $mod)>{{ strtoupper($mod) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Action' : 'Tindakan' }}</label>
                    <select name="action" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                        <option value="">{{ $isEn ? 'All' : 'Semua' }}</option>
                        @foreach($actions as $act)
                            <option value="{{ $act }}" @selected(($filters['action'] ?? '') === $act)>{{ strtoupper($act) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">{{ $isEn ? 'From Date' : 'Tarikh Dari' }}</label>
                    <input type="date" name="from_date" value="{{ $filters['from_date'] ?? '' }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">{{ $isEn ? 'To Date' : 'Hingga' }}</label>
                    <input type="date" name="to_date" value="{{ $filters['to_date'] ?? '' }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                </div>
            </div>

            <div class="pt-1 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">
                    {{ $isEn ? 'Filter Logs' : 'Tapis Log' }}
                </button>
                <a href="{{ route('logs.index') }}" class="py-2 px-3 rounded-lg border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
