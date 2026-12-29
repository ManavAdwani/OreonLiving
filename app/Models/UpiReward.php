<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UpiReward extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'earned_order_id',
        'discount_percent',
        'status',
        'redeemed_order_id',
        'redeemed_at',
    ];

    protected function casts(): array
    {
        return [
            'discount_percent' => 'decimal:2',
            'redeemed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function earnedOrder(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'earned_order_id');
    }

    public function redeemedOrder(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'redeemed_order_id');
    }

    public function scopeEligible($query)
    {
        return $query->where('status', 'eligible');
    }

    public function scopeRedeemed($query)
    {
        return $query->where('status', 'redeemed');
    }

    /**
     * Find an active unredeemed 5% UPI reward belonging to a user, email, or phone.
     */
    public static function findEligibleFor(?User $user, ?string $email = null, ?string $phone = null): ?self
    {
        $normalizedEmail = $email ? strtolower(trim($email)) : ($user?->email ? strtolower(trim($user->email)) : null);
        $rawPhone = $phone ?? $user?->phone;
        $normalizedPhone = $rawPhone ? preg_replace('/\D+/', '', $rawPhone) : null;
        if ($normalizedPhone && strlen($normalizedPhone) > 10) {
            $normalizedPhone = substr($normalizedPhone, -10);
        }

        if (! $user && ! $normalizedEmail && ! $normalizedPhone) {
            return null;
        }

        return static::eligible()
            ->where(function ($q) use ($user, $normalizedEmail, $normalizedPhone): void {
                if ($user) {
                    $q->orWhere('user_id', $user->id);
                }
                if ($normalizedEmail) {
                    $q->orWhereRaw('LOWER(customer_email) = ?', [$normalizedEmail]);
                }
                if ($normalizedPhone && strlen($normalizedPhone) === 10) {
                    $q->orWhere('customer_phone', 'LIKE', "%{$normalizedPhone}");
                }
            })
            ->latest()
            ->first();
    }
}

