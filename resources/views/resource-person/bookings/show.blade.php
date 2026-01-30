@extends('layouts.app')

@php
    $fullBleed = true;

    $statusValue = is_object($booking->status)
        ? $booking->status->value ?? (string) $booking->status
        : (string) $booking->status;

    $statusLabel = ucfirst(str_replace('_', ' ', $statusValue));

    $statusBadge = match ($statusValue) {
        'completed' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
        'confirmed' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
        'pending' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
        'cancelled' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200',
        default => 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-200',
    };

    $patientName = $booking->patient?->name ?? 'Patient';

    $programTitle = $booking->serviceProgram?->title ?? 'Session';
    $duration = $booking->serviceProgram?->duration_minutes ?? null;

    $price = $booking->serviceProgram?->price ?? null;
@endphp

@section('title', 'Booking Details')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto w-full max-w-4xl px-4 py-8 lg:py-10">

            {{-- Header --}}
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div class="min-w-0">
                    <a href="{{ route('resource-person.bookings.index') }}"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Back to bookings
                    </a>

                    <h1 class="mt-3 truncate text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        Booking details
                    </h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Booking #{{ $booking->id }}
                    </p>
                </div>
            </div>

            {{-- Main card --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Program</p>
                        <h2 class="mt-1 truncate text-base font-bold text-slate-900">{{ $programTitle }}</h2>

                        @if ($duration)
                            <div class="mt-2 text-sm text-slate-600">
                                <span>{{ $duration }} minutes</span>
                            </div>
                        @endif

                        <p class="mt-3 text-sm text-slate-600">
                            <span class="font-semibold text-slate-900">Patient:</span>
                            {{ $patientName }}
                        </p>

                        @if ($booking->patient?->email)
                            <p class="mt-1 text-sm text-slate-600">
                                <span class="font-semibold text-slate-900">Email:</span>
                                {{ $booking->patient->email }}
                            </p>
                        @endif
                    </div>

                    @if (!is_null($price))
                        <div class="shrink-0 text-right">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Price</p>
                            <p class="mt-1 text-lg font-bold text-emerald-700">${{ number_format((float) $price, 2) }}</p>
                        </div>
                    @endif
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Scheduled at</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">
                            {{ optional($booking->scheduled_at)->format('d M Y · h:i A') ?? 'Not scheduled' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</p>
                        <div class="mt-1">
                            <span
                                class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold {{ $statusBadge }}">
                                {{ $statusLabel }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Session Notes -->
                @if ($booking->status->value === 'completed' || $booking->resource_person_notes)
                    <div class="card" style="margin-bottom: 24px;">
                        <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 16px;">Session Notes
                        </h2>

                        @if ($booking->resource_person_notes)
                            <div
                                style="background: #f9fafb; padding: 16px; border-radius: 8px; border-left: 4px solid var(--primary);">
                                <p style="color: #374151; line-height: 1.6; margin: 0;">
                                    {{ $booking->resource_person_notes }}</p>
                            </div>
                        @else
                            <form action="{{ route('resource-person.bookings.updateStatus', $booking) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="completed">

                                <div style="margin-bottom: 16px;">
                                    <label
                                        style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                                        Add Session Notes
                                    </label>
                                    <textarea name="notes" rows="4" class="form-control"
                                        placeholder="Document key points, progress, and recommendations..."
                                        style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; line-height: 1.5;"></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    Save Notes & Mark Complete
                                </button>
                            </form>
                        @endif
                    </div>
                @endif

                <!-- Prescription Section -->
                @if ($booking->status->value === 'completed')
                    <div class="card" style="margin-bottom: 24px;">
                        <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 16px;">Prescription
                        </h2>

                        @if ($booking->prescription)
                            <div
                                style="background: #f0fdf4; border: 1px solid #10b981; border-radius: 8px; padding: 16px; margin-bottom: 16px;">
                                <div
                                    style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap; gap: 12px;">
                                    <div>
                                        <p style="font-size: 14px; color: #065f46; margin: 0 0 8px 0;">
                                            ✓ Prescription has been created
                                        </p>
                                        <p style="font-size: 13px; color: #059669; margin: 0;">
                                            <strong>Code:</strong> {{ $booking->prescription->prescription_code }}
                                        </p>
                                    </div>
                                    <div style="display: flex; gap: 8px;">
                                        <a href="{{ route('resource-person.prescriptions.show', $booking->prescription) }}"
                                            class="btn btn-primary" style="padding: 8px 16px; font-size: 14px;">
                                            View Prescription
                                        </a>
                                        @if ($booking->prescription->pdf_path)
                                            <a href="{{ route('patient.prescriptions.download', $booking->prescription) }}"
                                                class="btn btn-secondary" style="padding: 8px 16px; font-size: 14px;">
                                                📥 Download PDF
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @else
                            @if (auth()->user()->resourcePersonProfile?->can_prescribe)
                                <div
                                    style="background: #eff6ff; border: 1px solid #3b82f6; border-radius: 8px; padding: 16px;">
                                    <p style="color: #1e40af; margin: 0 0 16px 0;">
                                        This session is completed. You can now create a prescription for the patient if
                                        needed.
                                    </p>
                                    <a href="{{ route('resource-person.prescriptions.create', $booking) }}"
                                        class="btn btn-primary" style="padding: 10px 20px;">
                                        📝 Create Prescription
                                    </a>
                                </div>
                            @else
                                <div
                                    style="background: #fef3c7; border: 1px solid #f59e0b; border-radius: 8px; padding: 16px;">
                                    <p style="color: #92400e; margin: 0;">
                                        ⚠️ You do not have permission to create prescriptions. Contact an administrator if
                                        you need this capability.
                                    </p>
                                </div>
                            @endif
                        @endif
                    </div>
                @endif

                <!-- Payment Information -->
                @if ($booking->payment)
                    <div class="card" style="margin-bottom: 24px;">
                        <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 20px;">Payment
                            Information</h2>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                            <div>
                                <label
                                    style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Amount</label>
                                <p style="color: #111827; font-weight: 500; font-size: 18px;">
                                    ${{ number_format($booking->payment->amount, 2) }}</p>
                            </div>

                            <div>
                                <label
                                    style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Status</label>
                                <span
                                    style="display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;
                    {{ $booking->payment->status === 'completed' ? 'background: #d1fae5; color: #065f46;' : '' }}
                    {{ $booking->payment->status === 'pending' ? 'background: #fef3c7; color: #92400e;' : '' }}
                    {{ $booking->payment->status === 'refunded' ? 'background: #fee2e2; color: #991b1b;' : '' }}">
                                    {{ ucfirst($booking->payment->status) }}
                                </span>
                            </div>

                            <div>
                                <label
                                    style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Payment
                                    Date</label>
                                <p style="color: #111827; font-weight: 500;">
                                    {{ $booking->payment->created_at->format('M j, Y') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Patient Review -->
                @if ($booking->status->value === 'completed' && $booking->review)
                    <div class="card"
                        style="margin-bottom: 24px; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);">
                        <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 16px;">Patient Review
                        </h2>

                        <div style="margin-bottom: 16px;">
                            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                                <x-rating-stars :rating="$booking->review->rating" :showRating="true" />
                                <span
                                    style="font-size: 14px; color: #6b7280;">{{ $booking->review->created_at->format('M j, Y') }}</span>
                            </div>

                            @if ($booking->review->comment)
                                <div
                                    style="padding: 16px; background: white; border-radius: 8px; border-left: 4px solid var(--primary); margin-bottom: 16px;">
                                    <p style="color: #374151; line-height: 1.6; margin: 0;">{{ $booking->review->comment }}
                                    </p>
                                </div>
                            @endif

                            <!-- Existing Replies -->
                            @if ($booking->review->replies->isNotEmpty())
                                <div style="margin-top: 16px;">
                                    <p
                                        style="font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                                        Responses</p>
                                    @foreach ($booking->review->replies as $reply)
                                        <div
                                            style="padding: 16px; background: white; border-radius: 8px; border-left: 4px solid #3b82f6; margin-bottom: 12px;">
                                            <div style="margin-bottom: 8px;">
                                                <p style="font-size: 14px; font-weight: 600; color: #111827; margin: 0;">
                                                    {{ $reply->user->name }}
                                                    @if ($reply->user->role->value === 'admin')
                                                        <span
                                                            style="display: inline-block; padding: 2px 8px; background: #9333ea; color: white; border-radius: 12px; font-size: 11px; font-weight: 600; margin-left: 6px;">
                                                            Admin
                                                        </span>
                                                    @elseif($reply->user_id === auth()->id())
                                                        <span
                                                            style="display: inline-block; padding: 2px 8px; background: #3b82f6; color: white; border-radius: 12px; font-size: 11px; font-weight: 600; margin-left: 6px;">
                                                            You
                                                        </span>
                                                    @endif
                                                </p>
                                                <p style="font-size: 12px; color: #9ca3af; margin: 4px 0 0 0;">
                                                    {{ $reply->created_at->diffForHumans() }}</p>
                                            </div>
                                            <p style="color: #374151; line-height: 1.6; margin: 0;">{{ $reply->reply }}
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Reply Form -->
                            @if (!$booking->review->replies->where('user_id', auth()->id())->count())
                                <div style="margin-top: 16px; padding: 16px; background: white; border-radius: 8px;">
                                    <form action="{{ route('resource-person.reviews.reply', $booking->review) }}"
                                        method="POST">
                                        @csrf
                                        <div style="margin-bottom: 12px;">
                                            <label for="reply"
                                                style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                                                Reply to this review
                                            </label>
                                            <textarea name="reply" id="reply" rows="3" maxlength="1000" class="form-control"
                                                placeholder="Thank you for your feedback..." required
                                                style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; line-height: 1.5;"></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary" style="font-size: 14px;">
                                            Post Reply
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div
                                    style="margin-top: 16px; padding: 12px; background: white; border-radius: 6px; border-left: 3px solid var(--primary);">
                                    <p style="font-size: 14px; color: #065f46; margin: 0;">
                                        ✓ You've replied to this review
                                    </p>
                                </div>
                            @endif
                        </div>

                        <div
                            style="text-align: center; margin-top: 16px; padding-top: 16px; border-top: 1px solid #d1fae5;">
                            <a href="{{ route('resource-person.reviews.index') }}"
                                style="color: #065f46; font-size: 14px; text-decoration: underline;">
                                View all my reviews →
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Actions -->
                @if ($booking->status->value === 'pending')
                    <div class="card">
                        <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 16px;">Actions</h2>

                        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                            <form action="{{ route('resource-person.bookings.updateStatus', $booking) }}" method="POST"
                                style="display: inline-block;">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="confirmed">
                                <button type="submit" class="btn btn-primary">
                                    ✓ Confirm Booking
                                </button>
                            </form>

                            <form action="{{ route('resource-person.bookings.updateStatus', $booking) }}" method="POST"
                                style="display: inline-block;"
                                onsubmit="return confirm('Are you sure you want to decline this booking?');">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="btn btn-danger">
                                    ✕ Decline Booking
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                <!-- Report Patient -->
                <div class="card" style="background: #fef2f2; border: 1px solid #fee2e2;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <svg class="w-5 h-5" style="color: #dc2626;" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <div style="flex: 1;">
                            <p style="font-weight: 600; color: #991b1b; margin-bottom: 4px;">Report an Issue</p>
                            <p style="font-size: 14px; color: #7f1d1d;">If you experienced any issues with this patient or
                                session, please let us know.</p>
                        </div>
                        <x-report-button :targetType="'App\\Models\\Booking'" :targetId="$booking->id" :reportedUserId="$booking->patient->id" buttonText="Report Patient"
                            buttonClass="btn btn-sm" style="background: #dc2626; color: white; border-color: #dc2626;" />
                    </div>
                </div>

                @if ($booking->status->value === 'confirmed' && $booking->scheduled_at->isPast())
                    <div class="card">
                        <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 16px;">Mark Session
                            Complete</h2>

                        <p style="color: #6b7280; margin-bottom: 16px;">
                            This session has passed. Would you like to mark it as completed?
                        </p>

                        <form action="{{ route('resource-person.bookings.updateStatus', $booking) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="completed">

                            <div style="margin-bottom: 16px;">
                                <label
                                    style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                                    Session Notes (Optional)
                                </label>
                                <textarea name="notes" rows="4" class="form-control"
                                    placeholder="Document key points, progress, and recommendations..."
                                    style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; line-height: 1.5;"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Mark as Complete
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @endsection
