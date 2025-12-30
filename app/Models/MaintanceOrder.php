<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintanceOrder extends Model
{
    use HasFactory;
    protected $table = 'maintenance_orders';
    protected $fillable = [
        'tenant_id',
        'company_id',
        'asset_id',
        'technician_id',
        'supplier_id',
        'type_id',
        'priority_id',
        'status_id',
        'description',
        'cost',
        'started_at',
        'finished_at',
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
