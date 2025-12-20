<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Report;
use App\Models\Review;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    /**
     * Display user's own reports
     */
    public function index()
    {
        $reports = Report::where('reporter_id', Auth::id())
            ->with(['reportedUser', 'target'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('reports.index', compact('reports'));
    }

    /**
     * Show the form for creating a new report
     */
    public function create(Request $request)
    {
        $targetType = $request->query('target_type');
        $targetId = $request->query('target_id');
        $reportedUserId = $request->query('reported_user_id');

        // Validate target exists
        $target = $this->getTargetModel($targetType, $targetId);
        if (!$target) {
            abort(404, 'Target not found');
        }

        return view('reports.create', compact('targetType', 'targetId', 'reportedUserId'));
    }

    /**
     * Store a newly created report
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reported_user_id' => ['required', 'exists:users,id'],
            'report_type' => ['required', Rule::in(['harassment', 'inappropriate_content', 'misconduct', 'fraud', 'spam', 'other'])],
            'description' => ['required', 'string', 'max:1000'],
            'target_type' => ['nullable', 'string'],
            'target_id' => ['nullable', 'integer'],
            'booking_id' => ['nullable', 'exists:bookings,id'],
        ]);

        // Prevent self-reporting
        if ($validated['reported_user_id'] == Auth::id()) {
            return back()->withErrors(['reported_user_id' => 'You cannot report yourself.']);
        }

        // Verify target exists if provided
        if (isset($validated['target_type']) && isset($validated['target_id'])) {
            $target = $this->getTargetModel($validated['target_type'], $validated['target_id']);
            if (!$target) {
                return back()->withErrors(['target_id' => 'The reported content could not be found.']);
            }
        }

        Report::create([
            'reporter_id' => Auth::id(),
            'reported_user_id' => $validated['reported_user_id'],
            'report_type' => $validated['report_type'],
            'description' => $validated['description'],
            'target_type' => $validated['target_type'] ?? null,
            'target_id' => $validated['target_id'] ?? null,
            'booking_id' => $validated['booking_id'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Report submitted successfully. Our team will review it shortly.');
    }

    /**
     * Display the specified report (only if user is the reporter)
     */
    public function show(Report $report)
    {
        // Only allow reporter to view their own report
        if ($report->reporter_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $report->load(['reportedUser', 'target', 'assignedTo']);

        return view('reports.show', compact('report'));
    }

    /**
     * Get the target model instance
     */
    private function getTargetModel(?string $type = null, ?int $id = null)

    {
        if (!$type || !$id) {
            return null;
        }

        return match($type) {
            'App\\Models\\Review' => Review::find($id),
            'App\\Models\\Message' => Message::find($id),
            'App\\Models\\User' => User::find($id),
            'App\\Models\\Booking' => Booking::find($id),
            default => null,
        };
    }
}
