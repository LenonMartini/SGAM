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
        Schema::create('parts', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('company_id')->nullable(); // opcional, se estoque for central
            $table->unsignedBigInteger('status_id');

            $table->string('name');
            $table->string('code')->nullable(); // código interno da peça

            $table->integer('quantity')->default(0);
            $table->integer('minimum_quantity')->default(0);

            $table->decimal('unit_value', 10, 2)->nullable();

            $table->timestamps();

            // FKs
            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('company_id')->references('id')->on('companies')->nullOnDelete();
            $table->foreign('status_id')->references('id')->on('statuses')->restrictOnDelete();

            // Índices
            $table->index('tenant_id');
            $table->index('company_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parts');
    }
};
