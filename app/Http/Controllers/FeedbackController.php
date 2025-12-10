<?php

namespace App\Http\Controllers;

use App\Enums\FeedbackStatus;
use App\Http\Requests\StorePlatformFeedbackRequest;
use App\Models\PlatformFeedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    /**
     * Show the feedback form
     */
    public function create(): View
    {
        return view('feedback.create');
    }

    /**
     * Store platform feedback
     */
    public function store(StorePlatformFeedbackRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        PlatformFeedback::create($validated + [
            'user_id' => $request->user()->id,
            'role'    => $request->user()->role,
            'status'  => FeedbackStatus::NEW,
        ]);

        return redirect()
            ->route('feedback.create')
            ->with('success', 'Thank you for your feedback! We appreciate your input.');
    }
}
