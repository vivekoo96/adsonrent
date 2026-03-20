<?php

namespace App\Http\Controllers;

use App\Models\MembershipPlan;
use App\Models\Payment;
use App\Models\User;
use App\Services\Payment\MockGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    protected $gateway;

    public function __construct()
    {
        // In production, we would inject this via Service Provider based on config
        $this->gateway = new MockGateway();
    }

    public function index()
    {
        $plans = MembershipPlan::where('is_active', true)
            ->where('price', '>', 0) // Hide free plan from upgrade list essentially
            ->orderBy('sort_order')
            ->get();
            
        return view('subscription.plans', compact('plans'));
    }

    public function checkout(MembershipPlan $plan)
    {
        // Prevent upgrading to free plan
        if ($plan->price <= 0) {
            return redirect()->route('dashboard')->with('error', 'You cannot checkout a free plan.');
        }

        return view('subscription.checkout', compact('plan'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:membership_plans,id',
            'gateway' => 'required|in:mock', // Add other gateways later
        ]);

        $plan = MembershipPlan::findOrFail($request->plan_id);
        $user = Auth::user();

        // 1. Create Pending Payment Record
        $transactionId = 'txn_' . time() . '_' . rand(1000, 9999);
        
        $payment = Payment::create([
            'user_id' => $user->id,
            'membership_plan_id' => $plan->id,
            'payment_type' => 'membership',
            'amount' => $plan->price,
            'currency' => 'USD',
            'gateway' => 'mock', // Hardcoded for now
            'transaction_id' => $transactionId,
            'status' => 'pending'
        ]);

        // 2. Initiate Payment (Simulated)
        $paymentData = [
            'amount' => $plan->price,
            'currency' => 'USD',
            'description' => "Subscription to {$plan->name}",
            'user_email' => $user->email,
        ];

        $result = $this->gateway->initiatePayment($paymentData);

        if ($result['success']) {
            // 3. Mark as Paid (Since it's mock, we do it immediately)
            // In real world, this would likely happen in a webhook or callback
            
            $payment->update([
                'status' => 'completed',
                'paid_at' => now(),
                'gateway_response' => $result
            ]);

            // 4. Update User Membership
            $this->updateUserMembership($user, $plan);

            return redirect()->route('dashboard')->with('success', "Upgrade successful! You are now a members of {$plan->name}.");
        }

        return back()->with('error', 'Payment initialization failed.');
    }

    protected function updateUserMembership(User $user, MembershipPlan $plan)
    {
        $expiryDate = null;
        
        if (!$plan->is_lifetime) {
            $expiryDate = Carbon::now()->addDays($plan->duration_days);
        }

        $user->update([
            'membership_type' => $plan->slug, // e.g., 'premium', 'lifetime'
            'membership_expires_at' => $expiryDate,
        ]);
    }
}
