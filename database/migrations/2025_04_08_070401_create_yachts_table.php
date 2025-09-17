<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('yachts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name', 255)->nullable(); // user defined boat name
            $table->foreignId('item_id')->nullable()->constrained('catalog_items')->onDelete('set null');
            $table->foreignId('catalog_model_id')->nullable()->constrained('catalog_models')->onDelete('set null');
//            $table->foreignId('spc_node_type_id')->nullable()->constrained('spc_node_types')->onDelete('set null');
            $table->date('build_date')->nullable();
            $table->foreignId('country_id')->nullable()->constrained('countries')->onDelete('set null');
            $table->boolean('is_recruiting')->default(false);
            $table->enum('uom_system', ['metric','imperial'])->default('metric');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yachts');
    }
};
