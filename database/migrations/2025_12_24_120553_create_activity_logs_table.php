<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('company_id')->nullable();
            $table->uuid('user_id');

            $table->string('action');   // created, updated, deleted, moved, maintenance_opened
            $table->string('entity');   // Asset, MaintenanceOrder, Supplier
            $table->unsignedBigInteger('entity_id');

            $table->text('description')->nullable(); // detalhe humano da ação

            $table->timestamps();

            // Foreign Keys
            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('company_id')->references('id')->on('companies')->nullOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();

            // Índices (MUITO importantes)
            $table->index('tenant_id');
            $table->index('company_id');
            $table->index('entity');
            $table->index('entity_id');
            $table->index('action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
