@extends('layouts.app')

@section('title', __('ui.nav_expenses'))
@section('header', __('ui.nav_expenses'))

@php $isEn = app()->getLocale() === 'en'; @endphp

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <x-stat-card :label="$isEn ? 'Total Operating Cost (Filtered)' : 'Jumlah Belanja Operasi (Tapisan)'" :value="'RM ' . number_format($summary['total_amount'], 2)" tone="navy" />
    <x-stat-card :label="$isEn ? 'Settled Bills' : 'Bil Telah Dijelaskan'" :value="'RM ' . number_format($summary['paid_amount'], 2)" tone="emerald" />
    <x-stat-card :label="$isEn ? 'Unpaid Payables' : 'Bil Belum Dijelaskan'" :value="'RM ' . number_format($summary['unpaid_amount'], 2)" tone="amber" />
    <x-stat-card :label="$isEn ? 'Expense Vouchers' : 'Bilangan Baucar Belanja'" :value="$summary['records_count']" :subtext="($isEn ? 'Archived: ' : 'Arkib: ') . $summary['archived_count']" tone="rose" />
</div>

<!-- Pemantauan Bajet Kategori Bulanan (Tambah, Sunting & Buang Kotak Kategori) -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div>
            <h2 class="text-sm font-bold text-slate-900">{{ $isEn ? 'Category Budget Utilization' : 'Pemantauan Bajet Mengikut Kategori Kos' }} ({{ $activeMonthForBudget }})</h2>
            <p class="text-xs text-slate-500">{{ $isEn ? 'Add, edit budget limits, or remove cost category boxes below' : 'Perbandingan belanja sebenar berbanding had bajet bulanan pusat tuisyen (boleh tambah, sunting atau buang kotak kategori)' }}</p>
        </div>
        <button type="button" data-modal-open="modalAddCategory" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold shadow-sm transition">
            <span>+</span>
            <span>{{ $isEn ? 'Add Category Box' : 'Tambah Kategori' }}</span>
        </button>
    </div>

    @if($categories->isEmpty())
        <div class="border border-dashed border-slate-300 rounded-xl p-8 text-center bg-slate-50/60">
            <p class="text-xs font-semibold text-slate-600">
                {{ $isEn ? 'No budget category boxes configured yet.' : 'Tiada kotak kategori bajet ditetapkan buat masa ini.' }}
            </p>
            <button type="button" data-modal-open="modalAddCategory" class="mt-3 inline-flex items-center gap-1 px-3.5 py-1.5 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">
                + {{ $isEn ? 'Create First Category Box' : 'Tambah Kotak Kategori Pertama' }}
            </button>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
            @foreach($categories as $cat)
                @php
                    $spent = (float) ($cat->month_spent ?? 0);
                    $budget = (float) $cat->monthly_budget;
                    $rawPct = $budget > 0 ? round(($spent / $budget) * 100) : 0;
                    $pct = min(100, $rawPct);
                    $overBudget = $budget > 0 && $spent > $budget;
                @endphp
                <div class="border border-slate-200 hover:border-slate-300 rounded-xl p-3.5 bg-slate-50/70 transition flex flex-col justify-between gap-2">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <span class="block text-xs font-bold text-slate-800 truncate" title="{{ $cat->name }}">{{ $cat->name }}</span>
                            @if($cat->description)
                                <span class="block text-[11px] text-slate-400 truncate" title="{{ $cat->description }}">{{ $cat->description }}</span>
                            @endif
                        </div>

                        <div class="flex items-center gap-1 shrink-0">
                            <button type="button"
                                    onclick='openEditCategory(@json($cat))'
                                    title="{{ $isEn ? 'Edit Category / Budget' : 'Sunting Kategori / Bajet' }}"
                                    class="p-1.5 rounded-md text-slate-500 hover:text-blue-900 hover:bg-blue-100/80 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                </svg>
                            </button>
                            <button type="button"
                                    onclick='openDeleteCategory(@json($cat))'
                                    title="{{ $isEn ? 'Remove Category Box' : 'Buang Kotak Kategori' }}"
                                    class="p-1.5 rounded-md text-rose-500 hover:text-rose-700 hover:bg-rose-100/80 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between text-[11px] mb-1.5">
                            <span class="{{ $overBudget ? 'text-rose-600 font-bold' : 'text-slate-500' }}">
                                {{ $budget > 0 ? $rawPct . '%' : '-' }}
                            </span>
                            <span class="font-semibold {{ $overBudget ? 'text-rose-600' : 'text-slate-700' }}">
                                RM {{ number_format($spent, 2) }} / {{ number_format($budget, 0) }}
                            </span>
                        </div>
                        <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full rounded-full {{ $overBudget ? 'bg-rose-600' : ($pct > 80 ? 'bg-amber-500' : 'bg-blue-800') }}" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Jadual Perbelanjaan Operasi -->
    <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <a href="{{ route('expenses.index') }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-bold {{ !$showArchived ? 'bg-blue-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $isEn ? 'Operating Vouchers' : 'Senarai Perbelanjaan' }}
                </a>
                <a href="{{ route('expenses.index', ['archived' => 1]) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $showArchived ? 'bg-rose-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $isEn ? 'Archived' : 'Arkib Dipadam' }} ({{ $summary['archived_count'] }})
                </a>
            </div>

            @if(!$showArchived)
                @if($categories->isNotEmpty())
                    <button type="button" data-modal-open="modalAddExpense" class="px-3.5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold shadow-sm">
                        + {{ $isEn ? 'Record Expense' : 'Rekod Belanja Baharu' }}
                    </button>
                @else
                    <button type="button" data-modal-open="modalAddCategory" class="px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold shadow-sm">
                        + {{ $isEn ? 'Add Category First' : 'Tambah Kategori Dahulu' }}
                    </button>
                @endif
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">{{ $isEn ? 'Ref No.' : 'No. Rujukan' }}</th>
                        <th class="px-4 py-3">{{ $isEn ? 'Vendor & Category' : 'Pembekal & Kategori' }}</th>
                        <th class="px-4 py-3">{{ $isEn ? 'Date' : 'Tarikh' }}</th>
                        <th class="px-4 py-3 text-right">{{ $isEn ? 'Amount' : 'Jumlah' }}</th>
                        <th class="px-4 py-3">{{ $isEn ? 'Status' : 'Status' }}</th>
                        <th class="px-4 py-3 text-right">{{ $isEn ? 'Actions' : 'Tindakan' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($expenses as $exp)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-mono text-xs font-bold text-blue-900">
                                {{ $exp->ref_no }}
                                @if($exp->receipt_image_path)
                                    <a href="{{ asset('storage/' . $exp->receipt_image_path) }}" target="_blank" class="block text-[10px] text-emerald-700 underline mt-0.5">
                                        {{ $isEn ? 'Receipt' : 'Resit' }}
                                    </a>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900 text-xs">{{ $exp->vendor_name }}</p>
                                <p class="text-[11px] text-slate-500">{{ $exp->category?->name ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $exp->expense_date?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-right font-bold text-xs text-slate-900">RM {{ number_format((float) $exp->amount, 2) }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$exp->status" /></td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                @if($showArchived)
                                    <form method="POST" action="{{ route('expenses.restore', $exp->id) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                                            {{ $isEn ? 'Restore' : 'Pulihkan' }}
                                        </button>
                                    </form>
                                @else
                                    <button type="button"
                                            onclick='openEditExpense(@json($exp))'
                                            class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold">
                                        {{ $isEn ? 'Edit' : 'Edit' }}
                                    </button>
                                    <form method="POST" action="{{ route('expenses.destroy', $exp) }}" class="inline"
                                          onsubmit="return confirm('{{ $isEn ? 'Archive this expense record?' : 'Arkibkan rekod perbelanjaan ini?' }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold">
                                            {{ $isEn ? 'Archive' : 'Arkib' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-xs text-slate-500">{{ $isEn ? 'No operating expenses found.' : 'Tiada rekod perbelanjaan ditemui.' }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-slate-100">
            {{ $expenses->links() }}
        </div>
    </div>

    <!-- Panel Carian Berbilang Syarat -->
    <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200 shadow-sm p-5">
        <h3 class="text-sm font-bold text-slate-900 border-b border-slate-200 pb-2.5">
            {{ $isEn ? 'Filter Operating Expenses' : 'Tapisan Perbelanjaan Operasi' }}
        </h3>
        <form method="GET" action="{{ route('expenses.index') }}" class="mt-4 space-y-3.5">
            @if($showArchived)
                <input type="hidden" name="archived" value="1">
            @endif
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Ref No. / Vendor / Notes' : 'No. Rujukan / Vendor / Catatan' }}</label>
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                       placeholder="TNB / Unifi / Katering..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Expense Category' : 'Kategori Kos' }}</label>
                <select name="expense_category_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    <option value="">{{ $isEn ? 'All Categories' : 'Semua Kategori' }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(($filters['expense_category_id'] ?? '') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Month' : 'Bulan' }}</label>
                    <select name="billing_month" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                        <option value="">{{ $isEn ? 'All' : 'Semua' }}</option>
                        @foreach($availableMonths as $m)
                            <option value="{{ $m }}" @selected(($filters['billing_month'] ?? '') === $m)>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Status' : 'Status' }}</label>
                    <select name="status" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                        <option value="">{{ $isEn ? 'All' : 'Semua' }}</option>
                        <option value="paid" @selected(($filters['status'] ?? '') === 'paid')>{{ $isEn ? 'Paid' : 'Selesai' }}</option>
                        <option value="unpaid" @selected(($filters['status'] ?? '') === 'unpaid')>{{ $isEn ? 'Unpaid' : 'Belum Bayar' }}</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">{{ $isEn ? 'Date From' : 'Tarikh Dari' }}</label>
                    <input type="date" name="from_date" value="{{ $filters['from_date'] ?? '' }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">{{ $isEn ? 'Date To' : 'Hingga' }}</label>
                    <input type="date" name="to_date" value="{{ $filters['to_date'] ?? '' }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                </div>
            </div>

            <div class="pt-1 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">
                    {{ $isEn ? 'Filter' : 'Tapis Belanja' }}
                </button>
                <a href="{{ route('expenses.index', $showArchived ? ['archived' => 1] : []) }}" class="py-2 px-3 rounded-lg border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Modal Rekod Perbelanjaan -->
<div id="modalAddExpense" class="ft-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="ft-sidebar text-white px-6 py-4 flex items-center justify-between">
            <h3 class="text-sm font-bold">{{ $isEn ? 'Record Operating Expense' : 'Rekod Perbelanjaan Operasi Baharu' }}</h3>
            <button type="button" data-modal-close="modalAddExpense" class="text-slate-300 hover:text-white text-xl leading-none">&times;</button>
        </div>
        <form method="POST" action="{{ route('expenses.store') }}" enctype="multipart/form-data" data-loading class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Expense Category' : 'Kategori Perbelanjaan' }} *</label>
                <select name="expense_category_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }} (Bajet: RM {{ number_format((float) $cat->monthly_budget, 2) }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Vendor / Payee Name' : 'Nama Pembekal / Penerima Bayaran' }} *</label>
                <input type="text" name="vendor_name" required placeholder="Tenaga Nasional Berhad (TNB)" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Date' : 'Tarikh Bil' }} *</label>
                    <input type="date" name="expense_date" value="{{ now()->toDateString() }}" required class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Amount (RM)' : 'Jumlah (RM)' }} *</label>
                    <input type="number" step="0.01" min="0.01" name="amount" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Status' : 'Status' }} *</label>
                    <select name="status" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                        <option value="paid">{{ $isEn ? 'Paid' : 'Telah Dibayar' }}</option>
                        <option value="unpaid">{{ $isEn ? 'Unpaid' : 'Belum Dibayar' }}</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Upload Bill / Receipt (JPG/PNG/PDF)' : 'Muat Naik Gambar Resit / Bil (Pilihan)' }}</label>
                <input type="file" name="receipt_image" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 file:font-semibold">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Notes' : 'Catatan' }}</label>
                <textarea name="notes" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" data-modal-close="modalAddExpense" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">{{ $isEn ? 'Save Expense' : 'Simpan Perbelanjaan' }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Sunting Perbelanjaan -->
<div id="modalEditExpense" class="ft-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="ft-sidebar text-white px-6 py-4 flex items-center justify-between">
            <h3 class="text-sm font-bold">{{ $isEn ? 'Edit Operating Expense' : 'Sunting Rekod Perbelanjaan' }}</h3>
            <button type="button" data-modal-close="modalEditExpense" class="text-slate-300 hover:text-white text-xl leading-none">&times;</button>
        </div>
        <form id="formEditExpense" method="POST" action="" enctype="multipart/form-data" data-loading class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Expense Category' : 'Kategori Perbelanjaan' }} *</label>
                <select id="edit_exp_cat" name="expense_category_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Vendor / Payee Name' : 'Nama Pembekal' }} *</label>
                <input type="text" id="edit_exp_vendor" name="vendor_name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Date' : 'Tarikh Bil' }} *</label>
                    <input type="date" id="edit_exp_date" name="expense_date" required class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Amount (RM)' : 'Jumlah (RM)' }} *</label>
                    <input type="number" step="0.01" min="0.01" id="edit_exp_amount" name="amount" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Status' : 'Status' }} *</label>
                    <select id="edit_exp_status" name="status" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                        <option value="paid">{{ $isEn ? 'Paid' : 'Telah Dibayar' }}</option>
                        <option value="unpaid">{{ $isEn ? 'Unpaid' : 'Belum Dibayar' }}</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Replace Receipt File (Optional)' : 'Ganti Fail Resit (Pilihan)' }}</label>
                <input type="file" name="receipt_image" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 file:font-semibold">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Notes' : 'Catatan' }}</label>
                <textarea id="edit_exp_notes" name="notes" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" data-modal-close="modalEditExpense" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">{{ $isEn ? 'Update Expense' : 'Simpan Perubahan' }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Kotak Kategori Perbelanjaan -->
<div id="modalAddCategory" class="ft-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-md">
        <div class="ft-sidebar text-white px-6 py-4 flex items-center justify-between rounded-t-2xl">
            <h3 class="text-sm font-bold">{{ $isEn ? 'Add Budget Category Box' : 'Tambah Kotak Kategori Bajet' }}</h3>
            <button type="button" data-modal-close="modalAddCategory" class="text-slate-300 hover:text-white text-xl leading-none">&times;</button>
        </div>
        <form method="POST" action="{{ route('expenses.categories.store') }}" data-loading class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Category Name' : 'Nama Kategori Kos' }} *</label>
                <input type="text" name="name" required placeholder="Sewa Premis Bulanan" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Monthly Budget Allocation (RM)' : 'Peruntukan Bajet Bulanan (RM)' }} *</label>
                <input type="number" step="0.01" min="0" name="monthly_budget" value="300.00" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Description' : 'Keterangan Ringkas (Pilihan)' }}</label>
                <input type="text" name="description" placeholder="{{ $isEn ? 'Optional short note...' : 'Catatan ringkas kategori...' }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" data-modal-close="modalAddCategory" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">{{ $isEn ? 'Save Category' : 'Tambah Kotak' }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Sunting Kotak Kategori Perbelanjaan -->
<div id="modalEditCategory" class="ft-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-md">
        <div class="ft-sidebar text-white px-6 py-4 flex items-center justify-between rounded-t-2xl">
            <h3 class="text-sm font-bold">{{ $isEn ? 'Edit Budget Category Box' : 'Sunting Kotak Kategori Bajet' }}</h3>
            <button type="button" data-modal-close="modalEditCategory" class="text-slate-300 hover:text-white text-xl leading-none">&times;</button>
        </div>
        <form id="formEditCategory" method="POST" action="" data-loading class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Category Name' : 'Nama Kategori Kos' }} *</label>
                <input type="text" id="edit_cat_name" name="name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Monthly Budget Allocation (RM)' : 'Peruntukan Bajet Bulanan (RM)' }} *</label>
                <input type="number" step="0.01" min="0" id="edit_cat_budget" name="monthly_budget" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Description' : 'Keterangan Ringkas (Pilihan)' }}</label>
                <input type="text" id="edit_cat_desc" name="description" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" data-modal-close="modalEditCategory" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">{{ $isEn ? 'Save Changes' : 'Simpan Perubahan' }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Buang / Padam Kotak Kategori Perbelanjaan -->
<div id="modalDeleteCategory" class="ft-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-md">
        <div class="bg-rose-950 text-white px-6 py-4 flex items-center justify-between rounded-t-2xl border-b-2 border-rose-500">
            <h3 class="text-sm font-bold">{{ $isEn ? 'Remove Budget Category Box' : 'Buang Kotak Kategori Bajet' }}</h3>
            <button type="button" data-modal-close="modalDeleteCategory" class="text-rose-200 hover:text-white text-xl leading-none">&times;</button>
        </div>
        <form id="formDeleteCategory" method="POST" action="" data-loading class="p-6 space-y-4">
            @csrf
            @method('DELETE')

            <p class="text-xs text-slate-700 leading-relaxed">
                {{ $isEn ? 'Are you sure you want to remove the category box' : 'Adakah anda pasti mahu membuang kotak kategori' }}
                <strong id="del_cat_label" class="text-slate-950 font-bold"></strong>?
            </p>

            <!-- Dipaparkan hanya jika kategori mempunyai rekod perbelanjaan aktif -->
            <div id="del_cat_in_use_box" class="hidden rounded-xl border border-amber-300 bg-amber-50 p-4 space-y-3">
                <p class="text-xs font-semibold text-amber-950">
                    {{ $isEn ? 'This category currently has' : 'Kategori ini mempunyai' }}
                    <span id="del_cat_count" class="font-bold underline">0</span>
                    {{ $isEn ? 'active expense record(s). Choose how to handle them:' : 'rekod perbelanjaan aktif. Sila pilih tindakan:' }}
                </p>

                <label id="del_cat_reassign_wrap" class="flex items-start gap-2 text-xs text-slate-800 cursor-pointer">
                    <input type="radio" name="expense_action" id="radio_reassign" value="reassign" class="mt-0.5 text-blue-900">
                    <div class="flex-1 space-y-1.5">
                        <span class="font-semibold block">{{ $isEn ? 'Move records to another category' : 'Pindahkan rekod ke kategori lain' }}</span>
                        <select name="reassign_category_id" id="del_cat_target_select" class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                        </select>
                    </div>
                </label>

                <label class="flex items-start gap-2 text-xs text-rose-800 cursor-pointer">
                    <input type="radio" name="expense_action" id="radio_delete_all" value="delete_all" class="mt-0.5 text-rose-600">
                    <span class="font-semibold">{{ $isEn ? 'Delete all expense records under this category permanently' : 'Padam sekali semua rekod perbelanjaan di bawah kategori ini' }}</span>
                </label>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" data-modal-close="modalDeleteCategory" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold">{{ $isEn ? 'Yes, Remove Box' : 'Ya, Buang Kotak' }}</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
const allExpenseCategories = @json($categories->map(fn($c) => ['id' => $c->id, 'name' => $c->name])->values());

function openEditExpense(exp) {
    document.getElementById('formEditExpense').action = "{{ url('/expenses') }}/" + exp.id;
    document.getElementById('edit_exp_cat').value = exp.expense_category_id || '';
    document.getElementById('edit_exp_vendor').value = exp.vendor_name || '';
    document.getElementById('edit_exp_date').value = (exp.expense_date || '').substring(0, 10);
    document.getElementById('edit_exp_amount').value = exp.amount || 0;
    document.getElementById('edit_exp_status').value = exp.status || 'paid';
    document.getElementById('edit_exp_notes').value = exp.notes || '';
    window.openModal('modalEditExpense');
}

function openEditCategory(cat) {
    document.getElementById('formEditCategory').action = "{{ url('/expenses/categories') }}/" + cat.id;
    document.getElementById('edit_cat_name').value = cat.name || '';
    document.getElementById('edit_cat_budget').value = cat.monthly_budget || 0;
    document.getElementById('edit_cat_desc').value = cat.description || '';
    window.openModal('modalEditCategory');
}

function openDeleteCategory(cat) {
    document.getElementById('formDeleteCategory').action = "{{ url('/expenses/categories') }}/" + cat.id;
    document.getElementById('del_cat_label').textContent = '"' + (cat.name || '') + '"';

    const inUseBox = document.getElementById('del_cat_in_use_box');
    const countEl = document.getElementById('del_cat_count');
    const reassignWrap = document.getElementById('del_cat_reassign_wrap');
    const targetSelect = document.getElementById('del_cat_target_select');
    const radioReassign = document.getElementById('radio_reassign');
    const radioDeleteAll = document.getElementById('radio_delete_all');

    const activeCount = Number(cat.active_expenses_count || 0);
    const otherCategories = allExpenseCategories.filter(item => Number(item.id) !== Number(cat.id));

    targetSelect.innerHTML = '';
    otherCategories.forEach(item => {
        const opt = document.createElement('option');
        opt.value = item.id;
        opt.textContent = item.name;
        targetSelect.appendChild(opt);
    });

    if (activeCount > 0) {
        inUseBox.classList.remove('hidden');
        countEl.textContent = activeCount;

        if (otherCategories.length > 0) {
            reassignWrap.classList.remove('hidden');
            radioReassign.checked = true;
        } else {
            reassignWrap.classList.add('hidden');
            radioDeleteAll.checked = true;
        }
    } else {
        inUseBox.classList.add('hidden');
        radioReassign.checked = false;
        radioDeleteAll.checked = false;
    }

    window.openModal('modalDeleteCategory');
}
</script>
@endpush
@endsection
