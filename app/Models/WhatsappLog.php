<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsappLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'recipient_phone',
        'message',
        'provider',
        'status',
        'provider_response',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

