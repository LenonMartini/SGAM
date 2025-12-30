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
        Schema::create('maintenance_orders', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('asset_id');
            $table->uuid('technician_id')->nullable();
            $table->unsignedBigInteger('supplier_id')->nullable();

            // Tipos e status como tabelas (mais flexível)
            $table->unsignedBigInteger('type_id');      // preventiva / corretiva
            $table->unsignedBigInteger('priority_id');  // baixa / media / alta / critica
            $table->unsignedBigInteger('status_id');    // aberta / execucao / aguardando / finalizada / cancelada

            $table->text('description');
            $table->decimal('cost', 10, 2)->nullable();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();

            $table->timestamps();

            // Foreign Keys
            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
            $table->foreign('asset_id')->references('id')->on('assets')->cascadeOnDelete();
            $table->foreign('technician_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('supplier_id')->references('id')->on('suppliers')->nullOnDelete();

            $table->foreign('type_id')->references('id')->on('maintenance_types')->restrictOnDelete();
            $table->foreign('priority_id')->references('id')->on('priorities')->restrictOnDelete();
            $table->foreign('status_id')->references('id')->on('statuses')->restrictOnDelete();

            // Índices
            $table->index('tenant_id');
            $table->index('company_id');
            $table->index('asset_id');
            $table->index('status_id');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintance_orders');
    }
};
