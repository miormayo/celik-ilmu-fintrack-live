@extends('layouts.app')

@section('title', $user->name)
@section('header', ($isEn = app()->getLocale() === 'en') ? 'Account Details & QR Profile' : 'Butiran Akaun & Kad Pengesahan QR')

@section('content')
<div class="flex items-center justify-between">
    <a href="{{ route('users.index') }}" class="text-xs font-semibold text-slate-600 hover:text-blue-900">
        &larr; {{ $isEn ? 'Back to User Management' : 'Kembali ke Pengurusan Pengguna' }}
    </a>
    <a href="{{ route('users.card-pdf', $user) }}" class="px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold shadow-sm">
        {{ $isEn ? 'Download QR Profile Slip (PDF)' : 'Muat Turun Slip Profil QR (PDF)' }}
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Kad Profil Utama + Kod QR + Suntingan -->
    <div class="lg:col-span-8 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="h-24 bg-gradient-to-r from-slate-950 via-blue-900 to-amber-500 px-6 flex items-center justify-between text-white">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-amber-300">CELIK ILMU FINTRACK ID #{{ $user->id }}</span>
                    <h2 class="text-lg font-bold">{{ $user->name }}</h2>
                </div>
                <x-status-badge :status="$user->status" />
            </div>

            <div class="p-6 grid grid-cols-1 sm:grid-cols-12 gap-6 items-center">
                <div class="sm:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 uppercase font-bold block">{{ $isEn ? 'Email Address' : 'Alamat E-mel' }}</span>
                        <span class="font-semibold text-slate-900">{{ $user->email }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 uppercase font-bold block">{{ $isEn ? 'Phone Number' : 'No. Telefon' }}</span>
                        <span class="font-semibold text-slate-900">{{ $user->phone ?: '-' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 uppercase font-bold block">{{ $isEn ? 'Role Group' : 'Kumpulan Peranan' }}</span>
                        <span class="font-bold uppercase text-blue-900">{{ $user->role }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 uppercase font-bold block">{{ $isEn ? 'Created On' : 'Didaftarkan Pada' }}</span>
                        <span class="font-semibold text-slate-900">{{ $user->created_at?->format('d M Y, h:i A') }}</span>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-slate-400 uppercase font-bold block">{{ $isEn ? 'Address' : 'Alamat Kediaman' }}</span>
                        <span class="text-slate-700">{{ $user->address ?: '-' }}</span>
                    </div>
                </div>

                <div class="sm:col-span-4 flex flex-col items-center justify-center p-3 bg-slate-50 rounded-xl border border-slate-200">
                    @if($qrCode)
                        <img src="{{ $qrCode }}" alt="User QR" class="w-32 h-32 bg-white p-1.5 rounded-lg border border-slate-200">
                    @endif
                    <span class="mt-2 text-[10px] font-bold uppercase text-slate-500">{{ $isEn ? 'Scan Account QR' : 'Imbas QR Akaun' }}</span>
                </div>
            </div>
        </div>

        <!-- Borang Kemas Kini Profil Pengguna -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-sm font-bold text-slate-900 mb-4">{{ $isEn ? 'Update Account Information' : 'Kemas Kini Maklumat Akaun' }}</h3>
            <form method="POST" action="{{ route('users.update', $user) }}" data-loading class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Full Name' : 'Nama Penuh' }} *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Email Address' : 'Alamat E-mel' }} *</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Phone' : 'No. Telefon' }}</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Role' : 'Peranan' }}</label>
                        <select name="role" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="parent" @selected($user->role === 'parent')>Parent</option>
                            <option value="admin" @selected($user->role === 'admin')>Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Status' : 'Status' }}</label>
                        <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="active" @selected($user->status === 'active')>Active</option>
                            <option value="disabled" @selected($user->status === 'disabled')>Disabled</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Address' : 'Alamat' }}</label>
                        <input type="text" name="address" value="{{ old('address', $user->address) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $isEn ? 'Reset Password (Optional)' : 'Set Semula Kata Laluan (Pilihan)' }}</label>
                        <input type="password" name="password" placeholder="{{ $isEn ? 'Leave blank to keep current' : 'Biarkan kosong jika kekal' }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">
                        {{ $isEn ? 'Save Account Changes' : 'Simpan Perubahan Akaun' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Jejak Audit Berkaitan Pengguna -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">{{ $isEn ? 'User Audit Trail' : 'Jejak Audit Aktiviti Pengguna' }}</h3>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($userLogs as $log)
                    <div class="px-5 py-2.5 text-xs flex items-center justify-between gap-2">
                        <span><strong class="uppercase text-blue-900">[{{ $log->action }}]</strong> {{ $log->description }}</span>
                        <span class="text-slate-400 shrink-0">{{ $log->created_at?->format('d/m/Y h:i A') }}</span>
                    </div>
                @empty
                    <p class="px-5 py-6 text-xs text-slate-500 text-center">{{ $isEn ? 'No audit entries recorded.' : 'Tiada rekod jejak audit.' }}</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Panel Pengurusan Status Akaun (Kanan - Seperti Account Management dalam sampel KPPIM) -->
    <div class="lg:col-span-4 space-y-4">
        @if($user->id !== auth()->id())
            <div class="rounded-xl p-5 border {{ $user->status === 'active' ? 'bg-amber-50 border-amber-200' : 'bg-emerald-50 border-emerald-200' }}">
                <h3 class="text-sm font-bold {{ $user->status === 'active' ? 'text-amber-950' : 'text-emerald-950' }}">
                    {{ $user->status === 'active'
                        ? ($isEn ? 'Disable User Account' : 'Nyahaktifkan Akaun Pengguna')
                        : ($isEn ? 'Activate User Account' : 'Aktifkan Semula Akaun') }}
                </h3>
                <p class="text-xs mt-1 {{ $user->status === 'active' ? 'text-amber-800' : 'text-emerald-800' }}">
                    {{ $user->status === 'active'
                        ? ($isEn ? 'Disabling prevents this user from signing in while keeping all historical invoices intact.' : 'Menyahaktifkan akaun akan menyekat akses log masuk pengguna tanpa menjejaskan rekod sejarah invois.')
                        : ($isEn ? 'Re-enable portal sign-in access for this account immediately.' : 'Benarkan semula pengguna ini log masuk ke dalam portal kewangan.') }}
                </p>
                <form method="POST" action="{{ route('users.toggle-status', $user) }}" class="mt-3">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="w-full py-2 px-4 rounded-lg text-xs font-bold text-white {{ $user->status === 'active' ? 'bg-amber-600 hover:bg-amber-700' : 'bg-emerald-600 hover:bg-emerald-700' }}">
                        {{ $user->status === 'active' ? ($isEn ? 'Disable Account' : 'Nyahaktifkan Akaun') : ($isEn ? 'Activate Account' : 'Aktifkan Akaun') }}
                    </button>
                </form>
            </div>

            <div class="rounded-xl p-5 bg-rose-50 border border-rose-200">
                <h3 class="text-sm font-bold text-rose-950">{{ $isEn ? 'Delete Account Permanently' : 'Padam Akaun Pengguna' }}</h3>
                <p class="text-xs text-rose-800 mt-1">
                    {{ $isEn ? 'Accounts with existing financial payments are protected from deletion to preserve audit integrity.' : 'Akaun yang mempunyai rekod bayaran kewangan dilindungi daripada dipadam bagi menjaga integriti audit.' }}
                </p>
                <form method="POST" action="{{ route('users.destroy', $user) }}" class="mt-3"
                      onsubmit="return confirm('{{ $isEn ? 'Permanently delete this user?' : 'Padam akaun pengguna ini secara kekal?' }}')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full py-2 px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold">
                        {{ $isEn ? 'Delete Account' : 'Padam Akaun' }}
                    </button>
                </form>
            </div>
        @endif

        @if($user->students->isNotEmpty())
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-bold text-slate-900 mb-3">{{ $isEn ? 'Linked Students' : 'Senarai Anak Berdaftar' }}</h3>
                <div class="space-y-2.5">
                    @foreach($user->students as $st)
                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs">
                            <p class="font-bold text-slate-900">{{ $st->full_name }}</p>
                            <p class="text-slate-500">{{ $st->student_code }} &bull; {{ $st->program?->code ?? '-' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
