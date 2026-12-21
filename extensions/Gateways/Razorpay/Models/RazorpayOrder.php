<?php

namespace Paymenter\Extensions\Gateways\Razorpay\Models;

use App\Models\Invoice;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class RazorpayOrder extends Model
{
    protected $table = 'razorpay_orders';

    protected $fillable = [
        'invoice_id',
        'user_id',
        'razorpay_order_id',
        'razorpay_payment_id',
        'amount',
        'currency',
        'method',
        'status',
        'refund_status',
        'failure_reason',
        'metadata',
        'paid_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'paid_at' => 'datetime',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
