<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResourcePersonAnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()
            ->where('role', 'resource_person')
            ->with(['resourcePersonProfile']);

        // Search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Verification status filter
        if ($request->filled('verification_status')) {
            $query->whereHas('resourcePersonProfile', function ($q) use ($request) {
                $q->where('verification_status', $request->input('verification_status'));
            });
        }

        $resourcePersons = $query->paginate(20)->withQueryString();

        return view('admin.resource-persons.index', compact('resourcePersons'));
    }

    public function show(Request $request, User $resourcePerson)
    {
        if (!$resourcePerson->isResourcePerson()) {
            abort(404, 'Resource person not found');
        }

        $resourcePerson->load(['resourcePersonProfile.qualifications', 'resourcePersonProfile.services']);

        // Date range filters
        $startDate = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::now()->endOfMonth();

        // Get bookings with payments
        $bookingsQuery = Booking::where('resource_person_id', $resourcePerson->id)
            ->whereBetween('scheduled_at', [$startDate, $endDate])
            ->with(['payment', 'serviceProgram', 'patient']);

        // Status filter
        if ($request->filled('status')) {
            $bookingsQuery->where('status', $request->input('status'));
        }

        $bookings = $bookingsQuery->orderBy('scheduled_at', 'desc')->get();

        // Calculate daily bookings
        $dailyBookings = Booking::where('resource_person_id', $resourcePerson->id)
            ->whereBetween('scheduled_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(scheduled_at) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy(DB::raw('DATE(scheduled_at)'))
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        // Calculate revenue statistics
        $revenueStats = $this->calculateRevenueStats($resourcePerson->id, $startDate, $endDate);

        // Calculate bookings by status
        $bookingsByStatus = Booking::where('resource_person_id', $resourcePerson->id)
            ->whereBetween('scheduled_at', [$startDate, $endDate])
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        return view('admin.resource-persons.show', compact(
            'resourcePerson',
            'bookings',
            'dailyBookings',
            'revenueStats',
            'bookingsByStatus',
            'startDate',
            'endDate'
        ));
    }

    private function calculateRevenueStats($resourcePersonId, $startDate, $endDate)
    {
        $payments = Payment::whereHas('booking', function ($q) use ($resourcePersonId, $startDate, $endDate) {
            $q->where('resource_person_id', $resourcePersonId)
                ->whereBetween('scheduled_at', [$startDate, $endDate]);
        })->where('status', 'succeeded')->get();

        $totalRevenue = $payments->sum('amount');
        $platformCommission = $payments->sum('platform_commission');
        $resourcePersonEarnings = $totalRevenue - $platformCommission;

        // Calculate average commission percentage (weighted by payment amount)
        $averageCommissionPercentage = $totalRevenue > 0
            ? ($platformCommission / $totalRevenue) * 100
            : 0;

        // Daily revenue breakdown
        $dailyRevenue = Payment::whereHas('booking', function ($q) use ($resourcePersonId, $startDate, $endDate) {
            $q->where('resource_person_id', $resourcePersonId)
                ->whereBetween('scheduled_at', [$startDate, $endDate]);
        })
        ->where('payments.status', 'succeeded')
        ->join('bookings', 'payments.booking_id', '=', 'bookings.id')
        ->select(
            DB::raw('DATE(bookings.scheduled_at) as date'),
            DB::raw('SUM(payments.amount) as total_revenue'),
            DB::raw('SUM(payments.platform_commission) as total_commission'),
            DB::raw('SUM(payments.amount - payments.platform_commission) as earnings')
        )
        ->groupBy(DB::raw('DATE(bookings.scheduled_at)'))
        ->orderBy('date')
        ->get()
        ->keyBy('date');

        return [
            'total_revenue' => $totalRevenue,
            'platform_commission' => $platformCommission,
            'resource_person_earnings' => $resourcePersonEarnings,
            'total_bookings' => $payments->count(),
            'average_booking_value' => $payments->count() > 0 ? $totalRevenue / $payments->count() : 0,
            'commission_percentage' => round($averageCommissionPercentage, 2),
            'daily_revenue' => $dailyRevenue,
        ];
    }
}
