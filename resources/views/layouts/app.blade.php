<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('ui.app_name')) — {{ __('ui.app_name') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <link rel="stylesheet" href="{{ asset('css/fintrack.css') }}">
</head>
@php
    $authUser = auth()->user();
    $isEn = app()->getLocale() === 'en';
    $pendingApprovalCount = $authUser && $authUser->isAdmin()
        ? \App\Models\Payment::where('approval_status', 'pending')->count()
        : 0;
@endphp
<body class="min-h-screen bg-slate-100 text-slate-900"
      data-pulse-url="{{ route('api.analytics.pulse') }}"
      data-selected-month="{{ $selectedMonth ?? request('month', now()->format('Y-m')) }}">

    <x-toast-alert />

    <!-- Overlay Sidebar Mudah Alih -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-slate-950/60 z-30 hidden lg:hidden no-print"></div>

    <div class="min-h-screen flex">
        <!-- Sidebar Kiri Tema Corporate Navy -->
        <aside id="app-sidebar" class="ft-sidebar fixed lg:static inset-y-0 left-0 z-40 w-64 text-white flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out no-print">
            <div class="px-5 py-4 border-b border-slate-800/80 flex items-center gap-3">
                <img src="{{ asset('img/logo-celik-ilmu.svg') }}" alt="Logo" class="w-10 h-10 rounded-xl shadow">
                <div class="min-w-0">
                    <p class="text-sm font-bold tracking-wide text-white truncate">{{ __('ui.app_name') }}</p>
                    <p class="text-[11px] text-amber-300/90 truncate">MA &amp; Mior &bull; {{ $authUser->isAdmin() ? ($isEn ? 'Admin Portal' : 'Portal Pentadbir') : ($isEn ? 'Parent Portal' : 'Portal Ibu Bapa') }}</p>
                </div>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    {{ $isEn ? 'Main Menu' : 'Menu Utama' }}
                </p>

                <a href="{{ route('dashboard') }}" class="ft-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span>{{ __('ui.nav_dashboard') }}</span>
                </a>

                <a href="{{ route('students.index') }}" class="ft-nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                    <span>{{ $authUser->isAdmin() ? __('ui.nav_students') : ($isEn ? 'My Children' : 'Anak Jagaan Saya') }}</span>
                </a>

                <a href="{{ route('invoices.index') }}" class="ft-nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                    <span>{{ __('ui.nav_invoices') }}</span>
                    @if($authUser->isAdmin())
                        <span data-live-pending-badge class="{{ $pendingApprovalCount > 0 ? '' : 'hidden' }} bg-amber-400 text-slate-950 text-[11px] font-bold px-2 py-0.5 rounded-full">
                            {{ $pendingApprovalCount }}
                        </span>
                    @endif
                </a>

                @if($authUser->isAdmin())
                    <div class="pt-4">
                        <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-amber-400/90">
                            {{ $isEn ? 'Finance & Operations' : 'Operasi & Kewangan' }}
                        </p>
                    </div>

                    <a href="{{ route('programs.index') }}" class="ft-nav-link {{ request()->routeIs('programs.*') ? 'active' : '' }}">
                        <span>{{ __('ui.nav_programs') }}</span>
                    </a>

                    <a href="{{ route('expenses.index') }}" class="ft-nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                        <span>{{ __('ui.nav_expenses') }}</span>
                    </a>

                    <a href="{{ route('reports.index') }}" class="ft-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <span>{{ __('ui.nav_reports') }}</span>
                    </a>

                    <div class="pt-4">
                        <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            {{ $isEn ? 'Administration' : 'Pentadbiran Sistem' }}
                        </p>
                    </div>

                    <a href="{{ route('users.index') }}" class="ft-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <span>{{ __('ui.nav_users') }}</span>
                    </a>

                    <a href="{{ route('logs.index') }}" class="ft-nav-link {{ request()->routeIs('logs.*') ? 'active' : '' }}">
                        <span>{{ __('ui.nav_audit_logs') }}</span>
                    </a>
                @endif

                <div class="pt-4">
                    <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        {{ $isEn ? 'Account' : 'Akaun Saya' }}
                    </p>
                </div>

                <a href="{{ route('profile.show') }}" class="ft-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <span>{{ __('ui.nav_profile') }}</span>
                </a>
            </nav>

            <div class="p-3 border-t border-slate-800/80 bg-slate-950/60">
                <div class="flex items-center justify-between gap-2 px-2 py-1.5">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-white truncate">{{ $authUser->name }}</p>
                        <p class="text-[11px] text-slate-400 truncate">{{ $authUser->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-600/90 hover:bg-rose-600 text-xs font-semibold text-white transition">
                            {{ __('ui.nav_logout') }}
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
                            <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">@yield('header', __('ui.nav_dashboard'))</h1>
                            <p class="text-xs text-slate-500 hidden sm:block">{{ __('ui.center_name') }} &bull; {{ __('ui.active_cycle') }}: <span class="font-semibold text-blue-900">{{ now()->format('Y-m') }}</span></p>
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
                            <a href="{{ route('locale.switch', 'ms') }}" class="px-2.5 py-1 rounded-md transition {{ app()->getLocale() === 'ms' ? 'bg-blue-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">BM</a>
                            <a href="{{ route('locale.switch', 'en') }}" class="px-2.5 py-1 rounded-md transition {{ app()->getLocale() === 'en' ? 'bg-blue-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">EN</a>
                        </div>

                        <a href="{{ route('profile.show') }}" class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-xs font-semibold text-slate-700">
                            <span class="w-2 h-2 rounded-full {{ $authUser->isAdmin() ? 'bg-amber-500' : 'bg-blue-600' }}"></span>
                            <span>{{ strtoupper($authUser->role) }}</span>
                        </a>
                    </div>
                </div>
            </header>

            <!-- Isi Halaman -->
            <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto space-y-6">
                @yield('content')
            </main>

            <!-- Footer Sistem -->
            <footer class="bg-white border-t border-slate-200 px-4 sm:px-6 py-3.5 text-xs text-slate-500 no-print">
                <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
                    <p>&copy; {{ now()->format('Y') }} <strong>{{ __('ui.center_name') }}</strong> &bull; {{ __('ui.center_address') }}.</p>
                    <p>{{ $isEn ? 'Last Server Sync:' : 'Segerak Pelayan Terakhir:' }} <span id="live-sync-stamp" class="font-medium text-slate-700">{{ now()->format('d M Y, h:i:s A') }}</span></p>
                </div>
            </footer>
        </div>
    </div>

    <script src="{{ asset('js/fintrack.js') }}"></script>
    @stack('scripts')
</body>
</html>
