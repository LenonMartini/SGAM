 Schema::create('tenants', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('domain');
    $table->timestamps();
    $table->string('status')->default(StatusEnum::ACTIVE);

});
    
Schema::create('statuses', function (Blueprint $table) {
    $table->id();
    $table->string('name')->unique();
    $table->string('description')->nullable();
    $table->timestamps();
});
 Schema::create('users', function (Blueprint $table) {

    $table->uuid('id')->primary();
    $table->unsignedBigInteger('tenant_id');
    $table->unsignedBigInteger('status_id')->default(1);
    $table->string('name');
    $table->string('email')->unique();
    $table->string('password');

    $table->timestamps();

    $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
});
Schema::create('companies', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('tenant_id');
    $table->unsignedBigInteger('status_id');
    $table->string('social_reason');
    $table->bigInteger('internal_code');
    $table->string('code')->unique();
    $table->string('zip_code');
    $table->string('city');
    $table->string('neighborhood');
    $table->string('address');
    $table->string('address_number');
    $table->string('uf');

    $table->timestamps();


    $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
    $table->foreign('status_id')->references('id')->on('statuses')->onDelete('cascade');
});

Schema::create('departments', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('tenant_id');
    $table->unsignedBigInteger('status_id');
    $table->string('name');
    $table->string('description')->nullable();
    $table->string('status')->default(StatusEnum::ACTIVE->value);
    $table->timestamps();

    $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
    $table->foreign('status_id')->references('id')->on('statuses')->onDelete('cascade');
});
  Schema::create('locations', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('tenant_id');
    $table->unsignedBigInteger('status_id');
    $table->string('name');
    $table->timestamps();


    $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
    $table->foreign('status_id')->references('id')->on('statuses')->onDelete('cascade');
});
Schema::create('company_departaments', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('tenant_id');
    $table->unsignedBigInteger('company_id');
    $table->unsignedBigInteger('departament_id');
    $table->timestamps();


});
Schema::create('brands', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('tenant_id');
    $table->unsignedBigInteger('status_id');
    $table->string('name');
    $table->text('description')->nullable();
    $table->timestamps();

    $table->foreign('tenant_id')->references('id')->on('tenants');
    $table->foreign('status_id')->references('id')->on('statuses');

});
Schema::create('asset_types', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('tenant_id');
    $table->unsignedBigInteger('status_id');
    $table->string('name');
    $table->string('description')->nullable();
    $table->timestamps();

    $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
    $table->foreign('status_id')->references('id')->on('statuses')->onDelete('cascade');
});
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
Schema::create('asset_moviments', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('tenant_id');
    $table->unsignedBigInteger('asset_id');
    $table->uuid('user_id');

    //Origem
    $table->unsignedBigInteger('from_company_id')->nullable();
    $table->unsignedBigInteger('from_department_id')->nullable();
    $table->unsignedBigInteger('from_location_id')->nullable();

    //Destino
    $table->unsignedBigInteger('to_company_id')->nullable();
    $table->unsignedBigInteger('to_department_id')->nullable();
    $table->unsignedBigInteger('to_location_id')->nullable();

    //Motivo da movimentação
    $table->string('reason')->nullable();

    $table->timestamps();

    $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
    $table->foreign('asset_id')->references('id')->on('assets')->cascadeOnDelete();
    $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();

    $table->foreign('from_company_id')->references('id')->on('companies')->nullOnDelete();
    $table->foreign('to_company_id')->references('id')->on('companies')->nullOnDelete();

    $table->foreign('from_department_id')->references('id')->on('departments')->nullOnDelete();
    $table->foreign('to_department_id')->references('id')->on('departments')->nullOnDelete();

    $table->foreign('from_location_id')->references('id')->on('locations')->nullOnDelete();
    $table->foreign('to_location_id')->references('id')->on('locations')->nullOnDelete();

    $table->index('tenant_id');
    $table->index('asset_id');
});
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
Schema::create('warranties', function (Blueprint $table) {
    $table->id('id');
    $table->unsignedBigInteger('tenant_id');
    $table->unsignedBigInteger('asset_id');
    $table->unsignedBigInteger('supplier_id')->nullable();

    $table->string('type')->nullable(); // fabricante, fornecedor, estendida
    $table->date('start_date');
    $table->date('end_date');

    $table->timestamps();

    $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
    $table->foreign('asset_id')->references('id')->on('assets')->cascadeOnDelete();
    $table->foreign('supplier_id')->references('id')->on('suppliers')->nullOnDelete();

    $table->index('tenant_id');
    $table->index('asset_id');
});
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
 Schema::create('priorities', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('tenant_id')->nullable();

    $table->string('name'); // baixa, media, alta, critica
    $table->integer('level')->default(0); // opcional (ordem/impacto)

    $table->timestamps();

    $table->index('tenant_id');
});
Schema::create('maintenance_types', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('tenant_id')->nullable();

    $table->string('name'); // preventiva, corretiva
    $table->timestamps();

    $table->index('tenant_id');
});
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
