<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kewangan {{ $selectedYear }} - Celik Ilmu FinTrack</title>
    <style>
        @page { margin: 24px 28px; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 10px; color: #1e293b; line-height: 1.38; margin: 0; }
        .header { background-color: #0f172a; color: #ffffff; padding: 14px 18px; border-bottom: 4px solid #f59e0b; }
        .h-title { font-size: 15px; font-weight: bold; margin: 0; }
        .h-sub { font-size: 9.5px; color: #cbd5e1; margin-top: 2px; }
        table.full { width: 100%; border-collapse: collapse; }
        .kpi-table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        .kpi-cell { border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 8px 10px; width: 25%; }
        .kpi-label { font-size: 8.5px; text-transform: uppercase; color: #64748b; font-weight: bold; }
        .kpi-val { font-size: 12.5px; font-weight: bold; color: #0f172a; margin-top: 3px; }
        h3.sec-title { font-size: 11px; color: #1e3a8a; text-transform: uppercase; border-bottom: 1.5px solid #1e3a8a; padding-bottom: 3px; margin: 16px 0 7px 0; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background-color: #1e3a8a; color: #ffffff; padding: 6px 7px; font-size: 9px; text-transform: uppercase; text-align: left; }
        table.data td { padding: 5.5px 7px; border-bottom: 1px solid #e2e8f0; font-size: 9.5px; }
        table.data tr.sum-row td { background-color: #eff6ff; font-weight: bold; border-top: 1.5px solid #1e3a8a; border-bottom: 1.5px solid #1e3a8a; color: #0f172a; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .pos { color: #166534; font-weight: bold; }
        .neg { color: #991b1b; font-weight: bold; }
        .sign-box { margin-top: 18px; border: 1px solid #cbd5e1; padding: 10px 12px; page-break-inside: avoid; }
    </style>
</head>
<body>
    <div class="header">
        <table class="full">
            <tr>
                <td style="width: 72%;">
                    <div class="h-title">PENYATA KEWANGAN &amp; ALIRAN TUNAI PUSAT TUISYEN CELIK ILMU MA &amp; MIOR</div>
                    <div class="h-sub">Tempoh Laporan: {{ $selectedMonth ? 'Bulan ' . $selectedMonth : 'Tahun Kewangan Penuh ' . $selectedYear . ' (12 Bulan)' }} | Dijana: {{ $generatedAt->format('d/m/Y h:i A') }}</div>
                </td>
                <td style="width: 28%; text-align: right; font-size: 9.5px; color: #fde68a; font-weight: bold;">
                    LAPORAN PENGURUSAN RASMI<br>CELIK ILMU FINTRACK
                </td>
            </tr>
        </table>
    </div>

    <table class="kpi-table">
        <tr>
            <td class="kpi-cell">
                <div class="kpi-label">Jumlah Yuran Dibilkan</div>
                <div class="kpi-val">RM {{ number_format($totals['total_billed'], 2) }}</div>
            </td>
            <td class="kpi-cell">
                <div class="kpi-label">Kutipan Yuran Disahkan</div>
                <div class="kpi-val" style="color: #166534;">RM {{ number_format($totals['collected_revenue'], 2) }}</div>
            </td>
            <td class="kpi-cell">
                <div class="kpi-label">Jumlah Belanja Operasi</div>
                <div class="kpi-val" style="color: #b45309;">RM {{ number_format($totals['operating_expenses'], 2) }}</div>
            </td>
            <td class="kpi-cell">
                <div class="kpi-label">Lebihan / Untung Bersih</div>
                <div class="kpi-val {{ $totals['net_surplus'] >= 0 ? 'pos' : 'neg' }}">RM {{ number_format($totals['net_surplus'], 2) }}</div>
            </td>
        </tr>
    </table>

    <h3 class="sec-title">1. Penyata Untung Rugi &amp; Kadar Kutipan Bulanan ({{ $selectedYear }})</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Bulan</th>
                <th class="text-center">Bil. Invois</th>
                <th class="text-right">Dibilkan (RM)</th>
                <th class="text-right">Kutipan Sah (RM)</th>
                <th class="text-right">Tunggakan (RM)</th>
                <th class="text-right">Belanja Operasi (RM)</th>
                <th class="text-right">Untung Bersih (RM)</th>
                <th class="text-right">Kadar (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($monthlyPnl as $row)
                <tr>
                    <td><strong>{{ $row['label'] }}</strong></td>
                    <td class="text-center">{{ $row['invoices_count'] }}</td>
                    <td class="text-right">{{ number_format($row['total_billed'], 2) }}</td>
                    <td class="text-right">{{ number_format($row['collected_revenue'], 2) }}</td>
                    <td class="text-right">{{ number_format($row['outstanding_amount'], 2) }}</td>
                    <td class="text-right">{{ number_format($row['operating_expenses'], 2) }}</td>
                    <td class="text-right {{ $row['net_surplus'] >= 0 ? 'pos' : 'neg' }}">{{ number_format($row['net_surplus'], 2) }}</td>
                    <td class="text-right">{{ number_format($row['collection_rate'], 1) }}%</td>
                </tr>
            @endforeach
            <tr class="sum-row">
                <td>JUMLAH KESELURUHAN</td>
                <td class="text-center">{{ $totals['invoices_count'] }}</td>
                <td class="text-right">{{ number_format($totals['total_billed'], 2) }}</td>
                <td class="text-right">{{ number_format($totals['collected_revenue'], 2) }}</td>
                <td class="text-right">{{ number_format($totals['outstanding_amount'], 2) }}</td>
                <td class="text-right">{{ number_format($totals['operating_expenses'], 2) }}</td>
                <td class="text-right">{{ number_format($totals['net_surplus'], 2) }}</td>
                <td class="text-right">{{ number_format($totals['collection_rate'], 1) }}%</td>
            </tr>
        </tbody>
    </table>

    <table class="full" style="margin-top: 8px;">
        <tr>
            <td style="width: 49%; vertical-align: top; padding-right: 6px;">
                <h3 class="sec-title">2. Kutipan Mengikut Pakej Program</h3>
                <table class="data">
                    <thead>
                        <tr>
                            <th>Pakej</th>
                            <th class="text-center">Murid</th>
                            <th class="text-right">Kutipan (RM)</th>
                            <th class="text-right">Tunggakan (RM)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($programPerformance as $prog)
                            <tr>
                                <td><strong>{{ $prog->code }}</strong><br><span style="font-size: 8.5px; color: #64748b;">{{ $prog->name }}</span></td>
                                <td class="text-center">{{ $prog->active_students }}</td>
                                <td class="text-right">{{ number_format((float) $prog->collected_amount, 2) }}</td>
                                <td class="text-right">{{ number_format((float) $prog->outstanding_amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
            <td style="width: 51%; vertical-align: top; padding-left: 6px;">
                <h3 class="sec-title">3. Perbelanjaan Operasi vs Peruntukan Bajet</h3>
                <table class="data">
                    <thead>
                        <tr>
                            <th>Kategori Kos</th>
                            <th class="text-right">Bajet (RM)</th>
                            <th class="text-right">Belanja (RM)</th>
                            <th class="text-right">Guna (%)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($expenseBreakdown as $cat)
                            <tr>
                                <td><strong>{{ $cat['name'] }}</strong></td>
                                <td class="text-right">{{ number_format($cat['allocated_budget'], 2) }}</td>
                                <td class="text-right">{{ number_format($cat['total_spent'], 2) }}</td>
                                <td class="text-right">{{ number_format($cat['utilization'], 1) }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
        </tr>
    </table>

    <div class="sign-box">
        <table class="full">
            <tr>
                <td style="width: 74%; vertical-align: middle;">
                    <strong>Pengesahan Laporan Kewangan:</strong><br>
                    Dijana oleh: <strong>{{ $generatedBy?->name ?? 'Pentadbir Sistem' }}</strong> ({{ $generatedBy?->email ?? '-' }})<br>
                    Semua angka dikira secara langsung daripada pangkalan data transaksi <em>Celik Ilmu FinTrack</em> mengikut piawaian perakaunan tunai pusat tuisyen.
                </td>
                <td style="width: 26%; text-align: right; vertical-align: middle;">
                    @if($qrCode)
                        <img src="{{ $qrCode }}" alt="QR Audit Report" style="width: 74px; height: 74px; border: 1px solid #cbd5e1; padding: 2px;">
                    @endif
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
