<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\ActivityLog;
use App\Models\User;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'role', 'status', 'from_date', 'to_date']);

        $users = User::withCount('students')
            ->filter($filters)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $summary = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'parents' => User::where('role', 'parent')->count(),
            'active' => User::where('status', 'active')->count(),
            'disabled' => User::where('status', 'disabled')->count(),
        ];

        return view('users.index', compact('users', 'filters', 'summary'));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        ActivityLog::record(
            'create',
            'users',
            "Mencipta akaun pengguna baharu: {$user->name} ({$user->role}).",
            $user->id
        );

        return redirect()->route('users.index')
            ->with('success', __('ui.user_created'));
    }

    public function show(User $user): View
    {
        $user->load(['students.program', 'submittedPayments.invoice']);

        $qrPayload = implode("\n", [
            'CELIK ILMU FINTRACK - KAD PENGESAHAN AKAUN',
            'ID Pengguna: #' . $user->id,
            'Nama: ' . $user->name,
            'E-mel: ' . $user->email,
            'Telefon: ' . ($user->phone ?? '-'),
            'Peranan: ' . strtoupper($user->role),
            'Status: ' . strtoupper($user->status),
        ]);

        $qrCode = QrCodeService::generate($qrPayload);

        $userLogs = ActivityLog::where('user_id', $user->id)
            ->orWhere(function ($q) use ($user) {
                $q->where('module', 'users')->where('record_id', $user->id);
            })
            ->latest()
            ->limit(10)
            ->get();

        return view('users.show', compact('user', 'qrCode', 'userLogs'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        // Elak pentadbir menyahaktifkan akaun sendiri secara tidak sengaja
        if ($user->id === $request->user()->id && $data['status'] === 'disabled') {
            return back()->with('error', __('ui.cannot_disable_self'));
        }

        $user->update($data);

        ActivityLog::record(
            'update',
            'users',
            "Mengemas kini profil pengguna: {$user->name} (Status: {$user->status}).",
            $user->id
        );

        return back()->with('success', __('ui.user_updated'));
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', __('ui.cannot_disable_self'));
        }

        $newStatus = $user->status === 'active' ? 'disabled' : 'active';
        $user->update(['status' => $newStatus]);

        ActivityLog::record(
            'update',
            'users',
            "Menukar status akaun {$user->name} kepada {$newStatus}.",
            $user->id
        );

        return back()->with('success', __('ui.user_status_toggled', ['status' => strtoupper($newStatus)]));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', __('ui.cannot_delete_self'));
        }

        if ($user->submittedPayments()->exists() || $user->recordedExpenses()->exists()) {
            return back()->with('error', __('ui.user_has_financial_records'));
        }

        $name = $user->name;
        $id = $user->id;
        $user->delete();

        ActivityLog::record(
            'delete',
            'users',
            "Memadam akaun pengguna: {$name}.",
            $id
        );

        return redirect()->route('users.index')
            ->with('success', __('ui.user_deleted'));
    }
}
