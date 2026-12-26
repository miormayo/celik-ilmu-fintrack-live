<?php if(session('success') || session('error') || $errors->any()): ?>
    <div class="fixed top-20 right-4 z-50 flex flex-col gap-2.5 max-w-md w-full px-3 sm:px-0 no-print">
        <?php if(session('success')): ?>
            <div data-toast-item class="transition-all duration-300 bg-emerald-950 text-white border-l-4 border-emerald-400 rounded-lg shadow-xl px-4 py-3.5 flex items-start justify-between gap-3">
                <div class="flex items-start gap-2.5">
                    <span class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-bold">&#10003;</span>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-300"><?php echo e(app()->getLocale() === 'en' ? 'Success' : 'Berjaya'); ?></p>
                        <p class="text-sm text-slate-100 mt-0.5"><?php echo e(session('success')); ?></p>
                    </div>
                </div>
                <button type="button" onclick="this.closest('[data-toast-item]').remove()" class="text-slate-400 hover:text-white text-lg leading-none">&times;</button>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div data-toast-item class="transition-all duration-300 bg-rose-950 text-white border-l-4 border-rose-400 rounded-lg shadow-xl px-4 py-3.5 flex items-start justify-between gap-3">
                <div class="flex items-start gap-2.5">
                    <span class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-rose-500/20 text-rose-300 text-xs font-bold">!</span>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-rose-300"><?php echo e(app()->getLocale() === 'en' ? 'Attention' : 'Perhatian'); ?></p>
                        <p class="text-sm text-slate-100 mt-0.5"><?php echo e(session('error')); ?></p>
                    </div>
                </div>
                <button type="button" onclick="this.closest('[data-toast-item]').remove()" class="text-slate-400 hover:text-white text-lg leading-none">&times;</button>
            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div data-toast-item class="transition-all duration-300 bg-slate-900 text-white border-l-4 border-amber-400 rounded-lg shadow-xl px-4 py-3.5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-amber-300">
                        <?php echo e(app()->getLocale() === 'en' ? 'Please check the form inputs:' : 'Sila semak ralat borang berikut:'); ?>

                    </p>
                    <button type="button" onclick="this.closest('[data-toast-item]').remove()" class="text-slate-400 hover:text-white text-lg leading-none">&times;</button>
                </div>
                <ul class="mt-1.5 list-disc list-inside text-xs text-slate-200 space-y-0.5">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($err); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php /**PATH C:\laragon\www\celik-ilmu-fintrack\resources\views/components/toast-alert.blade.php ENDPATH**/ ?>