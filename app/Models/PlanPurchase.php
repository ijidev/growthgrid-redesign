<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanPurchase extends Model
{
    use HasFactory;

    protected $table = 'user_plan_purchases';

    protected $fillable = ['user_id', 'plan_id', 'amount', 'payment_method', 'proof', 'purchase_status', 'purchased'];

    public function plan()
    {
        return $this->belongsTo(Plans::class, 'plan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}