<?php

namespace App\Http\Controllers\Admin;

use App\Enums\FeedbackStatus;
use App\Http\Controllers\Controller;
use App\Models\PlatformFeedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    /**
     * Display a listing of feedback
     */
    public function index(Request $request): View
    {
        $query = PlatformFeedback::with('user')->latest();

        // Filter by status
        if ($request->filled('status')) {
            $query->byStatus(FeedbackStatus::from($request->status));
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Search by message content
        if ($request->filled('search')) {
            $query->where('message', 'like', "%{$request->search}%");
        }

        $feedback = $query->paginate(20);

        // Get counts for filters
        $newCount = PlatformFeedback::where('status', FeedbackStatus::NEW)->count();
        $inReviewCount = PlatformFeedback::where('status', FeedbackStatus::IN_REVIEW)->count();
        $resolvedCount = PlatformFeedback::where('status', FeedbackStatus::RESOLVED)->count();

        return view('admin.feedback.index', compact('feedback', 'newCount', 'inReviewCount', 'resolvedCount'));
    }

    /**
     * Mark feedback as in review
     */
    public function markInReview(PlatformFeedback $feedback): RedirectResponse
    {
        $feedback->markInReview();

        return back()->with('success', 'Feedback marked as in review.');
    }

    /**
     * Resolve feedback
     */
    public function resolve(PlatformFeedback $feedback): RedirectResponse
    {
        $feedback->resolve();

        return back()->with('success', 'Feedback marked as resolved.');
    }

    /**
     * Delete feedback
     */
    public function destroy(PlatformFeedback $feedback): RedirectResponse
    {
        $feedback->delete();

        return back()->with('success', 'Feedback has been deleted.');
    }
}
