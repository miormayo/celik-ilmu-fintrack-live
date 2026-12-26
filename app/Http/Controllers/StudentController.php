<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\ActivityLog;
use App\Models\Program;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = $request->only(['search', 'program_id', 'user_id', 'status', 'from_date', 'to_date']);
        $showArchived = $user->isAdmin() && $request->boolean('archived');

        $query = $showArchived
            ? Student::onlyTrashed()->with(['guardian', 'program'])
            : Student::with(['guardian', 'program']);

        // Ibu bapa hanya melihat rekod anak di bawah jagaan sendiri
        if ($user->isParent()) {
            $query->where('user_id', $user->id);
        }

        $students = $query
            ->filter($filters)
            ->orderBy('student_code')
            ->paginate(10)
            ->withQueryString();

        $baseCountQuery = $user->isParent()
            ? Student::where('user_id', $user->id)
            : Student::query();

        $summary = [
            'total' => (clone $baseCountQuery)->count(),
            'active' => (clone $baseCountQuery)->where('status', 'active')->count(),
            'inactive' => (clone $baseCountQuery)->where('status', 'inactive')->count(),
            'archived' => $user->isAdmin() ? Student::onlyTrashed()->count() : 0,
        ];

        $programs = Program::where('is_active', true)->orderBy('name')->get();
        $guardians = $user->isAdmin()
            ? User::where('role', 'parent')->orderBy('name')->get()
            : collect();

        return view('students.index', compact(
            'students',
            'filters',
            'showArchived',
            'summary',
            'programs',
            'guardians'
        ));
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['support_doc']);

        $data['student_code'] = Student::generateStudentCode();

        if ($request->hasFile('support_doc')) {
            $data['support_doc_path'] = $request->file('support_doc')->store('students/docs', 'public');
        }

        $student = Student::create($data);

        ActivityLog::record(
            'create',
            'students',
            "Mendaftarkan murid baharu: {$student->full_name} ({$student->student_code}).",
            $student->id
        );

        return redirect()->route('students.index')
            ->with('success', __('ui.student_created'));
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $data = $request->validated();
        unset($data['support_doc']);

        if ($request->hasFile('support_doc')) {
            if ($student->support_doc_path && Storage::disk('public')->exists($student->support_doc_path)) {
                Storage::disk('public')->delete($student->support_doc_path);
            }
            $data['support_doc_path'] = $request->file('support_doc')->store('students/docs', 'public');
        }

        $student->update($data);

        ActivityLog::record(
            'update',
            'students',
            "Mengemas kini rekod murid: {$student->full_name} ({$student->student_code}).",
            $student->id
        );

        return back()->with('success', __('ui.student_updated'));
    }

    public function destroy(Student $student): RedirectResponse
    {
        $label = "{$student->full_name} ({$student->student_code})";
        $id = $student->id;

        $student->delete();

        ActivityLog::record(
            'soft_delete',
            'students',
            "Mengarkibkan rekod murid (Soft Delete): {$label}.",
            $id
        );

        return redirect()->route('students.index')
            ->with('success', __('ui.student_archived'));
    }

    public function restore(int $id): RedirectResponse
    {
        $student = Student::onlyTrashed()->findOrFail($id);
        $student->restore();

        ActivityLog::record(
            'restore',
            'students',
            "Memulihkan semula rekod murid daripada arkib: {$student->full_name} ({$student->student_code}).",
            $student->id
        );

        return redirect()->route('students.index', ['archived' => 1])
            ->with('success', __('ui.student_restored'));
    }
}
