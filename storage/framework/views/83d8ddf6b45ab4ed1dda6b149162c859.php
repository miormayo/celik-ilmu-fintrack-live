<?php $__env->startSection('title', __('ui.login_title')); ?>

<?php $isEn = app()->getLocale() === 'en'; ?>

<?php $__env->startSection('content'); ?>
<div class="w-full max-w-4xl bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden grid grid-cols-1 md:grid-cols-12">
    <!-- Panel Informasi Kiri -->
    <div class="md:col-span-5 ft-sidebar text-white p-7 sm:p-8 flex flex-col justify-between">
        <div>
            <div class="w-10 h-1 bg-amber-400 rounded-full mb-5"></div>
            <h2 class="text-2xl font-bold leading-snug">
                <?php echo e($isEn ? 'Tuition Fee & Expense Management Portal' : 'Portal Pengurusan Yuran & Perbelanjaan Tuisyen'); ?>

            </h2>
            <p class="mt-3 text-xs text-slate-300 leading-relaxed">
                <?php echo e($isEn
                    ? 'Integrated financial tracking, bulk monthly billing, parent payment verification, QR official PDF receipts, and real-time analytics.'
                    : 'Pengurusan bil bulanan murid, semakan bukti bayaran ibu bapa, cetakan resit rasmi PDF berkod QR, serta laporan aliran tunai masa nyata.'); ?>

            </p>

            <ul class="mt-6 space-y-2.5 text-xs text-slate-200">
                <li class="flex items-center gap-2.5">
                    <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-amber-500/20 text-amber-300 font-bold">&#10003;</span>
                    <span><?php echo e($isEn ? 'Monthly Tuition Fee Statements' : 'Penyata Bil Yuran Bulanan Murid'); ?></span>
                </li>
                <li class="flex items-center gap-2.5">
                    <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-amber-500/20 text-amber-300 font-bold">&#10003;</span>
                    <span><?php echo e($isEn ? 'Online Payment Proof Verification' : 'Semakan Bukti Bayaran Dalam Talian'); ?></span>
                </li>
                <li class="flex items-center gap-2.5">
                    <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-amber-500/20 text-amber-300 font-bold">&#10003;</span>
                    <span><?php echo e($isEn ? 'Official A4 PDF Receipts with QR' : 'Resit Rasmi A4 PDF Lengkap Kod QR'); ?></span>
                </li>
            </ul>
        </div>

        <div class="mt-8 pt-5 border-t border-slate-700/70 text-[11px] text-slate-300 space-y-1">
            <p class="font-semibold text-amber-300"><?php echo e(__('ui.center_name')); ?></p>
            <p class="text-slate-400 leading-relaxed"><?php echo e(__('ui.center_address')); ?></p>
        </div>
    </div>

    <!-- Borang Log Masuk Kanan -->
    <div class="md:col-span-7 p-7 sm:p-9">
        <h1 class="text-xl font-bold text-slate-900"><?php echo e(__('ui.login_title')); ?></h1>
        <p class="text-xs text-slate-500 mt-1">
            <?php echo e($isEn ? 'Sign in using your registered staff or guardian account.' : 'Sila log masuk menggunakan akaun pentadbir atau penjaga berdaftar.'); ?>

        </p>

        <form method="POST" action="<?php echo e(route('login.submit')); ?>" data-loading class="mt-6 space-y-4">
            <?php echo csrf_field(); ?>

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">
                    <?php echo e($isEn ? 'Email Address' : 'Alamat E-mel'); ?>

                </label>
                <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                       placeholder="nama@celikilmu.com"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-800 focus:border-blue-800">
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-rose-600 font-medium"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">
                    <?php echo e($isEn ? 'Password' : 'Kata Laluan'); ?>

                </label>
                <input type="password" id="password" name="password" required
                       placeholder="••••••••"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-800 focus:border-blue-800">
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-rose-600 font-medium"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-blue-900 focus:ring-blue-800">
                    <span><?php echo e($isEn ? 'Remember my session' : 'Ingat sesi log masuk'); ?></span>
                </label>
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-blue-900 hover:bg-blue-950 text-white font-semibold text-sm shadow-sm transition">
                <?php echo e($isEn ? 'Sign In to FinTrack' : 'Log Masuk Portal'); ?>

            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-200 text-center text-xs text-slate-600">
            <?php echo e($isEn ? 'New parent or guardian?' : 'Ibu bapa / penjaga baharu?'); ?>

            <a href="<?php echo e(route('register')); ?>" class="font-bold text-blue-900 hover:underline ml-1">
                <?php echo e($isEn ? 'Register Guardian Account' : 'Daftar Akaun Penjaga'); ?>

            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\celik-ilmu-fintrack\resources\views/auth/login.blade.php ENDPATH**/ ?>