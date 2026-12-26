<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <title>{{ $invoice->invoice_no }} - Celik Ilmu FinTrack</title>
    <style>
        @page { margin: 28px 34px; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11.5px; color: #1e293b; line-height: 1.45; margin: 0; padding: 0; }
        .top-bar { background-color: #0f172a; color: #ffffff; padding: 18px 22px; border-bottom: 4px solid #f59e0b; }
        .brand-title { font-size: 18px; font-weight: bold; letter-spacing: 0.4px; margin: 0; }
        .brand-sub { font-size: 10.5px; color: #cbd5e1; margin-top: 3px; }
        .doc-badge { background-color: #1e3a8a; color: #ffffff; border: 1px solid #60a5fa; padding: 6px 12px; font-size: 12px; font-weight: bold; text-align: center; border-radius: 4px; }
        .section-box { border: 1px solid #cbd5e1; border-radius: 5px; padding: 12px 14px; margin-top: 16px; background-color: #f8fafc; }
        .label-muted { font-size: 9.5px; text-transform: uppercase; color: #64748b; font-weight: bold; letter-spacing: 0.5px; }
        .val-strong { font-size: 12px; font-weight: bold; color: #0f172a; margin-top: 2px; }
        table.layout { width: 100%; border-collapse: collapse; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 18px; }
        table.items th { background-color: #1e3a8a; color: #ffffff; padding: 9px 11px; font-size: 10.5px; text-transform: uppercase; text-align: left; }
        table.items td { padding: 10px 11px; border-bottom: 1px solid #e2e8f0; font-size: 11.5px; }
        table.items tr.total-row td { background-color: #eff6ff; font-weight: bold; font-size: 13px; color: #1e3a8a; border-top: 2px solid #1e3a8a; border-bottom: 2px solid #1e3a8a; }
        .text-right { text-align: right; }
        .status-pill { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 10px; font-weight: bold; text-transform: uppercase; }
        .status-paid { background-color: #dcfce7; color: #166534; }
        .status-pending { background-color: #fef3c7; color: #92400e; }
        .status-unpaid { background-color: #fee2e2; color: #991b1b; }
        .bank-box { border: 1px dashed #94a3b8; background-color: #ffffff; padding: 12px 14px; border-radius: 5px; margin-top: 20px; }
        .footer-note { margin-top: 26px; padding-top: 10px; border-top: 1px solid #e2e8f0; font-size: 9.5px; color: #64748b; text-align: center; }
    </style>
</head>
<body>
    <div class="top-bar">
        <table class="layout">
            <tr>
                <td style="width: 68%;">
                    <div class="brand-title">PUSAT TUISYEN CELIK ILMU MA &amp; MIOR</div>
                    <div class="brand-sub">{{ __('ui.center_address') }}</div>
                    <div class="brand-sub">Tel: 013-6264160 | E-mel: kewangan@celikilmu.com | Portal: Celik Ilmu FinTrack</div>
                </td>
                <td style="width: 32%; text-align: right; vertical-align: middle;">
                    <div class="doc-badge">{{ app()->getLocale() === 'en' ? 'MONTHLY FEE INVOICE' : 'INVOIS YURAN BULANAN' }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section-box">
        <table class="layout">
            <tr>
                <td style="width: 56%; vertical-align: top;">
                    <div class="label-muted">{{ app()->getLocale() === 'en' ? 'Billed To (Parent / Guardian)' : 'Dibilkan Kepada (Ibu Bapa / Penjaga)' }}</div>
                    <div class="val-strong">{{ $invoice->student?->guardian?->name ?? '-' }}</div>
                    <div style="font-size: 10.5px; color: #334155; margin-top: 3px;">
                        {{ $invoice->student?->guardian?->phone ?? '-' }} &bull; {{ $invoice->student?->guardian?->email ?? '-' }}<br>
                        {{ $invoice->student?->guardian?->address ?? 'Taman Desa Jasmin, 71800 Bandar Baru Nilai, Negeri Sembilan' }}
                    </div>
                    <div style="margin-top: 10px;">
                        <span class="label-muted">{{ app()->getLocale() === 'en' ? 'Student' : 'Nama Murid' }}:</span>
                        <strong>{{ $invoice->student?->full_name ?? '-' }}</strong> ({{ $invoice->student?->student_code ?? '-' }})<br>
                        <span class="label-muted">{{ app()->getLocale() === 'en' ? 'Package' : 'Pakej Berdaftar' }}:</span>
                        {{ $invoice->student?->program?->code ?? '-' }} - {{ $invoice->student?->program?->name ?? '-' }}
                    </div>
                </td>
                <td style="width: 44%; vertical-align: top; text-align: right;">
                    <div class="label-muted">{{ app()->getLocale() === 'en' ? 'Invoice Number' : 'Nombor Invois' }}</div>
                    <div class="val-strong" style="font-size: 14px; color: #1e3a8a;">{{ $invoice->invoice_no }}</div>

                    <div style="margin-top: 7px; font-size: 10.5px;">
                        <strong>{{ app()->getLocale() === 'en' ? 'Billing Cycle' : 'Bulan Pengebilan' }}:</strong> {{ $invoice->billing_month }}<br>
                        <strong>{{ app()->getLocale() === 'en' ? 'Issue Date' : 'Tarikh Dikeluarkan' }}:</strong> {{ $invoice->issue_date?->format('d/m/Y') }}<br>
                        <strong>{{ app()->getLocale() === 'en' ? 'Due Date' : 'Tarikh Akhir Bayaran' }}:</strong> {{ $invoice->due_date?->format('d/m/Y') }}
                    </div>

                    <div style="margin-top: 8px;">
                        @php
                            $pillClass = match($invoice->status) {
                                'paid' => 'status-paid',
                                'pending' => 'status-pending',
                                default => 'status-unpaid',
                            };
                        @endphp
                        <span class="status-pill {{ $pillClass }}">{{ strtoupper($invoice->status) }}</span>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th style="width: 8%;">#</th>
                <th style="width: 64%;">{{ app()->getLocale() === 'en' ? 'Fee Description' : 'Butiran Caj & Yuran Bulanan' }}</th>
                <th style="width: 28%;" class="text-right">{{ app()->getLocale() === 'en' ? 'Amount (RM)' : 'Jumlah (RM)' }}</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>
                    <strong>{{ app()->getLocale() === 'en' ? 'Base Transit / Management Fee' : 'Yuran Asas Transit & Pengurusan Murid' }}</strong><br>
                    <span style="font-size: 10px; color: #64748b;">{{ $invoice->student?->program?->name ?? '-' }} ({{ $invoice->billing_month }})</span>
                </td>
                <td class="text-right">{{ number_format((float) $invoice->base_amount, 2) }}</td>
            </tr>
            <tr>
                <td>2</td>
                <td>
                    <strong>{{ app()->getLocale() === 'en' ? 'Monthly Academic Tuition Fee' : 'Yuran Kelas Bimbingan & Tuisyen Subjek' }}</strong><br>
                    <span style="font-size: 10px; color: #64748b;">{{ app()->getLocale() === 'en' ? 'Monthly learning modules & guidance classes' : 'Kelas bimbingan berkala & bahan latih tubi bulanan' }}</span>
                </td>
                <td class="text-right">{{ number_format((float) $invoice->tuition_amount, 2) }}</td>
            </tr>
            <tr>
                <td>3</td>
                <td>
                    <strong>{{ app()->getLocale() === 'en' ? 'Late Pick-Up / Overtime Care Charge' : 'Caj Penjagaan Lewat Masa (Overtime)' }}</strong><br>
                    <span style="font-size: 10px; color: #64748b;">{{ app()->getLocale() === 'en' ? 'After 6:30 PM supervision adjustment (if applicable)' : 'Pelarasan penjagaan selepas jam 6:30 petang (jika berkaitan)' }}</span>
                </td>
                <td class="text-right">{{ number_format((float) $invoice->overtime_amount, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td colspan="2" class="text-right">{{ app()->getLocale() === 'en' ? 'TOTAL AMOUNT PAYABLE' : 'JUMLAH KESELURUHAN PERLU DIBAYAR' }}</td>
                <td class="text-right">RM {{ number_format((float) $invoice->total_amount, 2) }}</td>
            </tr>
        </tbody>
    </table>

    @if($invoice->notes)
        <div style="margin-top: 12px; font-size: 10.5px; color: #334155;">
            <strong>{{ app()->getLocale() === 'en' ? 'Notes' : 'Catatan Pentadbiran' }}:</strong> {{ $invoice->notes }}
        </div>
    @endif

    <div class="bank-box">
        <table class="layout">
            <tr>
                <td style="width: 72%; vertical-align: middle;">
                    <div class="label-muted">{{ app()->getLocale() === 'en' ? 'Payment Instructions' : 'Panduan Pembayaran Yuran' }}</div>
                    <div style="margin-top: 4px; font-size: 11px;">
                        <strong>Bank Islam Malaysia Berhad (BIMB):</strong> 1202-9010-0845-22<br>
                        <strong>Penama Akaun:</strong> PUSAT TUISYEN CELIK ILMU MA &amp; MIOR<br>
                        <strong>Rujukan Pindahan:</strong> Sila nyatakan <strong>{{ $invoice->invoice_no }}</strong> dan muat naik resit bayaran di dalam portal <em>Celik Ilmu FinTrack</em> untuk kelulusan resit rasmi.
                    </div>
                </td>
                <td style="width: 28%; text-align: right; vertical-align: middle;">
                    @if($qrCode)
                        <img src="{{ $qrCode }}" alt="QR Verification" style="width: 92px; height: 92px; border: 1px solid #cbd5e1; padding: 3px;">
                        <div style="font-size: 8.5px; color: #64748b; margin-top: 2px;">Kod QR Semakan Invois</div>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="footer-note">
        Dokumen ini dijana secara berkomputer melalui sistem <strong>Celik Ilmu FinTrack</strong> pada {{ $generatedAt->format('d/m/Y h:i A') }}. Tandatangan fizikal tidak diperlukan.
    </div>
</body>
</html>
