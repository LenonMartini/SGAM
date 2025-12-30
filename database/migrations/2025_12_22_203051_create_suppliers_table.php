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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('status_id');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('document')->nullable(); // CNPJ / CPF
            $table->text('notes')->nullable();
            $table->enum('type', ['sale','maintenance','both'])->default('both');
            $table->string('zip_code');
            $table->string('city');
            $table->string('address');
            $table->string('address_number')->nullable();
            $table->string('complement')->nullable();
            $table->string('neighborhood');
            $table->string('uf', 2);



            $table->timestamps();

            $table->foreign('status_id')->references('id')->on('statuses')->onDelete('cascade');
            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
