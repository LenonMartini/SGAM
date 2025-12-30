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
        Schema::create('maintance_plans', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('company_id');

            // Plano pode ser para um ativo específico OU para um tipo
            $table->unsignedBigInteger('asset_id')->nullable();
            $table->unsignedBigInteger('asset_type_id')->nullable();

            // Intervalo da preventiva
            $table->integer('interval_days');

            // Próxima execução programada
            $table->date('next_execution');

            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
            $table->foreign('asset_id')->references('id')->on('assets')->nullOnDelete();
            $table->foreign('asset_type_id')->references('id')->on('asset_types')->nullOnDelete();

            $table->index('tenant_id');
            $table->index('company_id');
            $table->index('next_execution');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintance_plans');
    }
};
