<?php $__env->startSection('title', $invoice->invoice_no); ?>
<?php $__env->startSection('header', ($isEn = app()->getLocale() === 'en') ? 'Invoice & Payment Verification Slip' : 'Slip Pengesahan Invois & Resit Bayaran'); ?>

<?php
    $isAdmin = auth()->user()->isAdmin();
    $pendingPayment = $invoice->payments->where('approval_status', 'pending')->sortByDesc('id')->first();
?>

<?php $__env->startSection('content'); ?>
<div class="flex items-center justify-between">
    <a href="<?php echo e(route('invoices.index')); ?>" class="text-xs font-semibold text-slate-600 hover:text-blue-900">
        &larr; <?php echo e($isEn ? 'Back to Invoices List' : 'Kembali ke Senarai Invois'); ?>

    </a>
    <div class="flex flex-wrap items-center gap-2">
        <a href="<?php echo e(route('invoices.pdf', $invoice)); ?>" class="px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-800 shadow-sm">
            <?php echo e($isEn ? 'Download Invoice (PDF)' : 'Muat Turun Bil Invois (PDF)'); ?>

        </a>
        <?php if($invoice->status === 'paid' && $approvedPayment): ?>
            <a href="<?php echo e(route('invoices.receipt-pdf', $invoice)); ?>" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm">
                &#10003; <?php echo e($isEn ? 'Download Official Receipt (PDF)' : 'Muat Turun Resit Rasmi (PDF)'); ?>

            </a>
        <?php else: ?>
            <span class="px-3.5 py-2 rounded-lg bg-slate-200 text-slate-500 text-xs font-semibold cursor-not-allowed" title="<?php echo e(__('ui.receipt_locked_until_approved')); ?>">
                &#128274; <?php echo e($isEn ? 'Official Receipt PDF (Locked)' : 'Resit Rasmi PDF (Dikunci)'); ?>

            </span>
        <?php endif; ?>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Slip Rasmi Invois & Resit (Kiri) -->
    <div class="lg:col-span-8 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="ft-sidebar text-white p-6 border-b-4 <?php echo e($invoice->status === 'paid' ? 'border-emerald-500' : 'border-amber-500'); ?> flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-amber-300"><?php echo e(__('ui.center_name')); ?></p>
                    <h2 class="text-xl font-bold mt-1"><?php echo e($invoice->invoice_no); ?></h2>
                    <?php if($approvedPayment): ?>
                        <p class="text-xs text-emerald-300 font-semibold mt-0.5"><?php echo e($isEn ? 'Official Receipt:' : 'No. Resit Rasmi:'); ?> <?php echo e($approvedPayment->receipt_no); ?></p>
                    <?php endif; ?>
                </div>
                <div class="text-left sm:text-right">
                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $invoice->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($invoice->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
                    <p class="text-xs text-slate-300 mt-1.5"><?php echo e($isEn ? 'Cycle:' : 'Bulan:'); ?> <strong><?php echo e($invoice->billing_month); ?></strong></p>
                </div>
            </div>

            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-6 items-center bg-slate-50 rounded-xl p-4 border border-slate-200">
                    <div class="sm:col-span-8 space-y-2 text-xs">
                        <div>
                            <span class="text-slate-400 uppercase font-bold block"><?php echo e($isEn ? 'Student Details' : 'Maklumat Murid'); ?></span>
                            <span class="text-sm font-bold text-slate-900"><?php echo e($invoice->student?->full_name ?? '-'); ?></span>
                            <span class="text-slate-500">(<?php echo e($invoice->student?->student_code ?? '-'); ?>)</span>
                        </div>
                        <div>
                            <span class="text-slate-400 uppercase font-bold block"><?php echo e($isEn ? 'Parent / Guardian' : 'Ibu Bapa / Penjaga'); ?></span>
                            <span class="font-semibold text-slate-800"><?php echo e($invoice->student?->guardian?->name ?? '-'); ?></span>
                            <span class="text-slate-500">&bull; <?php echo e($invoice->student?->guardian?->phone ?? '-'); ?></span>
                        </div>
                        <div>
                            <span class="text-slate-400 uppercase font-bold block"><?php echo e($isEn ? 'Enrolled Package & Dates' : 'Pakej & Tarikh Penting'); ?></span>
                            <span class="text-slate-700"><?php echo e($invoice->student?->program?->code ?? '-'); ?> (<?php echo e($invoice->student?->program?->name ?? '-'); ?>)</span><br>
                            <span class="text-slate-500"><?php echo e($isEn ? 'Issued:' : 'Tarikh Bil:'); ?> <?php echo e($invoice->issue_date?->format('d/m/Y')); ?> &bull; <?php echo e($isEn ? 'Due:' : 'Tarikh Akhir:'); ?> <?php echo e($invoice->due_date?->format('d/m/Y')); ?></span>
                        </div>
                    </div>
                    <div class="sm:col-span-4 flex flex-col items-center justify-center">
                        <?php if($qrCode): ?>
                            <img src="<?php echo e($qrCode); ?>" alt="QR Verification" class="w-28 h-28 bg-white p-1.5 rounded-lg border border-slate-200">
                            <span class="text-[10px] text-slate-500 mt-1 font-semibold"><?php echo e($isEn ? 'Digital Verification QR' : 'Kod QR Pengesahan'); ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Jadual Pecahan Yuran -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border border-slate-200 rounded-lg overflow-hidden">
                        <thead class="bg-slate-900 text-white text-xs uppercase">
                            <tr>
                                <th class="px-4 py-2.5 text-left">#</th>
                                <th class="px-4 py-2.5 text-left"><?php echo e($isEn ? 'Fee Item Description' : 'Butiran Caj & Yuran Bulanan'); ?></th>
                                <th class="px-4 py-2.5 text-right"><?php echo e($isEn ? 'Amount (RM)' : 'Jumlah (RM)'); ?></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <tr>
                                <td class="px-4 py-3 text-xs">1</td>
                                <td class="px-4 py-3 text-xs font-medium text-slate-800"><?php echo e($isEn ? 'Base Transit & Student Management Fee' : 'Yuran Asas Transit & Pengurusan Murid'); ?></td>
                                <td class="px-4 py-3 text-xs text-right font-semibold"><?php echo e(number_format((float) $invoice->base_amount, 2)); ?></td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 text-xs">2</td>
                                <td class="px-4 py-3 text-xs font-medium text-slate-800"><?php echo e($isEn ? 'Academic Subject Tuition Fee' : 'Yuran Kelas Bimbingan & Tuisyen Subjek'); ?></td>
                                <td class="px-4 py-3 text-xs text-right font-semibold"><?php echo e(number_format((float) $invoice->tuition_amount, 2)); ?></td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 text-xs">3</td>
                                <td class="px-4 py-3 text-xs font-medium text-slate-800"><?php echo e($isEn ? 'Late Pick-Up / Overtime Adjustment' : 'Caj Penjagaan Lewat Masa (Overtime)'); ?></td>
                                <td class="px-4 py-3 text-xs text-right font-semibold"><?php echo e(number_format((float) $invoice->overtime_amount, 2)); ?></td>
                            </tr>
                            <tr class="bg-blue-50 font-bold text-blue-950">
                                <td colspan="2" class="px-4 py-3 text-right text-xs uppercase"><?php echo e($isEn ? 'Total Payable' : 'Jumlah Keseluruhan'); ?></td>
                                <td class="px-4 py-3 text-right text-base">RM <?php echo e(number_format((float) $invoice->total_amount, 2)); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <?php if($invoice->notes): ?>
                    <p class="text-xs text-slate-600 bg-slate-50 border-l-4 border-blue-800 px-3.5 py-2.5 rounded">
                        <strong><?php echo e($isEn ? 'Notes:' : 'Catatan:'); ?></strong> <?php echo e($invoice->notes); ?>

                    </p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sejarah Serahan Resit & Pengesahan -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900"><?php echo e($isEn ? 'Payment Submissions & Verification History' : 'Rekod Serahan Bukti Bayaran & Kelulusan'); ?></h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-2.5"><?php echo e($isEn ? 'Receipt Ref' : 'No. Resit'); ?></th>
                            <th class="px-4 py-2.5"><?php echo e($isEn ? 'Date & Method' : 'Tarikh & Kaedah'); ?></th>
                            <th class="px-4 py-2.5 text-right"><?php echo e($isEn ? 'Amount' : 'Jumlah'); ?></th>
                            <th class="px-4 py-2.5"><?php echo e($isEn ? 'Proof' : 'Bukti Fail'); ?></th>
                            <th class="px-4 py-2.5"><?php echo e($isEn ? 'Approval' : 'Kelulusan'); ?></th>
                            <th class="px-4 py-2.5"><?php echo e($isEn ? 'Remarks' : 'Catatan'); ?></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__empty_1 = true; $__currentLoopData = $invoice->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="px-4 py-3 font-mono font-bold text-slate-800"><?php echo e($pay->receipt_no); ?></td>
                                <td class="px-4 py-3">
                                    <?php echo e($pay->payment_date?->format('d/m/Y')); ?><br>
                                    <span class="text-slate-400 uppercase"><?php echo e(str_replace('_', ' ', $pay->payment_method)); ?></span>
                                </td>
                                <td class="px-4 py-3 text-right font-bold">RM <?php echo e(number_format((float) $pay->amount_paid, 2)); ?></td>
                                <td class="px-4 py-3">
                                    <?php if($pay->proof_file_path): ?>
                                        <a href="<?php echo e(asset('storage/' . $pay->proof_file_path)); ?>" target="_blank" class="text-blue-800 font-bold underline">
                                            <?php echo e($isEn ? 'Open File' : 'Lihat Resit'); ?>

                                        </a>
                                    <?php else: ?>
                                        <span class="text-slate-400"><?php echo e($isEn ? 'Counter / Seeded' : 'Rekod Kaunter'); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3">
                                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $pay->approval_status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pay->approval_status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
                                    <?php if($pay->verifier): ?>
                                        <span class="block text-[10px] text-slate-400 mt-0.5"><?php echo e($pay->verifier->name); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-slate-600"><?php echo e($pay->remarks ?: '-'); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-slate-500"><?php echo e($isEn ? 'No payment submissions recorded yet.' : 'Belum ada bukti bayaran dimuat naik.'); ?></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Panel Pengurusan Bayaran / Kelulusan (Kanan) -->
    <div class="lg:col-span-4 space-y-5">
        <?php if($isAdmin && $pendingPayment): ?>
            <!-- Panel Kelulusan Admin (Approve / Reject seperti sampel KPPIM) -->
            <div class="bg-emerald-950 text-white rounded-xl p-5 shadow-md border-l-4 border-emerald-400">
                <h3 class="text-sm font-bold text-emerald-300"><?php echo e($isEn ? 'Approve Payment Submission' : 'Luluskan Bukti Bayaran'); ?></h3>
                <p class="text-xs text-slate-200 mt-1">
                    <?php echo e($isEn
                        ? 'Approving ' . $pendingPayment->receipt_no . ' marks this invoice as PAID and unlocks the official PDF receipt for the parent.'
                        : 'Meluluskan ' . $pendingPayment->receipt_no . ' akan menukar status invois kepada LUNAS dan membuka muat turun Resit Rasmi PDF kepada penjaga.'); ?>

                </p>
                <?php if($pendingPayment->proof_file_path): ?>
                    <a href="<?php echo e(asset('storage/' . $pendingPayment->proof_file_path)); ?>" target="_blank" class="mt-3 inline-block px-3 py-1.5 rounded bg-white/10 hover:bg-white/20 text-xs font-semibold text-amber-300">
                        &#128269; <?php echo e($isEn ? 'Inspect Uploaded Receipt' : 'Semak Fail Resit Dimuat Naik'); ?>

                    </a>
                <?php endif; ?>
                <form method="POST" action="<?php echo e(route('payments.approve', $pendingPayment)); ?>" data-loading class="mt-3 space-y-2.5">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <input type="text" name="remarks" placeholder="<?php echo e($isEn ? 'Optional verification note...' : 'Catatan pengesahan (pilihan)...'); ?>"
                           class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3 py-2 text-xs text-white">
                    <button type="submit" class="w-full py-2 px-4 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs transition">
                        &#10003; <?php echo e($isEn ? 'Approve Payment Now' : 'Sahkan & Luluskan Bayaran'); ?>

                    </button>
                </form>
            </div>

            <div class="bg-rose-950 text-white rounded-xl p-5 shadow-md border-l-4 border-rose-400">
                <h3 class="text-sm font-bold text-rose-300"><?php echo e($isEn ? 'Reject Payment Proof' : 'Tolak Bukti Bayaran'); ?></h3>
                <p class="text-xs text-slate-200 mt-1">
                    <?php echo e($isEn ? 'Provide a clear reason so the parent can re-upload a valid receipt.' : 'Nyatakan sebab penolakan supaya penjaga boleh memuat naik semula resit yang jelas.'); ?>

                </p>
                <form method="POST" action="<?php echo e(route('payments.reject', $pendingPayment)); ?>" data-loading class="mt-3 space-y-2.5">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <input type="text" name="remarks" required placeholder="<?php echo e($isEn ? 'Reason (e.g. blurry slip / wrong amount)' : 'Sebab (cth: gambar kabur / jumlah tidak tepat)'); ?>"
                           class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3 py-2 text-xs text-white">
                    <button type="submit" class="w-full py-2 px-4 rounded-lg bg-rose-500 hover:bg-rose-400 text-white font-bold text-xs transition">
                        &times; <?php echo e($isEn ? 'Reject Submission' : 'Tolak Bukti Bayaran'); ?>

                    </button>
                </form>
            </div>
        <?php endif; ?>

        <?php if($invoice->status === 'paid' && $approvedPayment): ?>
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-5">
                <h3 class="text-sm font-bold text-emerald-900"><?php echo e($isEn ? 'Payment Verified & Settled' : 'Bayaran Telah Disahkan Lunas'); ?></h3>
                <p class="text-xs text-emerald-800 mt-1">
                    <?php echo e($isEn
                        ? 'Verified by ' . ($approvedPayment->verifier?->name ?? 'Administrator') . '. Official A4 receipt with QR verification is unlocked.'
                        : 'Disahkan oleh ' . ($approvedPayment->verifier?->name ?? 'Pentadbir') . '. Resit Rasmi PDF berkod QR kini boleh dimuat turun.'); ?>

                </p>
                <div class="mt-4 flex flex-col gap-2">
                    <a href="<?php echo e(route('invoices.receipt-pdf', $invoice)); ?>" class="w-full text-center py-2.5 px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm">
                        <?php echo e($isEn ? 'Download Official Receipt (PDF)' : 'Muat Turun Resit Rasmi (PDF)'); ?>

                    </a>
                    <a href="<?php echo e(route('invoices.receipt-pdf', ['invoice' => $invoice->id, 'preview' => 1])); ?>" target="_blank" class="w-full text-center py-2 px-4 rounded-lg border border-emerald-300 bg-white text-emerald-800 text-xs font-semibold">
                        <?php echo e($isEn ? 'Preview Receipt in Browser' : 'Pratonton Resit Dalam Pelayar'); ?>

                    </a>
                </div>
            </div>
        <?php elseif($invoice->status === 'pending' && !$isAdmin): ?>
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-5">
                <h3 class="text-sm font-bold text-amber-900"><?php echo e($isEn ? 'Awaiting Admin Verification' : 'Menunggu Pengesahan Pentadbir'); ?></h3>
                <p class="text-xs text-amber-800 mt-1 leading-relaxed">
                    <?php echo e($isEn
                        ? 'Your payment proof has been received. Once verified by the tuition center admin, the Official PDF Receipt download button will unlock automatically.'
                        : 'Bukti bayaran anda telah diterima dan sedang disemak oleh pentadbir pusat tuisyen. Butang muat turun Resit Rasmi PDF akan dibuka sebaik sahaja diluluskan.'); ?>

                </p>
            </div>
        <?php else: ?>
            <!-- Borang Muat Naik Bukti Bayaran (Ibu Bapa) / Rekod Kaunter (Admin) -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-bold text-slate-900">
                    <?php echo e($isAdmin
                        ? ($isEn ? 'Record Counter / Direct Payment' : 'Rekod Bayaran Kaunter / Terus')
                        : ($isEn ? 'Submit Fee Payment Proof' : 'Hantar Bukti Pembayaran Yuran')); ?>

                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    BIMB: <strong>1202-9010-0845-22</strong> (Pusat Tuisyen Celik Ilmu)
                </p>

                <form method="POST" action="<?php echo e(route('payments.store', $invoice)); ?>" enctype="multipart/form-data" data-loading class="mt-4 space-y-3.5">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1"><?php echo e($isEn ? 'Amount Paid (RM)' : 'Jumlah Dibayar (RM)'); ?> *</label>
                        <input type="number" step="0.01" name="amount_paid" value="<?php echo e(number_format((float) $invoice->total_amount, 2, '.', '')); ?>" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-bold">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1"><?php echo e($isEn ? 'Payment Date' : 'Tarikh Bayaran'); ?> *</label>
                        <input type="date" name="payment_date" value="<?php echo e(now()->toDateString()); ?>" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1"><?php echo e($isEn ? 'Payment Method' : 'Kaedah Bayaran'); ?> *</label>
                        <select name="payment_method" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="fpx_transfer">FPX / DuitNow Instant Transfer</option>
                            <option value="qr_pay">DuitNow QR Pay</option>
                            <option value="cash"><?php echo e($isEn ? 'Cash at Counter' : 'Tunai Di Kaunter'); ?></option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            <?php echo e($isEn ? 'Receipt Image / PDF' : 'Fail Resit Bank (JPG/PNG/PDF)'); ?> <?php echo e($isAdmin ? '' : '*'); ?>

                        </label>
                        <input type="file" name="proof_file" accept=".jpg,.jpeg,.png,.pdf" <?php echo e($isAdmin ? '' : 'required'); ?>

                               class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 file:font-semibold">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1"><?php echo e($isEn ? 'Reference / Remarks' : 'Rujukan Bank / Catatan'); ?></label>
                        <input type="text" name="remarks" placeholder="DuitNow Ref..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    </div>

                    <?php if($isAdmin): ?>
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-emerald-800 cursor-pointer">
                            <input type="checkbox" name="auto_approve" value="1" checked class="rounded border-slate-300 text-emerald-600">
                            <span><?php echo e($isEn ? 'Approve & issue official receipt immediately' : 'Luluskan terus & buka Resit Rasmi PDF'); ?></span>
                        </label>
                    <?php endif; ?>

                    <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold shadow-sm transition">
                        <?php echo e($isAdmin ? ($isEn ? 'Save Payment Record' : 'Simpan Rekod Bayaran') : ($isEn ? 'Upload Payment Proof' : 'Hantar Bukti Bayaran')); ?>

                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\celik-ilmu-fintrack\resources\views/invoices/show.blade.php ENDPATH**/ ?>