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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('department_id');
            $table->unsignedBigInteger('location_id');
            $table->unsignedBigInteger('asset_type_id');
            $table->unsignedBigInteger('brand_id');
            $table->unsignedBigInteger('status_id');

            $table->string('code')->unique();
            $table->string('name');
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable();

            $table->date('acquired_at')->nullable();
            $table->decimal('acquisition_value', 10, 2)->nullable();
            $table->integer('useful_life_months')->nullable();

            $table->text('notes')->nullable();

            $table->softDeletes();
            $table->timestamps();

            $table->unique(['tenant_id', 'code']);

            $table->index(['tenant_id', 'company_id']);
            $table->index('asset_type_id');
            $table->index('brand_id');
            $table->index('status_id');



            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('cascade');
            $table->foreign('location_id')->references('id')->on('locations')->onDelete('cascade');
            $table->foreign('asset_type_id')->references('id')->on('asset_types')->onDelete('cascade');
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('cascade');
            $table->foreign('status_id')->references('id')->on('statuses')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
