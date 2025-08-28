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
        Schema::create('yacht_measures', function (Blueprint $table) {
            $table->id();

            $table->foreignId('yacht_id')->constrained()->onDelete('cascade');
            $table->foreignId('catalog_yacht_measure_id')->constrained()->onDelete('cascade');

            // normalized to the measure's base_uom (e.g., meters, kg)
            $table->decimal('value_base', 12, 4);

            // optional: what the user entered and in which UoM
            $table->decimal('input_value', 12, 4)->nullable();
            $table->foreignId('input_uom_id')->nullable()->constrained('catalog_uoms')->nullOnDelete();

            $table->enum('source', ['manufacturer','survey','user','unknown'])->default('user');
            $table->timestamp('measured_at')->nullable();

            $table->float('value');

            $table->timestamps();

            $table->unique(['yacht_id', 'catalog_yacht_measure_id'], 'yacht_measure_unique');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yacht_measures');
    }
};
