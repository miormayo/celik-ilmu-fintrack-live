<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitPaymentRequest;
use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function store(SubmitPaymentRequest $request, Invoice $invoice): RedirectResponse
    {
        $user = $request->user();
        $invoice->load('student');

        if ($user->isParent() && $invoice->student?->user_id !== $user->id) {
            abort(403, __('ui.unauthorized_access'));
        }

        if ($invoice->status === 'paid') {
            return back()->with('error', __('ui.invoice_already_paid'));
        }

        $hasPending = $invoice->payments()->where('approval_status', 'pending')->exists();
        if ($hasPending && $user->isParent()) {
            return back()->with('error', __('ui.payment_pending_exists'));
        }

        $data = $request->validated();
        $proofPath = null;

        if ($request->hasFile('proof_file')) {
            $proofPath = $request->file('proof_file')->store('payments/proofs', 'public');
        }

        $autoApprove = $user->isAdmin() && $request->boolean('auto_approve', true);

        $payment = DB::transaction(function () use ($invoice, $user, $data, $proofPath, $autoApprove) {
            $newPayment = Payment::create([
                'receipt_no' => Payment::generateReceiptNo($invoice->billing_month),
                'invoice_id' => $invoice->id,
                'submitted_by' => $user->id,
                'verified_by' => $autoApprove ? $user->id : null,
                'amount_paid' => $data['amount_paid'],
                'payment_date' => $data['payment_date'],
                'payment_method' => $data['payment_method'],
                'proof_file_path' => $proofPath,
                'approval_status' => $autoApprove ? 'approved' : 'pending',
                'remarks' => $data['remarks'] ?? null,
                'verified_at' => $autoApprove ? now() : null,
            ]);

            $invoice->update([
                'status' => $autoApprove ? 'paid' : 'pending',
            ]);

            return $newPayment;
        });

        ActivityLog::record(
            $autoApprove ? 'approve' : 'create',
            'payments',
            $autoApprove
                ? "Merekod & meluluskan terus bayaran {$payment->receipt_no} bagi invois {$invoice->invoice_no}."
                : "Memuat naik bukti bayaran ({$payment->receipt_no}) bagi invois {$invoice->invoice_no} untuk semakan pentadbir.",
            $payment->id
        );

        return redirect()->route('invoices.show', $invoice)
            ->with('success', $autoApprove ? __('ui.payment_approved') : __('ui.payment_submitted'));
    }

    public function approve(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $payment->load('invoice');

        DB::transaction(function () use ($payment, $request, $validated) {
            $payment->update([
                'approval_status' => 'approved',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'remarks' => $validated['remarks'] ?? ($payment->remarks ?: 'Bayaran disahkan oleh pentadbir kewangan.'),
            ]);

            if ($payment->invoice) {
                $payment->invoice->update(['status' => 'paid']);
            }
        });

        ActivityLog::record(
            'approve',
            'payments',
            "Meluluskan resit bayaran {$payment->receipt_no} berjumlah RM " . number_format((float) $payment->amount_paid, 2) . '.',
            $payment->id
        );

        return back()->with('success', __('ui.payment_approved'));
    }

    public function reject(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'remarks' => ['required', 'string', 'max:500'],
        ]);

        $payment->load('invoice');

        DB::transaction(function () use ($payment, $request, $validated) {
            $payment->update([
                'approval_status' => 'rejected',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'remarks' => $validated['remarks'],
            ]);

            if ($payment->invoice) {
                $stillApproved = $payment->invoice->payments()
                    ->where('approval_status', 'approved')
                    ->exists();

                $payment->invoice->update([
                    'status' => $stillApproved ? 'paid' : 'unpaid',
                ]);
            }
        });

        ActivityLog::record(
            'reject',
            'payments',
            "Menolak bukti bayaran {$payment->receipt_no}. Catatan: {$validated['remarks']}",
            $payment->id
        );

        return back()->with('success', __('ui.payment_rejected'));
    }
}
