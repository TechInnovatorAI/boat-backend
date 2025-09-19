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
        Schema::create('catalog_items', function (Blueprint $table) {
            $table->id();

            $table->string('name')->nullable(); // Name of item, likely make and model e.g. Gardner 8LX3B
            $table->foreignId('make_id')->nullable()->constrained('catalog_makes')->onDelete('set null');
            $table->foreignId('model_id')->nullable()->constrained('catalog_models')->onDelete('set null');
            $table->foreignId('spc_node_type_id')->nullable()->constrained('spc_node_types')->onDelete('set null');
            $table->foreignId('system_id')->nullable()->constrained('catalog_systems')->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalog_items');
    }
};
