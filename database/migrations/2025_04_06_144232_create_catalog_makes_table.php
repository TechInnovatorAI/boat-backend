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
        Schema::create('catalog_makes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('catalog_company_id')->constrained()->onDelete('cascade');
            $table->string('name', 255)->nullable(); // Yacht make

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalog_makes');
    }


};
