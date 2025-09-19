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
        Schema::create('spc_node_attribute_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spc_node_id')->constrained('spc_nodes')->onDelete('cascade');
            $table->foreignId('attribute_id')->constrained('catalog_attributes')->onDelete('cascade');

            // one of these gets used depending on type
            $table->string('value_string')->nullable();
            $table->decimal('value_number', 12, 4)->nullable();
            $table->boolean('value_boolean')->nullable();
            $table->date('value_date')->nullable();
            $table->json('value_json')->nullable();
            $table->foreignId('uom_id')->nullable()->constrained('catalog_uoms')->nullOnDelete();

            // for enum: store selected option (also keep value_string if you want)
            $table->foreignId('attribute_option_id')->nullable()->constrained('catalog_attribute_options')->nullOnDelete();

            $table->timestamps();

            $table->unique(['spc_node_id','attribute_id'], 'spcnode_attr_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spc_node_attribute_values');
    }
};
