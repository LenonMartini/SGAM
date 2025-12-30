<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            // Status gerais
            [
                'name' => 'ativo',
                'description' => 'Registro ativo no sistema',
            ],
            [
                'name' => 'inativo',
                'description' => 'Registro inativo no sistema',
            ],

            // Ordens de manutenção
            [
                'name' => 'aberta',
                'description' => 'Ordem de manutenção aberta',
            ],
            [
                'name' => 'em_execucao',
                'description' => 'Manutenção em andamento',
            ],
            [
                'name' => 'aguardando',
                'description' => 'Aguardando peça, fornecedor ou aprovação',
            ],
            [
                'name' => 'finalizada',
                'description' => 'Manutenção finalizada',
            ],
            [
                'name' => 'cancelada',
                'description' => 'Manutenção cancelada',
            ],

            // Ativos
            [
                'name' => 'em_uso',
                'description' => 'Ativo em uso',
            ],
            [
                'name' => 'em_manutencao',
                'description' => 'Ativo em manutenção',
            ],
            [
                'name' => 'baixado',
                'description' => 'Ativo baixado',
            ],
        ];

        foreach ($statuses as $status) {
            DB::table('statuses')->updateOrInsert(
                ['name' => $status['name']],
                [
                    'description' => $status['description'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
