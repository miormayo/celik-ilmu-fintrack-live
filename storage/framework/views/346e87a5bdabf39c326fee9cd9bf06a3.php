<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', __('ui.app_name')); ?> — <?php echo e(__('ui.app_name')); ?></title>

    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/fintrack.css')); ?>">
</head>
<?php
    $authUser = auth()->user();
    $isEn = app()->getLocale() === 'en';
    $pendingApprovalCount = $authUser && $authUser->isAdmin()
        ? \App\Models\Payment::where('approval_status', 'pending')->count()
        : 0;
?>
<body class="min-h-screen bg-slate-100 text-slate-900"
      data-pulse-url="<?php echo e(route('api.analytics.pulse')); ?>"
      data-selected-month="<?php echo e($selectedMonth ?? request('month', now()->format('Y-m'))); ?>">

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

    <!-- Overlay Sidebar Mudah Alih -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-slate-950/60 z-30 hidden lg:hidden no-print"></div>

    <div class="min-h-screen flex">
        <!-- Sidebar Kiri Tema Corporate Navy -->
        <aside id="app-sidebar" class="ft-sidebar fixed lg:static inset-y-0 left-0 z-40 w-64 text-white flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out no-print">
            <div class="px-5 py-4 border-b border-slate-800/80 flex items-center gap-3">
                <img src="<?php echo e(asset('img/logo-celik-ilmu.svg')); ?>" alt="Logo" class="w-10 h-10 rounded-xl shadow">
                <div class="min-w-0">
                    <p class="text-sm font-bold tracking-wide text-white truncate"><?php echo e(__('ui.app_name')); ?></p>
                    <p class="text-[11px] text-amber-300/90 truncate">MA &amp; Mior &bull; <?php echo e($authUser->isAdmin() ? ($isEn ? 'Admin Portal' : 'Portal Pentadbir') : ($isEn ? 'Parent Portal' : 'Portal Ibu Bapa')); ?></p>
                </div>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    <?php echo e($isEn ? 'Main Menu' : 'Menu Utama'); ?>

                </p>

                <a href="<?php echo e(route('dashboard')); ?>" class="ft-nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                    <span><?php echo e(__('ui.nav_dashboard')); ?></span>
                </a>

                <a href="<?php echo e(route('students.index')); ?>" class="ft-nav-link <?php echo e(request()->routeIs('students.*') ? 'active' : ''); ?>">
                    <span><?php echo e($authUser->isAdmin() ? __('ui.nav_students') : ($isEn ? 'My Children' : 'Anak Jagaan Saya')); ?></span>
                </a>

                <a href="<?php echo e(route('invoices.index')); ?>" class="ft-nav-link <?php echo e(request()->routeIs('invoices.*') ? 'active' : ''); ?>">
                    <span><?php echo e(__('ui.nav_invoices')); ?></span>
                    <?php if($authUser->isAdmin()): ?>
                        <span data-live-pending-badge class="<?php echo e($pendingApprovalCount > 0 ? '' : 'hidden'); ?> bg-amber-400 text-slate-950 text-[11px] font-bold px-2 py-0.5 rounded-full">
                            <?php echo e($pendingApprovalCount); ?>

                        </span>
                    <?php endif; ?>
                </a>

                <?php if($authUser->isAdmin()): ?>
                    <div class="pt-4">
                        <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-amber-400/90">
                            <?php echo e($isEn ? 'Finance & Operations' : 'Operasi & Kewangan'); ?>

                        </p>
                    </div>

                    <a href="<?php echo e(route('programs.index')); ?>" class="ft-nav-link <?php echo e(request()->routeIs('programs.*') ? 'active' : ''); ?>">
                        <span><?php echo e(__('ui.nav_programs')); ?></span>
                    </a>

                    <a href="<?php echo e(route('expenses.index')); ?>" class="ft-nav-link <?php echo e(request()->routeIs('expenses.*') ? 'active' : ''); ?>">
                        <span><?php echo e(__('ui.nav_expenses')); ?></span>
                    </a>

                    <a href="<?php echo e(route('reports.index')); ?>" class="ft-nav-link <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>">
                        <span><?php echo e(__('ui.nav_reports')); ?></span>
                    </a>

                    <div class="pt-4">
                        <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            <?php echo e($isEn ? 'Administration' : 'Pentadbiran Sistem'); ?>

                        </p>
                    </div>

                    <a href="<?php echo e(route('users.index')); ?>" class="ft-nav-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>">
                        <span><?php echo e(__('ui.nav_users')); ?></span>
                    </a>

                    <a href="<?php echo e(route('logs.index')); ?>" class="ft-nav-link <?php echo e(request()->routeIs('logs.*') ? 'active' : ''); ?>">
                        <span><?php echo e(__('ui.nav_audit_logs')); ?></span>
                    </a>
                <?php endif; ?>

                <div class="pt-4">
                    <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        <?php echo e($isEn ? 'Account' : 'Akaun Saya'); ?>

                    </p>
                </div>

                <a href="<?php echo e(route('profile.show')); ?>" class="ft-nav-link <?php echo e(request()->routeIs('profile.*') ? 'active' : ''); ?>">
                    <span><?php echo e(__('ui.nav_profile')); ?></span>
                </a>
            </nav>

            <div class="p-3 border-t border-slate-800/80 bg-slate-950/60">
                <div class="flex items-center justify-between gap-2 px-2 py-1.5">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-white truncate"><?php echo e($authUser->name); ?></p>
                        <p class="text-[11px] text-slate-400 truncate"><?php echo e($authUser->email); ?></p>
                    </div>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-600/90 hover:bg-rose-600 text-xs font-semibold text-white transition">
                            <?php echo e(__('ui.nav_logout')); ?>

                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Lajur Kandungan Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Bar Navigasi Atas + Jam Masa Nyata MYT + Suis Bahasa BM | EN -->
            <header class="bg-white border-b border-slate-200 sticky top-0 z-20 no-print">
                <div class="px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <button type="button" id="mobile-sidebar-toggle" class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <div>
                            <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight"><?php echo $__env->yieldContent('header', __('ui.nav_dashboard')); ?></h1>
                            <p class="text-xs text-slate-500 hidden sm:block"><?php echo e(__('ui.center_name')); ?> &bull; <?php echo e(__('ui.active_cycle')); ?>: <span class="font-semibold text-blue-900"><?php echo e(now()->format('Y-m')); ?></span></p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 sm:gap-3">
                        <!-- Paparan Masa Nyata MYT -->
                        <div class="hidden md:flex items-center gap-2 bg-slate-900 text-white px-3 py-1.5 rounded-lg text-xs shadow-sm">
                            <span class="ft-pulse-dot" title="Live MYT Sync"></span>
                            <span id="live-myt-date" class="text-slate-200 font-medium"></span>
                            <span class="text-slate-600">|</span>
                            <span id="live-myt-clock" class="font-mono font-bold text-amber-400"></span>
                        </div>

                        <!-- Penukar Bahasa BM | EN -->
                        <div class="inline-flex rounded-lg border border-slate-300 bg-slate-100 p-0.5 text-xs font-bold">
                            <a href="<?php echo e(route('locale.switch', 'ms')); ?>" class="px-2.5 py-1 rounded-md transition <?php echo e(app()->getLocale() === 'ms' ? 'bg-blue-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'); ?>">BM</a>
                            <a href="<?php echo e(route('locale.switch', 'en')); ?>" class="px-2.5 py-1 rounded-md transition <?php echo e(app()->getLocale() === 'en' ? 'bg-blue-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'); ?>">EN</a>
                        </div>

                        <a href="<?php echo e(route('profile.show')); ?>" class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-xs font-semibold text-slate-700">
                            <span class="w-2 h-2 rounded-full <?php echo e($authUser->isAdmin() ? 'bg-amber-500' : 'bg-blue-600'); ?>"></span>
                            <span><?php echo e(strtoupper($authUser->role)); ?></span>
                        </a>
                    </div>
                </div>
            </header>

            <!-- Isi Halaman -->
            <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto space-y-6">
                <?php echo $__env->yieldContent('content'); ?>
            </main>

            <!-- Footer Sistem -->
            <footer class="bg-white border-t border-slate-200 px-4 sm:px-6 py-3.5 text-xs text-slate-500 no-print">
                <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
                    <p>&copy; <?php echo e(now()->format('Y')); ?> <strong><?php echo e(__('ui.center_name')); ?></strong> &bull; <?php echo e(__('ui.center_address')); ?>.</p>
                    <p><?php echo e($isEn ? 'Last Server Sync:' : 'Segerak Pelayan Terakhir:'); ?> <span id="live-sync-stamp" class="font-medium text-slate-700"><?php echo e(now()->format('d M Y, h:i:s A')); ?></span></p>
                </div>
            </footer>
        </div>
    </div>

    <script src="<?php echo e(asset('js/fintrack.js')); ?>"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\celik-ilmu-fintrack\resources\views/layouts/app.blade.php ENDPATH**/ ?>