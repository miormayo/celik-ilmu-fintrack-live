@extends('layouts.app')

@section('title', __('ui.nav_reports'))
@section('header', __('ui.nav_reports'))

@php
    $isEn = app()->getLocale() === 'en';
    $queryParams = array_filter([
        'year' => $selectedYear,
        'month' => $selectedMonth,
        'program_id' => $selectedProgramId,
    ]);
@endphp

@section('content')
<!-- Penapis Tahun, Bulan & Pakej + Butang Eksport Pantas -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 flex flex-col lg:flex-row lg:items-end justify-between gap-4">
    <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 flex-1">
        <div>
            <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">{{ $isEn ? 'Financial Year' : 'Tahun Kewangan' }}</label>
            <select name="year" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold">
                @foreach($availableYears as $yr)
                    <option value="{{ $yr }}" @selected($yr == $selectedYear)>{{ $yr }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">{{ $isEn ? 'Month Scope' : 'Skop Bulan' }}</label>
            <select name="month" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                <option value="">{{ $isEn ? 'Full 12 Months' : '12 Bulan Penuh' }}</option>
                @for($m = 1; $m <= 12; $m++)
                    @php $mk = sprintf('%s-%02d', $selectedYear, $m); @endphp
                    <option value="{{ $mk }}" @selected($selectedMonth === $mk)>{{ $mk }}</option>
                @endfor
            </select>
        </div>

        <div>
            <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">{{ $isEn ? 'Program Filter' : 'Tapisan Pakej' }}</label>
            <select name="program_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                <option value="">{{ $isEn ? 'All Packages' : 'Semua Pakej' }}</option>
                @foreach($programs as $p)
                    <option value="{{ $p->id }}" @selected($selectedProgramId == $p->id)>{{ $p->code }} - {{ $p->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-end gap-2">
            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">
                {{ $isEn ? 'Generate' : 'Jana Laporan' }}
            </button>
            <a href="{{ route('reports.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                Reset
            </a>
        </div>
    </form>

    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('reports.export-pdf', $queryParams) }}" class="px-3.5 py-2 rounded-lg bg-rose-700 hover:bg-rose-800 text-white text-xs font-bold shadow-sm">
            &#128196; {{ $isEn ? 'Export A4 PDF' : 'Muat Turun PDF' }}
        </a>
        <a href="{{ route('reports.export-csv', array_merge($queryParams, ['type' => 'pnl'])) }}" class="px-3.5 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-sm">
            &#128202; {{ $isEn ? 'Export CSV (Excel)' : 'Eksport CSV (Excel)' }}
        </a>
    </div>
</div>

<!-- Kad KPI Ringkasan Eksekutif -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <x-stat-card :label="$isEn ? 'Total Fees Billed' : 'Jumlah Yuran Dibilkan'" :value="'RM ' . number_format($totals['total_billed'], 2)" :subtext="($isEn ? 'Collection Rate: ' : 'Kadar Kutipan: ') . number_format($totals['collection_rate'], 1) . '%'" tone="navy" />
    <x-stat-card :label="$isEn ? 'Verified Revenue' : 'Kutipan Yuran Disahkan'" :value="'RM ' . number_format($totals['collected_revenue'], 2)" :subtext="($isEn ? 'Invoices Count: ' : 'Bil. Invois: ') . $totals['invoices_count']" tone="emerald" />
    <x-stat-card :label="$isEn ? 'Operating Expenses' : 'Jumlah Belanja Operasi'" :value="'RM ' . number_format($totals['operating_expenses'], 2)" :subtext="$isEn ? 'All 6 operating cost categories' : 'Merangkumi semua kategori kos'" tone="amber" />
    <x-stat-card :label="$isEn ? 'Net Profit / Surplus' : 'Lebihan / Untung Bersih'" :value="'RM ' . number_format($totals['net_surplus'], 2)" :subtext="($isEn ? 'Outstanding: RM ' : 'Tunggakan: RM ') . number_format($totals['outstanding_amount'], 2)" :tone="$totals['net_surplus'] >= 0 ? 'emerald' : 'rose'" />
</div>

<!-- Navigasi Tab: Senarai Penyata | Carta Analitik | Pusat Eksport -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="border-b border-slate-200 px-5 pt-3 flex flex-wrap gap-2 bg-slate-50">
        <button type="button" onclick="switchReportTab('tab-pnl', this)" class="rep-tab-btn px-4 py-2.5 text-xs font-bold rounded-t-lg bg-white text-blue-900 border border-b-0 border-slate-200">
            1. {{ $isEn ? 'Profit & Loss Statement (List)' : 'Penyata Untung Rugi (Jadual)' }}
        </button>
        <button type="button" onclick="switchReportTab('tab-charts', this)" class="rep-tab-btn px-4 py-2.5 text-xs font-bold rounded-t-lg text-slate-600 hover:text-slate-900">
            2. {{ $isEn ? 'Visual Analytics (Report)' : 'Visualisasi Analitik (Carta)' }}
        </button>
        <button type="button" onclick="switchReportTab('tab-exports', this)" class="rep-tab-btn px-4 py-2.5 text-xs font-bold rounded-t-lg text-slate-600 hover:text-slate-900">
            3. {{ $isEn ? 'Document Export Center (PDF & CSV)' : 'Pusat Eksport Dokumen (PDF & CSV)' }}
        </button>
    </div>

    <!-- TAB 1: Jadual Penyata Untung Rugi 12 Bulan & Pecahan -->
    <div id="tab-pnl" class="rep-tab-pane p-5 space-y-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border border-slate-200 rounded-lg overflow-hidden">
                <thead class="bg-slate-900 text-white text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">{{ $isEn ? 'Month' : 'Bulan' }}</th>
                        <th class="px-4 py-3 text-center">{{ $isEn ? 'Bills' : 'Bil.' }}</th>
                        <th class="px-4 py-3 text-right">{{ $isEn ? 'Billed (RM)' : 'Dibilkan (RM)' }}</th>
                        <th class="px-4 py-3 text-right">{{ $isEn ? 'Collected (RM)' : 'Kutipan Sah (RM)' }}</th>
                        <th class="px-4 py-3 text-right">{{ $isEn ? 'Unpaid (RM)' : 'Tunggakan (RM)' }}</th>
                        <th class="px-4 py-3 text-right">{{ $isEn ? 'Expenses (RM)' : 'Belanja (RM)' }}</th>
                        <th class="px-4 py-3 text-right">{{ $isEn ? 'Net Surplus (RM)' : 'Untung Bersih (RM)' }}</th>
                        <th class="px-4 py-3 text-right">{{ $isEn ? 'Rate' : 'Kadar' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-xs">
                    @foreach($monthlyPnl as $row)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-2.5 font-bold text-slate-900">{{ $row['label'] }} ({{ $row['billing_month'] }})</td>
                            <td class="px-4 py-2.5 text-center">{{ $row['invoices_count'] }}</td>
                            <td class="px-4 py-2.5 text-right">{{ number_format($row['total_billed'], 2) }}</td>
                            <td class="px-4 py-2.5 text-right font-semibold text-emerald-700">{{ number_format($row['collected_revenue'], 2) }}</td>
                            <td class="px-4 py-2.5 text-right text-amber-700">{{ number_format($row['outstanding_amount'], 2) }}</td>
                            <td class="px-4 py-2.5 text-right text-rose-700">{{ number_format($row['operating_expenses'], 2) }}</td>
                            <td class="px-4 py-2.5 text-right font-bold {{ $row['net_surplus'] >= 0 ? 'text-blue-900' : 'text-rose-700' }}">
                                {{ number_format($row['net_surplus'], 2) }}
                            </td>
                            <td class="px-4 py-2.5 text-right font-semibold">{{ number_format($row['collection_rate'], 1) }}%</td>
                        </tr>
                    @endforeach
                    <tr class="bg-blue-50 font-bold text-slate-900 border-t-2 border-blue-900">
                        <td class="px-4 py-3 uppercase">{{ $isEn ? 'Grand Total' : 'Jumlah Keseluruhan' }}</td>
                        <td class="px-4 py-3 text-center">{{ $totals['invoices_count'] }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($totals['total_billed'], 2) }}</td>
                        <td class="px-4 py-3 text-right text-emerald-800">{{ number_format($totals['collected_revenue'], 2) }}</td>
                        <td class="px-4 py-3 text-right text-amber-800">{{ number_format($totals['outstanding_amount'], 2) }}</td>
                        <td class="px-4 py-3 text-right text-rose-800">{{ number_format($totals['operating_expenses'], 2) }}</td>
                        <td class="px-4 py-3 text-right text-blue-950">RM {{ number_format($totals['net_surplus'], 2) }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($totals['collection_rate'], 1) }}%</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Kutipan Mengikut Pakej -->
            <div class="border border-slate-200 rounded-xl overflow-hidden">
                <div class="bg-slate-50 px-4 py-3 border-b border-slate-200">
                    <h3 class="text-xs font-bold uppercase text-slate-700">{{ $isEn ? 'Revenue by Program Package' : 'Prestasi Kutipan Mengikut Pakej Program' }}</h3>
                </div>
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-100 text-slate-600">
                        <tr>
                            <th class="px-4 py-2.5">{{ $isEn ? 'Package' : 'Pakej' }}</th>
                            <th class="px-4 py-2.5 text-center">{{ $isEn ? 'Students' : 'Murid' }}</th>
                            <th class="px-4 py-2.5 text-right">{{ $isEn ? 'Collected' : 'Kutipan (RM)' }}</th>
                            <th class="px-4 py-2.5 text-right">{{ $isEn ? 'Unpaid' : 'Tunggakan (RM)' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($programPerformance as $prog)
                            <tr>
                                <td class="px-4 py-2.5 font-semibold text-slate-800">{{ $prog->code }} <span class="block font-normal text-slate-500">{{ $prog->name }}</span></td>
                                <td class="px-4 py-2.5 text-center">{{ $prog->active_students }}</td>
                                <td class="px-4 py-2.5 text-right font-bold text-emerald-700">{{ number_format((float) $prog->collected_amount, 2) }}</td>
                                <td class="px-4 py-2.5 text-right text-amber-700">{{ number_format((float) $prog->outstanding_amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Belanja vs Bajet -->
            <div class="border border-slate-200 rounded-xl overflow-hidden">
                <div class="bg-slate-50 px-4 py-3 border-b border-slate-200">
                    <h3 class="text-xs font-bold uppercase text-slate-700">{{ $isEn ? 'Operating Expenses vs Allocated Budget' : 'Analisis Perbelanjaan Operasi vs Peruntukan Bajet' }}</h3>
                </div>
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-100 text-slate-600">
                        <tr>
                            <th class="px-4 py-2.5">{{ $isEn ? 'Category' : 'Kategori Kos' }}</th>
                            <th class="px-4 py-2.5 text-right">{{ $isEn ? 'Budget' : 'Bajet (RM)' }}</th>
                            <th class="px-4 py-2.5 text-right">{{ $isEn ? 'Actual' : 'Sebenar (RM)' }}</th>
                            <th class="px-4 py-2.5 text-right">{{ $isEn ? 'Used' : 'Guna' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($expenseBreakdown as $cat)
                            <tr>
                                <td class="px-4 py-2.5 font-semibold text-slate-800">{{ $cat['name'] }}</td>
                                <td class="px-4 py-2.5 text-right">{{ number_format($cat['allocated_budget'], 2) }}</td>
                                <td class="px-4 py-2.5 text-right font-bold">{{ number_format($cat['total_spent'], 2) }}</td>
                                <td class="px-4 py-2.5 text-right font-semibold {{ $cat['utilization'] > 100 ? 'text-rose-600' : 'text-blue-900' }}">{{ number_format($cat['utilization'], 1) }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 2: Carta Analitik Interaktif -->
    <div id="tab-charts" class="rep-tab-pane hidden p-5 space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="border border-slate-200 rounded-xl p-4">
                <h3 class="text-sm font-bold text-slate-900 mb-3">{{ $isEn ? 'Monthly Revenue vs Expenses (' . $selectedYear . ')' : 'Perbandingan Kutipan Yuran vs Perbelanjaan (' . $selectedYear . ')' }}</h3>
                <div class="h-72">
                    <canvas id="reportCashflowChart"></canvas>
                </div>
            </div>
            <div class="border border-slate-200 rounded-xl p-4">
                <h3 class="text-sm font-bold text-slate-900 mb-3">{{ $isEn ? 'Expense Categories vs Budget' : 'Perbelanjaan Mengikut Kategori vs Bajet' }}</h3>
                <div class="h-72">
                    <canvas id="reportCategoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 3: Pusat Eksport PDF & CSV -->
    <div id="tab-exports" class="rep-tab-pane hidden p-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="border border-slate-200 rounded-xl p-5 bg-slate-50 flex flex-col justify-between">
                <div>
                    <span class="px-2.5 py-0.5 rounded bg-rose-100 text-rose-800 text-[11px] font-bold uppercase">DomPDF A4 + QR</span>
                    <h3 class="text-sm font-bold text-slate-900 mt-2">{{ $isEn ? 'Official Financial Statement (PDF)' : 'Penyata Kewangan & Untung Rugi Rasmi (PDF)' }}</h3>
                    <p class="text-xs text-slate-600 mt-1">{{ $isEn ? 'Complete A4 management report with 12-month PnL, package revenue, budget variance, and audit QR code.' : 'Dokumen A4 rasmi lengkap jadual Untung Rugi 12 bulan, kutipan mengikut pakej, varians bajet dan Kod QR audit.' }}</p>
                </div>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('reports.export-pdf', $queryParams) }}" class="px-4 py-2 rounded-lg bg-rose-700 hover:bg-rose-800 text-white text-xs font-bold">{{ $isEn ? 'Download PDF' : 'Muat Turun PDF' }}</a>
                    <a href="{{ route('reports.export-pdf', array_merge($queryParams, ['preview' => 1])) }}" target="_blank" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-semibold">{{ $isEn ? 'Preview in Browser' : 'Pratonton Pelayar' }}</a>
                </div>
            </div>

            <div class="border border-slate-200 rounded-xl p-5 bg-slate-50 flex flex-col justify-between">
                <div>
                    <span class="px-2.5 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[11px] font-bold uppercase">Excel UTF-8 CSV</span>
                    <h3 class="text-sm font-bold text-slate-900 mt-2">{{ $isEn ? 'Spreadsheet Datasets (CSV)' : 'Eksport Data Hamparan Elektronik (CSV / Excel)' }}</h3>
                    <p class="text-xs text-slate-600 mt-1">{{ $isEn ? 'Export clean aggregated PnL or detailed invoice and expense ledgers directly into Microsoft Excel.' : 'Muat turun fail CSV berformat UTF-8 untuk analisis lanjut dalam Microsoft Excel atau Google Sheets.' }}</p>
                </div>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ route('reports.export-csv', array_merge($queryParams, ['type' => 'pnl'])) }}" class="px-3.5 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold">{{ $isEn ? '12-Month PnL CSV' : 'CSV Untung Rugi' }}</a>
                    <a href="{{ route('reports.export-csv', array_merge($queryParams, ['type' => 'invoices'])) }}" class="px-3.5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">{{ $isEn ? 'Invoices CSV' : 'CSV Invois' }}</a>
                    <a href="{{ route('reports.export-csv', array_merge($queryParams, ['type' => 'expenses'])) }}" class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold">{{ $isEn ? 'Expenses CSV' : 'CSV Belanja' }}</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
function switchReportTab(paneId, btn) {
    document.querySelectorAll('.rep-tab-pane').forEach(el => el.classList.add('hidden'));
    document.getElementById(paneId).classList.remove('hidden');

    document.querySelectorAll('.rep-tab-btn').forEach(b => {
        b.classList.remove('bg-white', 'text-blue-900', 'border', 'border-b-0', 'border-slate-200');
        b.classList.add('text-slate-600');
    });
    btn.classList.add('bg-white', 'text-blue-900', 'border', 'border-b-0', 'border-slate-200');
    btn.classList.remove('text-slate-600');
}

document.addEventListener('DOMContentLoaded', function () {
    const isEn = document.documentElement.lang === 'en';
    const pnlRows = @json($monthlyPnl);
    const catRows = @json($expenseBreakdown);

    const cashCtx = document.getElementById('reportCashflowChart');
    if (cashCtx) {
        new Chart(cashCtx, {
            type: 'bar',
            data: {
                labels: pnlRows.map(r => r.label),
                datasets: [
                    {
                        label: isEn ? 'Collected (RM)' : 'Kutipan Sah (RM)',
                        data: pnlRows.map(r => r.collected_revenue),
                        backgroundColor: '#1e3a8a',
                        borderRadius: 4
                    },
                    {
                        label: isEn ? 'Expenses (RM)' : 'Belanja Operasi (RM)',
                        data: pnlRows.map(r => r.operating_expenses),
                        backgroundColor: '#f59e0b',
                        borderRadius: 4
                    }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }

    const catCtx = document.getElementById('reportCategoryChart');
    if (catCtx) {
        new Chart(catCtx, {
            type: 'bar',
            data: {
                labels: catRows.map(c => c.name),
                datasets: [
                    {
                        label: isEn ? 'Allocated Budget (RM)' : 'Peruntukan Bajet (RM)',
                        data: catRows.map(c => c.allocated_budget),
                        backgroundColor: '#cbd5e1',
                        borderRadius: 4
                    },
                    {
                        label: isEn ? 'Actual Spent (RM)' : 'Belanja Sebenar (RM)',
                        data: catRows.map(c => c.total_spent),
                        backgroundColor: '#059669',
                        borderRadius: 4
                    }
                ]
            },
            options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false }
        });
    }
});
</script>
@endpush
