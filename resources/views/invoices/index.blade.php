@extends('layouts.app')

@section('title', __('ui.nav_invoices'))
@section('header', __('ui.nav_invoices'))

@php
    $isEn = app()->getLocale() === 'en';
    $isAdmin = auth()->user()->isAdmin();
@endphp

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <x-stat-card :label="$isEn ? 'Total Billed (Filtered)' : 'Jumlah Dibilkan (Tapisan)'" :value="'RM ' . number_format($summary['total_billed'], 2)" tone="navy" />
    <x-stat-card :label="$isEn ? 'Verified Paid' : 'Selesai Dibayar (Lunas)'" :value="'RM ' . number_format($summary['total_paid'], 2)" tone="emerald" />
    <x-stat-card :label="$isEn ? 'Awaiting Approval (' . $summary['pending_count'] . ')' : 'Menunggu Semakan (' . $summary['pending_count'] . ')'" :value="'RM ' . number_format($summary['total_pending'], 2)" tone="amber" />
    <x-stat-card :label="$isEn ? 'Unpaid Balance' : 'Tunggakan Belum Bayar'" :value="'RM ' . number_format($summary['total_unpaid'], 2)" tone="rose" />
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Jadual Invois Bulanan -->
    <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <a href="{{ route('invoices.index') }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-bold {{ !$showArchived ? 'bg-blue-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $isEn ? 'Active Ledger' : 'Senarai Invois' }}
                </a>
                @if($isAdmin)
                    <a href="{{ route('invoices.index', ['archived' => 1]) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $showArchived ? 'bg-rose-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $isEn ? 'Archived' : 'Arkib' }} ({{ $summary['archived_count'] }})
                    </a>
                @endif
            </div>

            @if($isAdmin && !$showArchived)
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" data-modal-open="modalBulkInvoice" class="px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold shadow-sm transition">
                        &#9889; {{ $isEn ? '1-Click Bulk Billing' : 'Jana Invois Pukal' }}
                    </button>
                    <button type="button" data-modal-open="modalAddInvoice" class="px-3.5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold shadow-sm transition">
                        + {{ $isEn ? 'Single Invoice' : 'Invois Individu' }}
                    </button>
                </div>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">{{ $isEn ? 'Invoice No.' : 'No. Invois' }}</th>
                        <th class="px-4 py-3">{{ $isEn ? 'Student & Guardian' : 'Murid & Penjaga' }}</th>
                        <th class="px-4 py-3">{{ $isEn ? 'Cycle / Due' : 'Bulan / Akhir' }}</th>
                        <th class="px-4 py-3 text-right">{{ $isEn ? 'Total' : 'Jumlah' }}</th>
                        <th class="px-4 py-3">{{ $isEn ? 'Status' : 'Status' }}</th>
                        <th class="px-4 py-3 text-right">{{ $isEn ? 'Actions' : 'Tindakan' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($invoices as $inv)
                        @php
                            $isOverdue = $inv->status === 'unpaid' && $inv->due_date && $inv->due_date->isPast();
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <span class="font-mono text-xs font-bold text-blue-900">{{ $inv->invoice_no }}</span>
                                @if($isOverdue)
                                    <span class="block mt-0.5 text-[10px] font-bold text-rose-600 uppercase">{{ $isEn ? 'Overdue' : 'Lewat Tempoh' }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900 text-xs">{{ $inv->student?->full_name ?? '-' }}</p>
                                <p class="text-[11px] text-slate-500">{{ $inv->student?->guardian?->name ?? '-' }} &bull; {{ $inv->student?->program?->code ?? '' }}</p>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <span class="font-semibold text-slate-800">{{ $inv->billing_month }}</span>
                                <span class="block text-[11px] text-slate-400">{{ $inv->due_date?->format('d/m/Y') }}</span>
                            </td>
                            <td class="px-4 py-3 text-right font-bold text-xs text-slate-900">
                                RM {{ number_format((float) $inv->total_amount, 2) }}
                            </td>
                            <td class="px-4 py-3">
                                <x-status-badge :status="$inv->status" />
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                @if($showArchived && $isAdmin)
                                    <form method="POST" action="{{ route('invoices.restore', $inv->id) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                                            {{ $isEn ? 'Restore' : 'Pulihkan' }}
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('invoices.show', $inv) }}" class="inline-flex px-2.5 py-1 rounded bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">
                                        {{ $isAdmin ? ($inv->status === 'pending' ? ($isEn ? 'Verify' : 'Sahkan') : ($isEn ? 'Open' : 'Buka')) : ($inv->status === 'unpaid' ? ($isEn ? 'Pay' : 'Bayar') : ($isEn ? 'Slip' : 'Slip')) }}
                                    </a>

                                    @if($inv->status === 'paid')
                                        <a href="{{ route('invoices.receipt-pdf', $inv) }}" class="inline-flex px-2 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold" title="Official Receipt PDF">
                                            PDF
                                        </a>
                                    @endif

                                    @if($isAdmin)
                                        <button type="button"
                                                onclick='openEditInvoice(@json($inv))'
                                                class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
                                            {{ $isEn ? 'Edit' : 'Edit' }}
                                        </button>
                                        <form method="POST" action="{{ route('invoices.destroy', $inv) }}" class="inline"
                                              onsubmit="return confirm('{{ $isEn ? 'Archive this invoice?' : 'Arkibkan invois ini?' }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 py-1 rounded bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold">
                                                &times;
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-xs text-slate-500">
                                {{ $isEn ? 'No invoices match the selected criteria.' : 'Tiada rekod invois sepadan dengan tapisan.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-slate-100">
            {{ $invoices->links() }}
        </div>
    </div>

    <!-- Panel Carian Berbilang Syarat -->
    <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200 shadow-sm p-5">
        <h3 class="text-sm font-bold text-slate-900 border-b border-slate-200 pb-2.5">
            {{ $isEn ? 'Search & Filter Invoices' : 'Carian & Tapisan Invois' }}
        </h3>
        <form method="GET" action="{{ route('invoices.index') }}" class="mt-4 space-y-3.5">
            @if($showArchived)
                <input type="hidden" name="archived" value="1">
            @endif
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Invoice No. / Student Name' : 'No. Invois / Nama Murid' }}</label>
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                       placeholder="Yuran/Disember/001..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Billing Cycle' : 'Bulan Bil' }}</label>
                    <select name="billing_month" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                        <option value="">{{ $isEn ? 'All Months' : 'Semua Bulan' }}</option>
                        @foreach($availableMonths as $m)
                            <option value="{{ $m }}" @selected(($filters['billing_month'] ?? '') === $m)>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Status' : 'Status' }}</label>
                    <select name="status" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                        <option value="">{{ $isEn ? 'All' : 'Semua' }}</option>
                        <option value="unpaid" @selected(($filters['status'] ?? '') === 'unpaid')>{{ $isEn ? 'Unpaid' : 'Belum Bayar' }}</option>
                        <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>{{ $isEn ? 'Pending' : 'Semakan' }}</option>
                        <option value="paid" @selected(($filters['status'] ?? '') === 'paid')>{{ $isEn ? 'Paid' : 'Lunas' }}</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Program Package' : 'Pakej Program' }}</label>
                <select name="program_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    <option value="">{{ $isEn ? 'All Packages' : 'Semua Pakej' }}</option>
                    @foreach($programs as $p)
                        <option value="{{ $p->id }}" @selected(($filters['program_id'] ?? '') == $p->id)>{{ $p->code }} - {{ $p->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">{{ $isEn ? 'Issue From' : 'Tarikh Dari' }}</label>
                    <input type="date" name="from_date" value="{{ $filters['from_date'] ?? '' }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">{{ $isEn ? 'Issue To' : 'Hingga' }}</label>
                    <input type="date" name="to_date" value="{{ $filters['to_date'] ?? '' }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                </div>
            </div>

            <div class="pt-1 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">
                    {{ $isEn ? 'Apply Filter' : 'Tapis Invois' }}
                </button>
                <a href="{{ route('invoices.index', $showArchived ? ['archived' => 1] : []) }}" class="py-2 px-3 rounded-lg border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

@if($isAdmin)
<!-- Modal Jana Invois Pukal Satu Klik -->
<div id="modalBulkInvoice" class="ft-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-md">
        <div class="ft-sidebar text-white px-6 py-4 flex items-center justify-between rounded-t-2xl">
            <h3 class="text-sm font-bold">{{ $isEn ? '1-Click Monthly Bulk Billing' : 'Jana Invois Bulanan Pukal (Satu Klik)' }}</h3>
            <button type="button" data-modal-close="modalBulkInvoice" class="text-slate-300 hover:text-white text-xl leading-none">&times;</button>
        </div>
        <form method="POST" action="{{ route('invoices.generate-bulk') }}" data-loading class="p-6 space-y-4">
            @csrf
            <p class="text-xs text-slate-600 leading-relaxed">
                {{ $isEn
                    ? 'Automatically generates monthly invoices for all active students based on their enrolled program package fees without duplicating existing bills.'
                    : 'Sistem akan menjana invois bulanan secara automatik bagi semua murid aktif mengikut harga pakej berdaftar tanpa menggandakan bil sedia ada.' }}
            </p>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Billing Month (YYYY-MM)' : 'Bulan Pengebilan (YYYY-MM)' }} *</label>
                <input type="month" name="billing_month" value="{{ $currentMonth }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Payment Due Day of Month' : 'Hari Akhir Bayaran Setiap Bulan' }}</label>
                <input type="number" min="1" max="28" name="due_day" value="10" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" data-modal-close="modalBulkInvoice" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold">{{ $isEn ? 'Generate All Invoices' : 'Jana Semua Sekarang' }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Jana Invois Individu -->
<div id="modalAddInvoice" class="ft-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="ft-sidebar text-white px-6 py-4 flex items-center justify-between">
            <h3 class="text-sm font-bold">{{ $isEn ? 'Create Individual Student Invoice' : 'Jana Invois Individu Murid' }}</h3>
            <button type="button" data-modal-close="modalAddInvoice" class="text-slate-300 hover:text-white text-xl leading-none">&times;</button>
        </div>
        <form method="POST" action="{{ route('invoices.store') }}" data-loading class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Select Active Student' : 'Pilih Murid Aktif' }} *</label>
                <select id="new_inv_student" name="student_id" required onchange="syncPackageFee(this)" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    <option value="">{{ $isEn ? '-- Choose Student --' : '-- Pilih Murid --' }}</option>
                    @foreach($activeStudents as $st)
                        <option value="{{ $st->id }}"
                                data-base="{{ $st->program?->base_fee ?? 0 }}"
                                data-tuition="{{ $st->program?->tuition_fee ?? 0 }}">
                            {{ $st->student_code }} - {{ $st->full_name }} ({{ $st->program?->code ?? '-' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Month' : 'Bulan Bil' }} *</label>
                    <input type="month" name="billing_month" value="{{ $currentMonth }}" required class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Issue Date' : 'Tarikh Bil' }} *</label>
                    <input type="date" name="issue_date" value="{{ now()->startOfMonth()->toDateString() }}" required class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Due Date' : 'Tarikh Akhir' }} *</label>
                    <input type="date" name="due_date" value="{{ now()->startOfMonth()->addDays(9)->toDateString() }}" required class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Base Fee (RM)' : 'Yuran Asas (RM)' }} *</label>
                    <input type="number" step="0.01" min="0" id="new_inv_base" name="base_amount" value="0.00" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Tuition (RM)' : 'Tuisyen (RM)' }} *</label>
                    <input type="number" step="0.01" min="0" id="new_inv_tuition" name="tuition_amount" value="0.00" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Overtime (RM)' : 'Overtime (RM)' }}</label>
                    <input type="number" step="0.01" min="0" name="overtime_amount" value="0.00" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Notes' : 'Catatan Bil' }}</label>
                <textarea name="notes" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" data-modal-close="modalAddInvoice" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">{{ $isEn ? 'Create Invoice' : 'Simpan Invois' }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Sunting Butiran Invois -->
<div id="modalEditInvoice" class="ft-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="ft-sidebar text-white px-6 py-4 flex items-center justify-between">
            <h3 class="text-sm font-bold">{{ $isEn ? 'Edit Invoice & Overtime Details' : 'Sunting Butiran Invois & Caj Overtime' }}</h3>
            <button type="button" data-modal-close="modalEditInvoice" class="text-slate-300 hover:text-white text-xl leading-none">&times;</button>
        </div>
        <form id="formEditInvoice" method="POST" action="" data-loading class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Due Date' : 'Tarikh Akhir Bayaran' }} *</label>
                    <input type="date" id="edit_inv_due" name="due_date" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Status' : 'Status Invois' }} *</label>
                    <select id="edit_inv_status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="unpaid">{{ $isEn ? 'Unpaid' : 'Belum Bayar' }}</option>
                        <option value="pending">{{ $isEn ? 'Pending Verification' : 'Menunggu Semakan' }}</option>
                        <option value="paid">{{ $isEn ? 'Paid' : 'Lunas' }}</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Base (RM)' : 'Yuran Asas (RM)' }} *</label>
                    <input type="number" step="0.01" min="0" id="edit_inv_base" name="base_amount" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Tuition (RM)' : 'Tuisyen (RM)' }} *</label>
                    <input type="number" step="0.01" min="0" id="edit_inv_tuition" name="tuition_amount" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Overtime (RM)' : 'Overtime (RM)' }}</label>
                    <input type="number" step="0.01" min="0" id="edit_inv_overtime" name="overtime_amount" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Notes' : 'Catatan' }}</label>
                <textarea id="edit_inv_notes" name="notes" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" data-modal-close="modalEditInvoice" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">{{ $isEn ? 'Save Changes' : 'Simpan Perubahan' }}</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function syncPackageFee(sel) {
    const opt = sel.options[sel.selectedIndex];
    if (!opt) return;
    document.getElementById('new_inv_base').value = opt.getAttribute('data-base') || '0.00';
    document.getElementById('new_inv_tuition').value = opt.getAttribute('data-tuition') || '0.00';
}

function openEditInvoice(inv) {
    document.getElementById('formEditInvoice').action = "{{ url('/invoices') }}/" + inv.id;
    document.getElementById('edit_inv_due').value = (inv.due_date || '').substring(0, 10);
    document.getElementById('edit_inv_status').value = inv.status || 'unpaid';
    document.getElementById('edit_inv_base').value = inv.base_amount || 0;
    document.getElementById('edit_inv_tuition').value = inv.tuition_amount || 0;
    document.getElementById('edit_inv_overtime').value = inv.overtime_amount || 0;
    document.getElementById('edit_inv_notes').value = inv.notes || '';
    window.openModal('modalEditInvoice');
}
</script>
@endpush
@endif
@endsection
