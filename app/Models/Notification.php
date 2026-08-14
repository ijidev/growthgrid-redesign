<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'message', 'type', 'read_at', 'status'];

    public function getIconAttribute()
    {
        $icons = [
            'info' => 'fa-info-circle text-info',
            'reminder' => 'fa-bell text-primary',
            'warning' => 'fa-exclamation-triangle text-warning',
            'critical' => 'fa-exclamation-circle text-danger',
            'announcement' => 'fa-bullhorn text-success',
        ];
        return $icons[$this->type] ?? 'fa-info-circle text-info';
    }

    public function getBadgeAttribute()
    {
        $badges = [
            'info' => 'badge-info',
            'reminder' => 'badge-primary',
            'warning' => 'badge-warning',
            'critical' => 'badge-danger',
            'announcement' => 'badge-success',
        ];
        return $badges[$this->type] ?? 'badge-info';
    }
}
