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
    .checkout-heading {
        font-size: 1.75rem;
        font-weight: 800;
        margin-bottom: 6px;
    }
    .checkout-sub {
        color: var(--gray);
        font-size: .9375rem;
        margin-bottom: 36px;
    }
    .checkout-grid {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 28px;
        align-items: start;
    }

    /* Card shared */
    .checkout-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-2xl);
        padding: 32px;
        box-shadow: var(--shadow-sm);
    }
    .checkout-card h3 {
        font-size: 1.05rem;
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--gray-200);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .checkout-card h3 i { color: var(--primary); }

    /* Payment method selector */
    .payment-methods { display: flex; flex-direction: column; gap: 10px; margin-bottom: 24px; }
    .payment-option {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px;
        border: 2px solid var(--gray-200);
        border-radius: var(--radius-lg);
        cursor: pointer;
        transition: border-color var(--transition), background var(--transition);
        position: relative;
    }
    .payment-option:hover { border-color: var(--primary); background: var(--primary-50); }
    .payment-option.selected { border-color: var(--primary); background: var(--primary-50); }
    .payment-option input[type="radio"] {
        width: 18px; height: 18px;
        accent-color: var(--primary);
        flex-shrink: 0;
        cursor: pointer;
    }
    .payment-icon {
        width: 40px; height: 40px;
        border-radius: var(--radius-md);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .payment-icon.card { background: #eff6ff; color: var(--primary); }
    .payment-icon.upi { background: #f0fdf4; color: #16a34a; }
    .payment-icon.netbanking { background: #fef3c7; color: #b45309; }
    .payment-method-label { flex: 1; }
    .payment-method-label strong { display: block; font-size: .9rem; font-weight: 600; color: var(--dark); margin-bottom: 2px; }
    .payment-method-label span { font-size: .8rem; color: var(--gray); }
    .payment-badges { display: flex; gap: 6px; }
    .pay-badge {
        background: var(--gray-100);
        border-radius: 4px;
        padding: 2px 8px;
        font-size: .7rem;
        font-weight: 600;
        color: var(--gray);
    }

    /* Card fields (shown when card is selected) */
    .card-fields { display: none; padding: 16px; background: var(--light); border-radius: var(--radius-lg); margin-bottom: 20px; }
    .card-fields.show { display: block; }
    .form-group { display: flex; flex-direction: column; gap: 5px; margin-bottom: 14px; }
    .form-group:last-child { margin-bottom: 0; }
    .form-group label { font-size: .8rem; font-weight: 600; color: var(--dark-600); }
    .form-group input {
        padding: 10px 12px;
        border: 1.5px solid var(--gray-300);
        border-radius: var(--radius-md);
        font-size: .9rem;
        font-family: var(--font);
        outline: none;
        transition: border-color var(--transition);
    }
    .form-group input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
    .card-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

    /* UPI fields */
    .upi-fields { display: none; padding: 16px; background: var(--light); border-radius: var(--radius-lg); margin-bottom: 20px; }
    .upi-fields.show { display: block; }

    /* Terms checkbox */
    .terms-check { display: flex; align-items: flex-start; gap: 10px; font-size: .825rem; color: var(--dark-600); margin-bottom: 20px; }
    .terms-check input { width: 16px; height: 16px; accent-color: var(--primary); flex-shrink: 0; margin-top: 1px; cursor: pointer; }
    .terms-check a { color: var(--primary); }

    /* Submit button */
    .btn-pay {
        width: 100%;
        padding: 14px;
        background: var(--gradient);
        color: #fff;
        border: none;
        border-radius: var(--radius-lg);
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        transition: opacity var(--transition), transform var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .btn-pay:hover { opacity: .92; transform: translateY(-1px); }

    /* Security note */
    .security-note {
        display: flex;
        align-items: center;
        gap: 8px;
        justify-content: center;
        margin-top: 14px;
        font-size: .8rem;
        color: var(--gray);
    }
    .security-note i { color: var(--success); }

    /* Order summary */
    .order-summary {}
    .summary-plan-badge {
        display: flex;
        align-items: center;
        gap: 12px;
        background: var(--light);
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        padding: 16px;
        margin-bottom: 20px;
    }
    .summary-plan-icon {
        width: 44px; height: 44px;
        border-radius: var(--radius-md);
        background: var(--gradient);
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem; flex-shrink: 0;
    }
    .summary-plan-name { font-weight: 700; font-size: .9375rem; color: var(--dark); }
    .summary-plan-desc { font-size: .8rem; color: var(--gray); }

    .summary-line {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        font-size: .875rem;
        border-bottom: 1px solid var(--gray-200);
    }
    .summary-line:last-of-type { border-bottom: none; }
    .summary-line span:first-child { color: var(--dark-600); }
    .summary-line span:last-child { font-weight: 600; color: var(--dark); }
    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 0 0;
        margin-top: 6px;
        border-top: 2px solid var(--dark);
    }
    .summary-total span:first-child { font-size: .9375rem; font-weight: 700; color: var(--dark); }
    .summary-total .total-price {
        font-size: 1.5rem;
        font-weight: 800;
        background: var(--gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .summary-note {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        border-radius: var(--radius-md);
        padding: 12px 14px;
        font-size: .8rem;
        color: #065f46;
        display: flex;
        gap: 8px;
        align-items: flex-start;
        margin-top: 16px;
    }

    /* User info */
    .user-info-strip {
        background: var(--light);
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        padding: 14px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
        font-size: .875rem;
    }
    .user-avatar-sm {
        width: 36px; height: 36px;
        border-radius: 50%;
        background: var(--gradient);
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: .85rem; font-weight: 700; flex-shrink: 0;
    }
    .user-info-text strong { display: block; color: var(--dark); font-weight: 600; }
    .user-info-text span { color: var(--gray); font-size: .8rem; }

    @media (max-width: 860px) {
        .checkout-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 480px) {
        .checkout-card { padding: 24px 20px; }
        .card-row { grid-template-columns: 1fr; }
    }
</style>
@endpush

<div class="checkout-page">
    <div class="checkout-inner">
        <div class="checkout-heading">Complete Your Order</div>
        <p class="checkout-sub">You're one step away from unlocking premium features on Adsonrent.</p>

        <div class="checkout-grid">
            {{-- Left: Payment form --}}
            <div>
                {{-- Logged-in user info --}}
                <div class="checkout-card" style="margin-bottom:20px;">
                    <h3><i class="fas fa-user"></i> Account</h3>
                    <div class="user-info-strip">
                        <div class="user-avatar-sm">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                        <div class="user-info-text">
                            <strong>{{ $user->name }}</strong>
                            <span>{{ $user->email }}</span>
                        </div>
                    </div>
                    <p style="font-size:.825rem; color:var(--gray);">Not you? <a href="{{ route('logout') }}" style="color:var(--primary);" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Sign out</a></p>
                    <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none;">@csrf</form>
                </div>

                {{-- Payment method --}}
                <div class="checkout-card">
                    <h3><i class="fas fa-credit-card"></i> Payment Method</h3>

                    <form method="POST" action="{{ route('payment.process') }}" id="checkoutForm">
                        @csrf
                        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                        <input type="hidden" name="gateway" id="gatewayInput" value="razorpay">

                        <div class="payment-methods">
                            {{-- Card --}}
                            <label class="payment-option selected" id="option-card">
                                <input type="radio" name="payment_method" value="card" checked onchange="switchPayment('card')">
                                <div class="payment-icon card"><i class="fas fa-credit-card"></i></div>
                                <div class="payment-method-label">
                                    <strong>Pay with Card</strong>
                                    <span>Credit card, Debit card</span>
                                </div>
                                <div class="payment-badges">
                                    <span class="pay-badge">VISA</span>
                                    <span class="pay-badge">MC</span>
                                    <span class="pay-badge">RuPay</span>
                                </div>
                            </label>

                            {{-- UPI --}}
                            <label class="payment-option" id="option-upi">
                                <input type="radio" name="payment_method" value="upi" onchange="switchPayment('upi')">
                                <div class="payment-icon upi"><i class="fas fa-mobile-screen-button"></i></div>
                                <div class="payment-method-label">
                                    <strong>Pay with UPI</strong>
                                    <span>Google Pay, PhonePe, Paytm, any UPI</span>
                                </div>
                                <div class="payment-badges">
                                    <span class="pay-badge">UPI</span>
                                </div>
                            </label>

                            {{-- Net Banking --}}
                            <label class="payment-option" id="option-netbanking">
                                <input type="radio" name="payment_method" value="netbanking" onchange="switchPayment('netbanking')">
                                <div class="payment-icon netbanking"><i class="fas fa-building-columns"></i></div>
                                <div class="payment-method-label">
                                    <strong>Net Banking</strong>
                                    <span>All major Indian banks supported</span>
                                </div>
                                <div class="payment-badges">
                                    <span class="pay-badge">SBI</span>
                                    <span class="pay-badge">HDFC</span>
                                    <span class="pay-badge">+20</span>
                                </div>
                            </label>
                        </div>

                        {{-- Card fields --}}
                        <div class="card-fields show" id="cardFields">
                            <div class="form-group">
                                <label>Card Number</label>
                                <input type="text" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19">
                            </div>
                            <div class="form-group">
                                <label>Name on Card</label>
                                <input type="text" name="card_name" placeholder="{{ $user->name }}">
                            </div>
                            <div class="card-row">
                                <div class="form-group">
                                    <label>Expiry Date</label>
                                    <input type="text" name="card_expiry" placeholder="MM / YY" maxlength="7">
                                </div>
                                <div class="form-group">
                                    <label>CVV</label>
                                    <input type="text" name="card_cvv" placeholder="&bull;&bull;&bull;" maxlength="4">
                                </div>
                            </div>
                        </div>

                        {{-- UPI fields --}}
                        <div class="upi-fields" id="upiFields">
                            <div class="form-group">
                                <label>UPI ID</label>
                                <input type="text" name="upi_id" placeholder="yourname@upi">
                            </div>
                        </div>

                        {{-- Terms --}}
                        <div class="terms-check">
                            <input type="checkbox" id="agree_terms" name="agree_terms" required>
                            <label for="agree_terms">I agree to Adsonrent's <a href="{{ route('terms') }}" target="_blank">Terms of Service</a> and <a href="{{ route('privacy') }}" target="_blank">Privacy Policy</a>. I understand this is a recurring subscription.</label>
                        </div>

                        <button type="submit" class="btn-pay">
                            <i class="fas fa-lock"></i>
                            Complete Payment &mdash; ₹{{ number_format($plan->price, 2) }}
                        </button>

                        <div class="security-note">
                            <i class="fas fa-shield-halved"></i>
                            Payments secured by SSL &amp; {{ $plan->price > 0 ? 'Razorpay' : 'Adsonrent' }}. Your data is safe.
                        </div>
                    </form>
                </div>
            </div>

            {{-- Right: Order summary --}}
            <div class="checkout-card order-summary">
                <h3><i class="fas fa-receipt"></i> Order Summary</h3>

                <div class="summary-plan-badge">
                    <div class="summary-plan-icon">
                        @if(str_contains(strtolower($plan->name), 'elite'))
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
                    <span>Plan</span>
                    <span>{{ $plan->name }}</span>
                </div>
                <div class="summary-line">
                    <span>Duration</span>
                    <span>{{ $plan->duration_days ?? 30 }} days</span>
                </div>
                <div class="summary-line">
                    <span>Subtotal</span>
                    <span>₹{{ number_format($plan->price, 2) }}</span>
                </div>
                <div class="summary-line">
                    <span>GST (18%)</span>
                    <span>Included</span>
                </div>

                <div class="summary-total">
                    <span>Total Due</span>
                    <span class="total-price">₹{{ number_format($plan->price, 2) }}</span>
                </div>

                <div class="summary-note">
                    <i class="fas fa-circle-info"></i>
                    <span>This subscription will auto-renew every {{ $plan->duration_days ?? 30 }} days. Cancel anytime from your dashboard.</span>
                </div>

                <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--gray-200);">
                    <p style="font-size:.8rem; color:var(--gray); margin-bottom:10px; font-weight:600;">WHAT YOU GET:</p>
                    @if($plan->features && is_array($plan->features))
                        @foreach(array_slice($plan->features, 0, 5) as $feature)
                            <div style="display:flex; align-items:center; gap:8px; font-size:.825rem; color:var(--dark-600); margin-bottom:7px;">
                                <i class="fas fa-check" style="color:var(--success); font-size:.75rem;"></i>
                                {{ $feature }}
                            </div>
                        @endforeach
                    @else
                        <div style="display:flex; align-items:center; gap:8px; font-size:.825rem; color:var(--dark-600); margin-bottom:7px;"><i class="fas fa-check" style="color:var(--success); font-size:.75rem;"></i> Priority listing approval</div>
                        <div style="display:flex; align-items:center; gap:8px; font-size:.825rem; color:var(--dark-600); margin-bottom:7px;"><i class="fas fa-check" style="color:var(--success); font-size:.75rem;"></i> Featured in search results</div>
                        <div style="display:flex; align-items:center; gap:8px; font-size:.825rem; color:var(--dark-600); margin-bottom:7px;"><i class="fas fa-check" style="color:var(--success); font-size:.75rem;"></i> SEO boost badge</div>
                        <div style="display:flex; align-items:center; gap:8px; font-size:.825rem; color:var(--dark-600); margin-bottom:7px;"><i class="fas fa-check" style="color:var(--success); font-size:.75rem;"></i> Analytics dashboard</div>
                    @endif
                </div>

                <a href="{{ route('subscription.plans') }}" style="display:flex; align-items:center; gap:6px; color:var(--gray); font-size:.825rem; margin-top:16px;">
                    <i class="fas fa-arrow-left"></i> Change plan
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function switchPayment(type) {
        // Update option styles
        ['card', 'upi', 'netbanking'].forEach(function(t) {
            var opt = document.getElementById('option-' + t);
            if (opt) opt.classList.remove('selected');
        });
        var selected = document.getElementById('option-' + type);
        if (selected) selected.classList.add('selected');

        // Show/hide fields
        var cardFields = document.getElementById('cardFields');
        var upiFields = document.getElementById('upiFields');
        if (cardFields) cardFields.classList.toggle('show', type === 'card');
        if (upiFields) upiFields.classList.toggle('show', type === 'upi');

        // Update gateway
        var gwInput = document.getElementById('gatewayInput');
        if (gwInput) {
            gwInput.value = type === 'card' ? 'stripe' : type === 'upi' ? 'razorpay' : 'razorpay';
        }
    }
</script>
@endpush

</x-layouts.app>
