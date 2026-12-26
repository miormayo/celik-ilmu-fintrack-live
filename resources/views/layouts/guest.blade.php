<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('ui.app_name')) — {{ __('ui.center_name') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <link rel="stylesheet" href="{{ asset('css/fintrack.css') }}">
</head>
<body class="min-h-screen bg-slate-100 flex flex-col">
    <x-toast-alert />

    <header class="bg-slate-950 text-white border-b border-amber-500/40">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <img src="{{ asset('img/logo-celik-ilmu.svg') }}" alt="Logo Celik Ilmu" class="w-9 h-9 rounded-lg">
                <div>
                    <p class="text-sm font-bold tracking-wide text-white">{{ __('ui.app_name') }}</p>
                    <p class="text-[11px] text-slate-300">{{ __('ui.center_name') }}</p>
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
                    <a href="{{ route('locale.switch', 'ms') }}" class="px-2.5 py-1 rounded-md {{ app()->getLocale() === 'ms' ? 'bg-amber-500 text-slate-950' : 'text-slate-300 hover:text-white' }}">BM</a>
                    <a href="{{ route('locale.switch', 'en') }}" class="px-2.5 py-1 rounded-md {{ app()->getLocale() === 'en' ? 'bg-amber-500 text-slate-950' : 'text-slate-300 hover:text-white' }}">EN</a>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center p-4 sm:p-6">
        @yield('content')
    </main>

    <footer class="py-4 px-4 text-center text-xs text-slate-500 border-t border-slate-200 bg-white">
        &copy; {{ now()->format('Y') }} <strong class="font-semibold text-slate-700">{{ __('ui.center_name') }}</strong> &bull; {{ __('ui.center_address') }}.
    </footer>

    <script src="{{ asset('js/fintrack.js') }}"></script>
</body>
</html>
