<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'module', 'action', 'from_date', 'to_date']);

        $logs = ActivityLog::with('user')
            ->filter($filters)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $modules = ActivityLog::select('module')->distinct()->orderBy('module')->pluck('module');
        $actions = ActivityLog::select('action')->distinct()->orderBy('action')->pluck('action');

        return view('logs.index', compact('logs', 'filters', 'modules', 'actions'));
    }
}
