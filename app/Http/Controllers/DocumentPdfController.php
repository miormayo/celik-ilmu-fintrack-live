<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\User;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DocumentPdfController extends Controller
{
    // Muat turun atau pratonton Penyata Invois Yuran (A4 PDF)
    public function invoice(Request $request, Invoice $invoice): Response
    {
        $user = $request->user();
        $invoice->load(['student.guardian', 'student.program', 'approvedPayment.verifier']);

        if ($user->isParent() && $invoice->student?->user_id !== $user->id) {
            abort(403, __('ui.unauthorized_access'));
        }

        $qrPayload = implode("\n", [
            'CELIK ILMU FINTRACK - INVOIS YURAN',
            'No. Invois: ' . $invoice->invoice_no,
            'Murid: ' . ($invoice->student?->full_name ?? '-'),
            'Kod Murid: ' . ($invoice->student?->student_code ?? '-'),
            'Bulan: ' . $invoice->billing_month,
            'Jumlah: RM ' . number_format((float) $invoice->total_amount, 2),
            'Status: ' . strtoupper($invoice->status),
        ]);

        $qrCode = QrCodeService::generate($qrPayload);

        $pdf = Pdf::loadView('pdf.invoice', [
            'invoice' => $invoice,
            'qrCode' => $qrCode,
            'generatedAt' => now(),
        ])->setPaper('a4', 'portrait');

        $safeName = 'Invois-' . str_replace(['/', '\\', ' '], '-', $invoice->invoice_no) . '.pdf';

        return $request->boolean('preview')
            ? $pdf->stream($safeName)
            : $pdf->download($safeName);
    }

    // Muat turun Resit Rasmi PDF (Hanya dibuka selepas bayaran diluluskan Admin)
    public function receipt(Request $request, Invoice $invoice): Response
    {
        $user = $request->user();
        $invoice->load(['student.guardian', 'student.program', 'approvedPayment.submitter', 'approvedPayment.verifier']);

        if ($user->isParent() && $invoice->student?->user_id !== $user->id) {
            abort(403, __('ui.unauthorized_access'));
        }

        $payment = $invoice->approvedPayment;

        if ($invoice->status !== 'paid' || !$payment) {
            return redirect()
                ->route('invoices.show', $invoice)
                ->with('error', __('ui.receipt_locked_until_approved'));
        }

        $qrPayload = implode("\n", [
            'CELIK ILMU FINTRACK - RESIT RASMI SAH',
            'No. Resit: ' . $payment->receipt_no,
            'No. Invois: ' . $invoice->invoice_no,
            'Murid: ' . ($invoice->student?->full_name ?? '-'),
            'Jumlah Dibayar: RM ' . number_format((float) $payment->amount_paid, 2),
            'Kaedah: ' . strtoupper($payment->payment_method),
            'Disahkan Oleh: ' . ($payment->verifier?->name ?? 'Pentadbir'),
            'Tarikh Sahkan: ' . ($payment->verified_at?->format('d/m/Y H:i') ?? '-'),
        ]);

        $qrCode = QrCodeService::generate($qrPayload);

        ActivityLog::record(
            'export_pdf',
            'payments',
            "Memuat turun Resit Rasmi PDF ({$payment->receipt_no}) bagi invois {$invoice->invoice_no}.",
            $payment->id
        );

        $pdf = Pdf::loadView('pdf.receipt', [
            'invoice' => $invoice,
            'payment' => $payment,
            'qrCode' => $qrCode,
            'generatedAt' => now(),
        ])->setPaper('a4', 'portrait');

        $safeName = str_replace(['/', '\\', ' '], '-', $payment->receipt_no) . '.pdf';

        return $request->boolean('preview')
            ? $pdf->stream($safeName)
            : $pdf->download($safeName);
    }

    // Muat turun Kad Pengesahan Profil & QR Pengguna (A4 PDF)
    public function userCard(Request $request, ?User $user = null): Response
    {
        $actor = $request->user();
        $target = $user ?? $actor;

        if ($actor->isParent() && $target->id !== $actor->id) {
            abort(403, __('ui.unauthorized_access'));
        }

        $target->load(['students.program']);

        $qrPayload = implode("\n", [
            'CELIK ILMU FINTRACK - KAD PENGESAHAN AKAUN',
            'ID Akaun: #' . $target->id,
            'Nama: ' . $target->name,
            'E-mel: ' . $target->email,
            'Peranan: ' . strtoupper($target->role),
            'Status: ' . strtoupper($target->status),
        ]);

        $qrCode = QrCodeService::generate($qrPayload);

        $pdf = Pdf::loadView('pdf.user-card', [
            'user' => $target,
            'qrCode' => $qrCode,
            'generatedAt' => now(),
        ])->setPaper('a4', 'portrait');

        $safeName = 'Kad-Profil-FinTrack-' . $target->id . '.pdf';

        return $request->boolean('preview')
            ? $pdf->stream($safeName)
            : $pdf->download($safeName);
    }
}
