<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'id'        => Str::uuid(),
            'tenant_id' => 1, // tenant criado no TenantSeeder
            'status_id' => 1,
            'name'      => 'Suporte',
            'email'     => 'suporte@ivasko.com.br',
            'password'  => Hash::make('@suporte'),
            'created_at'=> now(),
            'updated_at'=> now(),
        ]);
    }
}
