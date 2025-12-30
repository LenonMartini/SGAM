<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceOrderPart extends Model
{
    use HasFactory;
    protected $fillable = [
        'tenant_id',
        'maintenance_order_id',
        'part_id',
        'quantity',
    ];
     protected static function booted()
    {
        static::addGlobalScope('tenant', function ($query) {
            if (auth()->check()) {
                $query->where('tenant_id', auth()->user()->tenant_id);
            }
        });
    }

}
