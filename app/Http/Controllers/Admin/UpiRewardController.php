<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\UpiReward;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UpiRewardController extends Controller
{
    public function index(Request $request): View
    {
        $query = UpiReward::with(['user', 'earnedOrder', 'redeemedOrder']);

        $status = $request->query('status');
        if (in_array($status, ['eligible', 'redeemed'], true)) {
            $query->where('status', $status);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->query('search'));
            $query->where(function ($q) use ($search): void {
                $q->where('customer_name', 'LIKE', "%{$search}%")
                    ->orWhere('customer_email', 'LIKE', "%{$search}%")
                    ->orWhere('customer_phone', 'LIKE', "%{$search}%")
                    ->orWhereHas('earnedOrder', fn ($oq) => $oq->where('order_number', 'LIKE', "%{$search}%"))
                    ->orWhereHas('redeemedOrder', fn ($oq) => $oq->where('order_number', 'LIKE', "%{$search}%"));
            });
        }

        $rewards = $query->latest()->paginate(20)->withQueryString();

        $eligibleCount = UpiReward::eligible()->count();
        $redeemedCount = UpiReward::redeemed()->count();
        $totalDiscountGiven = (float) Order::sum('upi_discount_applied');

        return view('admin.upi-rewards.index', compact(
            'rewards',
            'status',
            'eligibleCount',
            'redeemedCount',
            'totalDiscountGiven'
        ));
    }
}

