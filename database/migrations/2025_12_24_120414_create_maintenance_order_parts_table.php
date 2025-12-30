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
        Schema::create('maintenance_order_parts', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('maintenance_order_id');
            $table->unsignedBigInteger('part_id');

            $table->integer('quantity');

            $table->timestamps();

            // Garante que a mesma peça não seja lançada duas vezes na mesma OS
            $table->unique(['maintenance_order_id', 'part_id']);

            // Foreign Keys
            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('maintenance_order_id')->references('id')->on('maintenance_orders')->cascadeOnDelete();
            $table->foreign('part_id')->references('id')->on('parts')->restrictOnDelete();

            // Índices
            $table->index('tenant_id');
            $table->index('maintenance_order_id');
            $table->index('part_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_order_parts');
    }
};
