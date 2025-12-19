<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Report;
use App\Models\ResourcePersonProfile;
use App\Models\ServiceProgram;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        // Overall statistics
        $stats = [
            'total_users' => User::count(),
            'total_patients' => User::where('role', 'patient')->count(),
            'total_resource_persons' => User::where('role', 'resource_person')->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'verified_professionals' => ResourcePersonProfile::where('verification_status', 'verified')->count(),
            'pending_verifications' => ResourcePersonProfile::where('verification_status', 'pending')->count(),
            'total_services' => ServiceProgram::count(),
            'active_services' => ServiceProgram::where('is_active', true)->count(),
            'total_bookings' => Booking::count(),
            'completed_bookings' => Booking::where('status', 'completed')->count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
            'total_reports' => Report::count(),
            'pending_reports' => Report::where('status', 'pending')->count(),
        ];

        // User growth - last 12 months
        $userGrowth = User::select([
            DB::raw('DATE_TRUNC(\'month\', created_at) as month'),
            DB::raw('COUNT(*) as count')
        ])
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Booking trends - last 12 months
        $bookingTrends = Booking::select([
            DB::raw('DATE_TRUNC(\'month\', created_at) as month'),
            DB::raw('COUNT(*) as count')
        ])
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Revenue trends - last 12 months
        $revenueTrends = Payment::select([
            DB::raw('DATE_TRUNC(\'month\', created_at) as month'),
            DB::raw('SUM(amount) as total')
        ])
            ->where('status', 'completed')
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Top service programs
        $topServices = ServiceProgram::withCount(['bookings' => function ($query) {
            $query->whereIn('status', ['completed', 'confirmed', 'pending']);
        }])
            ->orderBy('bookings_count', 'desc')
            ->limit(10)
            ->get();

        // Top resource persons
        $topResourcePersons = User::where('role', 'resource_person')
            ->withCount(['resourcePersonBookings' => function ($query) {
                $query->where('status', 'completed');
            }])
            ->orderBy('resource_person_bookings_count', 'desc')
            ->limit(10)
            ->get();

        // Booking status distribution
        $bookingStatusDistribution = Booking::select(['status', DB::raw('COUNT(*) as count')])
            ->groupBy('status')
            ->get();

        // Service delivery mode distribution
        $deliveryModeDistribution = ServiceProgram::select(['delivery_mode', DB::raw('COUNT(*) as count')])
            ->groupBy('delivery_mode')
            ->get();

        // Recent activity
        $recentBookings = Booking::with(['patient', 'resourcePerson', 'serviceProgram'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.analytics.index', [
            'vm' => [
                'title' => 'Analytics Dashboard',
                'stats' => $stats,
                'userGrowth' => $userGrowth,
                'bookingTrends' => $bookingTrends,
                'revenueTrends' => $revenueTrends,
                'topServices' => $topServices,
                'topResourcePersons' => $topResourcePersons,
                'bookingStatusDistribution' => $bookingStatusDistribution,
                'deliveryModeDistribution' => $deliveryModeDistribution,
                'recentBookings' => $recentBookings,
            ],
        ]);
    }
}
