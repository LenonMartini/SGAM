<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;
    protected $fillable = [
        'tenant_id',
        'status_id',
        'name',
        'email',
        'phone',
        'document',
        'notes',
        'type',
        'zip_code',
        'city',
        'address',
        'address_number',
        'complement',
        'neighborhood',
        'uf',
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
