(function () {
    'use strict';

    // 1. Jam & Tarikh Masa Nyata (Asia/Kuala_Lumpur) ikut bahasa aktif BM | EN
    function initLiveClock() {
        const clockEl = document.getElementById('live-myt-clock');
        const dateEl = document.getElementById('live-myt-date');
        if (!clockEl && !dateEl) return;

        const lang = document.documentElement.lang === 'en' ? 'en-MY' : 'ms-MY';

        function tick() {
            const now = new Date();
            if (clockEl) {
                clockEl.textContent = now.toLocaleTimeString('en-MY', {
                    timeZone: 'Asia/Kuala_Lumpur',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: true
                }).toUpperCase();
            }
            if (dateEl) {
                dateEl.textContent = now.toLocaleDateString(lang, {
                    timeZone: 'Asia/Kuala_Lumpur',
                    weekday: 'short',
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });
            }
        }

        tick();
        setInterval(tick, 1000);
    }

    // 2. Pengurusan Modal Boleh Skrol
    window.openModal = function (id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('hidden');
        el.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    };

    window.closeModal = function (id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('hidden');
        el.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    };

    document.addEventListener('click', function (e) {
        const openBtn = e.target.closest('[data-modal-open]');
        if (openBtn) {
            e.preventDefault();
            window.openModal(openBtn.getAttribute('data-modal-open'));
            return;
        }

        const closeBtn = e.target.closest('[data-modal-close]');
        if (closeBtn) {
            e.preventDefault();
            window.closeModal(closeBtn.getAttribute('data-modal-close'));
            return;
        }

        if (e.target.classList.contains('ft-modal-backdrop')) {
            e.target.classList.add('hidden');
            e.target.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.ft-modal-backdrop:not(.hidden)').forEach(function (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            });
            document.body.classList.remove('overflow-hidden');
        }
    });

    // 3. Drawer Sidebar Telefon Bimbit
    function initMobileSidebar() {
        const toggleBtn = document.getElementById('mobile-sidebar-toggle');
        const sidebar = document.getElementById('app-sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        if (!toggleBtn || !sidebar || !overlay) return;

        function closeMenu() {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        }

        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        });

        overlay.addEventListener('click', closeMenu);
    }

    // 4. Toast Auto-Dismiss & Keadaan Memuatkan (Loading State) Borang
    function initToastAndForms() {
        document.querySelectorAll('[data-toast-item]').forEach(function (toast) {
            setTimeout(function () {
                toast.classList.add('opacity-0', 'translate-x-4');
                setTimeout(function () {
                    toast.remove();
                }, 300);
            }, 5500);
        });

        document.querySelectorAll('form[data-loading]').forEach(function (form) {
            form.addEventListener('submit', function () {
                const btn = form.querySelector('button[type="submit"]');
                if (!btn || btn.dataset.submitted === '1') return;
                btn.dataset.submitted = '1';
                const waitLabel = document.documentElement.lang === 'en' ? 'Processing...' : 'Memproses...';
                btn.disabled = true;
                btn.classList.add('opacity-75', 'cursor-wait');
                btn.innerHTML = '<span class="inline-block animate-spin mr-1.5">&#9696;</span> ' + waitLabel;
            });
        });
    }

    // 5. Livetime Pulse Polling (kemas kini lencana resit pending & KPI tanpa reload)
    function initLivePulse() {
        const pulseUrl = document.body.getAttribute('data-pulse-url');
        if (!pulseUrl) return;

        const selectedMonth = document.body.getAttribute('data-selected-month') || '';

        async function poll() {
            try {
                const url = selectedMonth ? (pulseUrl + '?month=' + encodeURIComponent(selectedMonth)) : pulseUrl;
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();

                document.querySelectorAll('[data-live-pending-badge]').forEach(function (badge) {
                    const count = Number(data.pending_verifications || 0);
                    badge.textContent = count;
                    if (count > 0) {
                        badge.classList.remove('hidden');
                    } else {
                        badge.classList.add('hidden');
                    }
                });

                const syncEl = document.getElementById('live-sync-stamp');
                if (syncEl && data.server_time_formatted) {
                    syncEl.textContent = data.server_time_formatted;
                }

                if (data.kpis) {
                    const fmtRm = function (num) {
                        return 'RM ' + Number(num || 0).toLocaleString('en-MY', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                    };

                    const map = {
                        'active_students': data.kpis.active_students,
                        'month_collected': data.kpis.month_collected !== undefined ? fmtRm(data.kpis.month_collected) : null,
                        'month_outstanding': data.kpis.month_outstanding !== undefined ? fmtRm(data.kpis.month_outstanding) : null,
                        'month_expenses': data.kpis.month_expenses !== undefined ? fmtRm(data.kpis.month_expenses) : null,
                        'net_balance': data.kpis.net_balance !== undefined ? fmtRm(data.kpis.net_balance) : null,
                        'total_due': data.kpis.total_due !== undefined ? fmtRm(data.kpis.total_due) : null
                    };

                    Object.keys(map).forEach(function (key) {
                        if (map[key] === null || map[key] === undefined) return;
                        const target = document.querySelector('[data-live-kpi="' + key + '"]');
                        if (target) target.textContent = map[key];
                    });
                }
            } catch (err) {
                // Abaikan gangguan rangkaian sementara
            }
        }

        setInterval(poll, 25000);
    }

    document.addEventListener('DOMContentLoaded', function () {
        initLiveClock();
        initMobileSidebar();
        initToastAndForms();
        initLivePulse();
    });
})();
