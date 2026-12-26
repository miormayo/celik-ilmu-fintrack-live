<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProgramRequest;
use App\Http\Requests\UpdateProgramRequest;
use App\Models\ActivityLog;
use App\Models\Program;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'is_active']);

        $programs = Program::withCount(['students' => fn ($q) => $q->where('status', 'active')])
            ->filter($filters)
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        $summary = [
            'total_programs' => Program::count(),
            'active_programs' => Program::where('is_active', true)->count(),
            'enrolled_students' => Student::where('status', 'active')->count(),
        ];

        return view('programs.index', compact('programs', 'filters', 'summary'));
    }

    public function store(StoreProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['code'] = strtoupper(trim($data['code']));
        $data['is_active'] = $request->boolean('is_active', true);

        $program = Program::create($data);

        ActivityLog::record(
            'create',
            'programs',
            "Menambah pakej program baharu: {$program->code} - {$program->name}.",
            $program->id
        );

        return redirect()->route('programs.index')
            ->with('success', __('ui.program_created'));
    }

    public function update(UpdateProgramRequest $request, Program $program): RedirectResponse
    {
        $data = $request->validated();
        $data['code'] = strtoupper(trim($data['code']));
        $data['is_active'] = $request->boolean('is_active', false);

        $program->update($data);

        ActivityLog::record(
            'update',
            'programs',
            "Mengemas kini pakej program: {$program->code} ({$program->name}).",
            $program->id
        );

        return back()->with('success', __('ui.program_updated'));
    }

    public function destroy(Program $program): RedirectResponse
    {
        if ($program->students()->withTrashed()->exists()) {
            return back()->with('error', __('ui.program_in_use'));
        }

        $label = "{$program->code} - {$program->name}";
        $id = $program->id;
        $program->delete();

        ActivityLog::record(
            'delete',
            'programs',
            "Memadam pakej program: {$label}.",
            $id
        );

        return redirect()->route('programs.index')
            ->with('success', __('ui.program_deleted'));
    }
}
