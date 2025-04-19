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
            $table->string('measure_type'); // e.g. 'length', 'beam'
            $table->enum('system', ['metric', 'imperial']);
            $table->float('value');
            $table->string('uom'); // e.g. 'm', 'ft'
            $table->timestamps();

            $table->unique(['yacht_id', 'measure_type', 'system'], 'unique_measurement_per_system');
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
