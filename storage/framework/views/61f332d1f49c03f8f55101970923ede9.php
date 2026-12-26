<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', __('ui.app_name')); ?> — <?php echo e(__('ui.center_name')); ?></title>

    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/fintrack.css')); ?>">
</head>
<body class="min-h-screen bg-slate-100 flex flex-col">
    <?php if (isset($component)) { $__componentOriginal20219e5d4a8f384b085d3f31e43f063a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal20219e5d4a8f384b085d3f31e43f063a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.toast-alert','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('toast-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal20219e5d4a8f384b085d3f31e43f063a)): ?>
<?php $attributes = $__attributesOriginal20219e5d4a8f384b085d3f31e43f063a; ?>
<?php unset($__attributesOriginal20219e5d4a8f384b085d3f31e43f063a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal20219e5d4a8f384b085d3f31e43f063a)): ?>
<?php $component = $__componentOriginal20219e5d4a8f384b085d3f31e43f063a; ?>
<?php unset($__componentOriginal20219e5d4a8f384b085d3f31e43f063a); ?>
<?php endif; ?>

    <header class="bg-slate-950 text-white border-b border-amber-500/40">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <img src="<?php echo e(asset('img/logo-celik-ilmu.svg')); ?>" alt="Logo Celik Ilmu" class="w-9 h-9 rounded-lg">
                <div>
                    <p class="text-sm font-bold tracking-wide text-white"><?php echo e(__('ui.app_name')); ?></p>
                    <p class="text-[11px] text-slate-300"><?php echo e(__('ui.center_name')); ?></p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center gap-2 bg-slate-900 border border-slate-800 px-3 py-1.5 rounded-lg text-xs">
                    <span class="ft-pulse-dot"></span>
                    <span id="live-myt-date" class="text-slate-300"></span>
                    <span class="text-slate-600">|</span>
                    <span id="live-myt-clock" class="font-mono font-semibold text-amber-400"></span>
                </div>

                <div class="inline-flex rounded-lg border border-slate-700 bg-slate-900 p-0.5 text-xs font-semibold">
                    <a href="<?php echo e(route('locale.switch', 'ms')); ?>" class="px-2.5 py-1 rounded-md <?php echo e(app()->getLocale() === 'ms' ? 'bg-amber-500 text-slate-950' : 'text-slate-300 hover:text-white'); ?>">BM</a>
                    <a href="<?php echo e(route('locale.switch', 'en')); ?>" class="px-2.5 py-1 rounded-md <?php echo e(app()->getLocale() === 'en' ? 'bg-amber-500 text-slate-950' : 'text-slate-300 hover:text-white'); ?>">EN</a>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center p-4 sm:p-6">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="py-4 px-4 text-center text-xs text-slate-500 border-t border-slate-200 bg-white">
        &copy; <?php echo e(now()->format('Y')); ?> <strong class="font-semibold text-slate-700"><?php echo e(__('ui.center_name')); ?></strong> &bull; <?php echo e(__('ui.center_address')); ?>.
    </footer>

    <script src="<?php echo e(asset('js/fintrack.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\celik-ilmu-fintrack\resources\views/layouts/guest.blade.php ENDPATH**/ ?>