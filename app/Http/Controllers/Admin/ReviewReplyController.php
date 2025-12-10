<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\ReviewReply;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewReplyController extends Controller
{
    /**
     * Store a reply to a review from admin
     */
    public function store(Request $request, Review $review): RedirectResponse
    {
        $validated = $request->validate([
            'reply' => ['required', 'string', 'max:1000'],
        ]);

        $review->replies()->create([
            'user_id' => Auth::id(),
            'reply' => $validated['reply'],
        ]);

        return back()->with('success', 'Reply posted successfully.');
    }

    /**
     * Delete a review reply
     */
    public function destroy(ReviewReply $reply): RedirectResponse
    {
        $reply->delete();

        return back()->with('success', 'Reply deleted successfully.');
    }
}
