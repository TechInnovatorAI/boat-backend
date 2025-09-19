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
        Schema::create('catalog_measures', function (Blueprint $table) {
            $table->id();

            $table->string('symbol');             // e.g. 'LOA'
            $table->string('name');             // e.g. 'Length Overall'
            $table->string('description')->nullable();

            $table->foreignId('base_uom_id')
                  ->constrained('catalog_uoms')
                  ->cascadeOnUpdate()->restrictOnDelete();; // e.g. meters, kilograms

            $table->unsignedTinyInteger('decimal_places')->default(3);
            $table->boolean('is_enabled')->default(true);

            $table->timestamps();

            $table->unique('symbol');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalog_measures');
    }
};
