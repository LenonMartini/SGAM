<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;
    public $table = 'companies';
    protected $fillable = [
        'tenant_id',
        'social_reason',
        'internal_code',
        'code',
        'zip_code',
        'city',
        'neighborhood',
        'address',
        'address_number',
        'uf',
        'status'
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

    public function departaments()
    {
        return $this->belongsToMany(
            Departament::class,
            'company_departaments'
        );
    }

}
