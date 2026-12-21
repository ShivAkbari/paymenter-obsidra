<?php

namespace Paymenter\Extensions\Gateways\Razorpay\Models;

use Illuminate\Database\Eloquent\Model;

class RazorpayWebhookEvent extends Model
{
    protected $table = 'razorpay_webhook_events';

    protected $fillable = [
        'event_id',
        'event_type',
        'razorpay_order_id',
        'razorpay_payment_id',
        'status',
        'payload',
        'error_message',
        'processed_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'processed_at' => 'datetime',
    ];
}
