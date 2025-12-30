<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintancePlan extends Model
{
    use HasFactory;
    protected $fillable = [
        'tenant_id',
        'company_id',
        'asset_id',
        'asset_type_id',
        'interval_days',
        'next_execution',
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
