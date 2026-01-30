<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Redirect to appropriate dashboard based on user role
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === UserRole::ADMIN) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === UserRole::RESOURCE_PERSON) {
            return redirect()->route('resource-person.dashboard');
        } else {
            return redirect()->route('patient.dashboard');
        }
    }

    public function patientDashboard()
    {
        $user = Auth::user();
        $profile = $user->patientProfile;

        // Get completed bookings without reviews
        $pendingReviews = \App\Models\Booking::where('patient_id', $user->id)
            ->where('status', \App\Enums\BookingStatus::COMPLETED)
            ->whereDoesntHave('review')
            ->with(['serviceProgram', 'resourcePerson'])
            ->latest('scheduled_at')
            ->take(5)
            ->get();

        // Calculate patient statistics
        $stats = [
            'upcoming_sessions' => \App\Models\Booking::where('patient_id', $user->id)
                ->whereIn('status', [\App\Enums\BookingStatus::CONFIRMED, \App\Enums\BookingStatus::PENDING])
                ->where('scheduled_at', '>', now())
                ->count(),
            'total_bookings' => \App\Models\Booking::where('patient_id', $user->id)->count(),
            'profile_pct' => $this->calculateProfileCompletion($profile),
        ];

        return view('dashboards.patient', [
            'vm' => [
                'title' => 'Patient Dashboard',
                'user' => $user,
                'profile' => $profile,
                'pendingReviews' => $pendingReviews,
                'stats' => $stats,
            ],
        ]);
    }
    public function resourcePersonDashboard()
    {
        $user = Auth::user();
        $profile = $user->resourcePersonProfile;

        // Calculate resource person statistics
        $stats = [
            'pending_bookings' => \App\Models\Booking::where('resource_person_id', $user->id)
                ->where('status', \App\Enums\BookingStatus::PENDING)
                ->count(),
            'upcoming_bookings' => \App\Models\Booking::where('resource_person_id', $user->id)
                ->whereIn('status', [\App\Enums\BookingStatus::CONFIRMED])
                ->where('scheduled_at', '>', now())
                ->count(),
            'total_services' => \App\Models\ServiceProgram::where('resource_person_id', $user->id)
                ->where('is_active', true)
                ->count(),
            'total_earnings' => \App\Models\Payment::whereHas('booking', function ($query) use ($user) {
                $query->where('resource_person_id', $user->id);
            })
            ->where('status', 'succeeded')
            ->sum('amount'),
        ];

        // Get recent bookings for activity feed
        $recentBookings = \App\Models\Booking::where('resource_person_id', $user->id)
            ->with(['patient', 'serviceProgram'])
            ->whereIn('status', [\App\Enums\BookingStatus::PENDING, \App\Enums\BookingStatus::CONFIRMED])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboards.resource-person', [
            'vm' => [
                'title' => 'Dashboard',
                'user' => $user,
                'profile' => $profile,
                'stats' => $stats,
                'recentBookings' => $recentBookings,
            ],
        ]);
    }
    public function adminDashboard()
    {
        $user = Auth::user();

        // Stats for admin dashboard
        $stats = [
            'pending_verifications' => \App\Models\ResourcePersonProfile::where('verification_status', 'pending')->count(),
            'pending_reports' => \App\Models\Report::where('status', 'pending')->count(),
            'total_users' => \App\Models\User::count(),
            'total_bookings' => \App\Models\Booking::count(),
        ];

        return view('dashboards.admin', [
            'vm' => [
                'title' => 'Admin Dashboard',
                'user' => $user,
                'stats' => $stats,
            ],
        ]);
    }

    /**
     * Calculate profile completion percentage for patient
     */
    private function calculateProfileCompletion($profile): int
    {
        if (!$profile) {
            return 0;
        }

        if ($profile->profile_completed) {
            return 100;
        }

        $fields = [
            'age_range',
            'main_concerns',
            'languages',
            'timezone',
            'preferred_language',
            'main_concern',
            'emergency_contact_name',
            'emergency_contact_phone',
        ];

        $completed = 0;
        foreach ($fields as $field) {
            $value = $profile->$field;
            // Handle both strings and arrays (for main_concerns and languages)
            if (is_array($value)) {
                if (!empty($value)) {
                    $completed++;
                }
            } else {
                if (!empty($value)) {
                    $completed++;
                }
            }
        }

        return (int) round(($completed / count($fields)) * 100);
    }
}
