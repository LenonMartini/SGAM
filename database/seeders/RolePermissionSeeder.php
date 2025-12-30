<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        /**
         * =========================
         * DEFINIÇÃO DOS MÓDULOS
         * =========================
         */
        $modules = [
            'cadastros' => [
                'empresas',
                'departamentos',
                'locais',
                'marcas',
                'tipos_ativos',
                'ativos',
                'fornecedores',
                'pecas',
                'prioridades',
                'tipos_manutencao',
                'status',
            ],

            'manutencao' => [
                'planos',
                'ordens',
                'garantias',
            ],

            'movimentacoes' => [
                'ativos',
            ],

            'configuracoes' => [
                'usuarios',
                'grupos',
                'tenantes',
            ],

            'auditoria' => [
                'logs',
            ],
        ];

        /**
         * =========================
         * AÇÕES
         * =========================
         */
        $defaultActions = ['listar', 'criar', 'editar', 'excluir'];
        $specialActions = [
            'manutencao.ordens' => ['executar', 'finalizar', 'cancelar'],
            'movimentacoes.ativos' => ['movimentar'],
            'auditoria.logs' => ['visualizar'],
        ];

        /**
         * =========================
         * GERAR PERMISSÕES
         * =========================
         */
        $permissions = [];

        foreach ($modules as $module => $submodules) {
            foreach ($submodules as $submodule) {
                foreach ($defaultActions as $action) {
                    $permissions[] = "{$module}.{$submodule}.{$action}";
                }
            }
        }

        foreach ($specialActions as $key => $actions) {
            foreach ($actions as $action) {
                $permissions[] = "{$key}.{$action}";
            }
        }

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'api',
            ]);
        }

        /**
         * =========================
         * ROLES
         * =========================
         */
        $adminMaster = Role::firstOrCreate(['name' => 'admin_master', 'guard_name' => 'api']);
        $admin       = Role::firstOrCreate(['name' => 'Administrador', 'guard_name' => 'api']);
        $usuario     = Role::firstOrCreate(['name' => 'Usuario', 'guard_name' => 'api']);

        /**
         * =========================
         * ATRIBUIÇÃO
         * =========================
         */

        // 🔑 Admin Master → tudo (inclusive tenants)
        $adminMaster->syncPermissions(Permission::all());

        // 🏢 Admin do tenant
        $admin->syncPermissions([
            'cadastros.ativos.listar',
            'cadastros.ativos.criar',
            'cadastros.ativos.editar',
            'cadastros.ativos.excluir',

            'manutencao.ordens.listar',
            'manutencao.ordens.criar',
            'manutencao.ordens.executar',
            'manutencao.ordens.finalizar',

            'configuracoes.usuarios.listar',
            'configuracoes.usuarios.criar',
            'configuracoes.usuarios.editar',
            'configuracoes.grupos.listar',
        ]);

        // 👤 Usuário comum
        $usuario->syncPermissions([
            'cadastros.ativos.listar',
            'manutencao.ordens.listar',
            'manutencao.ordens.executar',
        ]);
    }
}
