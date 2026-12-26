<?php $__env->startSection('title', __('ui.nav_dashboard')); ?>
<?php $__env->startSection('header', __('ui.nav_dashboard')); ?>

<?php $isEn = app()->getLocale() === 'en'; ?>

<?php $__env->startSection('content'); ?>
<!-- Bar Penapis Kitaran Bulan Aktif & Arkib Bulanan -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
        <h2 class="text-sm font-bold text-slate-900">
            <?php echo e($user->isAdmin()
                ? ($isEn ? 'Executive Tuition Center Financial Overview' : 'Ringkasan Eksekutif Kewangan Pusat Tuisyen')
                : ($isEn ? 'Guardian Fee & Payment Summary' : 'Ringkasan Yuran & Status Bayaran Anak Jagaan')); ?>

        </h2>
        <p class="text-xs text-slate-500">
            <?php echo e($isEn ? 'Viewing financial cycle:' : 'Memaparkan kitaran kewangan:'); ?>

            <span class="font-bold text-blue-900"><?php echo e($selectedMonth); ?></span>
        </p>
    </div>

    <form method="GET" action="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-2">
        <label for="month" class="text-xs font-semibold text-slate-600"><?php echo e($isEn ? 'Billing Month:' : 'Kitaran Bulan:'); ?></label>
        <select id="month" name="month" onchange="this.form.submit()" class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-800">
            <?php $__currentLoopData = $availableMonths; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($m); ?>" <?php if($m === $selectedMonth): echo 'selected'; endif; ?>><?php echo e($m); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php if($user->isAdmin()): ?>
            <a href="<?php echo e(route('reports.index', ['year' => $selectedYear])); ?>" class="px-3 py-1.5 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold transition">
                <?php echo e($isEn ? 'Full Report' : 'Laporan Penuh'); ?>

            </a>
        <?php endif; ?>
    </form>
</div>

<?php if($user->isAdmin()): ?>
    <!-- Kad KPI Pentadbir -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => $isEn ? 'Verified Fee Collection (' . $selectedMonth . ')' : 'Kutipan Yuran Sah (' . $selectedMonth . ')','value' => 'RM ' . number_format($kpis['month_collected'], 2),'subtext' => ($isEn ? 'Active Students: ' : 'Murid Aktif: ') . $kpis['active_students'],'tone' => 'emerald','liveKey' => 'month_collected']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isEn ? 'Verified Fee Collection (' . $selectedMonth . ')' : 'Kutipan Yuran Sah (' . $selectedMonth . ')'),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('RM ' . number_format($kpis['month_collected'], 2)),'subtext' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(($isEn ? 'Active Students: ' : 'Murid Aktif: ') . $kpis['active_students']),'tone' => 'emerald','liveKey' => 'month_collected']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>

        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => $isEn ? 'Pending / Unpaid Fees' : 'Baki Yuran Belum Selesai','value' => 'RM ' . number_format($kpis['month_outstanding'], 2),'subtext' => ($isEn ? 'Overdue Bills: ' : 'Bil Lewat Tempoh: ') . $kpis['overdue_invoices'],'tone' => 'amber','liveKey' => 'month_outstanding']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isEn ? 'Pending / Unpaid Fees' : 'Baki Yuran Belum Selesai'),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('RM ' . number_format($kpis['month_outstanding'], 2)),'subtext' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(($isEn ? 'Overdue Bills: ' : 'Bil Lewat Tempoh: ') . $kpis['overdue_invoices']),'tone' => 'amber','liveKey' => 'month_outstanding']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>

        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => $isEn ? 'Operating Expenses (' . $selectedMonth . ')' : 'Perbelanjaan Operasi (' . $selectedMonth . ')','value' => 'RM ' . number_format($kpis['month_expenses'], 2),'subtext' => $isEn ? 'Utilities, Catering & Tutors' : 'Utiliti, Katering & Elaun Tutor','tone' => 'rose','liveKey' => 'month_expenses']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isEn ? 'Operating Expenses (' . $selectedMonth . ')' : 'Perbelanjaan Operasi (' . $selectedMonth . ')'),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('RM ' . number_format($kpis['month_expenses'], 2)),'subtext' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isEn ? 'Utilities, Catering & Tutors' : 'Utiliti, Katering & Elaun Tutor'),'tone' => 'rose','liveKey' => 'month_expenses']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>

        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => $isEn ? 'Net Cashflow Surplus' : 'Lebihan Aliran Tunai Bersih','value' => 'RM ' . number_format($kpis['net_balance'], 2),'subtext' => ($isEn ? 'Receipts Awaiting Approval: ' : 'Resit Menunggu Kelulusan: ') . $kpis['pending_verifications'],'tone' => 'navy','liveKey' => 'net_balance']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isEn ? 'Net Cashflow Surplus' : 'Lebihan Aliran Tunai Bersih'),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('RM ' . number_format($kpis['net_balance'], 2)),'subtext' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(($isEn ? 'Receipts Awaiting Approval: ' : 'Resit Menunggu Kelulusan: ') . $kpis['pending_verifications']),'tone' => 'navy','liveKey' => 'net_balance']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
    </div>

    <!-- Visualisasi Carta Dinamik (API Chart.js) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900"><?php echo e($isEn ? '12-Month Cashflow Performance (' . $selectedYear . ')' : 'Prestasi Aliran Tunai 12 Bulan (' . $selectedYear . ')'); ?></h3>
                    <p class="text-xs text-slate-500"><?php echo e($isEn ? 'Aggregated live via /api/analytics/summary' : 'Data teragregat langsung daripada API /api/analytics/summary'); ?></p>
                </div>
            </div>
            <div class="h-72">
                <canvas id="adminCashflowChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900"><?php echo e($isEn ? 'Invoice Status Breakdown' : 'Taburan Status Invois'); ?> (<?php echo e($selectedMonth); ?>)</h3>
                <p class="text-xs text-slate-500"><?php echo e($isEn ? 'Paid vs Pending vs Unpaid bills' : 'Perbandingan bil Lunas, Semakan & Belum Bayar'); ?></p>
            </div>
            <div class="h-60 my-2">
                <canvas id="invoiceStatusChart"></canvas>
            </div>
            <div class="text-center">
                <a href="<?php echo e(route('invoices.index', ['billing_month' => $selectedMonth])); ?>" class="text-xs font-semibold text-blue-900 hover:underline">
                    <?php echo e($isEn ? 'Manage Monthly Invoices' : 'Urus Senarai Invois Bulanan'); ?> &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Trend Utiliti Premis + Senarai Resit Menunggu Semakan -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <h3 class="text-sm font-bold text-slate-900"><?php echo e($isEn ? '12-Month Utility Cost Trend (TNB & Water)' : 'Trend Kos Utiliti Premis 12 Bulan (TNB & Air)'); ?></h3>
            <p class="text-xs text-slate-500 mb-3"><?php echo e($isEn ? 'Monitors seasonal air-conditioning & transit usage' : 'Pemantauan bil elektrik bilik darjah & bekalan air transit'); ?></p>
            <div class="h-56">
                <canvas id="utilityTrendChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900"><?php echo e($isEn ? 'Receipts Awaiting Admin Approval' : 'Bukti Bayaran Menunggu Kelulusan Admin'); ?></h3>
                    <p class="text-xs text-slate-500"><?php echo e($isEn ? 'Approve to unlock parent official PDF receipt' : 'Sahkan resit untuk membuka muat turun PDF kepada ibu bapa'); ?></p>
                </div>
                <a href="<?php echo e(route('invoices.index', ['status' => 'pending'])); ?>" class="text-xs font-bold text-blue-900 hover:underline">
                    <?php echo e($isEn ? 'View All' : 'Lihat Semua'); ?>

                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-2.5"><?php echo e($isEn ? 'Receipt Ref' : 'No. Resit'); ?></th>
                            <th class="px-4 py-2.5"><?php echo e($isEn ? 'Student' : 'Murid'); ?></th>
                            <th class="px-4 py-2.5 text-right"><?php echo e($isEn ? 'Amount' : 'Jumlah'); ?></th>
                            <th class="px-4 py-2.5 text-right"><?php echo e($isEn ? 'Action' : 'Tindakan'); ?></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__empty_1 = true; $__currentLoopData = $pendingPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-2.5 font-mono text-xs font-bold text-slate-800"><?php echo e($pay->receipt_no); ?></td>
                                <td class="px-4 py-2.5">
                                    <p class="font-medium text-slate-900 text-xs"><?php echo e($pay->invoice?->student?->full_name ?? '-'); ?></p>
                                    <p class="text-[11px] text-slate-500"><?php echo e($pay->submitter?->name ?? '-'); ?> &bull; <?php echo e($pay->payment_date?->format('d/m/Y')); ?></p>
                                </td>
                                <td class="px-4 py-2.5 text-right font-bold text-xs text-slate-900">RM <?php echo e(number_format((float) $pay->amount_paid, 2)); ?></td>
                                <td class="px-4 py-2.5 text-right">
                                    <?php if($pay->invoice): ?>
                                        <a href="<?php echo e(route('invoices.show', $pay->invoice)); ?>" class="inline-flex px-3 py-1 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold transition">
                                            <?php echo e($isEn ? 'Review' : 'Semak'); ?>

                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-xs text-slate-500">
                                    <?php echo e($isEn ? 'All submitted payment receipts have been verified.' : 'Tiada bukti bayaran yang menunggu kelulusan buat masa ini.'); ?>

                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Jejak Audit Terkini -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900"><?php echo e($isEn ? 'Latest System Audit Trail' : 'Jejak Audit Aktiviti Terkini'); ?></h3>
            <a href="<?php echo e(route('logs.index')); ?>" class="text-xs font-semibold text-blue-900 hover:underline"><?php echo e($isEn ? 'Full Audit Log' : 'Log Penuh'); ?> &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100">
            <?php $__currentLoopData = $recentLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="px-5 py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-xs">
                    <div>
                        <span class="inline-block px-2 py-0.5 rounded bg-slate-100 font-mono font-bold text-blue-900 uppercase mr-1.5"><?php echo e($log->action); ?></span>
                        <span class="text-slate-800 font-medium"><?php echo e($log->description); ?></span>
                    </div>
                    <span class="text-slate-400 shrink-0"><?php echo e($log->user?->name ?? 'System'); ?> &bull; <?php echo e($log->created_at?->format('d/m/Y h:i A')); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
<?php else: ?>
    <!-- PAPARAN KHAS IBU BAPA / PENJAGA -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => $isEn ? 'Registered Children' : 'Anak Berdaftar','value' => $kpis['children_count'],'subtext' => $isEn ? 'Active under your guardian profile' : 'Di bawah akaun jagaan anda','tone' => 'navy']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isEn ? 'Registered Children' : 'Anak Berdaftar'),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['children_count']),'subtext' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isEn ? 'Active under your guardian profile' : 'Di bawah akaun jagaan anda'),'tone' => 'navy']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>

        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => $isEn ? 'Unpaid Invoices' : 'Bil Belum Dibayar','value' => $kpis['unpaid_count'],'subtext' => $isEn ? 'Please upload receipt after transfer' : 'Sila muat naik bukti selepas bayaran','tone' => 'rose']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isEn ? 'Unpaid Invoices' : 'Bil Belum Dibayar'),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['unpaid_count']),'subtext' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isEn ? 'Please upload receipt after transfer' : 'Sila muat naik bukti selepas bayaran'),'tone' => 'rose']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>

        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => $isEn ? 'Awaiting Verification' : 'Menunggu Pengesahan Admin','value' => $kpis['pending_count'],'subtext' => $isEn ? 'Official PDF unlocks once approved' : 'PDF rasmi dibuka selepas disahkan','tone' => 'amber']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isEn ? 'Awaiting Verification' : 'Menunggu Pengesahan Admin'),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['pending_count']),'subtext' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isEn ? 'Official PDF unlocks once approved' : 'PDF rasmi dibuka selepas disahkan'),'tone' => 'amber']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>

        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => $isEn ? 'Total Amount Due' : 'Jumlah Yuran Perlu Dijelaskan','value' => 'RM ' . number_format($kpis['total_due'], 2),'subtext' => ($isEn ? 'Total Paid (' . $selectedYear . '): RM ' : 'Jumlah Lunas (' . $selectedYear . '): RM ') . number_format($kpis['total_paid_year'], 2),'tone' => 'emerald','liveKey' => 'total_due']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isEn ? 'Total Amount Due' : 'Jumlah Yuran Perlu Dijelaskan'),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('RM ' . number_format($kpis['total_due'], 2)),'subtext' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(($isEn ? 'Total Paid (' . $selectedYear . '): RM ' : 'Jumlah Lunas (' . $selectedYear . '): RM ') . number_format($kpis['total_paid_year'], 2)),'tone' => 'emerald','liveKey' => 'total_due']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <h3 class="text-sm font-bold text-slate-900 mb-1"><?php echo e($isEn ? 'Family Tuition Payment History (' . $selectedYear . ')' : 'Rekod Bayaran Yuran Keluarga (' . $selectedYear . ')'); ?></h3>
            <p class="text-xs text-slate-500 mb-4"><?php echo e($isEn ? 'Monthly verified payments vs outstanding balance' : 'Perbandingan bayaran disahkan berbanding baki tertunggak bulanan'); ?></p>
            <div class="h-64">
                <canvas id="parentPaymentChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <h3 class="text-sm font-bold text-slate-900 mb-1"><?php echo e($isEn ? 'Invoice Status Overview' : 'Ringkasan Status Bil Anak'); ?></h3>
            <p class="text-xs text-slate-500 mb-3"><?php echo e($isEn ? 'All registered children' : 'Keseluruhan bil anak jagaan'); ?></p>
            <div class="h-56">
                <canvas id="invoiceStatusChart"></canvas>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900"><?php echo e($isEn ? 'Recent Monthly Tuition Invoices' : 'Senarai Invois Yuran Terkini Anak Jagaan'); ?></h3>
            <a href="<?php echo e(route('invoices.index')); ?>" class="text-xs font-bold text-blue-900 hover:underline"><?php echo e($isEn ? 'View All Invoices' : 'Lihat Semua Bil'); ?> &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3"><?php echo e($isEn ? 'Invoice No.' : 'No. Invois'); ?></th>
                        <th class="px-4 py-3"><?php echo e($isEn ? 'Student & Package' : 'Murid & Pakej'); ?></th>
                        <th class="px-4 py-3"><?php echo e($isEn ? 'Month' : 'Bulan'); ?></th>
                        <th class="px-4 py-3 text-right"><?php echo e($isEn ? 'Amount' : 'Jumlah'); ?></th>
                        <th class="px-4 py-3"><?php echo e($isEn ? 'Status' : 'Status'); ?></th>
                        <th class="px-4 py-3 text-right"><?php echo e($isEn ? 'Action' : 'Tindakan'); ?></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $recentInvoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-mono text-xs font-bold text-blue-900"><?php echo e($inv->invoice_no); ?></td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900 text-xs"><?php echo e($inv->student?->full_name ?? '-'); ?></p>
                                <p class="text-[11px] text-slate-500"><?php echo e($inv->student?->program?->name ?? '-'); ?></p>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-700"><?php echo e($inv->billing_month); ?></td>
                            <td class="px-4 py-3 text-right font-bold text-xs">RM <?php echo e(number_format((float) $inv->total_amount, 2)); ?></td>
                            <td class="px-4 py-3"><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $inv->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($inv->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?></td>
                            <td class="px-4 py-3 text-right space-x-1">
                                <a href="<?php echo e(route('invoices.show', $inv)); ?>" class="inline-flex px-3 py-1 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">
                                    <?php echo e($inv->status === 'unpaid' ? ($isEn ? 'Pay / Upload' : 'Bayar / Muat Naik') : ($isEn ? 'Details' : 'Butiran')); ?>

                                </a>
                                <?php if($inv->status === 'paid'): ?>
                                    <a href="<?php echo e(route('invoices.receipt-pdf', $inv)); ?>" class="inline-flex px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                                        PDF
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-xs text-slate-500"><?php echo e($isEn ? 'No invoices available yet.' : 'Tiada rekod invois yuran buat masa ini.'); ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', async function () {
    const apiUrl = "<?php echo e(route('api.analytics.summary')); ?>?month=<?php echo e(urlencode($selectedMonth)); ?>&year=<?php echo e(urlencode($selectedYear)); ?>";
    const isEn = document.documentElement.lang === 'en';

    try {
        const response = await fetch(apiUrl, { headers: { 'Accept': 'application/json' } });
        if (!response.ok) return;
        const payload = await response.json();

        const statusCtx = document.getElementById('invoiceStatusChart');
        if (statusCtx && payload.invoice_status) {
            const st = payload.invoice_status;
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: [
                        isEn ? 'Paid' : 'Lunas',
                        isEn ? 'Pending Review' : 'Menunggu Semakan',
                        isEn ? 'Unpaid' : 'Belum Bayar'
                    ],
                    datasets: [{
                        data: [st.paid.count, st.pending.count, st.unpaid.count],
                        backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
                    }
                }
            });
        }

        if (payload.role === 'admin') {
            const cashCtx = document.getElementById('adminCashflowChart');
            if (cashCtx && payload.cashflow) {
                new Chart(cashCtx, {
                    type: 'bar',
                    data: {
                        labels: payload.labels,
                        datasets: [
                            {
                                label: isEn ? 'Fee Collection (RM)' : 'Kutipan Yuran (RM)',
                                data: payload.cashflow.revenue,
                                backgroundColor: 'rgba(30, 58, 138, 0.85)',
                                borderRadius: 5
                            },
                            {
                                label: isEn ? 'Operating Expenses (RM)' : 'Belanja Operasi (RM)',
                                data: payload.cashflow.expenses,
                                backgroundColor: 'rgba(245, 158, 11, 0.85)',
                                borderRadius: 5
                            },
                            {
                                type: 'line',
                                label: isEn ? 'Net Surplus (RM)' : 'Lebihan Bersih (RM)',
                                data: payload.cashflow.net,
                                borderColor: '#10b981',
                                backgroundColor: '#10b981',
                                borderWidth: 2.5,
                                tension: 0.3,
                                pointRadius: 3
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true, ticks: { callback: v => 'RM ' + v } }
                        },
                        plugins: {
                            legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
                        }
                    }
                });
            }

            const utilCtx = document.getElementById('utilityTrendChart');
            if (utilCtx && payload.utilities) {
                new Chart(utilCtx, {
                    type: 'line',
                    data: {
                        labels: payload.labels,
                        datasets: [
                            {
                                label: isEn ? 'Electricity (TNB)' : 'Bil Elektrik (TNB)',
                                data: payload.utilities.tnb,
                                borderColor: '#1d4ed8',
                                backgroundColor: 'rgba(29, 78, 216, 0.12)',
                                fill: true,
                                tension: 0.35
                            },
                            {
                                label: isEn ? 'Water Utility' : 'Bil Air Premis',
                                data: payload.utilities.water,
                                borderColor: '#0d9488',
                                backgroundColor: 'rgba(13, 148, 136, 0.1)',
                                fill: true,
                                tension: 0.35
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true, ticks: { callback: v => 'RM ' + v } }
                        },
                        plugins: {
                            legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
                        }
                    }
                });
            }
        } else {
            const famCtx = document.getElementById('parentPaymentChart');
            if (famCtx && payload.family_payments) {
                new Chart(famCtx, {
                    type: 'bar',
                    data: {
                        labels: payload.labels,
                        datasets: [
                            {
                                label: isEn ? 'Verified Paid (RM)' : 'Selesai Dibayar (RM)',
                                data: payload.family_payments.paid,
                                backgroundColor: '#10b981',
                                borderRadius: 5
                            },
                            {
                                label: isEn ? 'Outstanding (RM)' : 'Belum Selesai (RM)',
                                data: payload.family_payments.outstanding,
                                backgroundColor: '#f59e0b',
                                borderRadius: 5
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true, ticks: { callback: v => 'RM ' + v } }
                        },
                        plugins: {
                            legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
                        }
                    }
                });
            }
        }
    } catch (e) {
        console.error('Analytics load error:', e);
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\celik-ilmu-fintrack\resources\views/dashboard/index.blade.php ENDPATH**/ ?>