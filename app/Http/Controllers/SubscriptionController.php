<?php

namespace App\Http\Controllers;

use App\Models\MembershipPlan;
use App\Models\Payment;
use App\Models\User;
use App\Services\Payment\RazorpayService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function index()
    {
        $plans = MembershipPlan::where('is_active', true)
            ->where('price', '>', 0)
            ->orderBy('sort_order')
            ->get();

        return view('subscription.plans', compact('plans'));
    }

    public function checkout(MembershipPlan $plan, RazorpayService $razorpay)
    {
        if ($plan->price <= 0) {
            return redirect()->route('dashboard')->with('error', 'You cannot checkout a free plan.');
        }

        $user    = Auth::user();
        $receipt = 'rcpt_' . $user->id . '_' . time();
        $result  = $razorpay->createOrder($plan->price, $receipt);

        if (!$result['success']) {
            return back()->with('error', 'Could not initiate payment. Please try again later.');
        }

        $razorpayOrder = $result['order'];
        $razorpayKeyId = $razorpay->getKeyId();

        return view('subscription.checkout', compact('plan', 'user', 'razorpayOrder', 'razorpayKeyId'));
    }

    public function process(Request $request, RazorpayService $razorpay)
    {
        $request->validate([
            'plan_id'             => 'required|exists:membership_plans,id',
            'razorpay_payment_id' => 'required|string',
            'razorpay_order_id'   => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        // Verify the payment signature
        if (!$razorpay->verifySignature(
            $request->razorpay_order_id,
            $request->razorpay_payment_id,
            $request->razorpay_signature
        )) {
            return redirect()->route('subscription.plans')
                ->with('error', 'Payment verification failed. If money was deducted, please contact support.');
        }

        $plan = MembershipPlan::findOrFail($request->plan_id);
        $user = Auth::user();

        Payment::create([
            'user_id'            => $user->id,
            'membership_plan_id' => $plan->id,
            'payment_type'       => 'membership',
            'amount'             => $plan->price,
            'currency'           => 'INR',
            'gateway'            => 'razorpay',
            'transaction_id'     => $request->razorpay_payment_id,
            'status'             => 'completed',
            'paid_at'            => now(),
            'gateway_response'   => [
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_order_id'   => $request->razorpay_order_id,
                'razorpay_signature'  => $request->razorpay_signature,
            ],
        ]);

        $this->updateUserMembership($user, $plan);

        return redirect()->route('dashboard')
            ->with('success', "Payment successful! You're now on the {$plan->name} plan.");
    }

    protected function updateUserMembership(User $user, MembershipPlan $plan): void
    {
        $expiryDate = $plan->is_lifetime
            ? null
            : Carbon::now()->addDays($plan->duration_days);

        $user->update([
            'membership_type'       => $plan->slug,
            'membership_expires_at' => $expiryDate,
        ]);
    }
}
