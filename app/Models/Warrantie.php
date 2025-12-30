<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warrantie extends Model
{
    use HasFactory;
    protected $fillable = [
        'tenant_id',
        'asset_id',
        'supplier_id',
        'type',
        'start_date',
        'end_date',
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
