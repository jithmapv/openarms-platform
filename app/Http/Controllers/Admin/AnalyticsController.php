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
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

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
            'total_revenue' => Payment::where('status', 'succeeded')->sum('amount'),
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
            ->where('status', 'succeeded')
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Top service programs
        $topServices = ServiceProgram::query()
    ->withCount(['bookings' => function ($q) {
        $q->whereIn('status', ['completed', 'confirmed', 'pending']);
    }])
    ->orderByDesc('bookings_count')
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
]);

    }

    public function exportBookings(Request $request)
    {
        $format = $request->input('format', 'csv');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $status = $request->input('status');
        $sortBy = $request->input('sort_by', 'scheduled_at');
        $sortOrder = $request->input('sort_order', 'desc');

        $query = Booking::with(['patient', 'resourcePerson', 'serviceProgram', 'payment']);

        if ($startDate) {
            $query->where('scheduled_at', '>=', Carbon::parse($startDate));
        }
        if ($endDate) {
            $query->where('scheduled_at', '<=', Carbon::parse($endDate)->endOfDay());
        }
        if ($status) {
            $query->where('status', $status);
        }

        $bookings = $query->orderBy($sortBy, $sortOrder)->get();

        if ($format === 'csv') {
            return $this->exportBookingsCSV($bookings);
        } else {
            return $this->exportBookingsPDF($bookings, $startDate, $endDate);
        }
    }

    private function exportBookingsCSV($bookings)
    {
        $filename = 'bookings_export_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($bookings) {
            $file = fopen('php://output', 'w');

            // CSV Headers
            fputcsv($file, [
                'ID',
                'Patient Name',
                'Patient Email',
                'Professional Name',
                'Professional Email',
                'Service',
                'Scheduled At',
                'Status',
                'Payment Status',
                'Amount',
                'Currency',
                'Patient Notes',
                'Professional Notes',
                'Created At'
            ]);

            // CSV Data
            foreach ($bookings as $booking) {
                fputcsv($file, [
                    $booking->id,
                    $booking->patient->name,
                    $booking->patient->email,
                    $booking->resourcePerson->name,
                    $booking->resourcePerson->email,
                    $booking->serviceProgram->title,
                    $booking->scheduled_at->format('Y-m-d H:i'),
                    ucfirst($booking->status->value),
                    $booking->payment ? ucfirst($booking->payment->status) : 'N/A',
                    $booking->payment ? $booking->payment->amount : 'N/A',
                    $booking->payment ? $booking->payment->currency : 'N/A',
                    $booking->patient_notes ?? '',
                    $booking->resource_person_notes ?? '',
                    $booking->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportBookingsPDF($bookings, $startDate, $endDate)
    {
        $data = [
            'bookings' => $bookings,
            'startDate' => $startDate ? Carbon::parse($startDate)->format('M d, Y') : 'All time',
            'endDate' => $endDate ? Carbon::parse($endDate)->format('M d, Y') : 'Present',
            'exportDate' => now()->format('M d, Y H:i:s'),
            'totalBookings' => $bookings->count(),
        ];

        $pdf = Pdf::loadView('admin.exports.bookings-pdf', $data);
        $filename = 'bookings_export_' . now()->format('Y-m-d_His') . '.pdf';

        return $pdf->download($filename);
    }

    public function exportPayments(Request $request)
    {
        $format = $request->input('format', 'csv');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $status = $request->input('status');
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');

        $query = Payment::with(['booking.patient', 'booking.resourcePerson', 'booking.serviceProgram']);

        if ($startDate) {
            $query->where('created_at', '>=', Carbon::parse($startDate));
        }
        if ($endDate) {
            $query->where('created_at', '<=', Carbon::parse($endDate)->endOfDay());
        }
        if ($status) {
            $query->where('status', $status);
        }

        $payments = $query->orderBy($sortBy, $sortOrder)->get();

        if ($format === 'csv') {
            return $this->exportPaymentsCSV($payments);
        } else {
            return $this->exportPaymentsPDF($payments, $startDate, $endDate);
        }
    }

    private function exportPaymentsCSV($payments)
    {
        $filename = 'payments_export_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($payments) {
            $file = fopen('php://output', 'w');

            // CSV Headers
            fputcsv($file, [
                'Payment ID',
                'Booking ID',
                'Patient Name',
                'Professional Name',
                'Service',
                'Amount',
                'Currency',
                'Platform Commission',
                'Status',
                'Paid At',
                'Refunded At',
                'Refund Amount',
                'Stripe Payment Intent',
                'Created At'
            ]);

            // CSV Data
            foreach ($payments as $payment) {
                fputcsv($file, [
                    $payment->id,
                    $payment->booking_id,
                    $payment->booking->patient->name ?? 'N/A',
                    $payment->booking->resourcePerson->name ?? 'N/A',
                    $payment->booking->serviceProgram->title ?? 'N/A',
                    $payment->amount,
                    $payment->currency,
                    $payment->platform_commission,
                    ucfirst($payment->status),
                    $payment->paid_at ? $payment->paid_at->format('Y-m-d H:i:s') : 'N/A',
                    $payment->refunded_at ? $payment->refunded_at->format('Y-m-d H:i:s') : 'N/A',
                    $payment->refund_amount ?? 'N/A',
                    $payment->stripe_payment_intent_id,
                    $payment->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportPaymentsPDF($payments, $startDate, $endDate)
    {
        $totalAmount = $payments->where('status', 'succeeded')->sum('amount');
        $totalCommission = $payments->where('status', 'succeeded')->sum('platform_commission');
        $totalRefunded = $payments->whereNotNull('refunded_at')->sum('refund_amount');

        $data = [
            'payments' => $payments,
            'startDate' => $startDate ? Carbon::parse($startDate)->format('M d, Y') : 'All time',
            'endDate' => $endDate ? Carbon::parse($endDate)->format('M d, Y') : 'Present',
            'exportDate' => now()->format('M d, Y H:i:s'),
            'totalPayments' => $payments->count(),
            'totalAmount' => $totalAmount,
            'totalCommission' => $totalCommission,
            'totalRefunded' => $totalRefunded,
        ];

        $pdf = Pdf::loadView('admin.exports.payments-pdf', $data);
        $filename = 'payments_export_' . now()->format('Y-m-d_His') . '.pdf';

        return $pdf->download($filename);
    }

    public function exportAnalytics(Request $request)
    {
        $format = $request->input('format', 'csv');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Build the analytics data
        $dateFilter = function($query) use ($startDate, $endDate) {
            if ($startDate) {
                $query->where('created_at', '>=', Carbon::parse($startDate));
            }
            if ($endDate) {
                $query->where('created_at', '<=', Carbon::parse($endDate)->endOfDay());
            }
        };

        $stats = [
            'total_users' => User::where($dateFilter)->count(),
            'total_patients' => User::where('role', 'patient')->where($dateFilter)->count(),
            'total_resource_persons' => User::where('role', 'resource_person')->where($dateFilter)->count(),
            'total_bookings' => Booking::where($dateFilter)->count(),
            'completed_bookings' => Booking::where('status', 'completed')->where($dateFilter)->count(),
            'total_revenue' => Payment::where('status', 'succeeded')->where($dateFilter)->sum('amount'),
            'total_commission' => Payment::where('status', 'succeeded')->where($dateFilter)->sum('platform_commission'),
        ];

        if ($format === 'csv') {
            return $this->exportAnalyticsCSV($stats, $startDate, $endDate);
        } else {
            return $this->exportAnalyticsPDF($stats, $startDate, $endDate);
        }
    }

    private function exportAnalyticsCSV($stats, $startDate, $endDate)
    {
        $filename = 'analytics_summary_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($stats, $startDate, $endDate) {
            $file = fopen('php://output', 'w');

            // Header info
            fputcsv($file, ['Analytics Summary Report']);
            fputcsv($file, ['Date Range', ($startDate ? Carbon::parse($startDate)->format('Y-m-d') : 'All time') . ' to ' . ($endDate ? Carbon::parse($endDate)->format('Y-m-d') : 'Present')]);
            fputcsv($file, ['Generated', now()->format('Y-m-d H:i:s')]);
            fputcsv($file, []);

            // Stats
            fputcsv($file, ['Metric', 'Value']);
            fputcsv($file, ['Total Users', $stats['total_users']]);
            fputcsv($file, ['Total Patients', $stats['total_patients']]);
            fputcsv($file, ['Total Professionals', $stats['total_resource_persons']]);
            fputcsv($file, ['Total Bookings', $stats['total_bookings']]);
            fputcsv($file, ['Completed Bookings', $stats['completed_bookings']]);
            fputcsv($file, ['Total Revenue', number_format($stats['total_revenue'], 2)]);
            fputcsv($file, ['Platform Commission', number_format($stats['total_commission'], 2)]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportAnalyticsPDF($stats, $startDate, $endDate)
    {
        $data = [
            'stats' => $stats,
            'startDate' => $startDate ? Carbon::parse($startDate)->format('M d, Y') : 'All time',
            'endDate' => $endDate ? Carbon::parse($endDate)->format('M d, Y') : 'Present',
            'exportDate' => now()->format('M d, Y H:i:s'),
        ];

        $pdf = Pdf::loadView('admin.exports.analytics-pdf', $data);
        $filename = 'analytics_summary_' . now()->format('Y-m-d_His') . '.pdf';

        return $pdf->download($filename);
    }
}
