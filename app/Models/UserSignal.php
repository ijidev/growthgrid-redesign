<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSignal extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'signal_id', 'status', 'purchased', 'payment_method', 'proof', 'purchase_status'];

    public function signal()
    {
        return $this->belongsTo(Signal::class, 'signal_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
