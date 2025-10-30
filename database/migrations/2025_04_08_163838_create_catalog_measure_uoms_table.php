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
        Schema::create('catalog_measure_uoms', function (Blueprint $table) {
            $table->id();

            $table->foreignId('catalog_measure_id')->constrained('catalog_measures')
                  ->cascadeOnUpdate()->cascadeOnDelete();

            $table->foreignId('catalog_uom_id')->constrained('catalog_uoms')
                  ->cascadeOnUpdate()->restrictOnDelete();

            // Flag for UI default when user first selects this measure
            $table->boolean('is_default_for_measure')->default(false);

            $table->timestamps();

            $table->unique(['catalog_measure_id', 'catalog_uom_id'], 'measure_uom_unique');

            // Fast lookups
            $table->index('catalog_uom_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalog_measure_uoms');
    }
};
