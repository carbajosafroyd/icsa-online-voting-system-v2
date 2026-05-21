<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\VoteAuditLog;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AuditLogController extends Controller
{
    public function voteLogs(Request $request)
    {
        $query = VoteAuditLog::orderBy('created_at', 'desc');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('student_id', 'like', "%{$search}%")
                    ->orWhere('user_name', 'like', "%{$search}%")
                    ->orWhere('user_email', 'like', "%{$search}%")
                    ->orWhere('election_title', 'like', "%{$search}%");
            });
        }

        // Filter by course
        if ($request->has('course') && $request->course) {
            $query->where('course', $request->course);
        }

        // Filter by year level
        if ($request->has('year_level') && $request->year_level) {
            $query->where('year_level', $request->year_level);
        }

        $logs = $query->paginate(15)->withQueryString();

        return Inertia::render('admin/logs/vote-audit-logs', [
            'logs' => $logs,
            'filters' => $request->only(['search', 'course', 'year_level']),
        ]);
    }

    public function activityLogs(Request $request)
    {
        $query = ActivityLog::orderBy('created_at', 'desc');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('student_id', 'like', "%{$search}%")
                    ->orWhere('user_name', 'like', "%{$search}%")
                    ->orWhere('user_email', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%");
            });
        }

        // Filter by course
        if ($request->has('course') && $request->course) {
            $query->where('course', $request->course);
        }

        // Filter by year level
        if ($request->has('year_level') && $request->year_level) {
            $query->where('year_level', $request->year_level);
        }

        // Filter by action
        if ($request->has('action') && $request->action) {
            $query->where('action', $request->action);
        }

        $logs = $query->paginate(15)->withQueryString();

        return Inertia::render('admin/logs/activity-logs', [
            'logs' => $logs,
            'filters' => $request->only(['search', 'course', 'year_level', 'action']),
        ]);
    }
}
