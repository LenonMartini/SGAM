<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'company_id',
        'department_id',
        'location_id',
        'asset_type_id',
        'brand_id',
        'status_id',

        'code',
        'name',
        'model',
        'serial_number',

        'acquired_at',
        'acquisition_value',
        'useful_life_months',

        'notes',
    ];

    protected static function booted()
    {
        static::addGlobalScope('tenant', function ($query) {
            if (auth()->check()) {
                $query->where('tenant_id', auth()->user()->tenant_id);
            }
        });
    }

    // Asset.php
    public function assetType()
    {
        return $this->belongsTo(AssetType::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

}
