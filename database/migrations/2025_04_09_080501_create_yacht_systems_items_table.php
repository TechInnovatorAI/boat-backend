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
        Schema::create('yacht_system_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('yacht_system_id')->constrained('yacht_systems')->onDelete('cascade');
            $table->foreignId('item_id')->nullable()->constrained('catalog_items')->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yacht_system_items');
    }
};