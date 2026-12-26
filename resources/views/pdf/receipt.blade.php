<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <title>{{ $payment->receipt_no }} - Resit Rasmi</title>
    <style>
        @page { margin: 28px 34px; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11.5px; color: #1e293b; line-height: 1.45; margin: 0; padding: 0; }
        .header-bar { background-color: #0f172a; color: #ffffff; padding: 18px 22px; border-bottom: 4px solid #10b981; }
        .title { font-size: 18px; font-weight: bold; margin: 0; }
        .subtitle { font-size: 10.5px; color: #cbd5e1; margin-top: 3px; }
        .paid-stamp { background-color: #059669; color: #ffffff; padding: 7px 14px; font-size: 12px; font-weight: bold; border-radius: 4px; text-align: center; letter-spacing: 0.6px; }
        table.layout { width: 100%; border-collapse: collapse; }
        .meta-card { border: 1px solid #cbd5e1; background-color: #f0fdf4; border-radius: 5px; padding: 12px 15px; margin-top: 16px; }
        .label-sm { font-size: 9.5px; text-transform: uppercase; color: #64748b; font-weight: bold; }
        .val-lg { font-size: 13px; font-weight: bold; color: #0f172a; }
        table.receipt-table { width: 100%; border-collapse: collapse; margin-top: 18px; }
        table.receipt-table th { background-color: #0f172a; color: #ffffff; padding: 9px 11px; font-size: 10.5px; text-transform: uppercase; text-align: left; }
        table.receipt-table td { padding: 10px 11px; border-bottom: 1px solid #e2e8f0; }
        table.receipt-table tr.paid-total td { background-color: #dcfce7; color: #065f46; font-weight: bold; font-size: 13px; border-top: 2px solid #059669; border-bottom: 2px solid #059669; }
        .text-right { text-align: right; }
        .verify-box { border: 1px solid #cbd5e1; border-radius: 5px; padding: 12px 15px; margin-top: 20px; background-color: #ffffff; }
        .footer { margin-top: 26px; padding-top: 10px; border-top: 1px solid #e2e8f0; font-size: 9.5px; color: #64748b; text-align: center; }
    </style>
</head>
<body>
    <div class="header-bar">
        <table class="layout">
            <tr>
                <td style="width: 66%;">
                    <div class="title">PUSAT TUISYEN CELIK ILMU MA &amp; MIOR</div>
                    <div class="subtitle">{{ __('ui.center_address') }}</div>
                    <div class="subtitle">Tel: 013-6264160 | Portal Pengurusan Kewangan Rasmi</div>
                </td>
                <td style="width: 34%; text-align: right; vertical-align: middle;">
                    <div class="paid-stamp">{{ app()->getLocale() === 'en' ? 'OFFICIAL RECEIPT (PAID)' : 'RESIT RASMI (LUNAS)' }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="meta-card">
        <table class="layout">
            <tr>
                <td style="width: 55%; vertical-align: top;">
                    <div class="label-sm">{{ app()->getLocale() === 'en' ? 'Received From' : 'Diterima Daripada' }}</div>
                    <div class="val-lg">{{ $invoice->student?->guardian?->name ?? $payment->submitter?->name ?? '-' }}</div>
                    <div style="font-size: 10.5px; color: #334155; margin-top: 4px;">
                        <strong>{{ app()->getLocale() === 'en' ? 'Student' : 'Murid' }}:</strong> {{ $invoice->student?->full_name ?? '-' }} ({{ $invoice->student?->student_code ?? '-' }})<br>
                        <strong>{{ app()->getLocale() === 'en' ? 'Package' : 'Pakej' }}:</strong> {{ $invoice->student?->program?->code ?? '-' }} - {{ $invoice->student?->program?->name ?? '-' }}<br>
                        <strong>{{ app()->getLocale() === 'en' ? 'School' : 'Sekolah' }}:</strong> {{ $invoice->student?->school_name ?? '-' }}
                    </div>
                </td>
                <td style="width: 45%; vertical-align: top; text-align: right;">
                    <div class="label-sm">{{ app()->getLocale() === 'en' ? 'Official Receipt No.' : 'No. Resit Rasmi' }}</div>
                    <div class="val-lg" style="color: #059669; font-size: 15px;">{{ $payment->receipt_no }}</div>
                    <div style="font-size: 10.5px; margin-top: 6px;">
                        <strong>{{ app()->getLocale() === 'en' ? 'Invoice Ref' : 'Rujukan Invois' }}:</strong> {{ $invoice->invoice_no }}<br>
                        <strong>{{ app()->getLocale() === 'en' ? 'Payment Date' : 'Tarikh Bayaran' }}:</strong> {{ $payment->payment_date?->format('d/m/Y') }}<br>
                        <strong>{{ app()->getLocale() === 'en' ? 'Method' : 'Kaedah Bayaran' }}:</strong> {{ strtoupper(str_replace('_', ' ', $payment->payment_method)) }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <table class="receipt-table">
        <thead>
            <tr>
                <th style="width: 8%;">#</th>
                <th style="width: 64%;">{{ app()->getLocale() === 'en' ? 'Payment Particulars' : 'Keterangan Pembayaran Yuran' }}</th>
                <th style="width: 28%;" class="text-right">{{ app()->getLocale() === 'en' ? 'Amount (RM)' : 'Jumlah (RM)' }}</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Yuran Asas Transit &amp; Pengurusan ({{ $invoice->billing_month }})</td>
                <td class="text-right">{{ number_format((float) $invoice->base_amount, 2) }}</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Yuran Kelas Bimbingan &amp; Tuisyen Subjek ({{ $invoice->billing_month }})</td>
                <td class="text-right">{{ number_format((float) $invoice->tuition_amount, 2) }}</td>
            </tr>
            @if((float) $invoice->overtime_amount > 0)
                <tr>
                    <td>3</td>
                    <td>Caj Penjagaan Lewat Masa (Overtime)</td>
                    <td class="text-right">{{ number_format((float) $invoice->overtime_amount, 2) }}</td>
                </tr>
            @endif
            <tr class="paid-total">
                <td colspan="2" class="text-right">{{ app()->getLocale() === 'en' ? 'TOTAL VERIFIED PAYMENT' : 'JUMLAH BAYARAN DISAHKAN' }}</td>
                <td class="text-right">RM {{ number_format((float) $payment->amount_paid, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="verify-box">
        <table class="layout">
            <tr>
                <td style="width: 72%; vertical-align: middle;">
                    <div class="label-sm">{{ app()->getLocale() === 'en' ? 'Digital Approval & Audit Trail' : 'Pengesahan Pentadbiran & Jejak Audit' }}</div>
                    <div style="font-size: 11px; margin-top: 5px;">
                        <strong>{{ app()->getLocale() === 'en' ? 'Approved By' : 'Disahkan Oleh' }}:</strong> {{ $payment->verifier?->name ?? 'Pentadbir Kewangan' }}<br>
                        <strong>{{ app()->getLocale() === 'en' ? 'Verified Timestamp' : 'Tarikh & Masa Kelulusan' }}:</strong> {{ $payment->verified_at?->format('d/m/Y h:i A') ?? '-' }}<br>
                        <strong>{{ app()->getLocale() === 'en' ? 'Remarks' : 'Catatan Semakan' }}:</strong> {{ $payment->remarks ?? 'Bayaran penuh diterima dan disahkan.' }}
                    </div>
                </td>
                <td style="width: 28%; text-align: right; vertical-align: middle;">
                    @if($qrCode)
                        <img src="{{ $qrCode }}" alt="QR Official Receipt" style="width: 96px; height: 96px; border: 1px solid #10b981; padding: 3px;">
                        <div style="font-size: 8.5px; color: #059669; font-weight: bold; margin-top: 2px;">IMBAS UNTUK SAHKAN RESIT</div>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Terima kasih atas pembayaran anda. Resit rasmi ini dijana oleh sistem <strong>Celik Ilmu FinTrack</strong> pada {{ $generatedAt->format('d/m/Y h:i A') }}.
    </div>
</body>
</html>
