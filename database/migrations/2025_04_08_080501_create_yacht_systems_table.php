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
        Schema::create('yacht_systems', function (Blueprint $table) {
            $table->id();

            $table->foreignId('yacht_id')->constrained()->onDelete('cascade');
            $table->foreignId('system_id')->nullable()->constrained('catalog_systems')->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yacht_systems');
    }
};