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
        Schema::create('catalog_yacht_measures', function (Blueprint $table) {
            $table->id();

            $table->string('symbol');             // e.g. 'LOA'
            $table->string('name');             // e.g. 'Length Overall'
            $table->string('description')->nullable();
            $table->timestamps();

            $table->unique('symbol');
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
