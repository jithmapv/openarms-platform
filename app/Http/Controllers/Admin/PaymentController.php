<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['booking.patient', 'booking.resourcePerson', 'booking.serviceProgram']);

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Filter by refunded
        if ($request->has('refunded') && $request->refunded === '1') {
            $query->whereNotNull('refunded_at');
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(20);

        // Calculate totals
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        $totalRefunded = Payment::whereNotNull('refunded_at')->sum('refund_amount');
        $pendingPayments = Payment::where('status', 'pending')->count();

        return view('admin.payments.index', compact('payments', 'totalRevenue', 'totalRefunded', 'pendingPayments'));
    }

    public function refunds(Request $request)
    {
        $refunds = Payment::whereNotNull('refunded_at')
            ->with(['booking.patient', 'booking.resourcePerson'])
            ->orderBy('refunded_at', 'desc')
            ->paginate(20);

        return view('admin.payments.refunds', compact('refunds'));
    }
}
