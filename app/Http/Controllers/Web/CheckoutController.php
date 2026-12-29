<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Order;
use App\Models\UpiReward;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\OtpService;
use App\Services\Payment\PaymentGatewayInterface;
use App\Services\PincodeService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cartService,
        protected OrderService $orderService,
        protected PaymentGatewayInterface $paymentGateway,
        protected PincodeService $pincodeService,
        protected OtpService $otpService
    ) {}

    public function index(): View|RedirectResponse
    {
        $calculations = $this->cartService->getCalculations();

        if ($calculations['items_count'] === 0) {
            return redirect()->route('cart.index')->with('info', 'Your cart is empty. Please add items before checking out.');
        }

        $user = Auth::user();
        $savedAddresses = $user ? $user->addresses : collect();
        $defaultAddress = $user ? $user->addresses()->where('is_default', true)->first() : null;

        $normalizedPhone = $user?->phone ? preg_replace('/\D+/', '', $user->phone) : '';
        if (strlen($normalizedPhone) > 10) {
            $normalizedPhone = substr($normalizedPhone, -10);
        }

        $eligibleUpiReward = UpiReward::findEligibleFor($user, $user?->email, $normalizedPhone);
        $emailVerified = $user?->email ? $this->otpService->isVerifiedRecently('email', $user->email) : false;
        $phoneVerified = strlen($normalizedPhone) === 10 ? $this->otpService->isVerifiedRecently('phone', $normalizedPhone) : false;

        return view('web.checkout.index', array_merge($calculations, [
            'user' => $user,
            'savedAddresses' => $savedAddresses,
            'defaultAddress' => $defaultAddress,
            'defaultPhone' => $normalizedPhone,
            'eligibleUpiReward' => $eligibleUpiReward,
            'emailVerified' => $emailVerified,
            'phoneVerified' => $phoneVerified,
        ]));
    }

    /**
     * Send verification OTP to email or 10-digit mobile number.
     */
    public function sendOtp(Request $request): JsonResponse
    {
        $channel = $request->input('channel');

        if ($channel === 'email') {
            $request->validate([
                'recipient' => 'required|email:rfc|max:150',
            ], [
                'recipient.email' => 'Please enter a valid email address before requesting an OTP.',
            ]);
        } elseif ($channel === 'phone') {
            $request->validate([
                'recipient' => ['required', 'regex:/^[6-9]\d{9}$/'],
            ], [
                'recipient.regex' => 'Please enter a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9.',
            ]);
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid verification channel.'], 422);
        }

        $result = $this->otpService->send($channel, (string) $request->input('recipient'), Auth::user());

        return response()->json($result, $result['success'] ? 200 : 429);
    }

    /**
     * Verify submitted OTP code for email or mobile number.
     */
    public function verifyOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'channel' => 'required|in:email,phone',
            'recipient' => 'required|string|max:150',
            'code' => ['required', 'regex:/^\d{6}$/'],
        ], [
            'code.regex' => 'Please enter the 6-digit numeric OTP code.',
        ]);

        $result = $this->otpService->verify($validated['channel'], $validated['recipient'], $validated['code']);

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    /**
     * Validate checkout details, OTP verifications, and generate the UPI QR/payment payload before order creation.
     */
    public function preparePayment(Request $request): JsonResponse
    {
        $calculations = $this->cartService->getCalculations();
        if ($calculations['items_count'] === 0) {
            return response()->json(['success' => false, 'message' => 'Your cart is empty.'], 422);
        }

        $validated = $this->validateCheckoutRequest($request);

        // Enforce both Email and Phone OTP verification on server
        if (! $this->otpService->isVerifiedRecently('email', $validated['email'])) {
            return response()->json([
                'success' => false,
                'message' => 'Please verify your email address with the OTP before proceeding to payment.',
                'errors' => ['email' => ['Email OTP verification is required.']],
            ], 422);
        }

        if (! $this->otpService->isVerifiedRecently('phone', $validated['phone'])) {
            return response()->json([
                'success' => false,
                'message' => 'Please verify your 10-digit mobile number with the OTP before proceeding to payment.',
                'errors' => ['phone' => ['Mobile OTP verification is required.']],
            ], 422);
        }

        // Calculate payable total with optional one-time 5% UPI reward
        $claimReward = $request->boolean('claim_upi_reward');
        $upiDiscount = 0.0;
        $eligibleReward = null;
        $subtotalAfterCoupon = max(0, $calculations['subtotal'] - $calculations['discount']);

        if ($claimReward) {
            $eligibleReward = UpiReward::findEligibleFor(Auth::user(), $validated['email'], $validated['phone']);
            if ($eligibleReward) {
                $upiDiscount = round($subtotalAfterCoupon * ((float) $eligibleReward->discount_percent / 100), 2);
            }
        }

        $payableTotal = max(0, round($subtotalAfterCoupon - $upiDiscount + $calculations['shipping'], 2));
        $paymentRef = 'OLPAY-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));

        $upiPayload = $this->paymentGateway->generateUpiPayloadForReference(
            reference: $paymentRef,
            amount: $payableTotal,
            note: "Oréon Living {$paymentRef}"
        );

        session([
            'checkout_payment_intent' => [
                'reference' => $paymentRef,
                'amount' => $payableTotal,
                'upi_discount' => $upiDiscount,
                'claim_upi_reward' => $claimReward && $eligibleReward !== null,
                'email' => strtolower(trim($validated['email'])),
                'phone' => $validated['phone'],
                'created_at' => now()->timestamp,
            ],
        ]);

        return response()->json([
            'success' => true,
            'payment' => $upiPayload,
            'summary' => [
                'subtotal' => round($calculations['subtotal'], 2),
                'coupon_discount' => round($calculations['discount'], 2),
                'upi_discount' => round($upiDiscount, 2),
                'shipping' => round($calculations['shipping'], 2),
                'total' => $payableTotal,
            ],
        ]);
    }

    /**
     * Place order strictly AFTER payment confirmation and OTP verification.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCheckoutRequest($request);

        $request->validate([
            'payment_reference' => ['required', 'string', 'min:8', 'max:64', 'regex:/^[A-Za-z0-9\-_]+$/'],
            'payment_confirmed' => 'accepted',
        ], [
            'payment_reference.required' => 'Please enter your UPI Transaction / UTR Reference ID after completing payment.',
            'payment_reference.min' => 'Please enter a valid UPI Transaction / UTR Reference ID (at least 8 characters).',
            'payment_reference.regex' => 'UPI Transaction / UTR Reference ID may only contain letters, numbers, and hyphens.',
            'payment_confirmed.accepted' => 'Please confirm that you have completed the UPI payment before placing your order.',
        ]);

        if (! $this->otpService->isVerifiedRecently('email', $validated['email'])) {
            return back()->withInput()->withErrors([
                'email' => 'Please verify your email address with OTP before placing the order.',
            ]);
        }

        if (! $this->otpService->isVerifiedRecently('phone', $validated['phone'])) {
            return back()->withInput()->withErrors([
                'phone' => 'Please verify your 10-digit mobile number with OTP before placing the order.',
            ]);
        }

        // Save address for logged-in user if checked
        if (Auth::check() && $request->boolean('save_address')) {
            Address::create([
                'user_id' => Auth::id(),
                'type' => 'shipping',
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'address_line_1' => $validated['address_line_1'],
                'address_line_2' => $validated['address_line_2'] ?? null,
                'landmark' => $validated['landmark'] ?? null,
                'city' => $validated['city'],
                'state' => $validated['state'],
                'postal_code' => $validated['postal_code'],
                'country' => $validated['country'] ?? 'India',
                'is_default' => Auth::user()->addresses()->count() === 0,
            ]);
        }

        try {
            $order = $this->orderService->createOrder(
                customerData: $validated,
                paymentMethod: 'upi',
                notes: $validated['notes'] ?? null,
                utmData: [
                    'utm_source' => session('utm_source'),
                    'utm_medium' => session('utm_medium'),
                    'utm_campaign' => session('utm_campaign'),
                ],
                paymentReference: strtoupper(trim((string) $request->input('payment_reference'))),
                claimUpiReward: $request->boolean('claim_upi_reward')
            );

            session()->forget('checkout_payment_intent');

            return redirect()->route('order.confirmation', $order->order_number);
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function confirmation(string $orderNumber): View
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items.product.images', 'earnedUpiReward', 'redeemedUpiReward'])
            ->firstOrFail();

        // Restrict access so only the order owner or staff can view confirmation
        $user = Auth::user();
        if (! $user->isStaff() && $order->user_id !== $user->id) {
            abort(403, 'You are not authorized to view this order confirmation.');
        }

        return view('web.checkout.confirmation', compact('order'));
    }

    public function invoice(string $orderNumber): View
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items.product'])
            ->firstOrFail();

        $user = Auth::user();
        if (! $user->isStaff() && $order->user_id !== $user->id) {
            abort(403, 'You are not authorized to view this invoice.');
        }

        return view('web.checkout.invoice', compact('order'));
    }

    /**
     * Shared strict validation rules for checkout contact and Indian shipping address fields.
     *
     * @return array<string, mixed>
     */
    protected function validateCheckoutRequest(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'phone' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'address_line_1' => ['required', 'string', 'min:8', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'landmark' => ['nullable', 'string', 'max:150'],
            'city' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[a-zA-Z\s\.\-]+$/'],
            'state' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'regex:/^[1-9]\d{5}$/'],
            'country' => ['nullable', 'string', 'max:60'],
            'payment_method' => ['required', 'in:upi'],
            'notes' => ['nullable', 'string', 'max:500'],
            'save_address' => ['nullable', 'boolean'],
            'claim_upi_reward' => ['nullable', 'boolean'],
        ], [
            'name.min' => 'Please enter your full name.',
            'email.email' => 'Please enter a valid email address.',
            'phone.regex' => 'Contact number must be a valid 10-digit Indian mobile number.',
            'address_line_1.min' => 'Please enter your complete street/house address (at least 8 characters).',
            'city.regex' => 'Please enter a valid city name using letters only.',
            'state.required' => 'Please select your state.',
            'postal_code.regex' => 'Please enter a valid 6-digit Indian PIN code (e.g. 560001).',
            'payment_method.in' => 'Only UPI payment is currently available.',
        ]);
    }
}
