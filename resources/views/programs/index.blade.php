@extends('layouts.app')

@section('title', __('ui.nav_programs'))
@section('header', __('ui.nav_programs'))

@php $isEn = app()->getLocale() === 'en'; @endphp

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <x-stat-card
        :label="$isEn ? 'Total Packages' : 'Jumlah Pakej Program'"
        :value="$summary['total_programs']"
        tone="navy" />
    <x-stat-card
        :label="$isEn ? 'Active Packages' : 'Pakej Aktif Ditawarkan'"
        :value="$summary['active_programs']"
        tone="emerald" />
    <x-stat-card
        :label="$isEn ? 'Active Enrolled Students' : 'Murid Aktif Mengambil Pakej'"
        :value="$summary['enrolled_students']"
        tone="amber" />
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Jadual Senarai Pakej -->
    <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-slate-900">{{ $isEn ? 'Transit & Tuition Fee Packages' : 'Senarai Pakej Transit & Tuisyen' }}</h2>
                <p class="text-xs text-slate-500">{{ $isEn ? '3NF reference table for automated monthly billing' : 'Jadual rujukan kadar yuran asas & tuisyen bagi penjanaan bil automatik' }}</p>
            </div>
            <button type="button" data-modal-open="modalAddProgram" class="px-3.5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold shadow-sm transition">
                + {{ $isEn ? 'New Package' : 'Tambah Pakej' }}
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">{{ $isEn ? 'Code' : 'Kod' }}</th>
                        <th class="px-4 py-3">{{ $isEn ? 'Package Name' : 'Nama Pakej' }}</th>
                        <th class="px-4 py-3 text-right">{{ $isEn ? 'Base (RM)' : 'Asas (RM)' }}</th>
                        <th class="px-4 py-3 text-right">{{ $isEn ? 'Tuition (RM)' : 'Tuisyen (RM)' }}</th>
                        <th class="px-4 py-3 text-right">{{ $isEn ? 'Total' : 'Jumlah' }}</th>
                        <th class="px-4 py-3 text-center">{{ $isEn ? 'Students' : 'Murid' }}</th>
                        <th class="px-4 py-3">{{ $isEn ? 'Status' : 'Status' }}</th>
                        <th class="px-4 py-3 text-right">{{ $isEn ? 'Actions' : 'Tindakan' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($programs as $prog)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-mono text-xs font-bold text-blue-900">{{ $prog->code }}</td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900 text-xs">{{ $prog->name }}</p>
                                @if($prog->description)
                                    <p class="text-[11px] text-slate-500 line-clamp-1">{{ $prog->description }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right text-xs">{{ number_format((float) $prog->base_fee, 2) }}</td>
                            <td class="px-4 py-3 text-right text-xs">{{ number_format((float) $prog->tuition_fee, 2) }}</td>
                            <td class="px-4 py-3 text-right text-xs font-bold text-slate-900">RM {{ number_format($prog->total_package_fee, 2) }}</td>
                            <td class="px-4 py-3 text-center text-xs font-semibold">{{ $prog->students_count }}</td>
                            <td class="px-4 py-3">
                                <x-status-badge :status="$prog->is_active ? 'active' : 'inactive'" />
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <button type="button"
                                        onclick='openEditProgram(@json($prog))'
                                        class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold">
                                    {{ $isEn ? 'Edit' : 'Sunting' }}
                                </button>
                                <form method="POST" action="{{ route('programs.destroy', $prog) }}" class="inline"
                                      onsubmit="return confirm('{{ $isEn ? 'Delete this package?' : 'Padam pakej program ini?' }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold">
                                        {{ $isEn ? 'Delete' : 'Padam' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-xs text-slate-500">{{ $isEn ? 'No packages found.' : 'Tiada pakej dijumpai.' }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-slate-100">
            {{ $programs->links() }}
        </div>
    </div>

    <!-- Panel Carian Kanan -->
    <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200 shadow-sm p-5">
        <h3 class="text-sm font-bold text-slate-900 border-b border-slate-200 pb-2.5">
            {{ $isEn ? 'Search & Filter Packages' : 'Carian & Tapisan Pakej' }}
        </h3>
        <form method="GET" action="{{ route('programs.index') }}" class="mt-4 space-y-3.5">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Code / Package Name' : 'Kod / Nama Pakej' }}</label>
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                       placeholder="TR-RENDAH / SPM..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Package Status' : 'Status Pakej' }}</label>
                <select name="is_active" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    <option value="">{{ $isEn ? 'All Statuses' : 'Semua Status' }}</option>
                    <option value="1" @selected(($filters['is_active'] ?? '') === '1')>{{ $isEn ? 'Active' : 'Aktif' }}</option>
                    <option value="0" @selected(($filters['is_active'] ?? '') === '0')>{{ $isEn ? 'Inactive' : 'Tidak Aktif' }}</option>
                </select>
            </div>

            <div class="pt-1 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">
                    {{ $isEn ? 'Apply Filter' : 'Cari Pakej' }}
                </button>
                <a href="{{ route('programs.index') }}" class="py-2 px-3 rounded-lg border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Pakej -->
<div id="modalAddProgram" class="ft-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="ft-sidebar text-white px-6 py-4 flex items-center justify-between">
            <h3 class="text-sm font-bold">{{ $isEn ? 'Add New Program Package' : 'Tambah Pakej Program Baharu' }}</h3>
            <button type="button" data-modal-close="modalAddProgram" class="text-slate-300 hover:text-white text-xl leading-none">&times;</button>
        </div>
        <form method="POST" action="{{ route('programs.store') }}" data-loading class="p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Package Code' : 'Kod Pakej' }} *</label>
                    <input type="text" name="code" required placeholder="TU-PT3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase">
                </div>
                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-blue-900">
                        <span>{{ $isEn ? 'Active for Enrollment' : 'Aktif Ditawarkan' }}</span>
                    </label>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Package Name' : 'Nama Penuh Pakej' }} *</label>
                <input type="text" name="name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Base Fee (RM)' : 'Yuran Asas / Transit (RM)' }} *</label>
                    <input type="number" step="0.01" min="0" name="base_fee" value="0.00" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Tuition Fee (RM)' : 'Yuran Tuisyen Subjek (RM)' }} *</label>
                    <input type="number" step="0.01" min="0" name="tuition_fee" value="0.00" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Description' : 'Keterangan Pakej' }}</label>
                <textarea name="description" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" data-modal-close="modalAddProgram" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">{{ $isEn ? 'Save Package' : 'Simpan Pakej' }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Sunting Pakej -->
<div id="modalEditProgram" class="ft-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="ft-sidebar text-white px-6 py-4 flex items-center justify-between">
            <h3 class="text-sm font-bold">{{ $isEn ? 'Edit Program Package' : 'Sunting Pakej Program' }}</h3>
            <button type="button" data-modal-close="modalEditProgram" class="text-slate-300 hover:text-white text-xl leading-none">&times;</button>
        </div>
        <form id="formEditProgram" method="POST" action="" data-loading class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Package Code' : 'Kod Pakej' }} *</label>
                    <input type="text" id="edit_prog_code" name="code" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase">
                </div>
                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" id="edit_prog_active" name="is_active" value="1" class="rounded border-slate-300 text-blue-900">
                        <span>{{ $isEn ? 'Active for Enrollment' : 'Aktif Ditawarkan' }}</span>
                    </label>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Package Name' : 'Nama Penuh Pakej' }} *</label>
                <input type="text" id="edit_prog_name" name="name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Base Fee (RM)' : 'Yuran Asas / Transit (RM)' }} *</label>
                    <input type="number" step="0.01" min="0" id="edit_prog_base" name="base_fee" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Tuition Fee (RM)' : 'Yuran Tuisyen Subjek (RM)' }} *</label>
                    <input type="number" step="0.01" min="0" id="edit_prog_tuition" name="tuition_fee" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Description' : 'Keterangan Pakej' }}</label>
                <textarea id="edit_prog_desc" name="description" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" data-modal-close="modalEditProgram" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">{{ $isEn ? 'Update Package' : 'Kemas Kini' }}</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openEditProgram(prog) {
    document.getElementById('formEditProgram').action = "{{ url('/programs') }}/" + prog.id;
    document.getElementById('edit_prog_code').value = prog.code || '';
    document.getElementById('edit_prog_name').value = prog.name || '';
    document.getElementById('edit_prog_base').value = prog.base_fee || 0;
    document.getElementById('edit_prog_tuition').value = prog.tuition_fee || 0;
    document.getElementById('edit_prog_desc').value = prog.description || '';
    document.getElementById('edit_prog_active').checked = Boolean(prog.is_active);
    window.openModal('modalEditProgram');
}
</script>
@endpush
@endsection
