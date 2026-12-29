@extends('layouts.app')

@section('title', 'Order Confirmed #' . $order->order_number . ' | ORÉON LIVING')

@section('content')
<div class="container section-tight">
    <!-- Success Banner -->
    <div style="background-color: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: clamp(2rem, 5vw, 4rem); max-width: 850px; margin: 0 auto 3rem; text-align: center;">
        <!-- Successful Order Sticker -->
        <div class="order-success-sticker" aria-label="Order Confirmed Sticker">
            <svg viewBox="0 0 120 120" width="118" height="118" role="img" aria-label="Order Confirmed">
                <circle cx="60" cy="60" r="56" fill="#EBF5F0" stroke="#2D6A4F" stroke-width="2.5" stroke-dasharray="6 4"/>
                <circle cx="60" cy="60" r="44" fill="#2D6A4F"/>
                <polyline points="42 61 54 73 79 47" fill="none" stroke="#FFFFFF" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="18" y="84" width="84" height="22" rx="11" fill="#8D725B" stroke="#FFFFFF" stroke-width="2"/>
                <text x="60" y="99" text-anchor="middle" fill="#FFFFFF" font-family="Manrope, Arial, sans-serif" font-size="9.5" font-weight="700" letter-spacing="1.2">CONFIRMED</text>
            </svg>
        </div>

        <span class="badge badge-success" style="margin-bottom: 0.75rem;">Payment Successful &bull; Order Placed</span>
        <h1 style="font-size: clamp(2rem, 4vw, 3rem); margin-bottom: 0.5rem;">Thank You, {{ $order->customer_name }}</h1>
        <p class="lead-text" style="margin-bottom: 1.5rem;">
            Your order <strong>#{{ $order->order_number }}</strong> has been confirmed and scheduled for dispatch from our Bengaluru studio.
        </p>

        <!-- Automated WhatsApp Dispatch Notice -->
        <div style="background-color: #F0FFF4; border: 1px solid rgba(37, 211, 102, 0.45); border-radius: var(--radius-sm); padding: 0.9rem 1.25rem; max-width: 560px; margin: 0 auto 1.75rem; font-size: 0.875rem; color: #1E6B38;">
            We have triggered an automated WhatsApp confirmation to <strong>{{ $order->customer_phone }}</strong> asking you to confirm your delivery details.
        </div>

        @if($order->earnedUpiReward && $order->earnedUpiReward->status === 'eligible')
            <div style="background-color: var(--color-clay-light); border: 1px dashed var(--color-clay); border-radius: var(--radius-sm); padding: 0.9rem 1.25rem; max-width: 560px; margin: 0 auto 1.75rem; font-size: 0.875rem; color: var(--color-text);">
                <strong>Reward Unlocked:</strong> Because you paid via UPI, you have earned an extra <strong>5% off</strong> on your next order! It will appear automatically at checkout next time you shop.
            </div>
        @endif

        <div class="flex justify-center gap-2" style="flex-wrap: wrap; margin-bottom: 2.25rem;">
            <a href="{{ route('account.orders.detail', $order->order_number) }}" class="btn btn-secondary">View My Order</a>
            <a href="{{ route('shop.index') }}" class="btn btn-primary">Continue Shopping</a>
        </div>

        <!-- Order Summary Details -->
        <div style="border-top: 1px solid var(--color-border); padding-top: 2rem; text-align: left;">
            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
                <div>
                    <h4 style="font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--color-text-muted); margin-bottom: 0.5rem; font-weight: 600;">Shipping To</h4>
                    <p style="font-weight: 600; font-size: 0.9375rem;">{{ $order->shipping_address['name'] ?? $order->customer_name }}</p>
                    <p style="font-size: 0.875rem; color: var(--color-text-muted); line-height: 1.6;">
                        {{ $order->shipping_address['address_line_1'] ?? '' }}
                        @if(!empty($order->shipping_address['address_line_2'])), {{ $order->shipping_address['address_line_2'] }}@endif<br>
                        {{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} &ndash; {{ $order->shipping_address['postal_code'] ?? '' }}<br>
                        Phone: {{ $order->shipping_address['phone'] ?? $order->customer_phone }}
                    </p>
                </div>

                <div>
                    <h4 style="font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--color-text-muted); margin-bottom: 0.5rem; font-weight: 600;">Order &amp; Payment Info</h4>
                    <p style="font-size: 0.875rem; color: var(--color-text); margin-bottom: 0.35rem;">
                        <strong>Order Status:</strong> <span class="badge {{ $order->status_badge_class }}">{{ ucfirst($order->order_status) }}</span>
                    </p>
                    <p style="font-size: 0.875rem; color: var(--color-text); margin-bottom: 0.35rem;">
                        <strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}
                        <span class="badge badge-success" style="margin-left: 0.35rem;">{{ ucfirst($order->payment_status) }}</span>
                    </p>
                    @if($order->payment_reference)
                        <p style="font-size: 0.875rem; color: var(--color-text); margin-bottom: 0.35rem;">
                            <strong>UPI Ref / UTR:</strong> <span style="font-family: monospace;">{{ $order->payment_reference }}</span>
                        </p>
                    @endif
                    <p style="font-size: 0.875rem; color: var(--color-text);">
                        <strong>Placed On:</strong> {{ $order->created_at->format('d M Y, h:i A') }}
                    </p>
                </div>
            </div>

            <!-- Ordered Items List -->
            <div style="border: 1px solid var(--color-border); border-radius: var(--radius-sm); overflow: hidden;">
                <div style="background: var(--color-surface-subtle); padding: 0.85rem 1.25rem; font-weight: 600; font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-muted);">
                    Ordered Pieces
                </div>
                <div style="padding: 0 1.25rem;">
                    @foreach($order->items as $item)
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; border-bottom: 1px solid var(--color-border-subtle);">
                            <div>
                                <h5 style="font-size: 0.9375rem; font-weight: 600; margin-bottom: 0.2rem;">{{ $item->product_name }}</h5>
                                <span style="font-size: 0.75rem; color: var(--color-text-muted);">Qty: {{ $item->quantity }} &bull; SKU: {{ $item->sku }}</span>
                            </div>
                            <span style="font-weight: 700; font-size: 0.9375rem;">₹{{ number_format($item->total, 2) }}</span>
                        </div>
                    @endforeach
                </div>
                <div style="background: var(--color-surface-subtle); padding: 1.25rem; display: flex; flex-direction: column; gap: 0.4rem; font-size: 0.875rem;">
                    <div class="flex justify-between">
                        <span class="text-muted">Subtotal:</span>
                        <span>₹{{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    @if($order->discount > 0)
                        <div class="flex justify-between" style="color: var(--color-clay);">
                            <span>Discount:</span>
                            <span>&minus; ₹{{ number_format($order->discount, 2) }}</span>
                        </div>
                    @endif
                    @if($order->upi_discount_applied > 0)
                        <div class="flex justify-between" style="color: var(--color-success);">
                            <span>Includes UPI 5% Reward:</span>
                            <span>₹{{ number_format($order->upi_discount_applied, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-muted">Shipping:</span>
                        <span>{{ $order->shipping_fee == 0 ? 'FREE' : '₹' . number_format($order->shipping_fee, 2) }}</span>
                    </div>
                    <div class="flex justify-between" style="font-size: 1.125rem; font-weight: 700; border-top: 1px solid var(--color-border); padding-top: 0.5rem; margin-top: 0.25rem;">
                        <span>Total Paid:</span>
                        <span>₹{{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
