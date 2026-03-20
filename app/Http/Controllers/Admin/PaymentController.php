<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('q');
        $status = $request->input('status');

        $payments = Payment::with('user', 'membershipPlan')
            ->when($search, function($q) use ($search) {
                return $q->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhere('transaction_id', 'like', "%{$search}%");
            })
            ->when($status, function($q) use ($status) {
                return $q->where('status', $status);
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        // Calculate summary stats
        $stats = [
            'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
            'completed_payments' => Payment::where('status', 'completed')->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'failed_payments' => Payment::where('status', 'failed')->count(),
        ];

        return view('admin.payments.index', compact('payments', 'search', 'status', 'stats'));
    }

    public function show(Payment $payment)
    {
        $payment->load('user', 'membershipPlan');
        return view('admin.payments.show', compact('payment'));
    }
}
