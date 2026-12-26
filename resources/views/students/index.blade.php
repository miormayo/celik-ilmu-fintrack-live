@extends('layouts.app')

@section('title', __('ui.nav_students'))
@section('header', auth()->user()->isAdmin() ? __('ui.nav_students') : (app()->getLocale() === 'en' ? 'My Registered Children' : 'Anak Jagaan Berdaftar'))

@php
    $isEn = app()->getLocale() === 'en';
    $isAdmin = auth()->user()->isAdmin();
@endphp

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <x-stat-card :label="$isEn ? 'Total Registered' : 'Jumlah Murid'" :value="$summary['total']" tone="navy" />
    <x-stat-card :label="$isEn ? 'Active Enrollment' : 'Murid Aktif'" :value="$summary['active']" tone="emerald" />
    <x-stat-card :label="$isEn ? 'Inactive' : 'Tidak Aktif'" :value="$summary['inactive']" tone="amber" />
    @if($isAdmin)
        <x-stat-card :label="$isEn ? 'Archived (Soft Deleted)' : 'Arkib (Soft Delete)'" :value="$summary['archived']" tone="rose" />
    @endif
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Senarai Murid + Tab Aktif / Arkib -->
    <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <a href="{{ route('students.index') }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-bold {{ !$showArchived ? 'bg-blue-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $isEn ? 'Active Directory' : 'Senarai Utama' }} ({{ $summary['total'] }})
                </a>
                @if($isAdmin)
                    <a href="{{ route('students.index', ['archived' => 1]) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $showArchived ? 'bg-rose-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $isEn ? 'Archived / Trash' : 'Arkib Dipadam' }} ({{ $summary['archived'] }})
                    </a>
                @endif
            </div>

            @if($isAdmin && !$showArchived)
                <button type="button" data-modal-open="modalAddStudent" class="px-3.5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold shadow-sm">
                    + {{ $isEn ? 'Register Student' : 'Daftar Murid Baharu' }}
                </button>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">{{ $isEn ? 'Code' : 'Kod Murid' }}</th>
                        <th class="px-4 py-3">{{ $isEn ? 'Student & School' : 'Nama Murid & Sekolah' }}</th>
                        <th class="px-4 py-3">{{ $isEn ? 'Guardian' : 'Ibu Bapa / Penjaga' }}</th>
                        <th class="px-4 py-3">{{ $isEn ? 'Package' : 'Pakej' }}</th>
                        <th class="px-4 py-3">{{ $isEn ? 'Status' : 'Status' }}</th>
                        @if($isAdmin)
                            <th class="px-4 py-3 text-right">{{ $isEn ? 'Actions' : 'Tindakan' }}</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($students as $st)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-mono text-xs font-bold text-blue-900">
                                {{ $st->student_code }}
                                @if($st->support_doc_path)
                                    <a href="{{ asset('storage/' . $st->support_doc_path) }}" target="_blank" class="block text-[10px] text-emerald-700 underline mt-0.5">
                                        {{ $isEn ? 'View Doc' : 'Dokumen' }}
                                    </a>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900 text-xs">{{ $st->full_name }}</p>
                                <p class="text-[11px] text-slate-500">{{ $st->ic_number }} &bull; {{ $st->school_name ?: '-' }}</p>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-700">
                                <p class="font-medium">{{ $st->guardian?->name ?? '-' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $st->guardian?->phone ?? '' }}</p>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <span class="font-semibold text-slate-800">{{ $st->program?->code ?? '-' }}</span>
                                <span class="block text-[11px] text-slate-500">RM {{ number_format((float) ($st->program?->total_package_fee ?? 0), 2) }}/{{ $isEn ? 'mo' : 'bln' }}</span>
                            </td>
                            <td class="px-4 py-3"><x-status-badge :status="$st->status" /></td>
                            @if($isAdmin)
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                    @if($showArchived)
                                        <form method="POST" action="{{ route('students.restore', $st->id) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-3 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                                                {{ $isEn ? 'Restore' : 'Pulihkan' }}
                                            </button>
                                        </form>
                                    @else
                                        <button type="button"
                                                onclick='openEditStudent(@json($st))'
                                                class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold">
                                            {{ $isEn ? 'Edit' : 'Sunting' }}
                                        </button>
                                        <form method="POST" action="{{ route('students.destroy', $st) }}" class="inline"
                                              onsubmit="return confirm('{{ $isEn ? 'Archive this student record (Soft Delete)?' : 'Arkibkan rekod murid ini (Soft Delete)?' }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold">
                                                {{ $isEn ? 'Archive' : 'Arkib' }}
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 6 : 5 }}" class="px-4 py-8 text-center text-xs text-slate-500">
                                {{ $isEn ? 'No matching student records found.' : 'Tiada rekod murid ditemui.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-slate-100">
            {{ $students->links() }}
        </div>
    </div>

    <!-- Panel Carian Berbilang Syarat (Multi-Parameter Filter) -->
    <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200 shadow-sm p-5">
        <h3 class="text-sm font-bold text-slate-900 border-b border-slate-200 pb-2.5">
            {{ $isEn ? 'Multi-Criteria Search' : 'Carian Berbilang Syarat' }}
        </h3>
        <form method="GET" action="{{ route('students.index') }}" class="mt-4 space-y-3.5">
            @if($showArchived)
                <input type="hidden" name="archived" value="1">
            @endif
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Name / Student Code / IC / School' : 'Nama / Kod Murid / No. KP / Sekolah' }}</label>
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                       placeholder="CIM-2026 / Adam / SK..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Program Package' : 'Pakej Program' }}</label>
                <select name="program_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    <option value="">{{ $isEn ? 'All Packages' : 'Semua Pakej' }}</option>
                    @foreach($programs as $prog)
                        <option value="{{ $prog->id }}" @selected(($filters['program_id'] ?? '') == $prog->id)>{{ $prog->code }} - {{ $prog->name }}</option>
                    @endforeach
                </select>
            </div>

            @if($isAdmin)
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Parent / Guardian' : 'Ibu Bapa / Penjaga' }}</label>
                    <select name="user_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                        <option value="">{{ $isEn ? 'All Guardians' : 'Semua Penjaga' }}</option>
                        @foreach($guardians as $g)
                            <option value="{{ $g->id }}" @selected(($filters['user_id'] ?? '') == $g->id)>{{ $g->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Enrollment Status' : 'Status Pendaftaran' }}</label>
                <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    <option value="">{{ $isEn ? 'All Statuses' : 'Semua Status' }}</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>{{ $isEn ? 'Active' : 'Aktif' }}</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>{{ $isEn ? 'Inactive' : 'Tidak Aktif' }}</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">{{ $isEn ? 'Registered From' : 'Daftar Dari' }}</label>
                    <input type="date" name="from_date" value="{{ $filters['from_date'] ?? '' }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">{{ $isEn ? 'Registered To' : 'Hingga' }}</label>
                    <input type="date" name="to_date" value="{{ $filters['to_date'] ?? '' }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                </div>
            </div>

            <div class="pt-1 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">
                    {{ $isEn ? 'Search' : 'Tapis Rekod' }}
                </button>
                <a href="{{ route('students.index', $showArchived ? ['archived' => 1] : []) }}" class="py-2 px-3 rounded-lg border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

@if($isAdmin)
<!-- Modal Daftar Murid -->
<div id="modalAddStudent" class="ft-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-xl max-h-[90vh] overflow-y-auto">
        <div class="ft-sidebar text-white px-6 py-4 flex items-center justify-between">
            <h3 class="text-sm font-bold">{{ $isEn ? 'Register New Student' : 'Pendaftaran Murid Baharu' }}</h3>
            <button type="button" data-modal-close="modalAddStudent" class="text-slate-300 hover:text-white text-xl leading-none">&times;</button>
        </div>
        <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data" data-loading class="p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Parent / Guardian' : 'Akaun Ibu Bapa / Penjaga' }} *</label>
                    <select name="user_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                        <option value="">{{ $isEn ? '-- Select Guardian --' : '-- Pilih Penjaga --' }}</option>
                        @foreach($guardians as $g)
                            <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->phone ?? $g->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Program Package' : 'Pakej Program' }} *</label>
                    <select name="program_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                        @foreach($programs as $prog)
                            <option value="{{ $prog->id }}">{{ $prog->code }} - RM {{ number_format($prog->total_package_fee, 2) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Student Full Name' : 'Nama Penuh Murid' }} *</label>
                <input type="text" name="full_name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'MyKid / IC Number' : 'No. MyKid / Kad Pengenalan' }} *</label>
                    <input type="text" name="ic_number" required placeholder="150219-10-1195" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Registration Date' : 'Tarikh Daftar' }} *</label>
                    <input type="date" name="registered_date" value="{{ now()->toDateString() }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'School Name' : 'Nama Sekolah Harian' }}</label>
                    <input type="text" name="school_name" placeholder="SK Jalan Empat, Bangi" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Status' : 'Status' }} *</label>
                    <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="active">{{ $isEn ? 'Active' : 'Aktif' }}</option>
                        <option value="inactive">{{ $isEn ? 'Inactive' : 'Tidak Aktif' }}</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Supporting Document (MyKid / Slip PDF/JPG)' : 'Dokumen Sokongan (Salinan MyKid / Borang PDF/JPG)' }}</label>
                <input type="file" name="support_doc" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 file:font-semibold">
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" data-modal-close="modalAddStudent" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">{{ $isEn ? 'Register Student' : 'Simpan Pendaftaran' }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Sunting Murid -->
<div id="modalEditStudent" class="ft-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-xl max-h-[90vh] overflow-y-auto">
        <div class="ft-sidebar text-white px-6 py-4 flex items-center justify-between">
            <h3 class="text-sm font-bold">{{ $isEn ? 'Edit Student Details' : 'Kemas Kini Maklumat Murid' }}</h3>
            <button type="button" data-modal-close="modalEditStudent" class="text-slate-300 hover:text-white text-xl leading-none">&times;</button>
        </div>
        <form id="formEditStudent" method="POST" action="" enctype="multipart/form-data" data-loading class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Parent / Guardian' : 'Akaun Ibu Bapa / Penjaga' }} *</label>
                    <select id="edit_st_user" name="user_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                        @foreach($guardians as $g)
                            <option value="{{ $g->id }}">{{ $g->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Program Package' : 'Pakej Program' }} *</label>
                    <select id="edit_st_prog" name="program_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                        @foreach($programs as $prog)
                            <option value="{{ $prog->id }}">{{ $prog->code }} - {{ $prog->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Student Full Name' : 'Nama Penuh Murid' }} *</label>
                <input type="text" id="edit_st_name" name="full_name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'MyKid / IC Number' : 'No. MyKid / Kad Pengenalan' }} *</label>
                    <input type="text" id="edit_st_ic" name="ic_number" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Registration Date' : 'Tarikh Daftar' }} *</label>
                    <input type="date" id="edit_st_reg" name="registered_date" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'School Name' : 'Nama Sekolah Harian' }}</label>
                    <input type="text" id="edit_st_school" name="school_name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Status' : 'Status' }} *</label>
                    <select id="edit_st_status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="active">{{ $isEn ? 'Active' : 'Aktif' }}</option>
                        <option value="inactive">{{ $isEn ? 'Inactive' : 'Tidak Aktif' }}</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Replace Supporting Document (Optional)' : 'Ganti Dokumen Sokongan (Pilihan)' }}</label>
                <input type="file" name="support_doc" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 file:font-semibold">
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" data-modal-close="modalEditStudent" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">{{ $isEn ? 'Update Student' : 'Simpan Perubahan' }}</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openEditStudent(st) {
    document.getElementById('formEditStudent').action = "{{ url('/students') }}/" + st.id;
    document.getElementById('edit_st_user').value = st.user_id || '';
    document.getElementById('edit_st_prog').value = st.program_id || '';
    document.getElementById('edit_st_name').value = st.full_name || '';
    document.getElementById('edit_st_ic').value = st.ic_number || '';
    document.getElementById('edit_st_reg').value = (st.registered_date || '').substring(0, 10);
    document.getElementById('edit_st_school').value = st.school_name || '';
    document.getElementById('edit_st_status').value = st.status || 'active';
    window.openModal('modalEditStudent');
}
</script>
@endpush
@endif
@endsection
