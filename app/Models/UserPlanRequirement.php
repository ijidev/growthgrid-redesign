<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPlanRequirement extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'plan_id', 'status'];

    public function plan()
    {
        return $this->belongsTo(Plans::class, 'plan_id');
    }
}
