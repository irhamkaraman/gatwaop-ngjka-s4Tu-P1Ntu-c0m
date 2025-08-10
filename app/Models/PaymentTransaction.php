<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'anyone_id',
        'subscription_plan_id',
        'payment_id',
        'reference_id',
        'amount',
        'tax',
        'total_amount',
        'payment_method',
        'status',
        'payment_url',
        'paid_at',
        'expired_at',
    ];

    protected $casts = [
        'amount' => 'integer',
        'tax' => 'integer',
        'total_amount' => 'integer',
        'paid_at' => 'datetime',
        'expired_at' => 'datetime',
    ];

    public function anyone()
    {
        return $this->belongsTo(Anyone::class);
    }

    public function subscriptionPlan()
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isPaid()
    {
        return $this->status === 'paid';
    }

    public function isExpired()
    {
        return $this->status === 'expired';
    }
}
