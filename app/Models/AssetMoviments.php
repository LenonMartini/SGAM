<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetMoviments extends Model
{
    use HasFactory;
    protected $fillable = [
        'tenant_id',
        'asset_id',
        'user_id',

        'from_company_id',
        'from_department_id',
        'from_location_id',

        'to_company_id',
        'to_department_id',
        'to_location_id',

        'reason',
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
