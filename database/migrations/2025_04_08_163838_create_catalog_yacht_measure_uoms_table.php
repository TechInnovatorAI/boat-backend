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
        Schema::create('catalog_yacht_measure_uoms', function (Blueprint $table) {
            $table->id();

            $table->foreignId('catalog_yacht_measure_id')->constrained()->onDelete('cascade');
            $table->foreignId('catalog_uom_id')->constrained()->onDelete('cascade');

            $table->timestamps();

            $table->unique(['catalog_yacht_measure_id', 'catalog_uom_id'], 'cy_measure_uom_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalog_yacht_measure_uoms');
    }
};
