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
        Schema::create('yacht_measurements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('yacht_id')->constrained()->onDelete('cascade');
            $table->foreignId('catalog_yacht_measure_id')->constrained()->onDelete('cascade');
            $table->foreignId('catalog_uom_id')->constrained()->onDelete('restrict'); // or 'cascade'
            $table->float('value');

            $table->timestamps();

            $table->unique(['yacht_id', 'catalog_yacht_measure_id']);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yacht_measurements');
    }
};
