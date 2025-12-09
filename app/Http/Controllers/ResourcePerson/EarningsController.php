<?php

namespace App\Http\Controllers\ResourcePerson;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\PlatformSetting;
use Illuminate\Support\Facades\Auth;

class EarningsController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get all completed bookings with payments
        $completedBookings = Booking::where('resource_person_id', $user->id)
            ->where('status', 'completed')
            ->whereHas('payment', function ($query) {
                $query->where('status', 'completed');
            })
            ->with('payment', 'serviceProgram', 'patient')
            ->orderBy('scheduled_at', 'desc')
            ->get();

        $commissionRate = PlatformSetting::get('commission_rate', 0.15);

        // Calculate earnings
        $totalEarnings = 0;
        $platformFees = 0;
        $netEarnings = 0;

        foreach ($completedBookings as $booking) {
            $amount = $booking->payment->amount;
            $fee = $amount * $commissionRate;
            $net = $amount - $fee;

            $totalEarnings += $amount;
            $platformFees += $fee;
            $netEarnings += $net;
        }

        return view('resource-person.earnings.index', compact(
            'completedBookings',
            'commissionRate',
            'totalEarnings',
            'platformFees',
            'netEarnings'
        ));
    }

    public function payouts()
    {
        // For now, just show a placeholder
        // In production, this would integrate with Stripe Connect or similar
        return view('resource-person.earnings.payouts');
    }
}
