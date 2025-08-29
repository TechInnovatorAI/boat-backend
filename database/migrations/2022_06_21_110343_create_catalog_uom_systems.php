<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('catalog_uom_systems', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();   // e.g. 'length', 'mass', 'time', 'volume'
            $table->string('name');             // Human-friendly name
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('catalog_uom_systems');
    }
};