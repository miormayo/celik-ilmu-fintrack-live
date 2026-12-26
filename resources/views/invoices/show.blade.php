@extends('layouts.app')

@section('title', $invoice->invoice_no)
@section('header', ($isEn = app()->getLocale() === 'en') ? 'Invoice & Payment Verification Slip' : 'Slip Pengesahan Invois & Resit Bayaran')

@php
    $isAdmin = auth()->user()->isAdmin();
    $pendingPayment = $invoice->payments->where('approval_status', 'pending')->sortByDesc('id')->first();
@endphp

@section('content')
<div class="flex items-center justify-between">
    <a href="{{ route('invoices.index') }}" class="text-xs font-semibold text-slate-600 hover:text-blue-900">
        &larr; {{ $isEn ? 'Back to Invoices List' : 'Kembali ke Senarai Invois' }}
    </a>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('invoices.pdf', $invoice) }}" class="px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-800 shadow-sm">
            {{ $isEn ? 'Download Invoice (PDF)' : 'Muat Turun Bil Invois (PDF)' }}
        </a>
        @if($invoice->status === 'paid' && $approvedPayment)
            <a href="{{ route('invoices.receipt-pdf', $invoice) }}" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm">
                &#10003; {{ $isEn ? 'Download Official Receipt (PDF)' : 'Muat Turun Resit Rasmi (PDF)' }}
            </a>
        @else
            <span class="px-3.5 py-2 rounded-lg bg-slate-200 text-slate-500 text-xs font-semibold cursor-not-allowed" title="{{ __('ui.receipt_locked_until_approved') }}">
                &#128274; {{ $isEn ? 'Official Receipt PDF (Locked)' : 'Resit Rasmi PDF (Dikunci)' }}
            </span>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Slip Rasmi Invois & Resit (Kiri) -->
    <div class="lg:col-span-8 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="ft-sidebar text-white p-6 border-b-4 {{ $invoice->status === 'paid' ? 'border-emerald-500' : 'border-amber-500' }} flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-amber-300">{{ __('ui.center_name') }}</p>
                    <h2 class="text-xl font-bold mt-1">{{ $invoice->invoice_no }}</h2>
                    @if($approvedPayment)
                        <p class="text-xs text-emerald-300 font-semibold mt-0.5">{{ $isEn ? 'Official Receipt:' : 'No. Resit Rasmi:' }} {{ $approvedPayment->receipt_no }}</p>
                    @endif
                </div>
                <div class="text-left sm:text-right">
                    <x-status-badge :status="$invoice->status" />
                    <p class="text-xs text-slate-300 mt-1.5">{{ $isEn ? 'Cycle:' : 'Bulan:' }} <strong>{{ $invoice->billing_month }}</strong></p>
                </div>
            </div>

            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-6 items-center bg-slate-50 rounded-xl p-4 border border-slate-200">
                    <div class="sm:col-span-8 space-y-2 text-xs">
                        <div>
                            <span class="text-slate-400 uppercase font-bold block">{{ $isEn ? 'Student Details' : 'Maklumat Murid' }}</span>
                            <span class="text-sm font-bold text-slate-900">{{ $invoice->student?->full_name ?? '-' }}</span>
                            <span class="text-slate-500">({{ $invoice->student?->student_code ?? '-' }})</span>
                        </div>
                        <div>
                            <span class="text-slate-400 uppercase font-bold block">{{ $isEn ? 'Parent / Guardian' : 'Ibu Bapa / Penjaga' }}</span>
                            <span class="font-semibold text-slate-800">{{ $invoice->student?->guardian?->name ?? '-' }}</span>
                            <span class="text-slate-500">&bull; {{ $invoice->student?->guardian?->phone ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 uppercase font-bold block">{{ $isEn ? 'Enrolled Package & Dates' : 'Pakej & Tarikh Penting' }}</span>
                            <span class="text-slate-700">{{ $invoice->student?->program?->code ?? '-' }} ({{ $invoice->student?->program?->name ?? '-' }})</span><br>
                            <span class="text-slate-500">{{ $isEn ? 'Issued:' : 'Tarikh Bil:' }} {{ $invoice->issue_date?->format('d/m/Y') }} &bull; {{ $isEn ? 'Due:' : 'Tarikh Akhir:' }} {{ $invoice->due_date?->format('d/m/Y') }}</span>
                        </div>
                    </div>
                    <div class="sm:col-span-4 flex flex-col items-center justify-center">
                        @if($qrCode)
                            <img src="{{ $qrCode }}" alt="QR Verification" class="w-28 h-28 bg-white p-1.5 rounded-lg border border-slate-200">
                            <span class="text-[10px] text-slate-500 mt-1 font-semibold">{{ $isEn ? 'Digital Verification QR' : 'Kod QR Pengesahan' }}</span>
                        @endif
                    </div>
                </div>

                <!-- Jadual Pecahan Yuran -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border border-slate-200 rounded-lg overflow-hidden">
                        <thead class="bg-slate-900 text-white text-xs uppercase">
                            <tr>
                                <th class="px-4 py-2.5 text-left">#</th>
                                <th class="px-4 py-2.5 text-left">{{ $isEn ? 'Fee Item Description' : 'Butiran Caj & Yuran Bulanan' }}</th>
                                <th class="px-4 py-2.5 text-right">{{ $isEn ? 'Amount (RM)' : 'Jumlah (RM)' }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <tr>
                                <td class="px-4 py-3 text-xs">1</td>
                                <td class="px-4 py-3 text-xs font-medium text-slate-800">{{ $isEn ? 'Base Transit & Student Management Fee' : 'Yuran Asas Transit & Pengurusan Murid' }}</td>
                                <td class="px-4 py-3 text-xs text-right font-semibold">{{ number_format((float) $invoice->base_amount, 2) }}</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 text-xs">2</td>
                                <td class="px-4 py-3 text-xs font-medium text-slate-800">{{ $isEn ? 'Academic Subject Tuition Fee' : 'Yuran Kelas Bimbingan & Tuisyen Subjek' }}</td>
                                <td class="px-4 py-3 text-xs text-right font-semibold">{{ number_format((float) $invoice->tuition_amount, 2) }}</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 text-xs">3</td>
                                <td class="px-4 py-3 text-xs font-medium text-slate-800">{{ $isEn ? 'Late Pick-Up / Overtime Adjustment' : 'Caj Penjagaan Lewat Masa (Overtime)' }}</td>
                                <td class="px-4 py-3 text-xs text-right font-semibold">{{ number_format((float) $invoice->overtime_amount, 2) }}</td>
                            </tr>
                            <tr class="bg-blue-50 font-bold text-blue-950">
                                <td colspan="2" class="px-4 py-3 text-right text-xs uppercase">{{ $isEn ? 'Total Payable' : 'Jumlah Keseluruhan' }}</td>
                                <td class="px-4 py-3 text-right text-base">RM {{ number_format((float) $invoice->total_amount, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if($invoice->notes)
                    <p class="text-xs text-slate-600 bg-slate-50 border-l-4 border-blue-800 px-3.5 py-2.5 rounded">
                        <strong>{{ $isEn ? 'Notes:' : 'Catatan:' }}</strong> {{ $invoice->notes }}
                    </p>
                @endif
            </div>
        </div>

        <!-- Sejarah Serahan Resit & Pengesahan -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">{{ $isEn ? 'Payment Submissions & Verification History' : 'Rekod Serahan Bukti Bayaran & Kelulusan' }}</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-2.5">{{ $isEn ? 'Receipt Ref' : 'No. Resit' }}</th>
                            <th class="px-4 py-2.5">{{ $isEn ? 'Date & Method' : 'Tarikh & Kaedah' }}</th>
                            <th class="px-4 py-2.5 text-right">{{ $isEn ? 'Amount' : 'Jumlah' }}</th>
                            <th class="px-4 py-2.5">{{ $isEn ? 'Proof' : 'Bukti Fail' }}</th>
                            <th class="px-4 py-2.5">{{ $isEn ? 'Approval' : 'Kelulusan' }}</th>
                            <th class="px-4 py-2.5">{{ $isEn ? 'Remarks' : 'Catatan' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($invoice->payments as $pay)
                            <tr>
                                <td class="px-4 py-3 font-mono font-bold text-slate-800">{{ $pay->receipt_no }}</td>
                                <td class="px-4 py-3">
                                    {{ $pay->payment_date?->format('d/m/Y') }}<br>
                                    <span class="text-slate-400 uppercase">{{ str_replace('_', ' ', $pay->payment_method) }}</span>
                                </td>
                                <td class="px-4 py-3 text-right font-bold">RM {{ number_format((float) $pay->amount_paid, 2) }}</td>
                                <td class="px-4 py-3">
                                    @if($pay->proof_file_path)
                                        <a href="{{ asset('storage/' . $pay->proof_file_path) }}" target="_blank" class="text-blue-800 font-bold underline">
                                            {{ $isEn ? 'Open File' : 'Lihat Resit' }}
                                        </a>
                                    @else
                                        <span class="text-slate-400">{{ $isEn ? 'Counter / Seeded' : 'Rekod Kaunter' }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <x-status-badge :status="$pay->approval_status" />
                                    @if($pay->verifier)
                                        <span class="block text-[10px] text-slate-400 mt-0.5">{{ $pay->verifier->name }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $pay->remarks ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-slate-500">{{ $isEn ? 'No payment submissions recorded yet.' : 'Belum ada bukti bayaran dimuat naik.' }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Panel Pengurusan Bayaran / Kelulusan (Kanan) -->
    <div class="lg:col-span-4 space-y-5">
        @if($isAdmin && $pendingPayment)
            <!-- Panel Kelulusan Admin (Approve / Reject seperti sampel KPPIM) -->
            <div class="bg-emerald-950 text-white rounded-xl p-5 shadow-md border-l-4 border-emerald-400">
                <h3 class="text-sm font-bold text-emerald-300">{{ $isEn ? 'Approve Payment Submission' : 'Luluskan Bukti Bayaran' }}</h3>
                <p class="text-xs text-slate-200 mt-1">
                    {{ $isEn
                        ? 'Approving ' . $pendingPayment->receipt_no . ' marks this invoice as PAID and unlocks the official PDF receipt for the parent.'
                        : 'Meluluskan ' . $pendingPayment->receipt_no . ' akan menukar status invois kepada LUNAS dan membuka muat turun Resit Rasmi PDF kepada penjaga.' }}
                </p>
                @if($pendingPayment->proof_file_path)
                    <a href="{{ asset('storage/' . $pendingPayment->proof_file_path) }}" target="_blank" class="mt-3 inline-block px-3 py-1.5 rounded bg-white/10 hover:bg-white/20 text-xs font-semibold text-amber-300">
                        &#128269; {{ $isEn ? 'Inspect Uploaded Receipt' : 'Semak Fail Resit Dimuat Naik' }}
                    </a>
                @endif
                <form method="POST" action="{{ route('payments.approve', $pendingPayment) }}" data-loading class="mt-3 space-y-2.5">
                    @csrf
                    @method('PATCH')
                    <input type="text" name="remarks" placeholder="{{ $isEn ? 'Optional verification note...' : 'Catatan pengesahan (pilihan)...' }}"
                           class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3 py-2 text-xs text-white">
                    <button type="submit" class="w-full py-2 px-4 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs transition">
                        &#10003; {{ $isEn ? 'Approve Payment Now' : 'Sahkan & Luluskan Bayaran' }}
                    </button>
                </form>
            </div>

            <div class="bg-rose-950 text-white rounded-xl p-5 shadow-md border-l-4 border-rose-400">
                <h3 class="text-sm font-bold text-rose-300">{{ $isEn ? 'Reject Payment Proof' : 'Tolak Bukti Bayaran' }}</h3>
                <p class="text-xs text-slate-200 mt-1">
                    {{ $isEn ? 'Provide a clear reason so the parent can re-upload a valid receipt.' : 'Nyatakan sebab penolakan supaya penjaga boleh memuat naik semula resit yang jelas.' }}
                </p>
                <form method="POST" action="{{ route('payments.reject', $pendingPayment) }}" data-loading class="mt-3 space-y-2.5">
                    @csrf
                    @method('PATCH')
                    <input type="text" name="remarks" required placeholder="{{ $isEn ? 'Reason (e.g. blurry slip / wrong amount)' : 'Sebab (cth: gambar kabur / jumlah tidak tepat)' }}"
                           class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3 py-2 text-xs text-white">
                    <button type="submit" class="w-full py-2 px-4 rounded-lg bg-rose-500 hover:bg-rose-400 text-white font-bold text-xs transition">
                        &times; {{ $isEn ? 'Reject Submission' : 'Tolak Bukti Bayaran' }}
                    </button>
                </form>
            </div>
        @endif

        @if($invoice->status === 'paid' && $approvedPayment)
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-5">
                <h3 class="text-sm font-bold text-emerald-900">{{ $isEn ? 'Payment Verified & Settled' : 'Bayaran Telah Disahkan Lunas' }}</h3>
                <p class="text-xs text-emerald-800 mt-1">
                    {{ $isEn
                        ? 'Verified by ' . ($approvedPayment->verifier?->name ?? 'Administrator') . '. Official A4 receipt with QR verification is unlocked.'
                        : 'Disahkan oleh ' . ($approvedPayment->verifier?->name ?? 'Pentadbir') . '. Resit Rasmi PDF berkod QR kini boleh dimuat turun.' }}
                </p>
                <div class="mt-4 flex flex-col gap-2">
                    <a href="{{ route('invoices.receipt-pdf', $invoice) }}" class="w-full text-center py-2.5 px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm">
                        {{ $isEn ? 'Download Official Receipt (PDF)' : 'Muat Turun Resit Rasmi (PDF)' }}
                    </a>
                    <a href="{{ route('invoices.receipt-pdf', ['invoice' => $invoice->id, 'preview' => 1]) }}" target="_blank" class="w-full text-center py-2 px-4 rounded-lg border border-emerald-300 bg-white text-emerald-800 text-xs font-semibold">
                        {{ $isEn ? 'Preview Receipt in Browser' : 'Pratonton Resit Dalam Pelayar' }}
                    </a>
                </div>
            </div>
        @elseif($invoice->status === 'pending' && !$isAdmin)
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-5">
                <h3 class="text-sm font-bold text-amber-900">{{ $isEn ? 'Awaiting Admin Verification' : 'Menunggu Pengesahan Pentadbir' }}</h3>
                <p class="text-xs text-amber-800 mt-1 leading-relaxed">
                    {{ $isEn
                        ? 'Your payment proof has been received. Once verified by the tuition center admin, the Official PDF Receipt download button will unlock automatically.'
                        : 'Bukti bayaran anda telah diterima dan sedang disemak oleh pentadbir pusat tuisyen. Butang muat turun Resit Rasmi PDF akan dibuka sebaik sahaja diluluskan.' }}
                </p>
            </div>
        @else
            <!-- Borang Muat Naik Bukti Bayaran (Ibu Bapa) / Rekod Kaunter (Admin) -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-bold text-slate-900">
                    {{ $isAdmin
                        ? ($isEn ? 'Record Counter / Direct Payment' : 'Rekod Bayaran Kaunter / Terus')
                        : ($isEn ? 'Submit Fee Payment Proof' : 'Hantar Bukti Pembayaran Yuran') }}
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    BIMB: <strong>1202-9010-0845-22</strong> (Pusat Tuisyen Celik Ilmu)
                </p>

                <form method="POST" action="{{ route('payments.store', $invoice) }}" enctype="multipart/form-data" data-loading class="mt-4 space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Amount Paid (RM)' : 'Jumlah Dibayar (RM)' }} *</label>
                        <input type="number" step="0.01" name="amount_paid" value="{{ number_format((float) $invoice->total_amount, 2, '.', '') }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-bold">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Payment Date' : 'Tarikh Bayaran' }} *</label>
                        <input type="date" name="payment_date" value="{{ now()->toDateString() }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Payment Method' : 'Kaedah Bayaran' }} *</label>
                        <select name="payment_method" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="fpx_transfer">FPX / DuitNow Instant Transfer</option>
                            <option value="qr_pay">DuitNow QR Pay</option>
                            <option value="cash">{{ $isEn ? 'Cash at Counter' : 'Tunai Di Kaunter' }}</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            {{ $isEn ? 'Receipt Image / PDF' : 'Fail Resit Bank (JPG/PNG/PDF)' }} {{ $isAdmin ? '' : '*' }}
                        </label>
                        <input type="file" name="proof_file" accept=".jpg,.jpeg,.png,.pdf" {{ $isAdmin ? '' : 'required' }}
                               class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 file:font-semibold">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Reference / Remarks' : 'Rujukan Bank / Catatan' }}</label>
                        <input type="text" name="remarks" placeholder="DuitNow Ref..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    </div>

                    @if($isAdmin)
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-emerald-800 cursor-pointer">
                            <input type="checkbox" name="auto_approve" value="1" checked class="rounded border-slate-300 text-emerald-600">
                            <span>{{ $isEn ? 'Approve & issue official receipt immediately' : 'Luluskan terus & buka Resit Rasmi PDF' }}</span>
                        </label>
                    @endif

                    <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold shadow-sm transition">
                        {{ $isAdmin ? ($isEn ? 'Save Payment Record' : 'Simpan Rekod Bayaran') : ($isEn ? 'Upload Payment Proof' : 'Hantar Bukti Bayaran') }}
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
