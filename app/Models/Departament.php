<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departament extends Model
{
    use HasFactory;
    protected $fillable = [
        'tenant_id',
        'name',
        'description',
        'status',
    ];
    protected static function booted()
    {
        static::addGlobalScope('tenant', function ($query) {
            if (auth()->check()) {
                $query->where('tenant_id', auth()->user()->tenant_id);
            }
        });
    }

    public function companyDepartaments()
    {
        return $this->hasMany(CompanyDepartament::class);
    }

    public function companies()
    {
        return $this->belongsToMany(
            Company::class,
            'company_departaments'
        );
    }

}
