<x-layouts.app title="Checkout - Adsonrent">

@push('styles')
<style>
    .checkout-page {
        background: var(--light);
        min-height: calc(100vh - var(--header-h) - 300px);
        padding: 48px 24px 80px;
    }
    .checkout-inner {
        max-width: 960px;
        margin: 0 auto;
    }
    .checkout-heading { font-size: 1.75rem; font-weight: 800; margin-bottom: 6px; }
    .checkout-sub { color: var(--gray); font-size: .9375rem; margin-bottom: 36px; }
    .checkout-grid {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 28px;
        align-items: start;
    }
    .checkout-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-2xl);
        padding: 32px;
        box-shadow: var(--shadow-sm);
    }
    .checkout-card h3 {
        font-size: 1.05rem; font-weight: 700;
        margin-bottom: 20px; padding-bottom: 14px;
        border-bottom: 1px solid var(--gray-200);
        display: flex; align-items: center; gap: 10px;
    }
    .checkout-card h3 i { color: var(--primary); }

    /* User strip */
    .user-info-strip {
        background: var(--light); border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg); padding: 14px 16px;
        display: flex; align-items: center; gap: 12px;
        margin-bottom: 24px; font-size: .875rem;
    }
    .user-avatar-sm {
        width: 36px; height: 36px; border-radius: 50%;
        background: var(--gradient); color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: .85rem; font-weight: 700; flex-shrink: 0;
    }
    .user-info-text strong { display: block; color: var(--dark); font-weight: 600; }
    .user-info-text span { color: var(--gray); font-size: .8rem; }

    /* Razorpay supported methods */
    .methods-strip {
        display: flex; flex-wrap: wrap; gap: 8px;
        margin-bottom: 28px;
    }
    .method-chip {
        display: flex; align-items: center; gap: 6px;
        padding: 7px 14px; border-radius: 999px;
        background: var(--light); border: 1px solid var(--gray-200);
        font-size: .8rem; font-weight: 600; color: var(--dark-600);
    }
    .method-chip i { color: var(--primary); font-size: .85rem; }

    /* Pay button */
    .btn-pay {
        width: 100%; padding: 15px;
        background: var(--gradient); color: #fff;
        border: none; border-radius: var(--radius-lg);
        font-size: 1rem; font-weight: 700; cursor: pointer;
        transition: opacity var(--transition), transform var(--transition);
        display: flex; align-items: center; justify-content: center; gap: 8px;
    }
    .btn-pay:hover { opacity: .92; transform: translateY(-1px); }
    .btn-pay:disabled { opacity: .6; cursor: not-allowed; transform: none; }

    /* Terms */
    .terms-check {
        display: flex; align-items: flex-start; gap: 10px;
        font-size: .825rem; color: var(--dark-600); margin-bottom: 20px;
    }
    .terms-check input { width: 16px; height: 16px; accent-color: var(--primary); flex-shrink: 0; margin-top: 1px; }
    .terms-check a { color: var(--primary); }

    /* Security note */
    .security-note {
        display: flex; align-items: center; gap: 8px;
        justify-content: center; margin-top: 14px;
        font-size: .8rem; color: var(--gray);
    }
    .security-note i { color: var(--success); }

    /* Order summary */
    .summary-plan-badge {
        display: flex; align-items: center; gap: 12px;
        background: var(--light); border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg); padding: 16px; margin-bottom: 20px;
    }
    .summary-plan-icon {
        width: 44px; height: 44px; border-radius: var(--radius-md);
        background: var(--gradient); color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem; flex-shrink: 0;
    }
    .summary-plan-name { font-weight: 700; font-size: .9375rem; color: var(--dark); }
    .summary-plan-desc { font-size: .8rem; color: var(--gray); }
    .summary-line {
        display: flex; justify-content: space-between; align-items: center;
        padding: 10px 0; font-size: .875rem; border-bottom: 1px solid var(--gray-200);
    }
    .summary-line:last-of-type { border-bottom: none; }
    .summary-line span:first-child { color: var(--dark-600); }
    .summary-line span:last-child { font-weight: 600; color: var(--dark); }
    .summary-total {
        display: flex; justify-content: space-between; align-items: center;
        padding: 16px 0 0; margin-top: 6px; border-top: 2px solid var(--dark);
    }
    .summary-total span:first-child { font-size: .9375rem; font-weight: 700; color: var(--dark); }
    .total-price {
        font-size: 1.5rem; font-weight: 800;
        background: var(--gradient); -webkit-background-clip: text;
        -webkit-text-fill-color: transparent; background-clip: text;
    }
    .summary-note {
        background: #ecfdf5; border: 1px solid #a7f3d0;
        border-radius: var(--radius-md); padding: 12px 14px;
        font-size: .8rem; color: #065f46;
        display: flex; gap: 8px; align-items: flex-start; margin-top: 16px;
    }

    /* Razorpay badge */
    .rzp-badge {
        display: flex; align-items: center; justify-content: center; gap: 6px;
        margin-top: 18px; padding: 10px;
        background: var(--light); border: 1px solid var(--gray-200);
        border-radius: var(--radius-md); font-size: .78rem; color: var(--gray);
    }
    .rzp-badge img { height: 18px; }

    @media (max-width: 860px) { .checkout-grid { grid-template-columns: 1fr; } }
    @media (max-width: 480px) { .checkout-card { padding: 24px 20px; } }
</style>
@endpush

<div class="checkout-page">
    <div class="checkout-inner">
        <div class="checkout-heading">Complete Your Order</div>
        <p class="checkout-sub">You're one step away from unlocking premium features on Adsonrent.</p>

        @if(session('error'))
            <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:.875rem 1.25rem;margin-bottom:1.5rem;color:#991b1b;font-size:.875rem;display:flex;align-items:center;gap:.625rem;">
                <i class="fas fa-circle-exclamation"></i> {{ session('error') }}
            </div>
        @endif

        <div class="checkout-grid">
            {{-- Left: Payment --}}
            <div>
                {{-- Account --}}
                <div class="checkout-card" style="margin-bottom:20px;">
                    <h3><i class="fas fa-user"></i> Account</h3>
                    <div class="user-info-strip">
                        <div class="user-avatar-sm">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                        <div class="user-info-text">
                            <strong>{{ $user->name }}</strong>
                            <span>{{ $user->email }}</span>
                        </div>
                    </div>
                    <p style="font-size:.825rem; color:var(--gray);">
                        Not you? <a href="{{ route('logout') }}" style="color:var(--primary);" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Sign out</a>
                    </p>
                    <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none;">@csrf</form>
                </div>

                {{-- Payment --}}
                <div class="checkout-card">
                    <h3><i class="fas fa-credit-card"></i> Payment via Razorpay</h3>

                    <p style="font-size:.875rem;color:var(--dark-600);margin-bottom:18px;">
                        Click the button below to open the secure Razorpay payment window. You can pay via:
                    </p>

                    <div class="methods-strip">
                        <div class="method-chip"><i class="fas fa-credit-card"></i> Credit / Debit Card</div>
                        <div class="method-chip"><i class="fas fa-mobile-screen-button"></i> UPI</div>
                        <div class="method-chip"><i class="fas fa-building-columns"></i> Net Banking</div>
                        <div class="method-chip"><i class="fas fa-wallet"></i> Wallets</div>
                    </div>

                    <div class="terms-check">
                        <input type="checkbox" id="agree_terms" required>
                        <label for="agree_terms">
                            I agree to Adsonrent's <a href="{{ route('terms') }}" target="_blank">Terms of Service</a>
                            and <a href="{{ route('privacy') }}" target="_blank">Privacy Policy</a>.
                        </label>
                    </div>

                    <button type="button" id="rzp-button" class="btn-pay">
                        <i class="fas fa-lock"></i>
                        Pay ₹{{ number_format($plan->price, 2) }} Securely
                    </button>

                    <div class="security-note">
                        <i class="fas fa-shield-halved"></i>
                        256-bit SSL &amp; Razorpay PCI-DSS secured. Your data is safe.
                    </div>

                    <div class="rzp-badge">
                        Powered by <strong style="color:#2563eb;">Razorpay</strong>
                    </div>
                </div>

                {{-- Hidden form submitted after successful payment --}}
                <form id="rzp-form" method="POST" action="{{ route('payment.process') }}" style="display:none;">
                    @csrf
                    <input type="hidden" name="plan_id"             value="{{ $plan->id }}">
                    <input type="hidden" name="razorpay_payment_id" id="rzp_payment_id">
                    <input type="hidden" name="razorpay_order_id"   id="rzp_order_id">
                    <input type="hidden" name="razorpay_signature"  id="rzp_signature">
                </form>
            </div>

            {{-- Right: Order summary --}}
            <div class="checkout-card order-summary">
                <h3><i class="fas fa-receipt"></i> Order Summary</h3>

                <div class="summary-plan-badge">
                    <div class="summary-plan-icon">
                        @if(str_contains(strtolower($plan->name), 'elite') || str_contains(strtolower($plan->name), 'lifetime'))
                            <i class="fas fa-crown"></i>
                        @elseif(str_contains(strtolower($plan->name), 'pro'))
                            <i class="fas fa-rocket"></i>
                        @else
                            <i class="fas fa-seedling"></i>
                        @endif
                    </div>
                    <div>
                        <div class="summary-plan-name">{{ $plan->name }} Plan</div>
                        <div class="summary-plan-desc">Adsonrent Business Directory</div>
                    </div>
                </div>

                <div class="summary-line">
                    <span>Plan</span><span>{{ $plan->name }}</span>
                </div>
                <div class="summary-line">
                    <span>Duration</span>
                    <span>{{ $plan->is_lifetime ? 'Lifetime' : ($plan->duration_days . ' days') }}</span>
                </div>
                <div class="summary-line">
                    <span>Subtotal</span><span>₹{{ number_format($plan->price, 2) }}</span>
                </div>
                <div class="summary-line">
                    <span>GST (18%)</span><span>Included</span>
                </div>

                <div class="summary-total">
                    <span>Total Due</span>
                    <span class="total-price">₹{{ number_format($plan->price, 2) }}</span>
                </div>

                <div class="summary-note">
                    <i class="fas fa-circle-info"></i>
                    <span>
                        @if($plan->is_lifetime)
                            One-time payment. No renewal charges.
                        @else
                            Subscription renews every {{ $plan->duration_days }} days. Cancel anytime.
                        @endif
                    </span>
                </div>

                <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--gray-200);">
                    <p style="font-size:.8rem;color:var(--gray);margin-bottom:10px;font-weight:600;">WHAT YOU GET:</p>
                    @if($plan->features && is_array($plan->features))
                        @foreach(array_slice($plan->features, 0, 5) as $feature)
                            <div style="display:flex;align-items:center;gap:8px;font-size:.825rem;color:var(--dark-600);margin-bottom:7px;">
                                <i class="fas fa-check" style="color:var(--success);font-size:.75rem;"></i> {{ $feature }}
                            </div>
                        @endforeach
                    @endif
                </div>

                <a href="{{ route('subscription.plans') }}" style="display:flex;align-items:center;gap:6px;color:var(--gray);font-size:.825rem;margin-top:16px;">
                    <i class="fas fa-arrow-left"></i> Change plan
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    var rzpOptions = {
        key:         "{{ $razorpayKeyId }}",
        amount:      {{ (int) round($plan->price * 100) }},
        currency:    "INR",
        name:        "Adsonrent",
        description: "{{ $plan->name }} Plan",
        image:       "",
        order_id:    "{{ $razorpayOrder['id'] }}",
        prefill: {
            name:    "{{ addslashes($user->name) }}",
            email:   "{{ $user->email }}",
            contact: "{{ $user->phone ?? '' }}"
        },
        notes: {
            plan_id: "{{ $plan->id }}"
        },
        theme: {
            color: "#2563eb"
        },
        handler: function(response) {
            document.getElementById('rzp_payment_id').value = response.razorpay_payment_id;
            document.getElementById('rzp_order_id').value   = response.razorpay_order_id;
            document.getElementById('rzp_signature').value  = response.razorpay_signature;
            document.getElementById('rzp-form').submit();
        },
        modal: {
            ondismiss: function() {
                document.getElementById('rzp-button').disabled = false;
                document.getElementById('rzp-button').innerHTML =
                    '<i class="fas fa-lock"></i> Pay ₹{{ number_format($plan->price, 2) }} Securely';
            }
        }
    };

    var rzp = new Razorpay(rzpOptions);

    document.getElementById('rzp-button').addEventListener('click', function(e) {
        e.preventDefault();
        if (!document.getElementById('agree_terms').checked) {
            alert('Please agree to the Terms of Service before proceeding.');
            return;
        }
        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Opening payment...';
        rzp.open();
    });
</script>
@endpush

</x-layouts.app>
