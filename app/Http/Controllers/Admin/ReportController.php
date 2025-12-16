<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Notifications\ReportResolved;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        $activeReports = Report::where('status', 'pending')
            ->with(['reporter', 'reportedUser'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $resolvedReports = Report::where('status', 'resolved')
            ->with(['reporter', 'reportedUser', 'assignedTo'])
            ->orderBy('resolved_at', 'desc')
            ->paginate(20);

        return view('admin.reports.index', compact('activeReports', 'resolvedReports'));
    }

    public function show(Report $report)
    {
        $report->load(['reporter', 'reportedUser', 'assignedTo', 'target']);

        return view('admin.reports.show', compact('report'));
    }

    public function resolve(Request $request, Report $report)
    {
        $validated = $request->validate([
            'resolution_notes' => 'required|string|max:500',
        ]);

        $report->update([
            'status' => 'resolved',
            'assigned_to' => Auth::id(),
            'resolved_at' => now(),
            'resolution_notes' => $validated['resolution_notes'],
        ]);

        // Notify the reporter
        $report->reporter->notify(new ReportResolved($report, 'resolved'));

        return redirect()->route('admin.reports.index')
            ->with('success', 'Report resolved successfully!');
    }

    public function dismiss(Request $request, Report $report)
    {
        $validated = $request->validate([
            'dismissal_reason' => 'nullable|string|max:500',
        ]);

        $report->update([
            'status' => 'dismissed',
            'assigned_to' => Auth::id(),
            'resolved_at' => now(),
            'resolution_notes' => $validated['dismissal_reason'] ?? 'Report dismissed by admin.',
        ]);

        // Notify the reporter
        $report->reporter->notify(new ReportResolved($report, 'dismissed'));

        return redirect()->route('admin.reports.index')
            ->with('success', 'Report dismissed successfully.');
    }
}
