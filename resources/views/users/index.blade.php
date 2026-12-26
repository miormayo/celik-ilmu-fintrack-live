@extends('layouts.app')

@section('title', __('ui.nav_users'))
@section('header', __('ui.nav_users'))

@php $isEn = app()->getLocale() === 'en'; @endphp

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <x-stat-card :label="$isEn ? 'Total Accounts' : 'Jumlah Akaun Pengguna'" :value="$summary['total']" tone="navy" />
    <x-stat-card :label="$isEn ? 'Administrators' : 'Pentadbir & Staf'" :value="$summary['admins']" tone="amber" />
    <x-stat-card :label="$isEn ? 'Parents / Guardians' : 'Ibu Bapa / Penjaga'" :value="$summary['parents']" tone="emerald" />
    <x-stat-card :label="$isEn ? 'Disabled Accounts' : 'Akaun Dinyahaktif'" :value="$summary['disabled']" :subtext="($isEn ? 'Active: ' : 'Aktif: ') . $summary['active']" tone="rose" />
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-slate-900">{{ $isEn ? 'System Users & Guardians Directory' : 'Senarai Akaun Pentadbir & Ibu Bapa' }}</h2>
                <p class="text-xs text-slate-500">{{ $isEn ? 'Manage role permissions, QR verification cards, and account access' : 'Kawalan akses peranan pengguna, kad pengesahan QR dan status akaun' }}</p>
            </div>
            <button type="button" data-modal-open="modalAddUser" class="px-3.5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold shadow-sm">
                + {{ $isEn ? 'Add User' : 'Tambah Pengguna' }}
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">{{ $isEn ? 'Name & Contact' : 'Nama & E-mel' }}</th>
                        <th class="px-4 py-3">{{ $isEn ? 'Role' : 'Peranan' }}</th>
                        <th class="px-4 py-3 text-center">{{ $isEn ? 'Children' : 'Anak' }}</th>
                        <th class="px-4 py-3">{{ $isEn ? 'Status' : 'Status' }}</th>
                        <th class="px-4 py-3 text-right">{{ $isEn ? 'Actions' : 'Tindakan' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 text-xs font-mono text-slate-500">{{ $u->id }}</td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900 text-xs">{{ $u->name }}</p>
                                <p class="text-[11px] text-slate-500">{{ $u->email }} &bull; {{ $u->phone ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold uppercase {{ $u->isAdmin() ? 'bg-amber-100 text-amber-900' : 'bg-blue-100 text-blue-900' }}">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center text-xs font-semibold">{{ $u->students_count }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$u->status" /></td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('users.show', $u) }}" class="inline-flex px-2.5 py-1 rounded bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">
                                    {{ $isEn ? 'Profile QR' : 'Profil QR' }}
                                </a>
                                @if($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('users.toggle-status', $u) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 rounded text-xs font-semibold {{ $u->status === 'active' ? 'bg-amber-100 hover:bg-amber-200 text-amber-900' : 'bg-emerald-100 hover:bg-emerald-200 text-emerald-900' }}">
                                            {{ $u->status === 'active' ? ($isEn ? 'Disable' : 'Nyahaktif') : ($isEn ? 'Activate' : 'Aktifkan') }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-xs text-slate-500">{{ $isEn ? 'No users found.' : 'Tiada pengguna ditemui.' }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-slate-100">
            {{ $users->links() }}
        </div>
    </div>

    <!-- Panel Carian Kanan (Seperti User Management dalam sampel KPPIM) -->
    <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200 shadow-sm p-5">
        <h3 class="text-sm font-bold text-slate-900 border-b border-slate-200 pb-2.5">
            {{ $isEn ? 'Search Users' : 'Carian Pengguna' }}
        </h3>
        <form method="GET" action="{{ route('users.index') }}" class="mt-4 space-y-3.5">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Full Name / Email / Phone' : 'Nama Penuh / E-mel / Telefon' }}</label>
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                       placeholder="Faridah / @celikilmu.com..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'User Role' : 'Peranan' }}</label>
                    <select name="role" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                        <option value="">{{ $isEn ? 'All Roles' : 'Semua' }}</option>
                        <option value="admin" @selected(($filters['role'] ?? '') === 'admin')>Admin</option>
                        <option value="parent" @selected(($filters['role'] ?? '') === 'parent')>Parent</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Status' : 'Status' }}</label>
                    <select name="status" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                        <option value="">{{ $isEn ? 'All' : 'Semua' }}</option>
                        <option value="active" @selected(($filters['status'] ?? '') === 'active')>{{ $isEn ? 'Active' : 'Aktif' }}</option>
                        <option value="disabled" @selected(($filters['status'] ?? '') === 'disabled')>{{ $isEn ? 'Disabled' : 'Dinyahaktif' }}</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">{{ $isEn ? 'Register From' : 'Daftar Dari' }}</label>
                    <input type="date" name="from_date" value="{{ $filters['from_date'] ?? '' }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">{{ $isEn ? 'Register To' : 'Hingga' }}</label>
                    <input type="date" name="to_date" value="{{ $filters['to_date'] ?? '' }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                </div>
            </div>

            <div class="pt-1 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">
                    {{ $isEn ? 'Search' : 'Cari Pengguna' }}
                </button>
                <a href="{{ route('users.index') }}" class="py-2 px-3 rounded-lg border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Pengguna -->
<div id="modalAddUser" class="ft-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="ft-sidebar text-white px-6 py-4 flex items-center justify-between">
            <h3 class="text-sm font-bold">{{ $isEn ? 'Create User Account' : 'Tambah Akaun Pengguna Baharu' }}</h3>
            <button type="button" data-modal-close="modalAddUser" class="text-slate-300 hover:text-white text-xl leading-none">&times;</button>
        </div>
        <form method="POST" action="{{ route('users.store') }}" data-loading class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Full Name' : 'Nama Penuh' }} *</label>
                <input type="text" name="name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Email Address' : 'Alamat E-mel' }} *</label>
                    <input type="email" name="email" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Phone Number' : 'No. Telefon' }}</label>
                    <input type="text" name="phone" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Role' : 'Peranan' }} *</label>
                    <select name="role" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                        <option value="parent">Parent / Ibu Bapa</option>
                        <option value="admin">Admin / Staf</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Status' : 'Status' }} *</label>
                    <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                        <option value="active">Active / Aktif</option>
                        <option value="disabled">Disabled / Nyahaktif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Password' : 'Kata Laluan' }} *</label>
                    <input type="password" name="password" required placeholder="Min 6" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Address' : 'Alamat Kediaman' }}</label>
                <textarea name="address" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" data-modal-close="modalAddUser" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700">{{ $isEn ? 'Cancel' : 'Batal' }}</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">{{ $isEn ? 'Create Account' : 'Simpan Akaun' }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
