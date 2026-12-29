@extends('layouts.admin')

@section('header_title', 'UPI 5% Next-Order Rewards')

@section('content')
<div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.25rem; margin-bottom: 2rem;">
    <div class="admin-card" style="padding: 1.5rem;">
        <span style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--admin-text-muted); font-weight: 600;">Eligible (Unused)</span>
        <div style="font-size: 2rem; font-weight: 700; color: #2D6A4F; margin-top: 0.35rem;">{{ $eligibleCount }}</div>
        <span style="font-size: 0.8rem; color: var(--admin-text-muted);">Customers ready to claim 5% off</span>
    </div>

    <div class="admin-card" style="padding: 1.5rem;">
        <span style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--admin-text-muted); font-weight: 600;">Redeemed</span>
        <div style="font-size: 2rem; font-weight: 700; color: var(--color-clay); margin-top: 0.35rem;">{{ $redeemedCount }}</div>
        <span style="font-size: 0.8rem; color: var(--admin-text-muted);">One-time offers completed</span>
    </div>

    <div class="admin-card" style="padding: 1.5rem;">
        <span style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--admin-text-muted); font-weight: 600;">Total 5% Discounts Given</span>
        <div style="font-size: 2rem; font-weight: 700; color: var(--admin-text); margin-top: 0.35rem;">₹{{ number_format($totalDiscountGiven, 2) }}</div>
        <span style="font-size: 0.8rem; color: var(--admin-text-muted);">Across redeemed orders</span>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header" style="flex-wrap: wrap; gap: 1rem;">
        <div>
            <h3 class="admin-card-title">UPI Reward Eligibility &amp; Redemption Tracker</h3>
            <span style="font-size: 0.8rem; color: var(--admin-text-muted);">Tracks every customer who paid via UPI and their one-time 5% discount status.</span>
        </div>

        <form method="GET" action="{{ route('admin.upi-rewards.index') }}" class="flex gap-1" style="flex-wrap: wrap;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, email, phone or order #" class="form-control" style="width: 240px; padding: 0.45rem 0.75rem; font-size: 0.85rem;">
            <select name="status" class="form-control" style="width: auto; padding: 0.45rem 0.75rem; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="eligible" {{ $status === 'eligible' ? 'selected' : '' }}>Eligible (Unredeemed)</option>
                <option value="redeemed" {{ $status === 'redeemed' ? 'selected' : '' }}>Redeemed</option>
            </select>
            <button type="submit" class="btn btn-dark btn-sm">Filter</button>
        </form>
    </div>

    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Contact</th>
                    <th>Earned From Order</th>
                    <th>Offer</th>
                    <th>Status</th>
                    <th>Redeemed On Order</th>
                    <th>Redeemed At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rewards as $reward)
                    <tr>
                        <td>
                            <strong>{{ $reward->customer_name }}</strong>
                            @if($reward->user)
                                <br><a href="{{ route('admin.customers.show', $reward->user_id) }}" style="font-size: 0.75rem; color: var(--color-clay); text-decoration: underline;">View Profile</a>
                            @endif
                        </td>
                        <td style="font-size: 0.85rem;">
                            {{ $reward->customer_email }}<br>
                            <span style="color: var(--admin-text-muted);">{{ $reward->customer_phone }}</span>
                        </td>
                        <td>
                            @if($reward->earnedOrder)
                                <a href="{{ route('admin.orders.show', $reward->earned_order_id) }}" style="font-weight: 600; color: var(--color-clay); text-decoration: underline;">
                                    #{{ $reward->earnedOrder->order_number }}
                                </a>
                                <br><span style="font-size: 0.75rem; color: var(--admin-text-muted);">{{ $reward->created_at->format('d M Y') }}</span>
                            @else
                                &mdash;
                            @endif
                        </td>
                        <td><strong>{{ rtrim(rtrim(number_format((float) $reward->discount_percent, 2), '0'), '.') }}% OFF</strong></td>
                        <td>
                            @if($reward->status === 'eligible')
                                <span class="badge badge-success">Eligible</span>
                            @else
                                <span class="badge badge-dark">Redeemed</span>
                            @endif
                        </td>
                        <td>
                            @if($reward->redeemedOrder)
                                <a href="{{ route('admin.orders.show', $reward->redeemed_order_id) }}" style="font-weight: 600; color: var(--color-clay); text-decoration: underline;">
                                    #{{ $reward->redeemedOrder->order_number }}
                                </a>
                            @else
                                <span style="color: var(--admin-text-muted); font-size: 0.85rem;">Not claimed yet</span>
                            @endif
                        </td>
                        <td style="font-size: 0.85rem; color: var(--admin-text-muted);">
                            {{ $reward->redeemed_at ? $reward->redeemed_at->format('d M Y, h:i A') : '—' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 3rem; color: var(--admin-text-muted);">
                            No UPI reward records found yet. Once a customer pays via UPI, they will appear here automatically.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="padding: 1.25rem;">
        {{ $rewards->links() }}
    </div>
</div>
@endsection

