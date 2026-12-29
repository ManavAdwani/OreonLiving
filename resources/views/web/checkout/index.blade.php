@extends('layouts.app')

@section('title', 'Secure Checkout | ORÉON LIVING')

@section('content')
<div class="container section-tight">
    <!-- Breadcrumb -->
    <nav class="breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="breadcrumb-separator">/</span>
        <a href="{{ route('cart.index') }}">Cart</a>
        <span class="breadcrumb-separator">/</span>
        <span>Checkout</span>
    </nav>

    <h1 style="font-size: clamp(2rem, 3.5vw, 2.75rem); margin-bottom: 0.5rem;">Confirm Your Order</h1>
    <p class="text-muted" style="margin-bottom: 2.25rem; font-size: 0.9375rem;">Review and verify your contact details, delivery address, and UPI payment option before completing payment.</p>

    @if($errors->any())
        <div class="alert alert-danger" style="flex-direction: column; align-items: flex-start; gap: 0.35rem;">
            <strong>Please review the following details:</strong>
            <ul style="margin-left: 1.25rem; font-size: 0.85rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm" novalidate>
        @csrf
        <input type="hidden" name="payment_method" value="upi">
        <input type="hidden" name="claim_upi_reward" id="claimRewardHidden" value="0">

        <div class="checkout-layout">
            <!-- Left Column: Step 1 (Confirm Details) & Step 2 (UPI Payment) -->
            <div>
                <div id="checkoutDetailsSection">
                    <!-- 1. Contact Information & OTP Verification -->
                    <div class="checkout-step-box" style="background-color: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: 2rem; margin-bottom: 2rem;">
                        <div class="flex justify-between items-center" style="margin-bottom: 1.5rem; flex-wrap: wrap; gap: 0.5rem;">
                            <h3 style="font-size: 1.25rem;">1. Contact Details &amp; Verification</h3>
                            <span style="font-size: 0.75rem; color: var(--color-text-muted);">Signed in as <strong>{{ $user->email }}</strong></span>
                        </div>

                        <div class="checkout-grid-2">
                            <div class="form-group" style="grid-column: 1 / -1;">
                                <label class="form-label" for="checkoutName">Full Name *</label>
                                <input type="text" id="checkoutName" name="name" required minlength="2" value="{{ old('name', $user?->name) }}" class="form-control" placeholder="e.g. Ananya Deshmukh">
                                <span class="form-error" id="errName" style="display:none;"></span>
                            </div>

                            <!-- Email + OTP -->
                            <div class="form-group" style="grid-column: 1 / -1;">
                                <label class="form-label" for="checkoutEmail">Email Address *</label>
                                <div class="otp-field-row">
                                    <input type="email" id="checkoutEmail" name="email" required value="{{ old('email', $user?->email) }}" class="form-control" placeholder="e.g. ananya@example.com" style="flex: 1;">
                                    <button type="button" class="btn btn-secondary btn-sm" id="sendEmailOtpBtn" onclick="sendOtp('email')">Send Email OTP</button>
                                </div>
                                <span class="form-error" id="errEmail" style="display:none;"></span>

                                <div id="emailOtpWrap" class="otp-verify-box" style="display: none;">
                                    <input type="text" id="emailOtpInput" maxlength="6" inputmode="numeric" placeholder="Enter 6-digit email OTP" class="form-control" style="max-width: 220px; padding: 0.5rem 0.75rem; font-size: 0.875rem; letter-spacing: 0.15em;">
                                    <button type="button" class="btn btn-dark btn-sm" onclick="verifyOtp('email')">Verify Email</button>
                                </div>
                                <div id="emailOtpMsg" style="font-size: 0.78rem; margin-top: 0.35rem; display: none;"></div>
                                <div id="emailVerifiedBadge" class="verified-pill" style="{{ $emailVerified ? 'display:inline-flex;' : 'display:none;' }}">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span>Email verified</span>
                                </div>
                            </div>

                            <!-- Phone (Strict 10 digits) + OTP -->
                            <div class="form-group" style="grid-column: 1 / -1; margin-bottom: 0;">
                                <label class="form-label" for="checkoutPhone">Mobile Number (10 Digits, for WhatsApp Confirmation) *</label>
                                <div class="otp-field-row">
                                    <div style="display: flex; align-items: center; flex: 1;">
                                        <span style="padding: 0.85rem 0.9rem; background: var(--color-surface-subtle); border: 1px solid var(--color-border); border-right: none; border-radius: var(--radius-sm) 0 0 var(--radius-sm); font-size: 0.9rem; font-weight: 600; color: var(--color-text-muted);">+91</span>
                                        <input type="tel" id="checkoutPhone" name="phone" required maxlength="10" minlength="10" inputmode="numeric" pattern="[6-9][0-9]{9}" value="{{ old('phone', $defaultPhone) }}" class="form-control" placeholder="10-digit mobile number" style="border-radius: 0 var(--radius-sm) var(--radius-sm) 0;">
                                    </div>
                                    <button type="button" class="btn btn-secondary btn-sm" id="sendPhoneOtpBtn" onclick="sendOtp('phone')">Send SMS OTP</button>
                                </div>
                                <span style="font-size: 0.75rem; color: var(--color-text-muted);">Enter exactly 10 digits (e.g. 9820012345). Numbers longer than 10 digits are blocked.</span>
                                <span class="form-error" id="errPhone" style="display:none;"></span>

                                <div id="phoneOtpWrap" class="otp-verify-box" style="display: none;">
                                    <input type="text" id="phoneOtpInput" maxlength="6" inputmode="numeric" placeholder="Enter 6-digit SMS OTP" class="form-control" style="max-width: 220px; padding: 0.5rem 0.75rem; font-size: 0.875rem; letter-spacing: 0.15em;">
                                    <button type="button" class="btn btn-dark btn-sm" onclick="verifyOtp('phone')">Verify Mobile</button>
                                </div>
                                <div id="phoneOtpMsg" style="font-size: 0.78rem; margin-top: 0.35rem; display: none;"></div>
                                <div id="phoneVerifiedBadge" class="verified-pill" style="{{ $phoneVerified ? 'display:inline-flex;' : 'display:none;' }}">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span>Mobile verified</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Delivery Address -->
                    <div class="checkout-step-box" style="background-color: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: 2rem; margin-bottom: 2rem;">
                        <h3 style="font-size: 1.25rem; margin-bottom: 1.5rem;">2. Shipping Address</h3>

                        @if($savedAddresses->isNotEmpty())
                            <div style="margin-bottom: 1.5rem; background: var(--color-surface-subtle); padding: 1rem; border-radius: var(--radius-sm); border: 1px solid var(--color-border);">
                                <label style="display: block; font-size: 0.8125rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-muted); margin-bottom: 0.5rem;">
                                    Select from Saved Addresses:
                                </label>
                                <select id="savedAddressSelect" class="form-control" onchange="populateAddress(this)" style="font-size: 0.875rem;">
                                    <option value="">-- Choose saved address or type new --</option>
                                    @foreach($savedAddresses as $addr)
                                        <option value="{{ json_encode($addr) }}">
                                            {{ $addr->name }} &bull; {{ $addr->address_line_1 }}, {{ $addr->city }} ({{ $addr->postal_code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="checkout-grid-2">
                            <div class="form-group" style="grid-column: 1 / -1;">
                                <label class="form-label" for="address_line_1">Address Line 1 (Flat, House no., Building, Street) *</label>
                                <input type="text" name="address_line_1" id="address_line_1" required minlength="8" value="{{ old('address_line_1', $defaultAddress?->address_line_1) }}" class="form-control" placeholder="e.g. Flat 402, Lotus Grandeur, 14th Cross">
                                <span class="form-error" id="errAddress1" style="display:none;"></span>
                            </div>

                            <div class="form-group" style="grid-column: 1 / -1;">
                                <label class="form-label" for="address_line_2">Address Line 2 (Area, Sector, Landmark)</label>
                                <input type="text" name="address_line_2" id="address_line_2" value="{{ old('address_line_2', $defaultAddress?->address_line_2) }}" class="form-control" placeholder="e.g. Indiranagar, Near Defence Colony Play Ground">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="city">City *</label>
                                <input type="text" name="city" id="city" required minlength="2" value="{{ old('city', $defaultAddress?->city) }}" class="form-control" placeholder="e.g. Bengaluru">
                                <span class="form-error" id="errCity" style="display:none;"></span>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="state">State *</label>
                                <select name="state" id="state" required class="form-control">
                                    <option value="">Select State</option>
                                    @foreach(['Andhra Pradesh','Assam','Bihar','Chhattisgarh','Delhi','Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Odisha','Punjab','Rajasthan','Tamil Nadu','Telangana','Uttarakhand','Uttar Pradesh','West Bengal'] as $st)
                                        <option value="{{ $st }}" {{ old('state', $defaultAddress?->state) === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <span class="form-error" id="errState" style="display:none;"></span>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="postal_code">PIN Code (6 Digits) *</label>
                                <input type="text" name="postal_code" id="postal_code" required maxlength="6" minlength="6" inputmode="numeric" pattern="[1-9][0-9]{5}" value="{{ old('postal_code', $defaultAddress?->postal_code) }}" class="form-control" placeholder="e.g. 560001">
                                <span class="form-error" id="errPin" style="display:none;"></span>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Country</label>
                                <input type="text" name="country" value="India" readonly class="form-control" style="background-color: var(--color-surface-subtle);">
                            </div>
                        </div>

                        <div style="margin-top: 0.75rem;">
                            <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; cursor: pointer;">
                                <input type="checkbox" name="save_address" value="1" checked style="accent-color: var(--color-clay);">
                                <span>Save this address to my profile for future orders</span>
                            </label>
                        </div>
                    </div>

                    <!-- 3. Payment Method (UPI Only) -->
                    <div class="checkout-step-box" style="background-color: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: 2rem;">
                        <h3 style="font-size: 1.25rem; margin-bottom: 1.25rem;">3. Payment Method</h3>

                        <!-- UPI Offer Highlight Banner -->
                        <div style="background: linear-gradient(135deg, #F7F2EC 0%, #EFE6DA 100%); border: 1px solid var(--color-clay); border-radius: var(--radius-sm); padding: 0.9rem 1.15rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.75rem;">
                            <span class="badge badge-dark">UPI Offer</span>
                            <strong style="font-size: 0.9375rem; color: var(--color-text);">Pay via UPI and get an extra 5% off on your next order!</strong>
                        </div>

                        <!-- UPI Only Option -->
                        <div style="display: flex; align-items: flex-start; gap: 1rem; border: 1.5px solid var(--color-clay); background: var(--color-clay-light); padding: 1.25rem; border-radius: var(--radius-sm);">
                            <input type="radio" checked disabled style="margin-top: 4px; accent-color: var(--color-clay);">
                            <div style="flex: 1;">
                                <div class="flex justify-between items-center" style="margin-bottom: 0.25rem; flex-wrap: wrap; gap: 0.5rem;">
                                    <strong style="font-size: 1rem; color: var(--color-text);">Instant UPI Payment</strong>
                                    <span class="badge badge-clay">Only Available Option &bull; 0% Fee</span>
                                </div>
                                <p style="font-size: 0.8125rem; color: var(--color-text-muted);">
                                    Pay securely using Google Pay, PhonePe, Paytm, BHIM, or any UPI app. Your order is placed only after payment is completed.
                                </p>
                            </div>
                        </div>

                        <!-- Eligible One-Time 5% UPI Reward Claim Box -->
                        @if($eligibleUpiReward)
                            <div id="upiRewardBox" style="margin-top: 1.25rem; background: var(--color-success-bg); border: 1.5px solid var(--color-success); border-radius: var(--radius-sm); padding: 1.1rem 1.25rem;">
                                <label style="display: flex; align-items: flex-start; gap: 0.75rem; cursor: pointer;">
                                    <input type="checkbox" id="claimUpiRewardCheckbox" onchange="recalculateTotals()" style="margin-top: 3px; width: 18px; height: 18px; accent-color: var(--color-success);">
                                    <div>
                                        <strong style="color: var(--color-success); font-size: 0.95rem; display: block;">Claim Your Extra 5% UPI Reward Discount!</strong>
                                        <span style="font-size: 0.8125rem; color: #2D5A45; display: block; margin-top: 0.2rem;">
                                            You unlocked this one-time reward from your previous UPI payment. Tick this box to apply 5% off now. Once redeemed, it cannot be used again.
                                        </span>
                                    </div>
                                </label>
                            </div>
                        @endif

                        <!-- Delivery Instructions -->
                        <div class="form-group" style="margin-top: 1.5rem; margin-bottom: 0;">
                            <label class="form-label">Delivery Notes / Special Artisan Requests (Optional)</label>
                            <textarea name="notes" rows="2" placeholder="e.g. Please leave package with security guard or call before delivery" class="form-control">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Step 2: UPI Payment Panel (Shown ONLY after confirming details & OTP verification) -->
                <div id="upiPaymentSection" style="display: none; background-color: var(--color-surface); border: 2px solid var(--color-clay); border-radius: var(--radius-sm); padding: 2rem; margin-top: 1.5rem;">
                    <div class="flex justify-between items-center" style="margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.5rem;">
                        <div>
                            <span class="badge badge-clay" style="margin-bottom: 0.35rem;">Final Step</span>
                            <h3 style="font-size: 1.35rem;">Complete Your UPI Payment</h3>
                        </div>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="editDetails()">Edit Details</button>
                    </div>

                    <p style="font-size: 0.875rem; color: var(--color-text-muted); margin-bottom: 1.5rem;">
                        Scan the QR code below or pay directly to the UPI ID using GPay, PhonePe, Paytm, or BHIM. Your order will be placed once you confirm your payment reference.
                    </p>

                    <div style="text-align: center; background: var(--color-surface-subtle); border: 1px dashed var(--color-clay); border-radius: var(--radius-sm); padding: 1.75rem; margin-bottom: 1.5rem;">
                        <p style="font-size: 0.875rem; color: var(--color-text-muted); margin-bottom: 0.25rem;">Amount to Pay</p>
                        <div id="payAmountDisplay" style="font-size: 2rem; font-weight: 700; color: var(--color-text); margin-bottom: 1rem;">₹{{ number_format($total, 2) }}</div>

                        <div style="width: 190px; height: 190px; margin: 0 auto 1.25rem; background: #FFFFFF; padding: 10px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); box-shadow: var(--shadow-subtle);">
                            <img id="payQrImg" src="" alt="UPI QR Code" style="width: 100%; height: 100%;">
                        </div>

                        <div style="max-width: 340px; margin: 0 auto 1rem; background: #FFFFFF; border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: 0.65rem 1rem; display: flex; justify-content: space-between; align-items: center;">
                            <span id="payVpaText" style="font-family: monospace; font-size: 0.9375rem; font-weight: 600;">oreonliving@icici</span>
                            <button type="button" onclick="copyVpa()" style="font-size: 0.75rem; color: var(--color-clay); font-weight: 700; text-transform: uppercase;">Copy</button>
                        </div>

                        <a id="payUpiDeepLink" href="#" class="btn btn-secondary btn-sm" style="max-width: 340px; width: 100%;">Open UPI App on Mobile</a>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="paymentReferenceInput">UPI Transaction / UTR Reference ID *</label>
                        <input type="text" name="payment_reference" id="paymentReferenceInput" minlength="8" maxlength="64" value="{{ old('payment_reference') }}" class="form-control" placeholder="e.g. 412345678901 (12-digit UTR from your UPI app)" style="text-transform: uppercase;">
                        <span style="font-size: 0.75rem; color: var(--color-text-muted);">Find the 12-digit UTR / UPI Ref No. in your payment receipt inside GPay, PhonePe, or Paytm.</span>
                    </div>

                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label style="display: flex; align-items: flex-start; gap: 0.6rem; font-size: 0.875rem; cursor: pointer;">
                            <input type="checkbox" name="payment_confirmed" id="paymentConfirmedCheckbox" value="1" style="margin-top: 3px; width: 16px; height: 16px; accent-color: var(--color-clay);">
                            <span>I confirm that I have completed the UPI payment for the exact order amount shown above.</span>
                        </label>
                    </div>

                    <button type="submit" id="finalPlaceOrderBtn" class="btn btn-primary btn-block btn-lg">
                        Complete Payment &amp; Place Order
                    </button>
                </div>
            </div>

            <!-- Right Column: Order Review Panel -->
            <div style="background-color: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: 2rem; position: sticky; top: 100px;">
                <h3 style="font-size: 1.25rem; margin-bottom: 1.25rem; border-bottom: 1px solid var(--color-border); padding-bottom: 0.75rem;">
                    Order Summary ({{ $items_count }} items)
                </h3>

                <!-- Cart Items List -->
                <div style="display: flex; flex-direction: column; gap: 1rem; max-height: 320px; overflow-y: auto; margin-bottom: 1.5rem; padding-right: 0.5rem;">
                    @foreach($cart->items as $item)
                        <div class="flex items-center gap-2">
                            <img src="{{ $item->product->primary_image_url }}" alt="{{ $item->product->name }}" style="width: 52px; height: 65px; border-radius: var(--radius-sm); object-fit: cover; object-position: center center; border: 1px solid var(--color-border); flex-shrink: 0;">
                            <div style="flex: 1; min-width: 0;">
                                <h4 style="font-size: 0.875rem; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $item->product->name }}</h4>
                                <span style="font-size: 0.75rem; color: var(--color-text-muted);">Qty: {{ $item->quantity }}</span>
                            </div>
                            <span style="font-weight: 600; font-size: 0.875rem;">₹{{ number_format($item->total, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Price Calculations (No GST line) -->
                <div style="display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.9375rem; border-top: 1px solid var(--color-border); padding-top: 1.25rem; margin-bottom: 1.5rem;">
                    <div class="flex justify-between">
                        <span class="text-muted">Subtotal:</span>
                        <span style="font-weight: 600;">₹{{ number_format($subtotal, 2) }}</span>
                    </div>

                    @if($discount > 0)
                        <div class="flex justify-between" style="color: var(--color-clay);">
                            <span>Discount ({{ $coupon->code }}):</span>
                            <span style="font-weight: 600;">&minus; ₹{{ number_format($discount, 2) }}</span>
                        </div>
                    @endif

                    <div id="upiRewardSummaryRow" class="flex justify-between" style="display: none; color: var(--color-success);">
                        <span>UPI 5% Reward Discount:</span>
                        <span style="font-weight: 600;" id="upiRewardSummaryAmount">&minus; ₹0.00</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-muted">Pan-India Shipping:</span>
                        @if($shipping == 0)
                            <span style="font-weight: 600; color: var(--color-success);">FREE</span>
                        @else
                            <span style="font-weight: 600;">₹{{ number_format($shipping, 2) }}</span>
                        @endif
                    </div>

                    <div class="flex justify-between items-baseline" style="font-size: 1.35rem; font-weight: 700; color: var(--color-text); border-top: 1px solid var(--color-border-subtle); padding-top: 0.75rem;">
                        <span>Grand Total:</span>
                        <span id="grandTotalDisplay">₹{{ number_format($total, 2) }}</span>
                    </div>
                </div>

                <div id="preparePaymentError" class="alert alert-danger" style="display: none; font-size: 0.8125rem; margin-bottom: 1rem;"></div>

                <button type="button" id="proceedToPaymentBtn" onclick="prepareUpiPayment()" class="btn btn-primary btn-block btn-lg" style="margin-bottom: 1rem;">
                    Confirm Details &amp; Pay via UPI
                </button>

                <p style="font-size: 0.75rem; color: var(--color-text-muted); text-align: center; line-height: 1.5;">
                    By placing your order, you agree to Oréon Living's <a href="{{ route('pages.terms') }}" target="_blank" style="text-decoration: underline;">Terms &amp; Conditions</a> and <a href="{{ route('pages.return-policy') }}" target="_blank" style="text-decoration: underline;">Return Policy</a>.
                </p>
            </div>
        </div>
    </form>
</div>

<style>
.otp-field-row {
    display: flex;
    gap: 0.65rem;
    align-items: center;
    flex-wrap: wrap;
}
.otp-verify-box {
    margin-top: 0.65rem;
    display: flex;
    gap: 0.5rem;
    align-items: center;
    flex-wrap: wrap;
}
.verified-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    margin-top: 0.45rem;
    padding: 0.28rem 0.65rem;
    border-radius: var(--radius-full);
    background-color: var(--color-success-bg);
    color: var(--color-success);
    font-size: 0.75rem;
    font-weight: 600;
}
@media (max-width: 900px) {
    .checkout-layout {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const baseSubtotal = {{ (float) $subtotal }};
    const baseCouponDiscount = {{ (float) $discount }};
    const baseShipping = {{ (float) $shipping }};
    const rewardPercent = {{ $eligibleUpiReward ? (float) $eligibleUpiReward->discount_percent : 0 }};

    let emailVerified = {{ $emailVerified ? 'true' : 'false' }};
    let phoneVerified = {{ $phoneVerified ? 'true' : 'false' }};
    let verifiedEmailVal = emailVerified ? document.getElementById('checkoutEmail').value.trim().toLowerCase() : '';
    let verifiedPhoneVal = phoneVerified ? document.getElementById('checkoutPhone').value.trim() : '';

    // Enforce strict numeric-only input & max lengths
    const phoneInput = document.getElementById('checkoutPhone');
    const pinInput = document.getElementById('postal_code');
    const emailInput = document.getElementById('checkoutEmail');

    phoneInput.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
        if (this.value !== verifiedPhoneVal) {
            phoneVerified = false;
            document.getElementById('phoneVerifiedBadge').style.display = 'none';
        }
    });

    pinInput.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 6);
    });

    emailInput.addEventListener('input', function () {
        if (this.value.trim().toLowerCase() !== verifiedEmailVal) {
            emailVerified = false;
            document.getElementById('emailVerifiedBadge').style.display = 'none';
        }
    });

    function populateAddress(selectElement) {
        if (!selectElement.value) return;
        const addr = JSON.parse(selectElement.value);
        document.getElementById('address_line_1').value = addr.address_line_1 || '';
        document.getElementById('address_line_2').value = addr.address_line_2 || '';
        document.getElementById('city').value = addr.city || '';
        document.getElementById('state').value = addr.state || '';
        document.getElementById('postal_code').value = (addr.postal_code || '').replace(/\D/g, '').slice(0, 6);
    }

    function recalculateTotals() {
        const cb = document.getElementById('claimUpiRewardCheckbox');
        const hidden = document.getElementById('claimRewardHidden');
        const row = document.getElementById('upiRewardSummaryRow');
        const amountEl = document.getElementById('upiRewardSummaryAmount');
        const totalEl = document.getElementById('grandTotalDisplay');

        const afterCoupon = Math.max(0, baseSubtotal - baseCouponDiscount);
        let rewardDiscount = 0;

        if (cb && cb.checked && rewardPercent > 0) {
            rewardDiscount = Math.round((afterCoupon * (rewardPercent / 100)) * 100) / 100;
            hidden.value = '1';
            row.style.display = 'flex';
            amountEl.textContent = '− ₹' + rewardDiscount.toFixed(2);
        } else {
            hidden.value = '0';
            if (row) row.style.display = 'none';
        }

        const grandTotal = Math.max(0, afterCoupon - rewardDiscount + baseShipping);
        totalEl.textContent = '₹' + grandTotal.toFixed(2);
    }

    function showFieldError(id, msg) {
        const el = document.getElementById(id);
        if (!el) return;
        if (msg) {
            el.textContent = msg;
            el.style.display = 'block';
        } else {
            el.textContent = '';
            el.style.display = 'none';
        }
    }

    function validateClientFields() {
        let valid = true;
        const name = document.getElementById('checkoutName').value.trim();
        const email = emailInput.value.trim();
        const phone = phoneInput.value.trim();
        const addr1 = document.getElementById('address_line_1').value.trim();
        const city = document.getElementById('city').value.trim();
        const state = document.getElementById('state').value.trim();
        const pin = pinInput.value.trim();

        showFieldError('errName', name.length >= 2 ? '' : 'Please enter your full name.');
        if (name.length < 2) valid = false;

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        showFieldError('errEmail', emailRegex.test(email) ? '' : 'Please enter a valid email address.');
        if (!emailRegex.test(email)) valid = false;

        const phoneRegex = /^[6-9]\d{9}$/;
        showFieldError('errPhone', phoneRegex.test(phone) ? '' : 'Please enter a valid 10-digit Indian mobile number.');
        if (!phoneRegex.test(phone)) valid = false;

        showFieldError('errAddress1', addr1.length >= 8 ? '' : 'Please enter your complete street/house address (at least 8 characters).');
        if (addr1.length < 8) valid = false;

        const cityRegex = /^[a-zA-Z\s\.\-]{2,}$/;
        showFieldError('errCity', cityRegex.test(city) ? '' : 'Please enter a valid city name.');
        if (!cityRegex.test(city)) valid = false;

        showFieldError('errState', state !== '' ? '' : 'Please select your state.');
        if (state === '') valid = false;

        const pinRegex = /^[1-9]\d{5}$/;
        showFieldError('errPin', pinRegex.test(pin) ? '' : 'Please enter a valid 6-digit Indian PIN code.');
        if (!pinRegex.test(pin)) valid = false;

        return valid;
    }

    function sendOtp(channel) {
        const recipient = channel === 'email' ? emailInput.value.trim() : phoneInput.value.trim();
        const msgEl = document.getElementById(channel + 'OtpMsg');
        const btn = document.getElementById(channel === 'email' ? 'sendEmailOtpBtn' : 'sendPhoneOtpBtn');
        const wrap = document.getElementById(channel + 'OtpWrap');

        if (channel === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(recipient)) {
            showFieldError('errEmail', 'Please enter a valid email address before requesting an OTP.');
            return;
        }
        if (channel === 'phone' && !/^[6-9]\d{9}$/.test(recipient)) {
            showFieldError('errPhone', 'Please enter a valid 10-digit mobile number before requesting an OTP.');
            return;
        }

        showFieldError(channel === 'email' ? 'errEmail' : 'errPhone', '');
        btn.disabled = true;
        btn.textContent = 'Sending...';

        fetch("{{ route('checkout.otp.send') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ channel, recipient })
        })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
            msgEl.style.display = 'block';
            if (ok && data.success) {
                msgEl.style.color = 'var(--color-success)';
                msgEl.textContent = data.message;
                wrap.style.display = 'flex';
                btn.textContent = 'Resend OTP';
            } else {
                msgEl.style.color = 'var(--color-danger)';
                msgEl.textContent = data.message || 'Unable to send OTP right now.';
                btn.textContent = channel === 'email' ? 'Send Email OTP' : 'Send SMS OTP';
            }
            setTimeout(() => { btn.disabled = false; }, 1500);
        })
        .catch(() => {
            msgEl.style.display = 'block';
            msgEl.style.color = 'var(--color-danger)';
            msgEl.textContent = 'Network error while sending OTP.';
            btn.disabled = false;
            btn.textContent = channel === 'email' ? 'Send Email OTP' : 'Send SMS OTP';
        });
    }

    function verifyOtp(channel) {
        const recipient = channel === 'email' ? emailInput.value.trim() : phoneInput.value.trim();
        const code = document.getElementById(channel + 'OtpInput').value.replace(/\D/g, '').slice(0, 6);
        const msgEl = document.getElementById(channel + 'OtpMsg');
        const badge = document.getElementById(channel + 'VerifiedBadge');
        const wrap = document.getElementById(channel + 'OtpWrap');

        if (code.length !== 6) {
            msgEl.style.display = 'block';
            msgEl.style.color = 'var(--color-danger)';
            msgEl.textContent = 'Please enter the 6-digit OTP code.';
            return;
        }

        fetch("{{ route('checkout.otp.verify') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ channel, recipient, code })
        })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
            msgEl.style.display = 'block';
            if (ok && data.success) {
                msgEl.style.color = 'var(--color-success)';
                msgEl.textContent = data.message;
                badge.style.display = 'inline-flex';
                wrap.style.display = 'none';
                if (channel === 'email') {
                    emailVerified = true;
                    verifiedEmailVal = recipient.toLowerCase();
                } else {
                    phoneVerified = true;
                    verifiedPhoneVal = recipient;
                }
            } else {
                msgEl.style.color = 'var(--color-danger)';
                msgEl.textContent = data.message || 'Invalid OTP.';
            }
        })
        .catch(() => {
            msgEl.style.display = 'block';
            msgEl.style.color = 'var(--color-danger)';
            msgEl.textContent = 'Network error verifying OTP.';
        });
    }

    function prepareUpiPayment() {
        const errBox = document.getElementById('preparePaymentError');
        errBox.style.display = 'none';

        if (!validateClientFields()) {
            errBox.textContent = 'Please correct the highlighted contact and address fields.';
            errBox.style.display = 'flex';
            return;
        }

        if (!emailVerified || !phoneVerified) {
            errBox.textContent = 'Please verify both your email address and 10-digit mobile number via OTP before proceeding to payment.';
            errBox.style.display = 'flex';
            return;
        }

        const btn = document.getElementById('proceedToPaymentBtn');
        btn.disabled = true;
        btn.textContent = 'Preparing UPI Payment...';

        const payload = {
            name: document.getElementById('checkoutName').value.trim(),
            email: emailInput.value.trim(),
            phone: phoneInput.value.trim(),
            address_line_1: document.getElementById('address_line_1').value.trim(),
            address_line_2: document.getElementById('address_line_2').value.trim(),
            city: document.getElementById('city').value.trim(),
            state: document.getElementById('state').value.trim(),
            postal_code: pinInput.value.trim(),
            country: 'India',
            payment_method: 'upi',
            claim_upi_reward: document.getElementById('claimRewardHidden').value === '1'
        };

        fetch("{{ route('checkout.prepare-payment') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
            btn.disabled = false;
            btn.textContent = 'Confirm Details & Pay via UPI';

            if (!ok || !data.success) {
                errBox.textContent = data.message || 'Unable to proceed to payment. Please check your details.';
                errBox.style.display = 'flex';
                return;
            }

            document.getElementById('payAmountDisplay').textContent = '₹' + parseFloat(data.payment.amount).toFixed(2);
            document.getElementById('payQrImg').src = data.payment.qr_code_url;
            document.getElementById('payVpaText').textContent = data.payment.vpa;
            document.getElementById('payUpiDeepLink').href = data.payment.upi_link;

            document.getElementById('upiPaymentSection').style.display = 'block';
            document.getElementById('proceedToPaymentBtn').style.display = 'none';
            document.getElementById('upiPaymentSection').scrollIntoView({ behavior: 'smooth', block: 'start' });
        })
        .catch(() => {
            btn.disabled = false;
            btn.textContent = 'Confirm Details & Pay via UPI';
            errBox.textContent = 'Network error while preparing payment. Please try again.';
            errBox.style.display = 'flex';
        });
    }

    function editDetails() {
        document.getElementById('upiPaymentSection').style.display = 'none';
        document.getElementById('proceedToPaymentBtn').style.display = 'inline-flex';
        document.getElementById('checkoutDetailsSection').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function copyVpa() {
        const vpa = document.getElementById('payVpaText').textContent.trim();
        navigator.clipboard.writeText(vpa).then(() => {
            if (typeof showToast === 'function') {
                showToast('UPI ID copied to clipboard.');
            } else {
                alert('UPI ID copied to clipboard.');
            }
        });
    }

    document.getElementById('checkoutForm').addEventListener('submit', function (e) {
        const utr = document.getElementById('paymentReferenceInput').value.trim();
        const confirmed = document.getElementById('paymentConfirmedCheckbox').checked;

        if (utr.length < 8) {
            e.preventDefault();
            alert('Please enter your UPI Transaction / UTR Reference ID (at least 8 characters) after completing payment.');
            document.getElementById('paymentReferenceInput').focus();
            return;
        }
        if (!confirmed) {
            e.preventDefault();
            alert('Please tick the box confirming you have completed the UPI payment.');
            return;
        }
    });
</script>
@endsection
