<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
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

        return view('dashboards.patient', [
            'vm' => [
                'title' => 'Patient Dashboard',
                'user' => $user,
                'profile' => $profile,
                'pendingReviews' => $pendingReviews,
            ],
        ]);
    }
    public function resourcePersonDashboard()
    {
        $user = Auth::user();
        $profile = $user->resourcePersonProfile;
        $profile = $user->resourcePersonProfile;

        return view('dashboards.resource-person', [
            'vm' => [
                'title' => 'Dashboard',
                'user' => $user,
                'profile' => $profile,
            ],
        ]);
    }
    public function adminDashboard()
    {
        $user = Auth::user();

        // Stats for admin dashboard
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
}
